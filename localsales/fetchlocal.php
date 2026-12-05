<?php
include('../config/database_connection.php');

	
	$output = array();
	$entno=$_POST['entno'];

        $sql= "SELECT * FROM sal WHERE entno=$entno"; 
         $xquery = $connect->query($sql);
	$xquery->execute();
	while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
	{
		$output[]= $xrow;
	}
	//echo json_encode($output);
print_r($output);
?>	



