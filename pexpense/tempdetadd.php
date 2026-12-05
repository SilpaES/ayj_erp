<?php 
include('../config/database_connection.php');
session_start();
 $entno=$_SESSION['billno'];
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


$query="INSERT INTO tempdet  (pid,ibarcode,icode,qty,uomid,irate,igstamt,cgstamt,sgstamt,amt,discper,discamt,tamt,netamt) values('$entno','$ibarcode','$ibarcode','$qty','$unit','$irate','$igstper','$cgstper','$sgstper','$amt','$discper','$discamt','$tamt','$tamt')";

$connect->exec($query);
$response="Successfully Saved To List";
echo json_encode($response);


?>