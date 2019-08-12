<?php
require 'vendor/autoload.php';
use Carbon\Carbon;
include 'functions.php';

$data= array();
$errs = array();
$today = Carbon::now( new DateTimeZone('America/Toronto'))->format('Y/m/d H:i');
$dateSelected = (empty($_POST['campaign_launch_date'])) ? Carbon::now(new DateTimeZone('America/Toronto'))->addMinute(2)->format('Y/m/d H:i') : Carbon::createFromFormat('Y/m/d H:i',$_POST['campaign_launch_date'],new DateTimeZone('America/Toronto'))->format('Y/m/d H:i');
$_POST['campaign_launch_date'] = $dateSelected;
$estBonneDate = ($today < $dateSelected) ? true : false;
$idAreUnique = (isset($_POST['cal_event_id']))? count($_POST['cal_event_id']) === count(array_unique($_POST['cal_event_id'])) : false;


if (!empty($_POST['campaign_launch_date'])
    && !$estBonneDate) {
    $errs['date'] = 'La date ne doit pas être antérieur à celle d\'aujourd\'hui';
}
if(empty($_POST['cal_event_id'])) {
    $errs['id'] = 'Vous devez avoir au minimum un événement sélectionnée pour créer la campgane';
} else if (!$idAreUnique) {
    $errs['id']  = 'Vous ne pouvez pas mêtre 2 fois le même id d\'événement';
}
if (empty($_POST['campaign_message'])) {
    $errs['message'] = 'Le message ne peut pas être vide';
}
if (empty($_POST['campaign_name'])) {
    $errs['nom_campagne'] = 'Le nom de la campagne ne peut pas être vide';
}

if(!empty($errs))
{
    $data['succes'] = false;
   $data['errors'] = $errs;
}
else{
    include 'cfg.database.php';
    include 'DOMDatabase.php';
    $DOMDB = new DOMDatabase($cfg_db['host'], $cfg_db['database'], $cfg_db['user'], $cfg_db['password']);
    $DOMDB->connect();

    if($_POST['ajax'] == 'edit_campaign_form'){
        $campaignID = editCampaign($_POST);

    }
    if($_POST['ajax'] == 'new_campaign_form') {
        if($_POST['campaign_launch_date'] == null)
        {
            $_POST['campaign_launch_date'] = $today;
        }
        newCampaign($_POST);
    }

    if($_POST['ajax'] == 'duplicate_campaign_form') {
        $campaignID = newCampaign($_POST);
    }


    // show a message of success and provide a true success variable
     $data['success'] = true;
     $data['message'] = 'Votre message a été ajouté avec succès';
}

echo json_encode($data);
