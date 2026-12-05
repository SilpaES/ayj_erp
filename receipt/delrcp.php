<?php

include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
session_start();

$ddfrom1 = $_POST['srdtid'];

$sql="DELETE FROM rcpdet WHERE id=".$ddfrom1."";

$statement = $connect->prepare($sql);

if($statement->execute())
{
	echo 1;
}

?>