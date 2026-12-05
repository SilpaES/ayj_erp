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
$enqid='';
$qid='';
$cdt=NULL;
$rdt =  date('Y-m-d',strtotime($_REQUEST['rdt']));
$remfrom = $_REQUEST['remfrom'];
$remlist = $_REQUEST['remlist'];
$rstatus = $_REQUEST['rstatus'];
$fdt =  date('Y-m-d',strtotime($_REQUEST['fdt']));
//$cdt =  date('Y-m-d',strtotime($_REQUEST['cdt']));
if($remfrom=='ENQ')
$enqid =$_REQUEST['entid'];

if($remfrom=='INW')
$inwid =$_REQUEST['entid'];


if($remfrom=='QTN')
$qid=$_REQUEST['entid'];
if($remfrom=='SALES')
$salid=$_REQUEST['entid'];
if($rstatus==3)
$cdt =  date('Y-m-d',strtotime($servertime));
$fdet = $_REQUEST['fdet'];
$pid=$_REQUEST['hdnid'];
//echo $pid;

 if($pid=="")
 {
    
    $sql="INSERT INTO `remindr`(`rdt`, `remfrom`, `remlist`, `rstatus`, `fdt`, `cdt`, `qid`, `enqid`, `fdet` ,`inwid`,`salid`) VALUES ('$rdt','$remfrom','$remlist', '$rstatus', '$fdt','$cdt', '$qid', '$enqid', '$fdet' ,'$inwid','$salid')";
    //echo $sql;
    //exit;
    $connect->exec($sql);
    $pid= $connect->lastInsertId();
    $dta=[];
    $dta['id']=$pid;
    echo json_encode($dta);
    exit;
 }
 else{ 
   
    $sql="UPDATE `remindr` SET `rdt`='$rdt',  `remfrom`= '$remfrom', `remlist`='$remlist', `rstatus`='$rstatus', `fdt`='$fdt', `cdt`='$cdt', 
    `fdet`='$fdet'  WHERE id='$pid'";
   
    $connect->exec($sql);
    $dta=[];
    $dta['id']=$pid;
    echo json_encode($dta);
    exit;
 } 
?>