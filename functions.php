<?php

require_once('vendor/autoload.php');

use Carbon\Carbon;

function dbConnect($cfg_db){
	global $dbLink;
	$dbLink = new mysqli($cfg_db['host'], $cfg_db['user'], $cfg_db['password'], $cfg_db['database']);
	if(!$dbLink)
		die("!dbConnect : ".$dbLink->connect_error);
	return $dbLink;

}
function dbQuery($query, $params=array()){
	global $dbLink;
	if(count($params)>0){
		for($i=0; $i<count($params); $i++)
			$query=preg_replace('/\?/', "'".$dbLink->real_escape_string($params[$i])."'", $query, 1);
	}
	$rs = $dbLink->query($query);
	//print '<pre>'.$query.'</pre>';
	if(!$rs){
		die("!dbQuery : ". $dbLink->error);
	}
	return $rs;
}
function dbString($s){
	global $dbLink;
	return $dbLink->real_escape_string($s);
}
function dbFetch($rs){
	global $dbLink;
	$os = array();
	while ($r = $rs->fetch_array(MYSQLI_ASSOC))
		$os[]=$r;
	$rs->close();
	/*if(count($os) == 1)
		return $os[0];*/
	return $os;
}

function dbGet($query, $params=array()){
	global $dbLink;
	return dbFetch(dbQuery($query, $params));
}
function dbClose(){
	global $dbLink;
	$dbLink->close();
}
function dbLog($m){
	file_put_contents('logs/'.date('Ymd').'.txt', "\n".date('Ymd H:i:s').' @ '.$m, FILE_APPEND);
}
function pr($s){
	print '<pre>';
	print_r($s);
	print '</pre>';
}
function prd($s){
	pr($s);
	die();
}

/*
*	Fonctions qui retourne du data
*/

/*
*	retourne la liste des campagnes
*/


function getCampaigns(){
	global $DOMDB;

	$stmt = "	SELECT sc.sender_campaign_id ,
						sc.campaign_name ,
				        sc.message ,
				        sc.start_at ,
				        sum(scc.sent) + sum(scc.fail) + sum(scc.unsub) as 'total' ,
				        sc.created_at,
				        sc.updated_at,
				        sc.is_deleted
				from sender_campaign as sc
				join sender_campaign_calevent as scc on sc.sender_campaign_id = scc.sender_campaign_id
				group by sc.sender_campaign_id;
			";

	$result = $DOMDB->query($stmt, array());

	foreach ($result as $k => $campaign) {

		// recupere la liste des cal_event
		$stmt = "	SELECT cal_event_id 
					FROM sender_campaign_calevent
					WHERE sender_campaign_id = :sender_campaign_id;
				";

		$cal_event_ids = $DOMDB->query($stmt, array(	':sender_campaign_id' => $campaign['sender_campaign_id']	));

		// on met les cal events dans une variable separes par une ","
		$cal_events = '';
		foreach ($cal_event_ids as $cal_event_id) {

			$cal_events = $cal_events . $cal_event_id['cal_event_id'] . ",\n";
		}

        // on ajoute les cal events a l'objet de retour
		$campaign['cal_event_ids'] = substr($cal_events, 0,-2);

		// checker si la date de la campagne est passee
		$campaign['is_past'] = $campaign['start_at'] < Carbon::now('America/Montreal')? 1: 0;
		$campaign['message_short'] = (strlen($campaign['message']) > 115)? substr($campaign['message'],0,111) . " ..." : $campaign['message'];
		$result[$k] = $campaign;
	}

	return 	$result;
}

/*
*	Recupere une compagne a partir du campaign_id
*/
function getCampaign($sender_campaign_id){
	global $DOMDB;

	// recupere les infos de la campagne
	$stmt = "	SELECT * 
				FROM sender_campaign
				WHERE sender_campaign_id = :sender_campaign_id;
			";

	$campaign = $DOMDB->query($stmt, array(	':sender_campaign_id' => $sender_campaign_id	));

	// recupere la liste des cal_event
	$stmt = "	SELECT cal_event_id 
				FROM sender_campaign_calevent
				WHERE sender_campaign_id = :sender_campaign_id;
			";

	$cal_event_ids = $DOMDB->query($stmt, array(	':sender_campaign_id' => $sender_campaign_id	));

	$cal_events = array();
    $dealer_name = array();




	foreach ($cal_event_ids as $cal_event_id) {

		array_push($cal_events,$cal_event_id['cal_event_id']);
		array_push($dealer_name, getDealerStoreNameByCalEventId($cal_event_id['cal_event_id']));
	}


	// on ajoute les cal events a l'objet de retour

	$campaign[0]['cal_event_id'] = $cal_events;
	$campaign[0]['dealer_storename'] = $dealer_name;
	return $campaign[0];
}

/*function valider_cal_event_id($cal_event_id){
	global $DOMDB;

	$stmt = "	SELECT cal_event_id
				FROM cal_event
				WHERE cal_event_id = $cal_event_id;
			";


	$result = $DOMDB->query($stmt, array(	':campaign_name' 	=> $cal_event_id 	));

	$valide = ($result) ? true : false;

	return $valide;
}*/

/*
*	Recupere tout les cal_event_id qui font parti d'une campagne
*/
function get_cal_events($sender_campaign_id){
	global $DOMDB;

	$stmt = "	SELECT 	*
				FROM sender_campaign_calevent as scc
				JOIN sender_campaign as sc on scc.sender_campaign_id = sc.sender_campaign_id
				JOIN cal_event as ce on scc.cal_event_id = ce.cal_event_id
				JOIN dealer as d on ce.dealer_id = d.dealer_id
				WHERE scc.sender_campaign_id = :sender_campaign_id;
			";

	$result = $DOMDB->query($stmt, array(	':sender_campaign_id' 	=> $sender_campaign_id 	));

	return $result;
}

/*
*	Fonctions qui ecrivent du data
*/

/*
*	Creer une nouvelle campagne
*/
function newCampaign($data){
	global $DOMDB;
	$start_at = $data['campaign_launch_date'];
	// on creer la campagne
	$stmt = "	INSERT INTO sender_campaign
				SET
				campaign_name = :campaign_name,
				message = :message,
				start_at = :start_at,
				created_at = now(),
				updated_at = now(),
				is_deleted = 0;					
			";


	$DOMDB->query($stmt, array(
								':campaign_name' 	=> htmlspecialchars($data['campaign_name']),
								':message' 			=> htmlspecialchars($data['campaign_message']),
								':start_at'			=> $start_at
						));

	if ($DOMDB->lasterror()){

	}

	$campaignID = $DOMDB->getLastID();

	// on creer les campagne_calevent
	$sender_campaign_id = $DOMDB->getLastID();

	// on enleve les espaces
	/*$formated_cal_event_ids = $string = str_replace(' ', '', $data['cal_event_id']);

	// on enleve la derniere ,
	$formated_cal_event_ids = rtrim($formated_cal_event_ids, ',');

	// on split avec , et on met dans un array
	$cal_event_ids = explode(',', $formated_cal_event_ids);*/

	// pour chaque cal event id, on insere dans la BD
	foreach ($data["cal_event_id"] as $cal_event_id) {

		// on creer le cal_event pour la campagne
		$stmt = "	INSERT INTO sender_campaign_calevent
					SET
					sender_campaign_id = :sender_campaign_id,
					cal_event_id = :cal_event_id,
					created_at = now(),
					updated_at = now(),
					is_deleted = 0,
					status = 0,
					total = 0,
					sent = 0,
					fail = 0,
					unsub = 0
				;";

		$DOMDB->query($stmt, array(
									':sender_campaign_id' 	=> $sender_campaign_id,
									':cal_event_id' 		=> $cal_event_id,
							));

		if ($DOMDB->lasterror()){

		}
	}

	return $campaignID;
}

/*
*	Modifie une campagne. Set is_deleted a 1 et creer une nouvelle campagne
*/
function editCampaign($data){
	global $DOMDB;


	$stmt = " 	UPDATE sender_campaign
				SET is_deleted = 1,
					updated_at = now()
				WHERE sender_campaign_id = :sender_campaign_id;
			";

	$DOMDB->query($stmt, array(	':sender_campaign_id' => $data['sender_campaign_id']	));

	// on recupere l'ID de la campagne creee
	$campaignID = newCampaign($data);

	return $campaignID;
}

/*
*	supprime un campagne
*/
function deleteCampaign($sender_campaign_id){
	global $DOMDB;

	$stmt = " 	UPDATE sender_campaign
				SET is_deleted = 1,
					updated_at = now()
				WHERE sender_campaign_id = :sender_campaign_id;
			";

	$DOMDB->query($stmt, array(	':sender_campaign_id' => $sender_campaign_id	));

	return "Campagne " . $sender_campaign_id . " supprimee correctement";
}

/**
 * Get the dealer store name for a cal_event_id given
 * @param $cal_event_id the event id
 */
function getDealerStoreNameDB() {
    global $DOMDB;
    $stmt = "
   Select distinct d.dealer_id, d.dealer_storename 
FROM dealer as d JOIN cal_event as ce on d.dealer_id = ce.dealer_id
where ce.cal_dateend > now() 
ORDER BY d.dealer_storename ASC";

    $test  = $DOMDB->query($stmt);
    return (isset($test)) ? $test : false;
}

function getDealerStoreNameByCalEventId($cal_event_id) {
    global $DOMDB;



    $stmt = '
                SELECT distinct dealer_storename 
                FROM cal_event as ce
                JOIN dealer as d ON d.dealer_id = ce.dealer_id 
                where ce.cal_event_id = :cal_event_id;
            ';

    $result  = $DOMDB->query($stmt, array(  ':cal_event_id' => (int)$cal_event_id ));

    return ($result);
}

/*
*	remplis la table sender_sms pour le cron job
*/
function fill_senderSMS_table($cal_event_id){
	global $dbLink;

	$cal_events  = $cal_event_id;
	$pieces = explode(",", $cal_events);

	foreach ($pieces as $events) {

		$os = dbGet("SELECT
			         sc.sender_campaign_id
                     ,mt.manu_twilio_phone
			        , du.dealer_url
					, sc.message
					,ce.cal_datestart
					,ce.cal_dateend
					,  c.client_name_first
					, c.client_name_last
					, c.Courriel
					, c.client_language
					,c.client_phone3
					,c.client_phone1
					,c.client_address
					,c.client_city
					,c.client_province
					,c.client_zip
					, ce.dealer_id
					, d.dealer_storename
					, d.dealer_address
					, d.dealer_city
					, d.dealer_province
					, d.dealer_zip
					, d.dealer_phone1
					, d.dealer_language
					, ca.client_action_id
					, ca.cal_event_id
					, ca.id_service_fmt
					, ca.client_rdv_id
					, ca.client_id
					, ca.client_vehicule_id
					, ca.client_type
					, ca.access_code
					, ca.access_code_seed
					, ca.CommunicationBits
					, ca.DateDerniereSolicitation
					, ca.TypeRelation
					, ca.ModeCommunication
					, ca.comment
					, ca.client_action_flag
					, ca.time
					, ca.organization_id
					,cch.status
					, COALESCE(SUM(cch.status IN ('pi', 'mec', 'nr', 'rdc', 'd', 'rdv', 'rdv_he', 'ap','pi-npv', 'pi-tl', 'pi-td', 'pi-i', 'pi-a','pi','ap','ap-a','ap-ac','ap-ae','ap-cc','ap-p')),0) AS IsFinish
					FROM client_action AS ca
						INNER JOIN client AS c ON c.client_id = ca.client_id
					    INNER JOIN cal_event AS ce ON ce.cal_event_id = ca.cal_event_id
						INNER JOIN dealer AS d ON d.dealer_id = ce.dealer_id
						 join sender_campaign_calevent as scc ON scc.cal_event_id = ce.cal_event_id
                         join sender_campaign as sc ON scc.sender_campaign_id = sc.sender_campaign_id
                         join dealer_url as du ON du.dealer_id = d.dealer_id
                         join manu_twilio_phone as mt ON mt.manu_id = d.manu_id
						/*LEFT JOIN unsubscribes AS u ON u.dealer_id = ce.dealer_id AND u.email = c.Courriel AND u.is_deleted = 0*/
						LEFT JOIN client_calling_history AS cch ON cch.client_id = ca.client_id AND cch.cal_event_id = ca.cal_event_id AND cch.is_deleted = 0
					WHERE ca.cal_event_id IN (?)
						AND ca.ModeCommunication = 'SMS' AND ca.client_type <> 201   GROUP BY ca.client_id;", array($events)
					);

                   $q= array();

		           for ($x = 0; $x < count($os); $x++) {

		           	$original_message = $os[$x]['message'];

		           	$time_start = strtotime($os[$x]['cal_datestart']);

                    $month_start=dateToFrench(date("F",	$time_start), 'F');

                    $day_start=date("d",	$time_start);

                    $time_end = strtotime($os[$x]['cal_dateend']);

                    $month_end = dateToFrench(date("F",	$time_end), 'F');

                    $day_end = date("d",	$time_end);

		           	$message_body_replaced =  str_replace("!!nom!!",$os[$x]['client_name_first'],$original_message);
		           	$message_body_replaced =  str_replace("!!prenom!!",$os[$x]['client_name_last'],$message_body_replaced);
		           	$message_body_replaced =  str_replace("!!dealer_name!!",$os[$x]['dealer_storename'],$message_body_replaced);
		           	$message_body_replaced =  str_replace("!!date_event!!","du ".$day_start." ".$month_start." au ".$day_end." ".$month_end ,$message_body_replaced);
		           	$message_body_replaced =  str_replace("!!url_dealer!!", $os[$x]['dealer_url']."?a=".$os[$x]['access_code_seed'] ,$message_body_replaced);


							if($os[$x]['client_phone3'] != '' && strlen($os[$x]['client_phone3']) >=10){
		           //	echo $message_body_replaced;
							$q[]="(null
									,'".dbString($os[$x]['client_phone3'])."'
	                                 ,'".dbString($os[$x]['manu_twilio_phone'])."'
	                                 ,'".dbString($message_body_replaced)."'
	                                 ,0
	                                 ,'".dbString($os[$x]['sender_campaign_id'])."'
	                                 ,now()
									  ,now()  
									  ,0 )";

									}
					}

				     dbQuery("INSERT INTO sender_sms ( sender_sms_id
			                                             ,to_client
			                                             ,from_dealer
			                                             ,message_body
			                                             ,status_sms
			                                             ,sender_campaign_id
			                                             ,updated_at
			                                             ,created_at
			                                             ,is_deleted )
	                                      VALUES ".join(', ', $q),array());



	}
}


/***************************** AJAX ****************************/
if (isset($_POST['ajax'])){




	/*
	*	Supprime une campagne
	*/
	if ($_POST['ajax'] == 'deleteCampaign'){
        include 'cfg.database.php';
        include 'DOMDatabase.php';

        $DOMDB = new DOMDatabase($cfg_db['host'], $cfg_db['database'], $cfg_db['user'], $cfg_db['password']);
        $DOMDB->connect();

		echo deleteCampaign($_POST['id']);
	}
	else if ($_POST['ajax'] === 'submit_campaign') {
    }
	else if ($_POST['ajax'] == 'getCampaigns'){
        include 'cfg.database.php';
        include 'DOMDatabase.php';

        $DOMDB = new DOMDatabase($cfg_db['host'], $cfg_db['database'], $cfg_db['user'], $cfg_db['password']);
        $DOMDB->connect();
        echo getCampaigns();
	}
	else if($_POST['ajax'] == 'getDealerStoreName') {
        include 'cfg.database.php';
        include 'DOMDatabase.php';
//file_put_contents("test.txt", "Test voir si sa rentre", FILE_APPEND);
        $DOMDB = new DOMDatabase($cfg_db['host'], $cfg_db['database'], $cfg_db['user'], $cfg_db['password']);
        $DOMDB->connect();

	echo json_encode(getDealerStoreNameDB());
    }


}

