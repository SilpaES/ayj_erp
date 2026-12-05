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
	$id = $_REQUEST['id'];
	$recno =  $_REQUEST['recno1'];
	$salid =  $_REQUEST['salid'];
	$date =  date('Y-m-d',strtotime($_REQUEST['date1']));
	$role1=$_REQUEST['role1'];
	$recfromid=$_REQUEST['recfromid'];
	$recfrom1id=$_REQUEST['recfrom1id'];

	$paymode= $_REQUEST['paymode1'];
	$c_date1=date('Y-m-d',strtotime($_REQUEST['c_date1']));
	$c_no1=$_REQUEST['c_no1'];
	$c_bank1=$_REQUEST['c_bank1'];
	$c_branch1=$_REQUEST['c_branch1'];
	$c_acno1=$_REQUEST['c_acno1'];
	$c_ifsc1=$_REQUEST['c_ifsc1'];

	if($role1=="Accounts")
	{
		if($_REQUEST['accounts1']=="")
		{
			$cpaidto = $recfromid;
		}
		else
		{
			$cpaidto=$_REQUEST['accounts1'];
		}
	}

	if($role1=="Customer")
	{
		if($_REQUEST['customer1']=="")
		{
			$cpaidto = $recfromid;
		}
		else
		{
			$cpaidto=$_REQUEST['customer1'];
		}
	}
	if($role1=="Employee")
	{
		if($_REQUEST['employee1']=="")
		{
			$epaidto = $recfromid;
		}
		else
		{
			$epaidto=$_REQUEST['employee1'];
		}
	}
	if($_REQUEST['ledger']=="")
		{
			$paidto = $recfrom1id;
		}
		else
		{
			$paidto=$_REQUEST['ledger'];
		}
		
	$amt = $_REQUEST['amt1'];
	$narration = $_REQUEST['narr1'];
if($paymode==59)
{
	$sql="update rcppay SET edate='$date',accid='$cpaidto',narr='$narration',pamt='$amt',adate='$servertime',empid='$epaidto',lid='$paidto',paymode='$paymode',chkdt='$c_date1',chkno='$c_no1',bankid='$c_bank1',bankbr='$c_branch1',bankacno='$c_acno1',bankbrIFSC='$c_ifsc1' where Id='$id'";
}
else{	
 $sql="update rcppay SET edate='$date',accid='$cpaidto',narr='$narration',pamt='$amt',adate='$servertime',empid='$epaidto',lid='$paidto',paymode='$paymode' where Id='$id'";
}
$connect->exec($sql);
if($salid>0)
{
        $query_rcppay = "SELECT sum(pamt) as totamt FROM rcppay WHERE purid='$salid' AND (chqstatus=0 OR chqstatus=1)";
	    $statement_rcppay = $connect->prepare($query_rcppay);
	    $statement_rcppay->execute();
	    $row_rcppay = $statement_rcppay->fetch(PDO::FETCH_ASSOC);
	    $rcvamt = $row_rcppay['totamt'];

	    $query1 = "SELECT netamt from pur WHERE entno='$salid' AND brid='$branch'";
		$statement1 = $connect->prepare($query1);
	     if($statement1->execute())
	     {
	    	$row1 = $statement1->fetch(PDO::FETCH_ASSOC);
	    	$netamt = $row1['netamt'];
	    	$balamt=$netamt-$rcvamt;
	    $sql3="UPDATE  pur SET rcvamt='$rcvamt',balamt='$balamt' where brid ='$branch' && entno='$salid'";
        $connect->exec($sql3);
         }
}
echo json_encode($recno);
    exit;
?>