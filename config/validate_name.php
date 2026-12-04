<?php
session_start();

$role_id=$_SESSION['role_id'];
if( $role_id == 1)
{
    $branch= $_SESSION['selbranch'] ;
}
else
{
    $branch=$_SESSION['branch'];
}

$finid=$_SESSION['finid'];
//post name 
$name = $_POST['name'];


include('../config/database_connection.php');

$query = "SELECT name FROM accledger  WHERE name ='$name' AND branch_id='$branch'";

$statement = $connect->prepare($query);

if($statement->execute())
{

while($row = $statement->fetch(PDO::FETCH_ASSOC))

	{
$data = $row['name'];

}
}
if($data=="")
{
echo "0";
}
else
{
	echo "1";
}







?>