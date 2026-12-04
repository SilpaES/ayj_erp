<?php

//insert.php
 session_start();
 $selbranch=$_SESSION['selbranch'];
 $finyr=$_SESSION['finid'];
 include('../config/database_connection.php');

$form_data = json_decode(file_get_contents("php://input"));

$error = '';
$message = '';
$validation_error = '';
$groupname = '';
$basegroup = '';

if($form_data->action == 'fetch_single_data')
{
	$query = "SELECT * FROM mst_category  WHERE id='".$form_data->id."'";
	$statement = $connect->prepare($query);
	$statement->execute();
	$result = $statement->fetchAll();
	foreach($result as $row)
	{
		$output['name'] = $row['name'];
		$output['per'] = $row['fsrateper'];
		$output['price'] = $row['pricetypeid'];
			$output['LASTGENSN'] = $row['LASTGENSN'];
			
		
	}
}
elseif($form_data->action == 'Delete')
{
	$query = "
	DELETE FROM mst_category WHERE id='".$form_data->id."'
	";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$output['message'] = 'Data Deleted';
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
if(empty($form_data->price))
	{
		//$error[] = 'price is Required';
		$price=0.00;
	}
	else
	{
		$price= $form_data->price;
	}
if(empty($form_data->per))
	{
		//$error[] = '% is Required';
		$per=0;
	}
	else
	{
		$per= trim($form_data->per);
	}
	if(empty($form_data->lastgencode))
	{

		$lastgencode=0;
	}
	else
	{
		$lastgencode= trim($form_data->lastgencode);
	}
if(empty($error))
	{
		if($form_data->action == 'Insert')
		{
			$data = array(
				':name'		=>	$name,
                                ':price'	=>      $price,
                                ':per'		=>	$per,
                                ':lastgencode'		=>	$lastgencode
			);
	$query1 = "SELECT * FROM mst_category  WHERE name='$name'";
	$statement = $connect->prepare($query1);
	$statement->execute();
	$result = $statement->rowCount();
	  if($result==0)
	  {

			$query = "
			INSERT INTO mst_category 
				(name,fsrateper,pricetypeid,branch_id,finid,LASTGENSN) VALUES 
				('$name','$per','$price','$selbranch','$finyr','$lastgencode')
			";
			
			$statement = $connect->prepare($query);
			if($statement->execute($data))
			{
				$message = 'Successfully Inserted';
			}
	  }
			else
			{
			$message='Category Already Exist';
			}
			
			


		}
		
		if($form_data->action == 'Edit')
		{
			$data = array(
				':name'	=>	$name,
                                ':price'	=>$price,
                                ':per'	=>	$per,
                                ':per'	=>	$per,
                                ':lastgencode'	=>	$lastgencode,
				':id'	=>	$form_data->id
			);
			$query = "
			UPDATE mst_category 
			SET name = :name,fsrateper = :per,pricetypeid = :price, LASTGENSN=:lastgencode
			WHERE id = :id
			";

			$statement = $connect->prepare($query);
			if($statement->execute($data))
			{
				$message = 'Successfully Updated ';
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