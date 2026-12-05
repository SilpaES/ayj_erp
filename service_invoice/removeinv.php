
<?php
include('../config/database_connection.php');

$id=$_POST['id'];
$query = "DELETE FROM serv WHERE id='$id'";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{

	$query = "DELETE FROM servdet WHERE pid='$id'";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		
		echo 1;
		 
	}
}
	?>