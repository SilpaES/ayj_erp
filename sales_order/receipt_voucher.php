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
	$query = "SELECT entno,acid,netamt,edt,l.name as customer FROM salor LEFT JOIN accledger l ON salor.acid=l.lid WHERE brid='$branch' and id='$invid'";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$row = $statement->fetch(PDO::FETCH_ASSOC);
		$row['invid']=$row['entno'];
		$row['edate']=$row['edt'];
		$row['entryno']= $row_sprfx['rcpno']+1;
		$row['entno'] = $row['entno'];
		 echo json_encode($row);
		// echo $query;
			}
