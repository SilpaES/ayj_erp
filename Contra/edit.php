<?php
include('../config/database_connection.php');
$roleid =$_SESSION['role_id'];

 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
$pid = $_REQUEST['pid'];
$taxtype = $_REQUEST['taxtype'];
$invoiceno = trim($_REQUEST['invoiceno']);
$custname = $_REQUEST['custname'];
$smt = $connect->prepare("SELECT lid FROM `accledger` where name='$custname '" );
$smt->execute();
$custid= $smt->fetchAll();
$custid=$custid[0][lid];
$contactno = $_REQUEST['contactno'];
$address = $_REQUEST['address'];
$duedate = $_REQUEST['duedate'];
$date =  $_REQUEST['currentdate'];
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
$balamt = $_REQUEST['balamt'];
$oadesc = $_REQUEST['oadesc'];
$oddesc = $_REQUEST['oddesc'];
$cardno = $_REQUEST['cardno'];
$crcard = $_REQUEST['cardname'];
$crdays = $_REQUEST['crdays'];
$duedate = $_REQUEST['duedate'];
$saletype = $_REQUEST['saletype'];
$balamt = $rcvamt- $netamt ;

//$acid = $_REQUEST['acid'];
if($acid == 0)
{
$acid = $custid;
}
//echo $taxtype ;
//echo "<br>";
//echo $invoiceno ;
//echo $date;

date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s");

 $sql = "UPDATE sal SET etype='$taxtype',edate='$date', acid='$acid', acadd='$address', acphno='$contactno' ,paymode='$mop' , lnotes='$remarks',tgamt='$grosstotal',tamt='$totalamt1',tdamt='$tdamount',odamt='$odamt',oaamt='$oaamount', netamt='$netamt',rcvamt='$rcvamt',balamt='$balamt',oadesc='$oadesc',oddesc='$oddesc',cardno='$cardno',crcard='$crcard',crdays='$crdays', duedate='$duedate',adate = '$servertime',brid='$branch',doctype='$saletype' where id='$pid'";

 $connect->exec($sql);
$q="DELETE FROM saldet WHERE pid = '$pid'";

$connect->exec($q);

$code = $_REQUEST['code'];
$qty = $_REQUEST['qty'];
$salerate = $_REQUEST['salerate'];
$amount = $_REQUEST['amount'];
$grossamount = $_REQUEST['grossamount'];
$disc = $_REQUEST['disc'];
$discamt = $_REQUEST['discamt'];
$ptotal = $_REQUEST['ptotal'];
$mainunit = $_REQUEST['unitmode'];
$bcode = $_REQUEST['barcode'];
$SGST = $_REQUEST['sgst'];
$cgst = $_REQUEST['cgst'];
$netamt1 = $_REQUEST['ptotal'];
$taxable = $_REQUEST['taxable'];

//echo "<pre>" ;print_r($barcode); echo "<pre>" ;

$sgstamt1 = 0;
$cgstamt1 = 0;
$igstamt1 = 0;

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

$sql2 = "INSERT INTO saldet(pid,ibarcode,icode,qty,uomid ,irate,amt,discper,discamt, igstamt cgstamt,sgstamt,tamt,netamt,pidorg,tottax,brid,adate) VALUES ('$pid','$bcode[$i]','$code[$i]','$qty[$i]', '$mainunit[$i]','$salerate[$i]','$amount[$i]','$disc[$i]','$discamt[$i]','$igstamt2','$cgstamt2','$sgstamt2','$grossamount[$i]','$netamt1[$i]','$pid','$taxable[$i]','$branch','$servertime') " ;
$connect->exec($sql2);





}
 
 


$sql="UPDATE `sal` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `sal`.`id` = $pid;";
$connect->exec($sql);


$sql="UPDATE `accledger` SET `phoneno` = '$mobileno' , address = '$address' WHERE `accledger`.`lid` = $custid;";
$connect->exec($sql);

$dta=[];
$dta['id']=$pid;
$dta['invoiceno']=$invoiceno;; 

echo json_encode($dta);
    exit;




?>