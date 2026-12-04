<?php
session_start();
include('../config/database_connection.php');
$roleid=$_SESSION['role_id'];
 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}
if(isset($_POST['bankname']))
{
  $bankname = $_POST['bankname'];

  $sql="insert into `accledger` (name,accgroupid,branch_id) values('$bankname',5,'$branch')";
  $connect->exec($sql);
  $last_id = $connect->lastInsertId();
  echo $last_id;
}
?>