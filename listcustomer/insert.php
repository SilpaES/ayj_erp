<?php
session_start();
$branch1=$_SESSION['selbranch'];
$finyr=$_SESSION['finid'];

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

	$query = "SELECT * FROM accledger WHERE lid='".$form_data->id."'";

	$statement = $connect->prepare($query);

	$statement->execute();

	$result = $statement->fetchAll();
			
	foreach($result as $row)

	{
		$output['lid'] = $row['lid'];
		$output['name'] = $row['name'];
		$output['code'] = $row['code'];
		
		$output['accgroup'] = $row['accgroupid'];
		$output['mobileno'] = (int)$row['mobileno'];
		$output['phoneno'] =$row['phoneno'];
		$output['address'] = $row['address'];
		$output['country'] = $row['country'];
		$output['email'] = $row['email'];
		$output['pincode'] = $row['pincode'];
			
	
	
		$output['remarks'] = $row['remarks'];
		$output['hsncode'] = $row['hsncode'];
		$output['state'] = $row['lstate'];
		$output['opbal'] = (float)$row['opbal'];
		$output['acctype'] = (int)$row['crdr'];
		$output['creditdays'] = (int)$row['creditlimit'];
		$output['interest'] = (float)$row['intper'];
        $output['disc'] = (float)$row['discper'];
		$output['bank'] = $row['bankid'];
		$output['branch'] = $row['bankbr'];
		$output['ifsc'] = $row['bankbrIFSC'];
		$output['panno'] = $row['panno'];
		$output['gstno'] = $row['GSTno'];
		$output['regno'] = $row['lEntregno'];
		$output['accnumber'] = (int)$row['bankacno'];
		}

	
}

	


elseif($form_data->action == "Delete" )

{

	// $query = "

	// DELETE FROM acc_tb_accgroup WHERE id='".$form_data->lid."'

	// ";
	$query="DELETE FROM `accledger` WHERE lid = '".$form_data->id."'";

	$statement = $connect->prepare($query);

	if($statement->execute())

	{

		$output['message'] = 'Customer Deleted';


	}


}

else

{
	$code=strtoupper($form_data->code);
	$name=$form_data->name;

	if($form_data->opbal!="")
	{
	
	$opbal=$form_data->opbal;
        }
else
$opbal=0;

if($form_data->acctype!="")
	{
	
	$acctype=$form_data->acctype;
        }
else
$acctype=0;
	if($form_data->creditdays!="")
	{
	
		$creditdays=$form_data->creditdays;

    }
	else
	{
		$creditdays=0;
	}

	if(isset($form_data->interest))
	{	
		$interest=$form_data->interest;
    }
	else
	{
		$interest=0;
	}
	if(isset($form_data->disc))
	{	
		$disc=$form_data->disc;
      }
	else
	{
		$disc=0;	
	}
	if(isset($form_data->mobileno))
	{
		$mobileno=$form_data->mobileno;
	}
	else
	{
		$mobileno='';
	}
if(isset($form_data->email))
	{
		$email=$form_data->email;
	}
	else
	{
		$email='';
	}
	if(isset($form_data->mobileno))
	{
		$mobileno=$form_data->mobileno;
	}
	else
	{
		$mobileno='';
	}
	
	if($form_data->accgroup!="")
	{
		$accgroup=$form_data->accgroup;
	}
	else
	{
		$accgroup=21;
	}


	if(isset($form_data->address))
	{
			$address=$form_data->address;
	}

	else
	{
		 $address='';
	}
		 	if(isset($form_data->hsncode))
	{
			$hsncode=$form_data->hsncode;
	}
	else
	{	
		 $hsncode='';
	}

		if($form_data->state!="")
		{
			$state=$form_data->state;
		}
		else
		{	 
			$state=13;
		}
		
		 	if(isset($form_data->phoneno))
	{
			$phoneno=$form_data->phoneno;
	}
	else
	{
		 $phoneno='';
	}
		  	if(isset($form_data->ifsc))
	{
			$ifsc=strtoupper($form_data->ifsc);
	}
		 else
		 {
		 		 $ifsc='0';
		  }
		  	if($form_data->panno!="")
	{
			$panno=strtoupper($form_data->panno);
	}
		else
		{
		 $panno=0;
		 }
			if(isset($form_data->remarks))
	{
			$remarks=$form_data->remarks;
	}
		else
		{
		 $remarks='';
		}
		if(isset($form_data->regno))
	{
			$regno=strtoupper($form_data->regno);
	}
		else 
		{
			$regno='0';
		}

		if($form_data->bank!="")
	{
			$bank=$form_data->bank;
	}
		else 
		{
			$bank=0;
		}
		if(isset($form_data->branch))
	{
			$branch=$form_data->branch;
	}
		else 
		{
			$branch='';
		}

		if(isset($form_data->gstno))
	{
			$gstno=strtoupper($form_data->gstno);
	}
		else
		{
		 $gstno='0';
		}
	if(isset($form_data->accnumber))
	{
			$accnumber=$form_data->accnumber;
	}
		else 
		{
			$accnumber='0';
		}

	if($form_data->country!="")
	{
			$country=$form_data->country;
	}
		else 
		{
			$country=113;
		}


	if($form_data->pincode!="")
	{
			$pincode=$form_data->pincode;
	}
		else 
		{
			$pincode=0;
		}






		if($form_data->action == 'Save')

		{


			  $query="INSERT INTO `accledger` (`code`, `name`,`accgroupid`, `mobileno`, `address`,`email`,`phoneno`,`hsncode`,`lstate`,`creditlimit`,`intper`,`discper`,`bankid`,`bankbr`,`bankbrIFSC`,`GSTno`,`panno`,`lEntregno`,`remarks`,`bankacno`,`country`,`pincode`,`branch_id`,`opbal`,`crdr`) VALUES ('$code', '$name','$accgroup','$mobileno','$address','$email','$phoneno','$hsncode','$state','$creditdays','$interest','$disc','$bank','$branch','$ifsc','$gstno','$panno','$regno','$remarks','$accnumber','$country','$pincode','$branch1','$opbal','$acctype')";
			 
			$statement = $connect->prepare($query);

			if($statement->execute($data))

			{

				$message = 'New Customer Inserted';

			}

		}

		

		if($form_data->action == 'Edit')

		{

		
			 $query="UPDATE `accledger` SET `code`='$code', `name`='$name', `accgroupid`='$accgroup', `mobileno`='$mobileno', `phoneno`='$phoneno', `address`='$address', `email`='$email',`remarks`='$remarks', `discper`='$disc', `creditlimit`='$creditdays', `branch_id`='$branch1', `intper`='$interest', `bankid`='$bank', `bankbr`='$branch', `bankbrIFSC`='$ifsc', `panno`='$panno', `GSTno`='$gstno', `lEntregno`='$regno',`bankacno`='$accnumber',`hsncode`='$hsncode',`lstate`='$state',`country`='$country',`pincode`='$pincode',`opbal`='$opbal',`crdr`='$acctype' WHERE lid = '".$form_data->id."'";

		









			$statement = $connect->prepare($query);

			if($statement->execute($data))

			{

				$message = 'Customer updated';

			}
			else
			{
				$message = 'Customer not updated';
				//$message = $query;
			}
			
		}

	



	$output = array(

		'error'		=>	$validation_error,

		'message'	=>	$message

	);



}

echo json_encode($output);


?>