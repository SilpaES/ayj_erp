<?php
include('../config/database_connection.php');
session_start();
$branch=$_SESSION['branch'];
$finyr=$_SESSION['finyr'];
$role_id=$_SESSION['role_id'];

$currentdate=$_REQUEST['mydate'];
if(empty($currentdate))
{
$currentdate = date("Y-m-d");
}
else
{
$currentdate = date('Y-m-d', strtotime($currentdate));
}



$itemid = $_REQUEST['itemid'];
$qty = $_REQUEST['qty'];
$mrp = $_REQUEST['mrp'];
$prate =  $_REQUEST['prate'];
$salerate =  $_REQUEST['salerate'];
$notes=  $_REQUEST['notes'];
for($i=0;$i<count($qty) ; $i++)
{

if($salerate[$i] != '')
{
$sql2 = "INSERT INTO istock(sdt,itemid,	prate,srate,mrp ,opqty,lnotes) VALUES ('$currentdate','$itemid[$i]','$prate[$i]','$salerate[$i]','$mrp[$i]', '$qty[$i]','$notes[$i]') " ;
$connect->exec($sql2);
}




}
 


    exit;




?>