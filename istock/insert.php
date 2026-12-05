<?php
include('../config/database_connection.php');
session_start();
$roleid =$_SESSION['role_id'];

 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}
$finyr=$_SESSION['finyr'];
$role_id=$_SESSION['role_id'];

// if(isset($_REQUEST['currentdate']))
// {
// $date = $_REQUEST['currentdate'];
// $date1 = date('Y-m-d', strtotime($date));
// $q="DELETE FROM istock WHERE sdt = '$date1' and brid = '$branch'";

// $connect->exec($q);
// }




$currentdate=$_REQUEST['currentdate'];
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
$notes=  $_REQUEST['note'];
for($i=0;  $i <= count($itemid) ; $i++)
{

if($itemid[$i] != '')
{
  $qr = "SELECT itemid FROM istock where itemid = '$itemid[$i]' and brid = '$branch' and sdt = '$currentdate' ";
$smtx1 = $connect->prepare($qr);
$smtx1->execute();
$items1= $smtx1->fetchAll();
$itemscount = count($items1);
  
 if($itemscount == 0) 
   { 
$sql2 = "INSERT INTO istock(sdt,itemid,	prate,srate,mrp ,opqty,lnotes,brid) VALUES ('$currentdate','$itemid[$i]','$prate[$i]','$salerate[$i]','$mrp[$i]', '$qty[$i]','$notes[$i]','$branch') " ;
$connect->exec($sql2);
$sql6="UPDATE `mst_item` SET `qoh` = '$qty[$i]' WHERE `mst_item`.`id` = '$itemid[$i]'";
$connect->exec($sql6);
}

}




}
 


    exit;




?>