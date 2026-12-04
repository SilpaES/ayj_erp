<?php

include('../config/database_connection.php');
session_start();
if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {
    ?><script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
   exit;
}

$role_id=$_SESSION['role_id'];
if( $role_id == 1)
{
    $branch= $_SESSION['selbranch'] ;
}
else
{
    $branch=$_SESSION['branch'];
}
$id=$_POST['id'];
$status1=$_POST['status1'];

$clrdt1 = $_POST['clrdt'];
$clrdt2=explode("-",$clrdt1);
$clrdt=$clrdt2[2].'-'.$clrdt2[1].'-'.$clrdt2[0];
$clrdt = date('Y-m-d', strtotime($clrdt));
if($clrdt=="1970-01-01")
{
	$today=date("Y-m-d");
	$clrdt = date('Y-m-d', strtotime($today));
}
$chqnotes=$_POST['chqnotes'];

$sql="update rcppay SET chqstatus='$status1',clrdt='$clrdt',chqnotes='$chqnotes' where Id='$id'";
$connect->exec($sql);
$message= "Cheque Status Successfully Updated";
echo json_encode($message);
?>