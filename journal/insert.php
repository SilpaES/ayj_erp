<?php
session_start();
include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
$roleid =$_SESSION['role_id'];
$finyr =$_SESSION['finyr'];
$userid =$_SESSION['userid'];

if( $roleid == 1)
{
	$branch= $_SESSION['selbranch'] ;
}
else
{
	$branch=$_SESSION['branch'];
}
if($_POST['id']!='')
{


	$recno =  $_REQUEST['jno'];
	$date =  date('Y-m-d', strtotime($_REQUEST['currentdate']));
	$tot_dr = $_POST['tot_dr'];
	$tot_cr = $_POST['tot_cr'];
	$acc = $_POST['acc'];

	$Byto = $_POST['Byto'];
	$accid = $_POST['itcmode'];
    $dr = $_POST['dr'];
    $cr = $_POST['cr'];
    $qty = $_POST['qty'];

	for($i=0; $i<count($qty); $i++)
{
  

$sql="update journal set date='$date',ByTo='$Byto[$i]',custid='$acc',ledger='$accid[$i]',dr='$dr[$i]',cr='$cr[$i]',tot_dr='$dr[$i]',tot_cr='$cr[$i]',adate='$servertime' where Id='".$_POST['id']."'";
	$connect->exec($sql);


   
}




//$dta=[];
//$dta['id']= $pid;
//$dta['invoiceno']= $invoiceno;
echo json_encode($sql);

//echo "Sucessfully Updated";


    exit;

}
else
{
$smt = $connect->prepare("SELECT jno from `branch` where id=$branch");
$smt->execute();
$entry_no = $smt->fetchColumn();
$entry_no=$entry_no+1;

	$recno =  $_REQUEST['jno'];
	$date =  date('Y-m-d', strtotime($_REQUEST['currentdate']));
	$tot_dr = $_POST['tot_dr'];
	$tot_cr = $_POST['tot_cr'];
	$acc = $_POST['acc'];

	$Byto = $_POST['Byto'];
	$accid = $_POST['itcmode'];
    $dr = $_POST['dr'];
    $cr = $_POST['cr'];
    $qty = $_POST['qty'];

	for($i=0; $i<count($qty); $i++)
{
  

$sql="insert into journal(jno,date,ByTo,custid,ledger,dr,cr,tot_dr,tot_cr,brid,adate) values ('$recno','$date','$Byto[$i]','$acc','$accid[$i]','$dr[$i]','$cr[$i]','$tot_dr','$tot_cr','$branch','$servertime')";
	$connect->exec($sql);


   
}


 
	$sql1="update branch set jno='$recno' where id='$branch'";
	$connect->exec($sql1);



//$dta=[];
//$dta['id']= $pid;
//$dta['invoiceno']= $invoiceno;
//echo json_encode($dta);

echo "Sucessfully Updated";


    exit;



}



?>