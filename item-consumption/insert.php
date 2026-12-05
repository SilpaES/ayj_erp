<?php
session_start() ;
include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {
    ?><script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
   //header('Location:../login.php');
   exit;
}
$batchname = $_REQUEST['batchno'];

 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}

$finyr=$_SESSION['finyr'];
$role_id=$_SESSION['role_id'];
$batchname = $_REQUEST['batchno'];
$currentdate =  $_REQUEST['currentdate'];
$itemname =  $_REQUEST['itemname'];
$remarks = $_REQUEST['remarks'];
$pqty = $_REQUEST['pqty'];
$tqty = $_REQUEST['tqty'];
$tamt = $_REQUEST['tamt'];
$uid = $_REQUEST['measurement'];
$invoiceno  = $_REQUEST['invoiceno'];
if(empty($currentdate))
{
$currentdate = date("Y-m-d");
}
else
{
$currentdate = date('Y-m-d', strtotime($currentdate));

}

$userid = $_SESSION['userid'];
$sql = "insert into itc (batchno,edate,itemname,status,brid,yrid,adate,userid,pqty,remarks,tqty,tamt,uid,entno) values ('$batchname','$currentdate','$itemname',1,'$branch','$finyr','$servertime',' $userid','$pqty','$remarks','$tqty','$tamt','$uid','$invoiceno')";
 $connect->exec($sql);
$pid= $connect->lastInsertId();
$barcode1 = $_REQUEST['barcode'];
$qty = $_REQUEST['qty'];
$salerate = $_REQUEST['salerate'];
$amount = $_REQUEST['amount'];
//$ptotal = $_REQUEST['ptotal'];
$mainunit = $_REQUEST['mainunit'];
$itemid =  $_REQUEST['itemid'];
$name = $_REQUEST['name'];



for($i=0;$i<count($qty) ; $i++)
{
    if($salerate[$i] != '')
{
 $sql2 = "INSERT INTO itcdet(pid,barcode,itemid,uid , name, qty,rate,amt,brid) VALUES ('$pid','$barcode1[$i]','$itemid[$i]', '$mainunit[$i]',  '$name[$i]', '$qty[$i] ','$salerate[$i]','$amount[$i]','$branch' ) " ;
$connect->exec($sql2);

$sql="UPDATE `mst_item` SET `qoh` = `qoh` -  '$qty[$i]'  WHERE `mst_item`.`branch_id` = $branch and id='$itemid[$i]';";
$connect->exec($sql);


}    
}


$sql="UPDATE `branch` SET `itcno` = '$invoiceno' WHERE `branch`.`id` = $branch;";
$connect->exec($sql);

$dta=[];
$dta['id']= $pid;
$dta['invoiceno']= $invoiceno;
echo json_encode($dta);
    exit;







?>