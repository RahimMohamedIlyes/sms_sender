<?php

require 'vendor/autoload.php';

	include 'cfg.database.php';
	include 'DOMDatabase.php';
	$DOMDB = new DOMDatabase($cfg_db['host'], $cfg_db['database'], $cfg_db['user'], $cfg_db['password']);
	$DOMDB->connect();
    $stmt = "SELECT cal_event_id, cal_datestart, cal_dateend FROM cal_event WHERE dealer_id =".$_POST["dealer_id"]." AND cal_dateend > NOW()";

    $row  = $DOMDB->query($stmt);

    foreach ($row as $key => $cal){
        $cal['cal_datestart'] = date('d-m-Y', strtotime($cal['cal_datestart']));
        $cal['cal_dateend'] = date('d-m-Y', strtotime($cal['cal_dateend']));
        $row[$key]= $cal;
    }
header("Content-Type: application/json", true);

echo json_encode($row);




	$DOMDB = null;

