<?php
session_start();

include('../config/database_connection.php');
if(isset($_POST["year"]))
{
	if($_POST["temp"]==1)
	{
	 $sql12 ="SELECT id,from_date, to_date FROM fin_yr WHERE id='".$_POST["year"]."'";
    $result12 = mysqli_query($con,$sql12);
    $row_all = mysqli_fetch_array($result12);
    $from_date = $row_all['from_date'];
    $to_date = $row_all['to_date'];
    $yr1 = explode("-",$from_date);
    $yr2 = $yr1[0]+1;
    for($i=1; $i<=12; $i++)
    {
    	if($i==1)
    		{
    			$name = 'April '.$yr1[0];
   				$from = $yr1[0].'-04-01';
     			$to = $yr1[0].'-04-31';
    		}
    	else if($i==2)
    	{
			$name = 'May '.$yr1[0];
   			$from = $yr1[0].'-'.'05-'.'01';
  			$to = $yr1[0].'-'.'05-'.'31';
			
    	}
    	else if($i==3)
    	{
    		 	$name = 'June '.$yr1[0];
    			$from = $yr1[0].'-'.'06-'.'01';
    			$to = $yr1[0].'-'.'06-'.'31';
    	}
    	else if($i==4)
    	{
    		$name = 'july '.$yr1[0];
   			$from = $yr1[0].'-'.'07-'.'01';
    		$to = $yr1[0].'-'.'07-'.'31';
    	}
    	else if($i==5)
    	{
    		$name = 'Aug '.$yr1[0];
    		$from = $yr1[0].'-'.'08-'.'01';
    		$to = $yr1[0].'-'.'08-'.'31';
    	}
    	else if($i==6)
    	{
    		$name = 'Sep '.$yr1[0];
    			$from = $yr1[0].'-'.'09-'.'01';
    			$to = $yr1[0].'-'.'09-'.'31';
    	}
    	else if($i==7)
    	{
    		$name = 'oct '.$yr1[0];
    			$from = $yr1[0].'-'.'10-'.'01';
    			$to = $yr1[0].'-'.'10-'.'31';
    	}
    	else if($i==8)
    	{
    		$name = 'Nov '.$yr1[0];
    			$from = $yr1[0].'-'.'11-'.'01';
    			$to = $yr1[0].'-'.'11-'.'31';
    	}
    	else if($i==9)
    	{
    		$name = 'Dec '.$yr1[0];
    			$from = $yr1[0].'-'.'12-'.'01';
    			$to = $yr1[0].'-'.'12-'.'31';
    	}
    	else if($i==10)
    	{
    		$name = 'Jan'.$yr2;
    			$from = $yr2.'-'.'01-'.'01';
    			$to = $yr2.'-'.'01-'.'31';
    	}
    	else if($i==11)
    	{
    		$name = 'Feb'.$yr2;
    			$from = $yr2.'-'.'02-'.'01';
    			$to = $yr2.'-'.'02-'.'31';
    	}
    	else if($i==12)
    	{
    		$name = 'March'.$yr2;
    			$from = $yr2.'-'.'03-'.'01';
    			$to = $yr2.'-'.'03-'.'31';
    	}
    	// if($_POST['report']==0)
    	// {
    		echo $sql ="SELECT netamt,netamt1 FROM (SELECT SUM(netamt) as netamt FROM sal WHERE edate>='$from' AND edate<='$to' AND brid=''".$_SESSION['branch']."'') AS A CROSS JOIN 
         ( SELECT SUM(netamt) as netamt1 FROM pur WHERE edate>='$from' AND edate<='$to' AND brid=''".$_SESSION['branch']."'') AS B" ;
        
    	// }
    	// else
    	// {
    		 // $sql ="SELECT SUM(netamt) as netamt FROM pur WHERE edate>='$from' AND edate<='$to'";
    	// }
     	
         $statement = $connect->prepare($sql);
 $statement->execute();
 $result = $statement->fetchAll();
 foreach($result as $row)
 {
  $output[] = array(
   'month'   => $name,
   'netamt'  => floatval($row["netamt"]),
   'netamt1'  => floatval($row["netamt1"])
  );
 }
}
 echo json_encode($output); 
 }
 if($_POST['temp']==2)
 {
 	$year = $_POST['year'];
 	for($i=1; $i<=31; $i++)
 	{
   if($year<4)
   {
     $to = date("Y");
   }
   else
   {
    $to = date("Y")-1;
  }
                            
 	$date = $to."-".$year."-".$i;
if($_POST['report']==0)
{
   $sql ="SELECT SUM(netamt) as netamt FROM sal WHERE edate='$date' AND brid=''".$_SESSION['branch']."''";
}
else
{
	$sql ="SELECT SUM(netamt) as netamt FROM pur WHERE edate='$date' AND brid=''".$_SESSION['branch']."''";
}
   $statement = $connect->prepare($sql);
 $statement->execute();
 $result = $statement->fetchAll();
 foreach($result as $row)
 {
  $output[] = array(
   'month'   => $date,
   'netamt'  => floatval($row["netamt"])
  );
 }
}
 echo json_encode($output); 
 }
 if($_POST['temp']==3)
 {
 	$year = $_POST['year'];
	$date = $year;
 	for($i=1; $i<=8; $i++)
 	{
 	if($_POST['report']==0)
    	{	
   $sql ="SELECT SUM(netamt) as netamt FROM sal WHERE edate='$date' AND brid=''".$_SESSION['branch']."''";
}
else
{
	$sql ="SELECT SUM(netamt) as netamt FROM pur WHERE edate='$date' AND brid=''".$_SESSION['branch']."''";
}

   $statement = $connect->prepare($sql);
 $statement->execute();
 $result = $statement->fetchAll();
 foreach($result as $row)
 {
  $output[] = array(
   'month'   => $date,
   'netamt'  => floatval($row["netamt"])
  );
 }
 $date = date('Y-m-d', strtotime('+1 day', strtotime($date)));
}
 echo json_encode($output); 
 }	




}







