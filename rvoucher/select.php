<?php
session_start();
include('../config/database_connection.php');
$roleid=$_SESSION['role_id'];
 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}
	$invid = $_POST['invid'];
	$query = "SELECT entno,accid,empid,ramt,rcppay.edate as dt,narr,paymode,salid,chkdt,rcppay.lid as lid,ledger.name as ledgername,employee.ename as ename,l.name as customer,chkdt,chkno,rcppay.bankid,rcppay.bankbr,rcppay.bankacno,rcppay.bankbrIFSC FROM rcppay LEFT JOIN accledger l ON rcppay.accid=l.lid LEFT JOIN accledger ledger ON rcppay.lid=ledger.lid LEFT JOIN emp employee ON rcppay.empid=employee.emp_id WHERE rcppay.brid='$branch' and rcppay.Id='$invid'";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$row = $statement->fetch(PDO::FETCH_ASSOC);
		$salid= $row['salid'];
		if($salid>0)
		{
		$query1 = "SELECT edate,netamt from sal WHERE entno='$salid' AND brid='$branch'";
		$statement1 = $connect->prepare($query1);
	     if($statement1->execute())
	     {
	    	$row1 = $statement1->fetch(PDO::FETCH_ASSOC);
	    	$row['edate'] = $row1['edate'];
		 }
		$query_rcppay = "SELECT sum(ramt) as totamt FROM rcppay WHERE salid='$salid' AND (chqstatus=0 OR chqstatus=1)";
	    $statement_rcppay = $connect->prepare($query_rcppay);
	    $statement_rcppay->execute();
	    $row_rcppay = $statement_rcppay->fetch(PDO::FETCH_ASSOC);
	    $row['netamt']=  $row1['netamt'];
	    $row['totamt']= $row_rcppay['totamt'];

	    
	    }
	
 $query_mode = $connect->prepare("SELECT * from genopt where glist='PAYMODE'");
 $query_mode->execute();
 $i=-1;
  while($result_mode = $query_mode->fetch(PDO::FETCH_ASSOC))
              {
              	$i++;
              	if($row['paymode']==$result_mode['id'])
              	{
              		break;
              	}
              	else
              	{
              		continue;
              	}
              }	
	}	
$row['i'] = $i;
$row['id'] = $invid;	
echo json_encode($row);