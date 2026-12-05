<?php  

//select.php
 
include('../config/database_connection.php');

$query = "SELECT * FROM mst_role ORDER BY id DESC";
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