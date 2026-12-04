<?php 
session_start();
include('config/database_connection.php');

$branch=$_SESSION['branch'];

 if( $_SESSION['role_id'] == 1)
 {
  $branch= $_SESSION['selbranch'] ;
 }
 else
 {
	$branch=$_SESSION['branch'];
 }

date_default_timezone_set('Asia/Kolkata');
$orderdate = explode('-', date("Y-m-d"));
$year = $orderdate[0];
$month   = $orderdate[1];
$date=$year."-".$month."-01";
$c_date=date("Y-m-d");

$_POST["action"] == 'fetch';
// ---------Branches ------------
if($_POST["action"] == 'fetch')
	{
$branch_data = $connect->query("SELECT * FROM branch where id='$branch'");
while ($row = $branch_data->fetch()) 
{
	$branch_id=$row['id'];
	$new_array = $connect->query("SELECT name,coalesce(SUM(`netamt`),0) As `netamt` FROM sal LEFT JOIN branch ON sal.brid=branch.id WHERE `edate` >= '$date' AND `edate` <= '$c_date' AND `brid` = '$branch_id'");
	//$branch_data3 = $connect->query("SELECT coalesce(SUM(`netamt`),0) As `purchase_netamt` FROM pur WHERE `edate` >= '$date' AND `edate` <= '$c_date' AND `brid` = '$branch_id'");
	
	$data = array();
			
foreach($new_array as $row1)
{
			$data[] = array(
				'language'		=>	$row["name"],
				'total'			=>	$row1["netamt"],
				//'pamt'			=>	$branch_data3["purchase_netamt"],
				'color'			=>	'#' . rand(100000, 999999) . ''
			);
		}
		
		echo json_encode($data);
			//print_r($data);
	
}
}