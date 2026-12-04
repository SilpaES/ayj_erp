<?php
include('../config/database_connection.php');
session_start();
if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {
    ?>
    <script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
    exit;
}
$finyr=$_SESSION['finyr'];
$branch=$_SESSION['branch'];
$role_id=$_SESSION['role_id'];
$usrid=$_SESSION['userid'];
if( $role_id == 1)
{
    $branch= $_SESSION['selbranch'] ;
}
else
{
    $branch=$_SESSION['branch'];
}
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
$currentdate =  $_REQUEST['currentdate'];
if(empty($currentdate))
{
    $currentdate = date("Y-m-d");
}
else
{
    $currentdate = date('Y-m-d', strtotime($currentdate));
}
$edt =  date('Y-m-d',strtotime($_REQUEST['edt']));
$cmplby = $_REQUEST['cmplby'];
$online_offline = $_REQUEST['online_offline'];
$cmpl = $_REQUEST['cmpl'];
$emplid =$_REQUEST['emplid'];
$customer= $_REQUEST['customer'];
$sols = $_REQUEST['sols'];
$etype =  $_REQUEST['etype'];
$solsdt =  date('Y-m-d',strtotime($_REQUEST['solsdt']));
$intialdt =  $servertime;
$lnotes =  $_REQUEST['lnotes'];
$pid=$_REQUEST['hdnid'];
$cmplno=$_REQUEST['cmplno'];
if($pid=='')
{
    $sql="INSERT INTO `cmpl`(`edt`, `cmplby`, `customer`, `online_offline`, `cmpl`, `emplid`, `sols`, `etype`, `solsdt`, `intialdt`, `lnotes`) VALUES 
    ('$edt','$cmplby','$customer', '$online_offline', '$cmpl','$emplid', '$sols', '$etype', '$solsdt', '$intialdt', '$lnotes')";
    echo $sql;
    //exit;
    $connect->exec($sql);
    $pid= $connect->lastInsertId();
    $dta=[];
    $dta['id']="";
    $sql1="UPDATE branch SET cmplno='$cmplno' WHERE id='$branch'";
 
    $connect->exec($sql1);

    echo json_encode($dta);
    exit;
}
else{ 
    $sql="UPDATE `cmpl` SET `cmplby`='$cmplby',  `customer`= '$customer', `online_offline`='$online_offline', `cmpl`='$cmpl', `emplid`='$emplid', `sols`='$sols', 
    `etype`='$etype', `solsdt`= '$solsdt', `intialdt`='$intialdt', `lnotes`='$lnotes'  WHERE id='$pid'";
     $connect->exec($sql);
    $dta=[];
    $dta['id']=$sql;
    echo json_encode($dta);
    exit;
} 
?>