<?php
session_start();
include('../config/database_connection.php');
$roleid =$_SESSION['role_id'];
if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}	
$taxtypeid = $_POST['taxtypeid'];
$query1 = "SELECT entno FROM sal WHERE  etype='$taxtypeid' AND brid='$branch' ORDER BY id DESC";

	$statement = $connect->prepare($query1);
	$statement->execute();
    $message=$statement->fetch();
// 	$hello = explode("/",$message['entno']);
	   echo $message['entno']+1;
   

?>	