	<?php

//fetch_data.php



session_start();

$branch=$_SESSION['selbranch'];

$finyr=$_SESSION['finyr'];
include('../config/database_connection.php');

$val=$_POST['val'];
$query = "SELECT gtxt1 FROM genopt  WHERE glist='country' AND gid='$val'";
$statement = $connect->prepare($query);
if($statement->execute())
{
while($row = $statement->fetch(PDO::FETCH_ASSOC))
{
$data[] = $row;
}
}


echo json_encode($data);





?>