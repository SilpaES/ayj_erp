<?php
session_start();
$branch1=$_SESSION['branch'];
$finyr=$_SESSION['finyr'];

//insert.php



 include('../config/database_connection.php');



$form_data = json_decode(file_get_contents("php://input"));
date_default_timezone_set('Asia/Kolkata');
$error = '';

$message = '';

$validation_error = '';

$groupname = '';

$basegroup = '';




if($form_data->action == 'fetch_single_data')

{

	$query = "SELECT * FROM schmepromo WHERE Id='".$form_data->id."'";

	$statement = $connect->prepare($query);

	$statement->execute();

	$result = $statement->fetchAll();

	foreach($result as $row)

	{
		$output['id'] = $row['Id'];
		$output['hd1'] = $row['hd1'];
		$output['etype'] = $row['etype'];
		
	$output['fdt'] = date("d-M-Y h:i A",strtotime($row['fdt']));
	 
		$output['tdt'] = date("d-M-Y h:i A",strtotime($row['tdt']));
		$output['Billing'] =(int)$row['Billing'];
		$output['schItemid'] = $row['schItemid'];
		
		$output['schqty'] = (int)$row['schqty'];
			$output['unit'] = $row['uom'];
	
	
		$output['cardbnsamt'] = (int)$row['cardbnsamt'];
		
		$output['dscamt'] = (int)$row['dscamt'];
		$output['dscper'] = (float)$row['dscper'];
                $output['loypoint'] = (int)$row['loypoint'];
		$output['ctype'] = $row['ctype'];
	
	
		}
		
	
}

elseif($form_data->action == "Delete" )

{

	// $query = "

	// DELETE FROM acc_tb_accgroup WHERE id='".$form_data->lid."'

	// ";
	$query="DELETE FROM `schmepromo` WHERE Id = '".$form_data->id."'";

	$statement = $connect->prepare($query);

	if($statement->execute())

	{

		$output['message'] = 'Scheme Promo Deleted';


	}


}
else

{
	$hd1=$form_data->hd1;
	$name=$form_data->etype;

$fdt = date("Y-m-d G:i:s",strtotime($form_data->fdt));
$sfdt=strtotime($form_data->fdt);
$tdt = date("Y-m-d G:i:s",strtotime($form_data->tdt));
$stdt=strtotime($form_data->tdt);
	$Billing=$form_data->Billing;
	$schItemid=$form_data->schItemid;
	$schqty=$form_data->schqty;
		$unit=$form_data->unit;
	$cardbnsamt=$form_data->cardbnsamt;
	$dscamt=$form_data->dscamt;
	$dscper=$form_data->dscper;
	$loypoint=$form_data->loypoint;
	$ctype=$form_data->ctype;


	

if(empty($error))

	{

		if($form_data->action == 'Save')

		{
$query="INSERT INTO schmepromo(hd1,etype,fdt,tdt,Billing,schItemid,schqty,uom,cardbnsamt,dscamt,dscper,loypoint,ostatus,ctype) 
VALUES ('$hd1','$name','$fdt','$tdt','$Billing','$schItemid','$schqty','$unit','$cardbnsamt','$dscamt','$dscper','$loypoint','1','$ctype')";
		

			$statement = $connect->prepare($query);

			if($statement->execute($data))

			{

				$message = 'New Scheme Created';

			}

		}

		

		if($form_data->action == 'Edit')

		{
		    $query = "SELECT * FROM schmepromo WHERE Id='".$form_data->id."'";

	$statement = $connect->prepare($query);

	$statement->execute();

	$result = $statement->fetchAll();

	foreach($result as $row)

	{
     $fdate=date("Y-m-d G:i:s",strtotime($row['fdt']));
		
$tdate=date("Y-m-d G:i:s",strtotime($row['tdt']));
	 }
		    if($sfdt=='' && $stdt!='')
		    {
		        	$query="UPDATE  schmepromo SET hd1='$hd1',etype='$name',fdt='$fdate',tdt='$tdt',Billing='$Billing',schItemid='$schItemid',schqty='$schqty',uom='$unit',cardbnsamt='$cardbnsamt',
		dscamt='$dscamt',dscper='$dscper',loypoint='$loypoint',ostatus='1',ctype='$ctype' WHERE Id = '".$form_data->id."'"; 
		    }
		    else if($stdt=='' && $sfdt!='')
		    {
		        	$query="UPDATE  schmepromo SET hd1='$hd1',etype='$name',fdt='$fdt',tdt='$tdate',Billing='$Billing',schItemid='$schItemid',schqty='$schqty',uom='$unit',cardbnsamt='$cardbnsamt',
		dscamt='$dscamt',dscper='$dscper',loypoint='$loypoint',ostatus='1',ctype='$ctype' WHERE Id = '".$form_data->id."'"; 
		    }
		   else if($stdt=='' && $sfdt=='')
		    {
		        	$query="UPDATE  schmepromo SET hd1='$hd1',etype='$name',fdt='$fdate',tdt='$tdate',Billing='$Billing',schItemid='$schItemid',schqty='$schqty',uom='$unit',cardbnsamt='$cardbnsamt',
		dscamt='$dscamt',dscper='$dscper',loypoint='$loypoint',ostatus='1',ctype='$ctype' WHERE Id = '".$form_data->id."'"; 
		    }
		    else if($stdt!='' && $sfdt!='')
		    {

	
		$query="UPDATE  schmepromo SET hd1='$hd1',etype='$name',fdt='$fdt',tdt='$tdt',Billing='$Billing',schItemid='$schItemid',schqty='$schqty',uom='$unit',cardbnsamt='$cardbnsamt',
		dscamt='$dscamt',dscper='$dscper',loypoint='$loypoint',ostatus='1',ctype='$ctype' WHERE Id = '".$form_data->id."'"; 
		    }
		    
			$statement = $connect->prepare($query);

			if($statement->execute($data))

			{

				$message = 'Scheme Promo Updated';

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
//print_r($query);
echo json_encode($output);


?>