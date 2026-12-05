<?php



//fetch_data.php

session_start();
$branch=$_SESSION['selbranch'];
$finyr=$_SESSION['finyr'];

 include('../config/database_connection.php');


 $query = "SELECT * FROM `accledger` where accgroupid=21 && branch_id='$branch'";

$statement = $connect->prepare($query);

if($statement->execute())

{

	while($row = $statement->fetch(PDO::FETCH_ASSOC))

	{

		$data[] = $row;

	}



	echo json_encode($data);

}



?>