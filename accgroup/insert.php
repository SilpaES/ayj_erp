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
	$query = "SELECT * FROM accgroup  WHERE id='".$form_data->id."'";
	$statement = $connect->prepare($query);
	$statement->execute();
	$result = $statement->fetchAll();
	foreach($result as $row)
	{
		$output['groupname'] = $row['groupname'];
		
	}
}
elseif($form_data->action == 'Delete')
{
	$query = "
	DELETE FROM accgroup WHERE id='".$form_data->id."'
	";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$output['message'] = 'Account Group Deleted';
	}
}
else
{
	if(empty($form_data->groupname))
	{
		$error[] = 'Groupname is Required';
	}
	else
	{
	$groupname = $form_data->groupname;
	}

	
	
	if(empty($error))
	{
		if($form_data->action == 'Insert')
		{
                   
			$data = array(
				':groupname'		=>	$groupname
			);
			$query1 = "SELECT * FROM accgroup  WHERE groupname='$groupname'";
			$statement = $connect->prepare($query1);
			$statement->execute();
			$result = $statement->rowCount();
			
			  if($result==0)
			  {
					$query = "
					INSERT INTO accgroup 
						(groupname,basegroup,deactivate) VALUES 
						('$groupname','','0')
					";
					
					$statement = $connect->prepare($query);
					if($statement->execute($data))
					{
						$message = 'Account Group Inserted Successfully';
					}
			  }
			  else
				{
					  $message = 'Account Group Already Exist';
				}
		}
		if($form_data->action == 'Edit')
		{
			$data = array(
				':groupname'	=>	$groupname,
				':id'	=>	$form_data->id
			);
			$query = "
			UPDATE accgroup 
			SET groupname = :groupname
			WHERE id = :id
			";

			$statement = $connect->prepare($query);
			if($statement->execute($data))
			{
				$message = 'Account Group Updated Successfully';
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