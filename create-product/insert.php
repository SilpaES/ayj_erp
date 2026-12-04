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



$currentdate =  $_REQUEST['currentdate'];

if(empty($currentdate))
{
$currentdate = date("Y-m-d");
}
else
{
$currentdate = date('Y-m-d', strtotime($currentdate));

}

$userid = $_SESSION['userid'];

$batchcode = $_REQUEST['batchcode'];



$product = $_REQUEST['product'];
$qty = $_REQUEST['qty'];
$salerate = $_REQUEST['salerate'];
//$ptotal = $_REQUEST['ptotal'];
$barcode = $_REQUEST['barcode'];
$unitmode = $_REQUEST['unitmode'];



for($i=0;$i<count($qty) ; $i++)
{
    if($salerate[$i] != '')
{
 $sql2 = "INSERT INTO  fprd(batchno,product,uid,qty , rate, barcode,adate,brid,yrid,userid,edate) VALUES ('$batchcode[$i]','$product[$i]','$unitmode[$i]', '$qty[$i]',  '$salerate[$i]', '$barcode[$i] ','$servertime','$branch','$finyr','$userid','$currentdate' ) " ;
$connect->exec($sql2);

//$sql="UPDATE `mst_item` SET `qoh` = `qoh` -  '$qty[$i]'  WHERE `mst_item`.`branch_id` = $branch and id='$itemid[$i]';";
//$connect->exec($sql);


}    
}




//$dta=[];
//$dta['id']= $pid;
//$dta['invoiceno']= $invoiceno;
//echo json_encode($dta);

echo "Sucessfully Updated";

    exit;







?>