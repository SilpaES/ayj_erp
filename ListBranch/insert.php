<?php

//insert.php

 include('../config/database_connection.php');

$form_data = json_decode(file_get_contents("php://input"));

$error = '';
$message = '';
$validation_error = '';

if($form_data->action == 'fetch_single_data')
{
	$query = "SELECT * FROM branch WHERE id='".$form_data->id."'";
	$statement = $connect->prepare($query);
	$statement->execute();
	$result = $statement->fetchAll();
	foreach($result as $row)
	{
		$output['code'] = $row['code'];
		$output['name'] = $row['name'];
		$output['address'] = $row['address'];
		$output['pobox'] = $row['pobox'];
		$output['city'] = $row['city'];
		$output['country'] = $row['country'];
		$output['tel'] = $row['tel'];
		$output['mobile'] = $row['mobile'];
		$output['fax'] = $row['fax'];
		$output['email'] = $row['email'];
		$output['website'] = $row['website'];
		$output['gst_tax_no'] = $row['gst_tax_no'];
		$output['cst'] = $row['cst'];
	
	}
	
}
elseif($form_data->action == "Delete")
{		
	$query = "
	DELETE FROM branch WHERE id='".$form_data->id."'
	";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$output['message'] = 'Data Deleted';
	}
}
else
{
	$code = $form_data->code;
	$name = $form_data->name;
	$address = $form_data->address;
	$pobox = $form_data->pobox;
	$city = $form_data->city;
	$country = $form_data->country;
	$tel = $form_data->tel;
	$mobile = $form_data->mobile;
	$fax = $form_data->fax;
	$email = $form_data->email;
	$website = $form_data->website;
	$gst_tax_no = $form_data->gst_tax_no;
	$cst = $form_data->cst;
	
	
if(empty($error))
	{
		if($form_data->action == 'Edit')
		{
			$data = array(
				':code'	=>	$code,
				':name'	=>	$name,
				':address'	=>	$address,
				':pobox'	=>	$pobox,
				':city'	=>	$city,
				':country'	=>	$country,
				':tel'	=>	$tel,
				':mobile'	=>	$mobile,
				':fax'	=>	$fax,
				':email'	=>	$email,
				':website'	=>	$website,
				':gst_tax_no'	=>	$gst_tax_no,
				':cst'	=>	$cst,
				':id'	=>	$form_data->id
			);
			$query = "
			UPDATE branch
			SET code = :code, name = :name,address = :address,
			pobox=:pobox,city=:city,country=:country,tel=:tel,mobile=:mobile,
			fax=:fax,email=:email,website=:website,gst_tax_no=:gst_tax_no,
			cst=:cst WHERE id = :id";

			$statement = $connect->prepare($query);
			if($statement->execute($data))
			{
				$message = 'Data Edited';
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