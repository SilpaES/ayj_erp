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
	$no=$_POST['no'];
	if($no==1)
	{
		$query = "SELECT attachment1,attachment2,attachment3 FROM rcppay  WHERE brid='$branch' and Id='$invid'";
		$statement = $connect->prepare($query);
	    $statement->execute();
		$row = $statement->fetch(PDO::FETCH_ASSOC);
	}
	else
	{
	$query = "SELECT entno,accid,empid,pamt,rcppay.edate as dt,narr,paymode,purid,chkdt,rcppay.lid as lid,ledger.name as ledgername,employee.ename as ename,l.name as customer,chkdt,chkno,rcppay.bankid,rcppay.bankbr,rcppay.bankacno,rcppay.bankbrIFSC FROM rcppay LEFT JOIN accledger l ON rcppay.accid=l.lid LEFT JOIN accledger ledger ON rcppay.lid=ledger.lid LEFT JOIN emp employee ON rcppay.empid=employee.emp_id WHERE rcppay.brid='$branch' and rcppay.Id='$invid'";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$row = $statement->fetch(PDO::FETCH_ASSOC);
		$salid= $row['purid'];
		if($salid>0)
		{
		$query1 = "SELECT edate,netamt from pur WHERE entno='$salid' AND brid='$branch'";
		$statement1 = $connect->prepare($query1);
	     if($statement1->execute())
	     {
	    	$row1 = $statement1->fetch(PDO::FETCH_ASSOC);
	    	$row['edate'] = $row1['edate'];
		 }
		$query_rcppay = "SELECT sum(pamt) as totamt FROM rcppay WHERE purid='$salid' AND (chqstatus=0 OR chqstatus=1)";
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
}



$row['id'] = $invid;	
echo json_encode($row);