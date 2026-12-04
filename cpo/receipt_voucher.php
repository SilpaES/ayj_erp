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
		$row['edate']=$row['edt'];
		$row['entryno']= $row_sprfx['rcpno']+1;
		$row['entno'] = $row['entno'];
		$row['customer']= $row['customer'];
		$row['netamt'] = $row['netamt'];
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
		// echo $query;
			}
