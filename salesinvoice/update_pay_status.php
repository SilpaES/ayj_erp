
<?php
include('../config/database_connection.php');
 session_start();
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
$userid =$_SESSION['userid'];
$roleid =$_SESSION['role_id'];
 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}

$id=$_POST['id'];
$status = $_POST['status'];

$query = "UPDATE sal SET payment_status ='$status' WHERE id='$id'";


$statement = $connect->prepare($query);
if($statement->execute())
{
  $output= 1;
    echo $output;
}
