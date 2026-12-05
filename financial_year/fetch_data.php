<?php

//fetch_data.php

 include('../config/database_connection.php');

$query = "SELECT * FROM fin_yr ORDER BY id DESC";
$statement = $connect->prepare($query);
if($statement->execute())
{
	$i=0;
	while($row = $statement->fetch(PDO::FETCH_ASSOC))
	{

		$data[] = $row;
		$data[$i]['from_date'] = date("d-M-Y", strtotime($data[$i]['from_date']));
		$data[$i]['to_date'] = date("d-M-Y", strtotime($data[$i]['to_date']));
		$i++;

	}

	echo json_encode($data);
}
 
?>