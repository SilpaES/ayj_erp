<?php

//fetch_data.php

 include('../config/database_connection.php');

$query = "SELECT * FROM saldet ORDER BY id ASC";
$statement = $connect->prepare($query);
if($statement->execute())
{
	while($row = $statement->fetch(PDO::FETCH_ASSOC))
	{
		$data[] = $row;
	}
print_r($data);
	//echo json_encode($data);
}

?>