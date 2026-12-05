<?php

//insert.php
session_start();
 include('../config/database_connection.php');

$form_data = json_decode(file_get_contents("php://input"));

$error = '';
$message = '';
$validation_error = ''; 
if($form_data->action == 'Check')
{
	$f=$form_data->from_date;
	if(date_create_from_format('j/M/Y', $f)==TRUE){
		$fdate = date_create_from_format('j/M/Y', $f);
		$fromdate=date_format($fdate, 'Y-m-d') ;

	}
	
	else{
		$fdate=$f;
		$fromdate=date('Y-m-d', strtotime($fdate)) ;
	}
	$t=$form_data->to_date;
	if(date_create_from_format('j/M/Y', $t)==TRUE){
		$tdate = date_create_from_format('j/M/Y', $t);
		$todate=date_format($tdate, 'Y-m-d') ;

	}
	
	else{
		$tdate=$t;
		$todate=date('Y-m-d', strtotime($tdate)) ;
	}
	$query = "SELECT * FROM fin_yr WHERE from_date='".$fromdate."' AND id!='".$form_data->id."'";
	$statement = $connect->prepare($query);
	$statement->execute();
	$result = $statement->fetchAll();
	//print_r($result[0]['id']);
		//die();
	if(isset($result[0]['id'])){
		
		echo "one";
		die();
	}
	else
	{
		echo "zero";
		die();
	}	
}
elseif($form_data->action == 'fetch_single_data')
{
	$query = "SELECT * FROM fin_yr WHERE id='".$form_data->id."'";
	$statement = $connect->prepare($query);
	$statement->execute();
	$result = $statement->fetchAll();
	foreach($result as $row)
	{
		$output['id'] = $row['id'];
				
		$output['id'] = $row['id'];
		$output['from_date'] = date("d/M/Y", strtotime($row['from_date']));
		$output['to_date'] = date("d/M/Y", strtotime($row['to_date']));
		$output['comments'] = $row['comments'];
	}
	//print_r($output);
}
elseif($form_data->action == 'updt')
{
	// $query = "UPDATE fin_yr SET yact = 1 WHERE id='".$form_data->id."'";
	// $statement = $connect->prepare($query);
	// $statement->execute();
	// //
	// $query = "UPDATE fin_yr SET yact = 0 WHERE id!='".$form_data->id."'";
	// $statement = $connect->prepare($query);
	// $statement->execute();
	// $query1 = "SELECT CONCAT(year(from_date),'-',right(year(to_date),2)) as eno from fin_yr where yact='1'";
	// $statement = $connect->prepare($query1);
	// $statement->execute();
	// $result = $statement->fetchAll();
	// $cc = $result[0]['eno'];

	$query2 = "SELECT * from branchfinsrno where finid='".$form_data->id."'";
	$statement2 = $connect->prepare($query2);
	$statement2->execute();
	$result2 = $statement2->fetch(PDO::FETCH_ASSOC);

// $query = "UPDATE branch SET finid = '".$form_data->id."',sprfx = '$cc', enqno='".$result2['enqno']."',qno='".$result2['qno']."',cpono='".$result2['cpono']."',dpono='".$result2['dpono']."',sono='".$result2['sono']."',ino='".$result2['ino']."',pno='".$result2['pno']."',purexpno='".$result2['purexpno']."',sno='".$result2['sno']."',srno='".$result2['srno']."',prno='".$result2['prno']."',ono='".$result2['ono']."' WHERE company_id='".$_SESSION['company_id']."' AND id='".$_SESSION['branch']."'";
// 	$statement = $connect->prepare($query);
// 	if($statement->execute())
// 	{
		$_SESSION['finid'] = $form_data->id;
		$output['message'] = 'Current Financial Year Updated';
	// }	
}
elseif($form_data->action == 'Delete')
{
	$query = "
	DELETE FROM fin_yr WHERE id='".$form_data->id."'
	";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$output['message'] = 'Data Deleted Successfully';
	}
}
else
{	
	if(empty($form_data->from_date))
	{
		$error[] = 'From date is Required';
	}
	else
	{
		$from_date = $form_data->from_date;
		$from_date=(explode("T",$from_date));
			
	}
	if(empty($form_data->to_date))
	{
		$error[] = 'To date is Required';
	}
	else
	{
		$to_date = $form_data->to_date;
		$to_date=(explode("T",$to_date));

	}
	
	if(isset($form_data->comments))
	{
		
		$comments = $form_data->comments ;
	}
	else{
		$comments="";
	}

	
	if(empty($error))
	{
		
		if($form_data->action == 'Save')
		{
			$f=$from_date[0];
			if(date_create_from_format('j/M/Y', $f)==TRUE){
				$fdate = date_create_from_format('j/M/Y', $f);
				$fromdate=date_format($fdate, 'Y-m-d') ;

			}
			
			else{
				$fdate=$f;
				$fromdate=date('Y-m-d', strtotime($fdate)) ;
			}			
			$t=$to_date[0];
			if(date_create_from_format('j/M/Y', $t)==TRUE){
				$tdate = date_create_from_format('j/M/Y', $t);
				$todate=date_format($tdate, 'Y-m-d') ;
			}
			else{
				$fdate=$f;
				$fromdate=date('Y-m-d', strtotime($fdate)) ;
			}
				$query = "
			INSERT INTO fin_yr 
				(from_date,to_date,comments) VALUES 
				('$fromdate' ,'$todate', '$comments')
			";
			$statement = $connect->prepare($query);
			if($statement->execute())
			{
				$pid= $connect->lastInsertId();
				$from = explode("-",$fromdate);
				$from =$from[0];
				$to = explode("-",$todate);
				$to = $to[0];
				$to = $to[2].$to[3];
				$prefix = $from."-".$to;
				$query = "
				INSERT INTO `branchfinsrno`( `brid`, `finid`, `sprfx`) VALUES ('".$_SESSION['branch']."','$pid','$prefix')";
			$statement = $connect->prepare($query);
			$statement->execute();
			$message = 'Data Inserted Successfully';
			}
		}
		if($form_data->action == 'Edit')
		{
			$f=$from_date[0];
			if(date_create_from_format('j/M/Y', $f)==TRUE){
				$fdate = date_create_from_format('j/M/Y', $f);
				$fromdate=date_format($fdate, 'Y-m-d') ;

			}
			
			else{
				$fdate=$f;
				$fromdate=date('Y-m-d', strtotime($fdate)) ;
			}		

			$t=$to_date[0];
			$tdate = date_create_from_format('j/M/Y', $t);
			$todate=date_format($tdate, 'Y-m-d') ;

			$data = array(
				':from_date'    =>	$fromdate,
                ':to_date'		=>	$todate,
				':comments'		=>	$comments,
				':id'	=>	$form_data->id
			);
				
				$query = "UPDATE fin_yr SET  from_date = :from_date ,to_date = :to_date ,comments = :comments
			WHERE id = :id
			";

			//echo $query;
			//die();


			$statement = $connect->prepare($query);
			if($statement->execute($data))
			{
				$message = 'Data Edited Successfully';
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