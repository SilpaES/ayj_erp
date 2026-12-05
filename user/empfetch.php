<?php

session_start();
$branch=$_SESSION['branch'] ;

 include('../config/database_connection.php');
 $form_data = json_decode(file_get_contents("php://input"));
   $query = "SELECT  emp_id,ename from emp";
$statement = $connect->prepare($query);
if($statement->execute())
{
	while($row = $statement->fetch(PDO::FETCH_ASSOC))
	{
		$data[] = $row;
	}
   //print_r($data);
	echo json_encode($data);
}