<?php
include('../config/database_connection.php');
//print_r($_REQUEST);

session_start();
$branch=$_SESSION['branch'];

$billno= trim($_REQUEST['billno']);
$custname = $_REQUEST['custname'];

$smt = $connect->prepare("SELECT lid FROM `accledger` where name='$custname '" );
$smt->execute();
$custid= $smt->fetchAll();
$custid=$custid[0][lid];

$currentdate =  $_REQUEST['currentdate'];
$net= $_REQUEST['net'];
$pay= $_REQUEST['pay'];
$employee= $_REQUEST['employee'];
$discper= $_REQUEST['discper'];
$discount= $_REQUEST['discount'];
//$tot_taxable= $_REQUEST['tot_taxable'];
$tot_qty=$_REQUEST['tot_qty'];
$cash_received=$_REQUEST['cash_received'];
$remarks=$_REQUEST['remarks'];
$balance=$_REQUEST['balance'];
$saletype=$_REQUEST['saletype'];




 $sql = "INSERT INTO sal (etype,entno,edate, acid,paymode,lnotes,tgamt,tamt,tdamt,netamt,rcvamt,balamt,empid,doctype,brid,tqty)
  VALUES (1,'$billno','$currentdate','$custid','$pay','$remarks', '$net', '$net','$discount','$net','$cash_received','$balance' ,'$employee','$saletype','$branch','$tot_qty')";


   
if($connect->exec($sql))
{
$pid= $connect->lastInsertId();
//echo "Sucessfully Inserted" ;

}
else
//echo $connect->error;
//echo $sql;
console.log($sql);



$code = $_REQUEST['code'];
$bcode= $_REQUEST['bcode'];
$mainunit = $_REQUEST['mainunit'];
$qty= $_REQUEST['qty'];
$salerate= $_REQUEST['salerate'];
//$tamt=$qty*$salerate;
$grossamount= $_REQUEST['grossamount'];



for($i=0;$i<count($qty) ; $i++)
{
$bcode[$i] = trim($bcode[$i]);
$total=$qty[$i]*$salerate[$i];
$sql2 = "INSERT INTO saldet(pid,ibarcode,icode,qty,uomid ,irate,amt,tamt,netamt) VALUES ('$pid','$code[$i]','$bcode[$i]','$qty[$i]', '$mainunit[$i]','$salerate[$i]','$total','$grossamount[$i]','$total') " ;
$connect->exec($sql2);

}
$sql="UPDATE `branch` SET `lsno` = '$billno' WHERE `branch`.`id` = $branch;";
$connect->exec($sql);

echo "Sucessfully Inserted" ;





?>