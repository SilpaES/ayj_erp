<?php
session_start();
include('../config/database_connection.php');
if(isset($_POST['op'])&& isset($_POST['invid'])&&$_POST['action']=='insertos'){
  $op = $_POST['op'];
  $invid = $_POST['invid'];
  echo $op;
  
  $brid=$_SESSION['branch'];
  //print_r($_SESSION);
  $sql="UPDATE `iout` SET  `docate_no`='".$op."' where id='$invid'";
  $connect->exec($sql);
    echo $op;
}
?>