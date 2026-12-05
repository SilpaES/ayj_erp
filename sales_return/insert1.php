<?php
include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
session_start();
$roleid =$_SESSION['role_id'];
$usrid=$_SESSION['userid'];
if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {
    ?><script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
   //header('Location:../login.php');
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
$tcond=$_REQUEST['tcond'];
$finyr=$_SESSION['finyr'];
$role_id=$_SESSION['role_id'];
$taxtype = $_REQUEST['taxtype'];
$invoiceno = trim($_REQUEST['invoiceno']);
$custname = $_REQUEST['custname'];
$smt = $connect->prepare("SELECT lid FROM `accledger` where name='$custname '" );
$smt->execute();
$custid= $smt->fetchAll();
$custid=$custid[0]['lid'];
$employee= $_REQUEST['employee'];
$contactno = $_REQUEST['contactno'];
$address = $_REQUEST['address'];
$duedate1 = $_REQUEST['duedate'];
$duedate1 = explode("-",$duedate1);
$duedate =$duedate1[2]."-". $duedate1[1] . "-" . $duedate1[0];
$duedate = date('Y-m-d', strtotime($duedate));
$currentdate =  $_REQUEST['currentdate'];

if(empty($currentdate))
{
$currentdate = date("Y-m-d");
}
else
{
$currentdate = date('Y-m-d', strtotime($currentdate));
}
$mop =  $_REQUEST['payment'];
$crdays = $_REQUEST['crdays'];
$remarks = $_REQUEST['remarks'];
$grosstotal =  $_REQUEST['grosstotal'];
$totalamt1 = $_REQUEST['totalamt1'];
$tdamount = $_REQUEST['tdamount'];
$odamt = $_REQUEST['odamt'];
$oaamount = $_REQUEST['oaamount'];
$netamt = $_REQUEST['netamount'];
$rcvamt = $_REQUEST['rcvamt'];
//$balamt = $_REQUEST['balamt'];
$oadesc = $_REQUEST['oadesc'];
$oddesc = $_REQUEST['oddesc'];
$cardno = $_REQUEST['cardno'];
$crcard = $_REQUEST['cardname'];
$crdays = $_REQUEST['crdays'];
//$duedate = $_REQUEST['duedate'];
$saletype = $_REQUEST['saletype'];
$totqty = $_REQUEST['totqty'];
$sterms = $_REQUEST['sterms'];
$totaltaxable= $_REQUEST['totaltaxable'];
$balamt = $netamt - $rcvamt  ;
$totaldiscountamt =  $_REQUEST['totaldiscountamt'];
$discoverer =  $_REQUEST['discountper'];
$acid = $_REQUEST['acid'];

if($acid == 0)
{
$acid = $custid;
}

$ordtype=$_REQUEST['order_type'];
$ordid=$_REQUEST['order_id'];
$qtnid=$_REQUEST['qtnid'];


       $invidno = 0;
    $smt5 = $connect->prepare("SELECT entno FROM `sal` where entno='$invoiceno' and netamt= '$netamt'");
     $smt5->execute();
     $invid= $smt5->fetchAll();
     $invidno=$invid[0][entno];
    $smt_sno = $connect->prepare("SELECT sno FROM `branch` where id='$branch '" );
    //echo "SELECT sno FROM ` branch` where id='$branch '" ;
    //die();
    $smt_sno->execute();
    $rowsno = $smt_sno->fetch(PDO::FETCH_ASSOC);
    $sno=$rowsno['sno'];
    $sinv=$sno+1;
    if($sinv!=$invoiceno){
        $invoiceno=$sinv;
    }

 if($invidno == 0 ) 
{
    $smt_sno = $connect->prepare("SELECT sno FROM `branch` where id='$branch '" );
    //echo "SELECT sno FROM ` branch` where id='$branch '" ;
    //die();
    $smt_sno->execute();
    $rowsno = $smt_sno->fetch(PDO::FETCH_ASSOC);
    $sno=$rowsno['sno'];
    $sinv=$sno+1;
    if($sinv!=$invoiceno){
        $invoiceno=$sinv;
    }
 $sql = "INSERT INTO salret (etype,entno,	edate, acid, acadd, acphno ,paymode , lnotes,tgamt,tamt,tdamt,odamt,oaamt, netamt,rcvamt,balamt,empid,oadesc,oddesc,cardno,crcard,usrid,crdays, duedate,doctype,brid,yrid,tqty,docdiscamt,docdiscper,adate,sterms,ordtype,ordid,qtnid, tcond)
  VALUES ('$taxtype','$invoiceno','$currentdate', '$acid', '$address' ,'$contactno' ,'$mop' ,'$remarks', '$grosstotal', '$totalamt1','$tdamount','$odamt','$oaamount' ,'$netamt','$rcvamt','$balamt','$employee','$oadesc','$oddesc','$cardno','$crcard','$usrid','$crdays','$duedate','$saletype','$branch','$finyr','$totqty','$totaldiscountamt','$discoverer','$servertime','$sterms','$ordtype','$ordid','$qtnid','$tcond')";
    // use exec() because no results are returned
 $connect->exec($sql);
$pid= $connect->lastInsertId();

$barcode = $_REQUEST['barcode'];

$code = $_REQUEST['code'];
$qty = $_REQUEST['qty'];
$salerate = $_REQUEST['salerate'];
$amount = $_REQUEST['amount'];
$grossamount = $_REQUEST['grossamount'];
$disc = $_REQUEST['disc'];
$discamt = $_REQUEST['discamt'];
$ptotal = $_REQUEST['ptotal'];
$mainunit = $_REQUEST['mainunit'];
$bcode = $_REQUEST['bcode'];
$SGST = $_REQUEST['sgst'];
$cgst = $_REQUEST['cgst'];
$netamt1 = $_REQUEST['ptotal'];
$taxable = $_REQUEST['taxable'];
$itemid =  $_REQUEST['itemid'];
//echo "<pre>" ;print_r($barcode); echo "<pre>" ;

$sgstamt1 = 0;
$cgstamt1 = 0;
$igstamt1 = 0;

$netamtsal = 0;
$tqtysal=0;
$totsal=0;


  date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
for($i=0;$i<count($qty) ; $i++)
{
  
$sgstamt2 = 0;
$cgstamt2 = 0;
$igstamt2 = 0 ;
$bcode[$i] = trim($bcode[$i]);
$sgstamt2 = $grossamount[$i] * $SGST[$i] /100 ;
$sgstamt1 = $sgstamt1 + $sgstamt2 ;

$cgstamt2 = $grossamount[$i] * $cgst[$i] /100 ;
$cgstamt1 = $cgstamt1 + $cgstamt2 ;


$igstamt2 =  $sgstamt2 + $cgstamt2 ;
$igstamt1 = $igstamt1 + $sgstamt2 + $cgstamt2 ;
if($salerate[$i] != '')
{
    
$sql2 = "INSERT INTO salretdet(pid,ibarcode,icode,qty,uomid ,irate,amt,discper,discamt, igstamt, cgstamt,sgstamt,tamt,netamt,brid,yrid,pidorg,tottax,adate,itemid) VALUES ('$pid','$bcode[$i]','$code[$i]','$qty[$i]', '$mainunit[$i]','$salerate[$i]','$amount[$i]','$disc[$i]','$discamt[$i]','$igstamt2','$cgstamt2','$sgstamt2','$grossamount[$i]','$netamt1[$i]','$branch','$finyr','$pid','$taxable[$i]','$servertime','$itemid[$i]') " ;
$connect->exec($sql2);

$sql="UPDATE `mst_item` SET `qoh` = `qoh` -  '$qty[$i]'  WHERE `mst_item`.`branch_id` = $branch and id='$itemid[$i]';";
$connect->exec($sql);


$netamtsal = $netamtsal + $netamt1[$i]; 
$totsal = $totsal + $amount[$i]; 
$tqtysal = $tqtysal + $qty[$i];


}




}
 $mobileno=$_REQUEST['contactno'];
  $address=$_REQUEST['address'];
 
$sql="UPDATE `branch` SET `sno` = '$invoiceno' WHERE `branch`.`id` = $branch;";
$connect->exec($sql);

$sql="UPDATE `salret` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `sal`.`id` = $pid;";
$connect->exec($sql);

$sql="UPDATE `accledger` SET `phoneno` = '$mobileno' , address = '$address' WHERE `accledger`.`lid` = $custid;";
$connect->exec($sql);


if($netamtsal!=$netamt)
{
  $sql="UPDATE `salret` SET `netamt` = '$netamtsal' WHERE `sal`.`id` = $pid;";
  $connect->exec($sql);
}
if($tqtysal!=$totqty)
{
  $sql="UPDATE `salret` SET `tqty` = '$tqtysal' WHERE `sal`.`id` = $pid;";
  $connect->exec($sql);
}
if($totsal!=$totalamt1)
{
  $sql="UPDATE `sal` SET `tamt` = '$totsal' WHERE `sal`.`id` = $pid;";
  $connect->exec($sql);
}



$dta=[];
$dta['id']=$pid;
$dta['invoiceno']=$invoiceno;

//echo "Invoice No: ".$invoiceno." Sucessfully Saved" ;
   // echo "<pre>";
    //print_r($dta);
   // echo "</pre>";
echo json_encode($dta);
    exit;
}
else
{
$dta=[];
$dta['id']= 0;
$dta['invoiceno']= $invoiceno;
echo json_encode($dta);
    exit;
}



?>