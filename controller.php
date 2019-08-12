<?php

////////////////////////////////////GET///////////////////////////////////////////
$DataObject = new stdClass();
// on passe toujours le ID de la campagne en parametre
if (isset($_GET['f']) && $_GET['f'] == 'list_campaign') {
    $DataObject->campaigns = getCampaigns();

}

// on passe toujours le ID de la campagne en parametre
if (isset($_GET['f']) && $_GET['f'] == 'edit_campaign') {
    $campaignRequested = getCampaign($_GET['campaign_id']);

   if(empty($campaignRequested['cal_event_id'])){
       header('Location: ' . '/?f=list_campaign');

   }

    $DataObject->campaign = getCampaign($_GET['campaign_id']);
}

// on passe toujours le ID de la campagne en parametre
if (isset($_GET['f']) && $_GET['f'] == 'event_details') {

    $campaignRequested = getCampaign($_GET['campaign_id']);

    if(empty($campaignRequested['cal_event_id'])) {
        header('Location: ' . '/?f=list_campaign');
    }
    $DataObject->events = get_cal_events($campaignRequested['sender_campaign_id']);
    $DataObject->campaign = getCampaign($campaignRequested['sender_campaign_id']);
}

// on passe toujours le ID de la campagne en parametre
if (isset($_GET['f']) && $_GET['f'] == 'duplicate_campaign') {

    $campaignRequested = getCampaign($_GET['campaign_id']);

    if(empty($campaignRequested['cal_event_id'])) {
        header('Location: ' . '/?f=list_campaign');
    }
    $DataObject->events = get_cal_events($campaignRequested['sender_campaign_id']);
    $DataObject->campaign = getCampaign($campaignRequested['sender_campaign_id']);
}

// post

if(isset($_POST['email']) && isset($_POST['pwd']) && filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) && strlen($_POST['pwd']) > 4){
    $o = dbGet('SELECT * FROM `access` WHERE `access_email` IN (?);', array($_POST['email']));
    $o = $o[0];
    if(is_array($o) && count($o)){

        if(isset($o['access_password']) && $o['access_password'] == $_POST['pwd']){
            $_SESSION['access']=$o;
            $_SESSION['errors']=array();
            header('Location: ?f=list_campaign');
        }
        else {
            $errors[] = 'Mot de passe incorrect';
            $_SESSION['errors'] = $errors;
        }
    }
    else {
        $errors[] = 'Email incorrect';
        $_SESSION['errors'] = $errors;
    }
}