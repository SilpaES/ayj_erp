<?php
session_start();
include('../config/database_connection.php');
if(isset($_POST['op'])&&$_POST['action']=='insertos'){
  //echo $_POST['op'];
  date_default_timezone_set('Asia/Kolkata');
  $dt=date("Y-m-d");
  $adate=date("Y-m-d H:i:s");
  $usrid=$_SESSION['userid'];
  $op=$_POST['op'];
  $brid=$_SESSION['branch'];
  //print_r($_SESSION);
  $sql="UPDATE `dusrsal` SET `dt`='".$dt."', `op`='".$op."', `adate`='".$adate."'";
  $connect->exec($sql);
}
?>