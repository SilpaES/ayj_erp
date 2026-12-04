<?php
include('../config/database_connection.php');
		session_start();
 		 $selbranch=$_SESSION['selbranch'];
	
	$query1 = "SELECT  max(LASTGENSN) as LASTGENSN FROM mst_category";

	$statement = $connect->prepare($query1);
	$statement->execute();
    $message=$statement->fetch();
    echo $message['LASTGENSN']+1000;

	
	   
	  	  
	


?>	