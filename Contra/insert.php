<?php
session_start();
include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
$roleid =$_SESSION['role_id'];
$finyr =$_SESSION['finyr'];
$userid =$_SESSION['userid'];

if($roleid == 1)
{
	$branch= $_SESSION['selbranch'] ;
}
else
{
	$branch=$_SESSION['branch'];
}
if($_POST['id']!='')
{
$recno =  $_REQUEST['recno'];
	$date = date("Y-m-d",strtotime($_REQUEST['date']));
	$laccid = $_REQUEST['acc'];
	$narration = $_REQUEST['narration'];


	$accid = $_POST['itcmode'];
    $amt = $_POST['amount'];
     $qty = $_POST['qty'];

	for($i=0;$i<count($qty) ; $i++)
{
    if($amt[$i] != '')
{

$sql="update rcppay SET edate='$date',accid='$accid[$i]',narr='$narration',ramt='$amt[$i]',laccid='$laccid',adate='$servertime',usrid='$userid' WHERE Id='".$_POST['id']."'";
	$connect->exec($sql);


}    
}



echo json_encode($recno);
    exit;








//$dta=[];
//$dta['id']= $pid;
//$dta['invoiceno']= $invoiceno;
//echo json_encode($dta);

echo "Sucessfully Updated";

    exit;
}
else
{
$smt = $connect->prepare("SELECT contrano from `branch` where id=$branch");
$smt->execute();
$entry_no = $smt->fetchColumn();
$entry_no=$entry_no+1;

	$recno =  $_REQUEST['recno'];
	$date = date("Y-m-d",strtotime($_REQUEST['date']));
	$laccid = $_REQUEST['acc'];
	$narration = $_REQUEST['narration'];


	$accid = $_POST['itcmode'];
    $amt = $_POST['amount'];
     $qty = $_POST['qty'];

	for($i=0;$i<count($qty) ; $i++)
{
    if($amt[$i] != '')
{

$sql="insert into rcppay(entno,edate,etype,accid,narr,ramt,laccid,brid,yrid,adate,usrid) values ('$recno','$date',3,'$accid[$i]','$narration','$amt[$i]','$laccid','$branch','$finyr','$servertime','$userid')";
	$connect->exec($sql);


}    
}


 
	$sql1="update branch set contrano='$recno' where id='$branch'";
	$connect->exec($sql1);


echo json_encode($recno);
    exit;








//$dta=[];
//$dta['id']= $pid;
//$dta['invoiceno']= $invoiceno;
//echo json_encode($dta);

echo "Sucessfully Updated";

    exit;
}







?>