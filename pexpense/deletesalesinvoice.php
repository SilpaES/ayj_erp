<?php
session_start();
$branch=$_SESSION['branch'] ;
$idno=$_GET['id'];


$_SESSION['billno'] = $idno;
include('../config/database_connection.php');

 
$qq="delete from sal where id = '$idno'";

$smtx = $connect->prepare($qq);

$smtx->execute();


$qq="delete from saldet where pid = '$idno'";

$smtx = $connect->prepare($qq);

$smtx->execute();

?>

  
 