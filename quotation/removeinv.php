
<?php
include('../config/database_connection.php');

$id=$_POST['id'];
$query = "DELETE FROM quot WHERE id='$id'";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{

	$query = "DELETE FROM quotdet WHERE pid='$id'";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		
		$output= 1;
		echo $output;
		 
	}
}
	?>