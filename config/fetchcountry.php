

	<?php







//fetch_data.php



session_start();

$branch=$_SESSION['selbranch'];





 include('../config/database_connection.php');



$data=[];



 $query = "SELECT * FROM genopt  WHERE glist='country'";



$statement = $connect->prepare($query);



if($statement->execute())



{



	while($row = $statement->fetch(PDO::FETCH_ASSOC))



	{



		$data[] = $row;



	}





print json_encode($data);



//print_r($data);

}







?>