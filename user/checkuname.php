<?php
include('../config/database_connection.php');
		session_start();
 		 $selbranch=$_SESSION['selbranch'];
 	$query1 = "SELECT * FROM mst_user WHERE username='".$_GET['username']."'";

	$statement = $connect->prepare($query1);
	$statement->execute();
	$result = $statement->rowCount();
	  if($result!=0)
	  {
	      $message= 1;
	      
	      
	  }
	  else
	  {
	       $message= 0;
	      
	  }
	   echo $message;
	  
	


?>	