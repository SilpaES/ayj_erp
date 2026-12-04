<?php

//fetch_data.php
session_start();
$selbranch=$_SESSION['selbranch'];
 include('../config/database_connection.php');

$query = "SELECT c.id,c.name ,c.LASTGENSN,fsrateper,p.name as pricetype FROM `mst_category` c LEFT JOIN mst_pricelist p ON pricetypeid=p.id WHERE branch_id='$selbranch' ORDER BY c.name ASC ";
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