<?php



 include('../config/database_connection.php');

$id=$_POST['id'];
$query = "DELETE FROM tempdet WHERE id='$id'";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$output= "Data Deleted";
	}
echo json_encode($output);