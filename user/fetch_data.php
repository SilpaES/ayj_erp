<?php

session_start();
$branch=$_SESSION['branch'] ;

 include('../config/database_connection.php');
 $form_data = json_decode(file_get_contents("php://input"));
 if(isset($form_data->branch1))
 {
     $query = "SELECT  mst_user.username, mst_user.userid,mst_user.mailid,branch.name FROM mst_user  LEFT JOIN branch ON mst_user.branchid=branch.id where branchid='".$form_data->branch1."' ORDER BY mst_user.username";
$statement = $connect->prepare($query);
if($statement->execute())
{
	while($row = $statement->fetch(PDO::FETCH_ASSOC))
	{
		$data[] = $row;
	}

	echo json_encode($data);
}
     
 }
 if($form_data->branch1=="")
 {

$query = "SELECT  mst_user.username, mst_user.userid,mst_user.mailid,branch.name FROM mst_user  LEfT JOIN branch ON mst_user.branchid=branch.id ORDER BY mst_user.username";
$statement = $connect->prepare($query);
if($statement->execute())
{
	while($row = $statement->fetch(PDO::FETCH_ASSOC))
	{
		$data[] = $row;
	}

	echo json_encode($data);
}
}

?>