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
$acid = $_POST['accid'];

	$query_customer = "SELECT * FROM accledger WHERE lid='$acid'";
	$statement_customer = $connect->prepare($query_customer);
	$statement_customer->execute();
	$row_customer = $statement_customer->fetch(PDO::FETCH_ASSOC);
	
	$query = "SELECT * FROM accledger WHERE lid='".$row_customer['bankid']."'";
	$statement = $connect->prepare($query);
    $statement->execute();

	$row = $statement->fetch(PDO::FETCH_ASSOC);
	$month = date('m');
    $day = date('d');
    $year = date('Y');
    $today = $day . '-' . $month . '-' . $year;
	$row_customer['today'] = $today;
	$row_customer['bankid'] = $row['name'];
	echo json_encode($row_customer);
			
		


