<?php
session_start();
$role_id=$_SESSION['role_id'];
include('../config/database_connection.php');
if($role_id == 1)
{
$branch= $_SESSION['selbranch'];
}
else
{
$branch=$_SESSION['branch'];
}
$id=$_POST['id'];
$query1 = "select entno from rcppay where Id='$id' && etype=1";
$statement1 = $connect->prepare($query1);
$statement1->execute();
$row1 = $statement1->fetch(PDO::FETCH_ASSOC);
$entno= $row1['entno'];
$query = "delete from rcppay where Id='$id' && etype=1";
$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$output= "Receipt Voucher No:".$entno." Deleted";
	}
	$sql= "update sal SET rcppayid=0 where rcppayid='$id'";
	$statement = $connect->prepare($sql);
	$statement->execute();
echo json_encode($output);