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

 $sql_address = "select address,phoneno,mobileno from accledger where name ='$name'";

$statement = $connect->prepare($sql_address);

$statement->execute();

$row = $statement->fetch(PDO::FETCH_ASSOC);
$address = str_replace(",","<br>",$row['address']);

if(!empty($row['address']))
{
	if(!empty($row['phoneno']) || $row['phoneno']!=0)
	{
		$address = $address."<br>TEL :".$row['phoneno'];
	} 
	if(!empty($row['mobileno']) || $row['mobileno']!=0)
	{
		$address = $address."<br>MOB :".$row['mobileno'];
	} 
}


echo "&nbsp;".$address;

