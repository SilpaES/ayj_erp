<?php

//insert.php
	session_start();
 include('../config/database_connection.php');
  $selbranch=$_SESSION['selbranch'];
 $finyr=$_SESSION['finid'];

$form_data = json_decode(file_get_contents("php://input"));

$error = '';
$message = '';
$validation_error = '';
$groupname = '';
$basegroup = '';

if($form_data->action == 'fetch_single_data')
{
	$query = "SELECT * FROM mst_manufacturer  WHERE id='".$form_data->id."'";
	$statement = $connect->prepare($query);
	$statement->execute();
	$result = $statement->fetchAll();
	foreach($result as $row)
	{
		$output['name'] = $row['name'];
		
	}
}
elseif($form_data->action == 'Delete')
{
	$query = "
	DELETE FROM mst_manufacturer WHERE id='".$form_data->id."'
	";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$output['message'] = 'Manufacturer Deleted';
	}
}
else
{
	if(empty($form_data->name))
	{
		$error[] = 'Name is Required';
	}
	else
	{
		$name = $form_data->name;
	}

	
	
	if(empty($error))
	{
		if($form_data->action == 'Insert')
		{
			$data = array(
				':name'		=>	$name
			);
			$query1 = "SELECT * FROM mst_manufacturer WHERE name='$name'";
	$statement = $connect->prepare($query1);
	$statement->execute();
	$result = $statement->rowCount();
	  if($result==0)
	  {
			$query = "
			INSERT INTO mst_manufacturer 
				(name,deactivate,branch_id,finid) VALUES 
				('$name','0','$selbranch','$finyr')
			";
			
			$statement = $connect->prepare($query);
			if($statement->execute($data))
			{
				$message = 'Successfully Inserted';
			}
			}
			else
			{
			$message='Manufacturer Already Exist';
			}
		}
		if($form_data->action == 'Edit')
		{
			$data = array(
				':name'	=>	$name,
				':id'	=>	$form_data->id
			);
			$query = "
			UPDATE mst_manufacturer
			SET name = :name
			WHERE id = :id
			";

			$statement = $connect->prepare($query);
			if($statement->execute($data))
			{
				$message = 'Successfully Updated';
			}
		}
	}
	else
	{
		$validation_error = implode(", ", $error);
	}

	$output = array(
		'error'		=>	$validation_error,
		'message'	=>	$message
	);

}



echo json_encode($output);

?>