	<?php







//fetch_data.php



session_start();

$branch=$_SESSION['selbranch'];





 include('../config/database_connection.php');





 $query = "SELECT * FROM genopt  WHERE glist='State'";



$statement = $connect->prepare($query);



if($statement->execute())



{



	while($row = $statement->fetch(PDO::FETCH_ASSOC))



	{



		$data[] = $row;



	}







	echo json_encode($data);



}







?>