<?php

//insert.php

 include('../config/database_connection.php');

$form_data = json_decode(file_get_contents("php://input"));

$error = '';
$message = '';
$validation_error = '';
$groupname = '';
$basegroup = '';

if($form_data->action == 'fetch_single_data')
{
	$query = "SELECT * FROM mst_unit  WHERE id='".$form_data->id."'";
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
	DELETE FROM mst_unit WHERE id='".$form_data->id."'
	";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$output['message'] = 'Unit Deleted';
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
			$query1 = "SELECT * FROM mst_unit  WHERE name='$name'";
	$statement = $connect->prepare($query1);
	$statement->execute();
	$result = $statement->rowCount();
	
	  if($result==0)
	  {

	$query = "
			INSERT INTO mst_unit 
				(name,deactivate) VALUES 
				('$name','0')
			";
			
			$statement = $connect->prepare($query);
			if($statement->execute($data))
			{
				$message = 'Successfully Inserted';
			}


	  }
	  else
	  {
	  	$message = 'Unit Already Existing';
	  }
		
		}
		if($form_data->action == 'Edit')
		{
			$data = array(
				':name'	=>	$name,
				':id'	=>	$form_data->id
			);
			$query = "
			UPDATE mst_unit 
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