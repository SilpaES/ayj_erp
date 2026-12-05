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
if(!empty($_POST['value']))
{
	$value = $_POST['value'];
	$id=$_POST['id'];
	if($value==10)
	{
	$query = "UPDATE rcppay SET attachment1 = '' WHERE id='$id'";
	$statement = $connect->prepare($query);
	}
	if($value==20)
	{
	$query = "UPDATE rcppay SET attachment2 = '' WHERE id='$id'";
	$statement = $connect->prepare($query);
	}
	if($value==30)
	{
	$query = "UPDATE rcppay SET attachment3 = '' WHERE id='$id'";
	$statement = $connect->prepare($query);
	}
}
else
{
$query1 = "select entno from rcppay where Id='$id' && etype=2";
$statement1 = $connect->prepare($query1);
$statement1->execute();
$row1 = $statement1->fetch(PDO::FETCH_ASSOC);
$entno= $row1['entno'];

$query = "delete from rcppay where Id='$id' && etype=2";
$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$output= "Payment Voucher No:".$entno." Deleted";
	}
	$sql= "update pur SET rcppayid=0 where rcppayid='$id'";
	$statement = $connect->prepare($sql);
	$statement->execute();
echo json_encode($output);
}