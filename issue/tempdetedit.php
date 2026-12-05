<?php 
include('../config/database_connection.php');

$id=$_POST['id'];
$ibarcode=$_POST['ibarcode'];
$name=$_POST['name'];
$unit=$_POST['unit'];
$qty=$_POST['qty'];
$irate=$_POST['irate'];
$igstper=$_POST['igstper'];
$cgstper=$_POST['cgstpet'];
$sgstper=$_POST['sgstper'];
$amt=$_POST['amt'];

$discper=$_POST['discper'];
$discamt=$_POST['discamt'];
$taxamt=$_POST['taxamt'];
$gamt=$_POST['gamt'];
$netamt=$_POST['netamt'];

$query="update tempdet set ibarcode='$ibarcode',qty='$qty',uomid='$unit',irate='$irate',amt='$amt',discper='$discper',discamt='$discamt',igstamt='$igstper',cgstamt='$cgstper',sgstamt='$sgstper',tamt='$netamt', netamt='$netamt' where id='$id'";
 $updt= $connect->query($query); 
$updt->execute();
$response="Successfully Saved To List";

//print_r($query);
echo json_encode($response);
?>