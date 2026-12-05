<?php
include('../config/database_connection.php');

$id=$_POST['saldetid'];
$query = "DELETE FROM salordet WHERE id='$id'";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$output=1;
	}
echo $output;