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
	$query_sprfx = "SELECT sprfx,rcpno FROM branch WHERE id='$branch'";
	$statement_sprfx = $connect->prepare($query_sprfx);
	$statement_sprfx->execute();
	$row_sprfx= $statement_sprfx->fetch(PDO::FETCH_ASSOC);
	
	$query = "SELECT entno,acid,netamt,edt,l.name as customer FROM cpo LEFT JOIN accledger l ON cpo.acid=l.lid WHERE brid='$branch' and id='$invid'";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$row = $statement->fetch(PDO::FETCH_ASSOC);
		$row['invid']=$row['entno'];
		$query_rcppay = "SELECT * FROM rcppay WHERE salid='".$row['entno']."' AND (chqstatus=0 OR chqstatus=1) and docfrom='cpo' ORDER BY Id DESC";
	   $statement_rcppay = $connect->prepare($query_rcppay);
	   $statement_rcppay->execute();
	   $row_rcppay = $statement_rcppay->fetch(PDO::FETCH_ASSOC);
	   //last Voucher no and amt select Query
	    $query_rcppay1 = "SELECT * FROM rcppay WHERE salid='".$row['entno']."' AND docfrom ='cpo' AND (chqstatus=0 OR chqstatus=1) AND edate<='".$row_rcppay['edate']."'ORDER BY Id DESC LIMIT 2,1";
	   $statement_rcppay1 = $connect->prepare($query_rcppay1);
	   $statement_rcppay1->execute();
	   $row_rcppay1 = $statement_rcppay1->fetch(PDO::FETCH_ASSOC);
       $row['entryno1']= $row_rcppay1['entno'];
       $row['ramt1'] = $row_rcppay1['ramt'];
        $row['lid'] = $row_rcppay['lid'];
       //last Entry Receipt vouchers

		$row['entno'] = $row['entno'];
	$row['entryno']= $row_sprfx['rcpno']+1;
		$row['edate']=$row_rcppay['edate'];

		$query_paymode = "SELECT * FROM genopt WHERE id='".$row_rcppay['paymode']."' AND glist='PAYMODE'";
	   $statement_paymode = $connect->prepare($query_paymode);
	   $statement_paymode->execute();
	   $row_paymode = $statement_paymode->fetch(PDO::FETCH_ASSOC);

		$row['paymode'] = $row_paymode['gcap'];
	   $row['chkdt'] = $row_rcppay['chkdt'];
	   $row['ramt'] = $row_rcppay['ramt'];
	   $row['chkno'] = $row_rcppay['chkno'];
	   $query_bank = "SELECT lid,name FROM accledger WHERE lid='".$row_rcppay['bankid']."'";
	   $statement_bank = $connect->prepare($query_bank);
	   $statement_bank->execute();
	   $row_bank = $statement_bank->fetch(PDO::FETCH_ASSOC);
	   $row['bankid'] = $row_bank['lid'];
	   $row['bankname'] = $row_bank['name'];
	   $row['bankacno'] = $row_rcppay['bankacno'];
	   $row['bankbr'] = $row_rcppay['bankbr'];
	   $row['bankbrIFSC'] = $row_rcppay['bankbrIFSC'];

	   $query_bal = "SELECT  SUM(ramt) as pay1 FROM rcppay WHERE accid='".$row['acid']."'";
	$statement_bal = $connect->prepare($query_bal);
	$statement_bal->execute();
	$row_bal = $statement_bal->fetch(PDO::FETCH_ASSOC);

	$query_bal1 = "SELECT  SUM(netamt) as pay2 FROM sal WHERE acid='".$row['acid']."'";
	$statement_bal1 = $connect->prepare($query_bal1);
	$statement_bal1->execute();
	$row_bal1 = $statement_bal1->fetch(PDO::FETCH_ASSOC);
	$row['pay2'] = $row_bal1['pay2'];
	$row['pay1'] =$row_bal['pay1'];

	
	   echo json_encode($row);
			}
