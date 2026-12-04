<?php

session_start();

include('../config/database_connection.php');

$branch=$_SESSION['branch'];

$role_id=$_SESSION['role_id'];

if( $role_id == 1)

  {

    $branch= $_SESSION['selbranch'] ;

  }

else

 {

    $branch=$_SESSION['branch'];

 }

 $name= $_POST['name'];

 $sql_address = "select * from genopt where gid ='$name' AND gcap='Agreement'";

$statement = $connect->prepare($sql_address);

$statement->execute();

$row = $statement->fetch(PDO::FETCH_ASSOC);
echo json_encode($row);

