<?php
include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
session_start();
$roleid =$_SESSION['role_id'];
$usrid=$_SESSION['userid'];
$finyr=$_SESSION['finid'];
if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {
    ?>
    <script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
    exit;
}
 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}

// Serv Table
$id = $_REQUEST['id'];
$jobno = $_REQUEST['jobno'];
$customer = $_REQUEST['customer'];
$technician= $_REQUEST['technician'];

$purdate =  $_REQUEST['purdate'];
if(empty($purdate))
{
$purdate = date("Y-m-d");
}
else
{
$purdate = date('Y-m-d', strtotime($purdate));
}

$currentdate =  $_REQUEST['currentdate'];
if(empty($currentdate))
{
$currentdate = date("Y-m-d");
}
else
{
$currentdate = date('Y-m-d', strtotime($currentdate));
}

$item =  $_REQUEST['item'];
$serno = $_REQUEST['serno'];
$pblm = $_REQUEST['pblm'];
$work_details =  $_REQUEST['work_details'];
$warrenty = $_REQUEST['warrenty'];
$status = $_REQUEST['status'];
$employee = $_REQUEST['employee'];

$totqty = $_REQUEST['totqty'];
$totalamt = $_REQUEST['totalamt'];
$netamt = $_REQUEST['netamt'];

$timein = $_REQUEST['timein']!=""?$_REQUEST['timein']:$servertime;
$timeout = $_REQUEST['timeout']!=""?$_REQUEST['timeout']:$servertime;
$remarks = $_REQUEST['remarks'];


if($id==0)
{
 $sql ="INSERT INTO `serv`(`entno`, `edate`, `itemid`, `docno`, `acid`, `purdate`, `pblm`, `work_details`, `warrenty`, `status`, `time_in`, `time_out`, `lnotes`, `tamt`, `netamt`, `empid`, `usrid`, `brid`, `yrid`, `tqty`, `adate`) VALUES ('$jobno','$currentdate','$item','$serno','$customer','$purdate','$pblm','$work_details','$warrenty','$status','$timein','$timeout','$remarks','$totalamt','$netamt','$technician','$usrid','$branch','$finyr','$totqty','$servertime')"; 
 $connect->exec($sql);
$pid= $connect->lastInsertId();

$barcode = $_REQUEST['barcode'];
$code = $_REQUEST['code'];
$itemid =  $_REQUEST['itemid'];
$name =  $_REQUEST['name'];
$qty = $_REQUEST['qty'];
$salerate = $_REQUEST['salerate'];
$amount = $_REQUEST['amount'];
$ptotal = $_REQUEST['ptotal'];
$lnotes = $_REQUEST['lnotes'];

for($i=0;$i<count($qty); $i++)
{
 
 $sql2 ="INSERT INTO `servdet`( `pid`, `icode`, `ibarcode`, `name`, `qty`, `irate`, `amt`, `tamt`, `brid`, `yrid`,`adate`, `itemid`, `lnotes`) VALUES ('$pid','$code[$i]','$barcode[$i]','$name[$i]','$qty[$i]','$salerate[$i]','$amount[$i]','$ptotal[$i]','$branch','$finyr','$servertime','$itemid[$i]','$lnotes[$i]')";

$connect->exec($sql2);
}

$dta=[];
$dta['id']=$pid;
$dta['invoiceno']=$jobno;
$sql1="UPDATE branch SET servno='$jobno' WHERE id='$branch'";
 
    $connect->exec($sql1);
echo json_encode($dta);
exit;
}
else
{
	 $sql ="UPDATE `serv` SET `entno`='$jobno', `edate`='$currentdate', `itemid`='$item', `docno`='$serno', `acid`='$customer', `purdate`='$purdate', `pblm`='$pblm', `work_details`='$work_details', `warrenty`='$warrenty', `status`='$status', `time_in`='$timein', `time_out`='$timeout', `lnotes`='$remarks', `tamt`='$totalamt', `netamt`='$netamt', `empid`='$technician', `usrid`='$usrid', `brid`='$branch', `yrid`='$finyr', `tqty`='$totqty', `adate`='$servertime' WHERE id='$id'"; 
 $connect->exec($sql);

$saldetid = $_REQUEST['saldetid'];
$barcode = $_REQUEST['barcode'];
$code = $_REQUEST['code'];
$itemid =  $_REQUEST['itemid'];
$name =  $_REQUEST['name'];
$qty = $_REQUEST['qty'];
$salerate = $_REQUEST['salerate'];
$amount = $_REQUEST['amount'];
$ptotal = $_REQUEST['ptotal'];
$lnotes = $_REQUEST['lnotes'];

for($i=0;$i<count($qty); $i++)
{
 
 $sql2 ="UPDATE `servdet` SET `icode`='$code[$i]', `ibarcode`='$barcode[$i]', `name`='$name[$i]', `qty`='$qty[$i]', `irate`='$salerate[$i]', `amt`='$amount[$i]', `tamt`='$ptotal[$i]', `brid`='$branch', `yrid`='$finyr',`adate`='$servertime', `itemid`='$itemid[$i]', `lnotes`='$lnotes[$i]' WHERE id='$saldetid'";

$connect->exec($sql2);
}

$dta=[];
$dta['id']=$pid;
$dta['invoiceno']=$jobno;

echo json_encode($dta);
exit;
}





?>