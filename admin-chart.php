<?php 
session_start();

if(isset($_POST['action']) && !empty($_POST['action'])) 
{
    $action = $_POST['action'];
    switch($action) {
        case 'lineChart' : lineChart();break;
        case 'donut' : donut();break;
        // ...etc...
    }
}

// --------- Line Chart ---------------
function lineChart()
{
include('config/database_connection.php');
$data =$_POST['action'];
date_default_timezone_set('Asia/Kolkata');
$orderdate = explode('-', date("Y-m-d"));
$year = $orderdate[0];
$month   = $orderdate[1];
$date=$year."-".$month."-01";
$c_date=date("Y-m-d"); 

$firstday = date('Y-m-d', strtotime("sunday -1 week")); 
$prev_firstday = date('Y-m-d', strtotime("sunday -2 week")); 
$prev_lastday = date('Y-m-d', strtotime("saturday -1 week")); 

$branch_data = $connect->query("SELECT * FROM branch where id='".$_SESSION['branch']."'");
$row = $branch_data->fetch();

	$branch_id=$row['id'];
	$branch_data2 = $connect->query("SELECT SUM(`netamt`) As `pre_netamt` FROM sal WHERE `edate` >= '$prev_firstday' AND `edate` <= '$prev_lastday' AND `brid` = '$branch_id'");
	$rows = $branch_data2->fetch();
    $prev_date = date('M j', strtotime($prev_firstday))." To ".date('M j', strtotime($prev_lastday));
	$most_selled1[] = array($prev_date,(int)$rows['pre_netamt']);

	$branch_data3 = $connect->query("SELECT SUM(`netamt`) As `netamt` FROM sal WHERE `edate` >= '$firstday' AND `edate` <= '$c_date' AND `brid` = '$branch_id' ");
		
		$rows3 = $branch_data3->fetch();
	$new_date = date('M j', strtotime($firstday))." To ".date('M j', strtotime($c_date));
	 $most_selled2[] = array($new_date,(int)$rows3['netamt']);
	 $most_selled= array_merge($most_selled1,$most_selled2);  
	 echo json_encode($most_selled);
}

//  ---------- Donut Chart --------------
function donut()
{
include('config/database_connection.php');
$data =$_POST['action'];
date_default_timezone_set('Asia/Kolkata');
$orderdate = explode('-', date("Y-m-d"));
$year = $orderdate[0];
$month   = $orderdate[1];
$date=$year."-".$month."-01";
$c_date=date("Y-m-d");


$branch_id=6;
$branch_data = $connect->query("SELECT * FROM branch where id='".$_SESSION['branch']."'");
while ($row = $branch_data->fetch()) 
{
	$br_id=$row['id'];
	
	$branch_data2 = $connect->query("SELECT `mst_item`.`name` as `p_name` , MAX(`qty`) AS `qty` FROM `sal` LEFt JOIN `saldet` ON `sal`.`id` =`saldet`.`pid`  LEFt JOIN `mst_item` ON `saldet`.`icode` =`mst_item`.`code` WHERE  `edate` >= '$date' AND `edate` <= '$c_date' AND `sal`.`brid` = '".$_SESSION['branch']."' GROUP BY `icode`  ORDER BY qty DESC LIMIT 5");


	while ($rows = $branch_data2->fetch()) 
		{
			if ($rows['qty']==NULL) 
			{
				 $data_array[] = array("p_name"=>"No Products", "most_qty"=>0); 
			}
			else
			{
				$data_array[] = array("p_name"=>$rows['p_name'], "most_qty"=>$rows['qty']); 
			}
			break;
		}	
		if (empty($rows)) 
		{
			$data_array[] = array("p_name"=>"No Products", "most_qty"=>0);
		}	

	
}

		 echo json_encode($data_array);
}



		?>