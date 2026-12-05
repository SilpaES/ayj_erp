<?php

//insert.php

 include('../config/database_connection.php');

$form_data = json_decode(file_get_contents("php://input"));

$error = '';
$message = '';
$validation_error = '';
//$groupname = '';
//$basegroup = '';
$name = '';
$userid = $form_data->userid;
if($form_data->action == 'fetch_single_data')
{
	$query = "SELECT * FROM mst_user WHERE userid='".$form_data->userid."'";
	$statement = $connect->prepare($query);
	$statement->execute();
	$result = $statement->fetchAll();
	foreach($result as $row)
	{
		$output['role'] = $row['roleid'];
		$output['emp'] = $row['empid'];
		$output['username'] = $row['username'];
		$output['mailid'] = $row['mailid'];
		$output['branchid'] = $row['branchid'];
		$output['phno'] = $row['phno'];
		$output['image'] = $row['photo'];


	}
}
elseif($form_data->action == "Delete")
{
	$query = "
	DELETE FROM mst_user WHERE userid='".$form_data->userid."'
	";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$output['message'] = 'Data Deleted';
	}
}
else
{
	if(empty($form_data->role	))
	{
		$error[] = 'Role id is Required';
	}
	else
	{
		$role	 = $form_data->role	;
    }
		
	$emp	 = $form_data->emp	;

	if(empty($form_data->username))
	{
		$error[] = 'Username is Required';
	}
	else
	{
		$username = $form_data->username;
	}

	
	if(empty($form_data->password))
	{
		$error[] = 'Password is Required';
	}
	else
	{
		$password1 = $form_data->password ;
		$password = password_hash($password1, PASSWORD_DEFAULT);
	}
	if(empty($form_data->mailid))
	{
		$error[] = 'Mailid is Required';
	}
	else
	{
		$mailid = $form_data->mailid ;
	}
	if(empty($form_data->branchid))
	{
		$error[] = 'branch id is Required';
	}
	else
	{
		$branchid= $form_data->branchid;
	}
		

		$phno= $form_data->phno;
		if($form_data->action == 'Save')
		{
			$query = "
	INSERT INTO mst_user 
	(roleid, username, password, mailid, branchid,phno,empid,uactive,company_id) VALUES 
	('$role', '$username', '$password', '$mailid', '$branchid', '$phno', '$emp', 1,1
    )";
                  // $message = $query;
			$statement = $connect->prepare($query);
			if($statement->execute())
			{
					$output['message'] = 'New User Added';
			}
		}
		else if($form_data->action == 'Update')
		{
			
			$query = "
			UPDATE mst_user
			SET roleid= '$role', empid='$emp', username = '$username' ,password = '$password', mailid = '$mailid', branchid= '$branchid', phno= '$phno'
			WHERE userid = '$userid'
			";

			$statement = $connect->prepare($query);
			if($statement->execute())
			{
				$output['message'] =  'Data Updated Successfully';
			}
		}
	


}


//print_r($output);
echo json_encode($output);

?>