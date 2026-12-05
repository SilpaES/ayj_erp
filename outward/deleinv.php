<?php
include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
session_start();

$ddfrom1 = $_POST['srdtid'];


$sql2="SELECT * FROM ioutdet WHERE id=".$ddfrom1."";
//echo $sql2;

$statement2 = $connect->prepare($sql2);

if($statement2->execute())
{
	$row = $statement2->fetch(PDO::FETCH_ASSOC);

	$sql3="SELECT iout.* FROM iout JOIN ioutdet ON iout.id = ioutdet.pid WHERE ioutdet.id=".$ddfrom1."";
	

	$statement3 = $connect->prepare($sql3);
	$statement3->execute();
	$row1 = $statement3->fetch(PDO::FETCH_ASSOC);
	$new= $row1['netamt']-$row['netamt'];
	 
	 $up_iout=

	
		

	
}


// $sql="DELETE FROM ioutdet WHERE id=".$ddfrom1."";

// $statement = $connect->prepare($sql);

// if($statement->execute())
// {
// 	echo 1;
// }

?>