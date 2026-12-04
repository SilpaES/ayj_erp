<?php
 error_reporting(E_ALL);
include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
session_start();
$roleid =$_SESSION['role_id'];


 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}
$idnoo=$_REQUEST['idnoo'];
$finyr=$_SESSION['finid'];
$role_id=$_SESSION['role_id'];
$qtnid = $_REQUEST['qtnid'];
$taxtype = $_REQUEST['taxtype'];
$invoiceno101=$_REQUEST['invoiceno1'];

$invoiceno = trim($_REQUEST['invoiceno']);
$custname = $_REQUEST['custname'];
$smt = $connect->prepare("SELECT lid FROM `accledger` where name='$custname'" );
$smt->execute();
$custid= $smt->fetchAll();
$custid=$custid[0]['lid'];
$usrid =$employee= $_SESSION['userid'];
$contactno = $_REQUEST['contactno'];
$address = $_REQUEST['address'];
$duedate = $_REQUEST['duedate'];
$currentdate =  $_REQUEST['currentdate'];
if(empty($currentdate))
{
$currentdate = date("Y-m-d");
} 
else
{
$currentdate = date('Y-m-d', strtotime($currentdate));
}
$remarks = $_REQUEST['remarks'];
$grosstotal =  $_REQUEST['grosstotal'];
$totalamt1 = $_REQUEST['totalamt1'];
$tdamount = $_REQUEST['tdamount'];
$odamt = $_REQUEST['odamt'];
$oaamount = $_REQUEST['oaamount'];
$netamt = $_REQUEST['netamount'];
$oadesc = $_REQUEST['oadesc'];
$oddesc = $_REQUEST['oddesc'];
$cardno = $_REQUEST['cardno'];
$crcard = $_REQUEST['cardname'];

$saletype = $_REQUEST['saletype'];
$totqty = $_REQUEST['totqty'];
$sterms = $_REQUEST['sterms'];
$totaltaxable= $_REQUEST['totaltaxable'];
$totaldiscountamt =  $_REQUEST['totaldiscountamt'];
$discoverer =  $_REQUEST['discountper'];
$transport_no = $_REQUEST['transport_no'];
$docno = $_REQUEST['docno'];
$docdate = $_REQUEST['docdate'];

if($docdate=="")
{
  $docdate=$currentdate;
}


$fbrid = $_REQUEST['fbrid'];
$docdate  = date('Y-m-d', strtotime($docdate));
$totcess=$_REQUEST['cess_1'];
$acid = $_REQUEST['acid'];

if($acid == 0)
{
$acid = $custid;
}

$sele_query="SELECT * FROM cpo WHERE id='$idnoo'";

$query = $connect->prepare($sele_query);
$result=$query->execute();
 $entno_fetch= $query->fetchAll();  
if($entno_fetch && $_REQUEST['f']!="")
{
$sql="UPDATE `cpo` SET `entno`='$invoiceno101',`qtnid`='$qtnid', `docno`='$docno', `acid`='$acid', 
    `acadd`='$address', `acphno`='$contactno', `tamt`='$totalamt1',`tigst`='$totaltaxable', `tcgst`='$totaltaxable',
    `tsgst`='$totaltaxable',`tdamt`='$tdamount', `tgamt`='$grosstotal', `docdiscper`='$discoverer', 
    `docdiscamt`='$totaldiscountamt', `odamt`='$odamt', `oaamt`='$oaamount', `netamt`='$netamt', `empid`='$employee', `lnotes`='$remarks',
    `oadesc`='$oadesc', `oddesc`='$oddesc', `usrid`='$usrid', `adate`='$servertime', `brid`='$branch',
    `yrid`='$finyr',`sterms`='$sterms',`totcess`='$totcess',`tqty`='$totqty', file_name='$newFileName' WHERE `id`='$idnoo' ";
  $connect->exec($sql);
$query2 = $connect->prepare($sql);
$result2=$query2->execute();

$sele_ = $connect->prepare("SELECT id FROM cpo WHERE `id`=".$idnoo." ");
$sele_->execute();
$row_ = $sele_->fetch(PDO::FETCH_ASSOC);
$barcode = $_REQUEST['barcode'];
$lnotes = $_REQUEST['lnotes'];
$code = $_REQUEST['code'];
$qty = $_REQUEST['qty'];
$saldetid=$_REQUEST['saldetid'];

$salerate = $_REQUEST['enqrate'];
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
$cess=$_REQUEST['cess1'];
$quotrate=$_REQUEST['enqrate'];
$unitmode = $_REQUEST['unitmode'];
$tytax = $_REQUEST['tytax'];
$idnoo=$_REQUEST['idnoo'];

$sele_sta="SELECT lstate from accledger where lid='$acid'";
$smt_led1 = $connect->prepare($sele_sta);
$smt_led1->execute();
$rowsled1 = $smt_led1->fetch(PDO::FETCH_ASSOC);
$sgstamt1 = 0;
$cgstamt1 = 0;
$igstamt1 = 0;
  date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
$sele_id="SELECT id from cpodet WHERE pid='$row_[id]'";
$sele_ids = $connect->prepare($sele_id);
$sele_ids->execute();
$rows_id = $sele_ids->fetchAll();
$cout=count($rows_id);

$c="0";
   $datas=array();
   // for loop
   for($k=0;$k<count($saldetid);$k++){
       $c.=",".$saldetid[$k];
       $datas[]=$saldetid[$k];

       
   }

   for($i=0;$i<count($datas);$i++)
{
  //echo $datas[$i];
  if($datas[$i])
  {
    if($rowsled1['lstate']!=13 OR $rowsled1['lstate']=='')
{
  $cgstamt2=0;
 $sgstamt2=0;
  $cgstamt1=0;
  $sgstamt1=0;
  $igstamt2 = $grossamount[$i] * $tytax[$i] /100 ;
  $igstamt1 = $igstamt1 + $grossamount[$i] * $tytax[$i] /100 ;
}
else if($rowsled1['lstate']==99)
{

  $cgstamt2=0;
   $sgstamt2=0;
  $cgstamt1=0;
  $sgstamt1=0;
  $igstamt2 = 0 ;
  $igstamt1 = 0 ;


}
 else
 {

   $sgstamt2 = $grossamount[$i] * $tytax[$i] /200 ;
 $sgstamt1 = $sgstamt1 + $sgstamt2 ;
 $cgstamt2 = $grossamount[$i] * $tytax[$i] /200 ;
$cgstamt1 = $cgstamt1 + $cgstamt2 ;
$igstamt2 =  $sgstamt2 + $cgstamt2 ;
$igstamt1 = $igstamt1 + $sgstamt2 + $cgstamt2 ;
 }
 $cgstamt2=$igstamt2/2;
 $sgstamt2=$cgstamt2;



 if($salerate[$i] != '')
{ 

  
 $sql23 = "UPDATE cpodet SET ibarcode='$bcode[$i]',icode='$code[$i]',qty='$qty[$i]', 
        uomid='$unitmode[$i]' ,irate='$salerate[$i]',amt='$amount[$i]',discper='$disc[$i]',discamt='$discamt[$i]', igstamt='$igstamt2', cgstamt='$cgstamt2',sgstamt='$sgstamt2',tamt='$grossamount[$i]',netamt='$netamt1[$i]', brid='$branch',yrid='$finyr', `itemid`='$itemid[$i]', `adate`='$servertime',tottax='$taxable[$i]',`quotrate`='$quotrate[$i]',`taxtype`='$tytax[$i]',`cess`='$cess[$i]' ,`lnotes`='$lnotes[$i]' WHERE `id`=".$datas[$i]." " ;
$query23 = $connect->prepare($sql23);
$result23=$query23->execute();

 $sql4="UPDATE `cpo` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `id`=".$idnoo."";
$connect->exec($sql4);

$sql="UPDATE `accledger` SET `phoneno` = '$contactno' , address = '$address' WHERE `accledger`.`lid` = $acid";
$connect->exec($sql);
//$i++;
  }
 }
}
for($i=0;$i<count($qty);$i++)
{
if($saldetid[$i]=='')
{
    $j=0;
    $j=$i;

  if($rowsled1['lstate']!='13' OR $rowsled1['lstate']=='')
{
  $cgstamt2=0;
  $sgstamt2=0;
  $cgstamt1=0;
  $sgstamt1=0;
  $igstamt2=0;
  $igstamt1=0;


  $igstamt2 = (float) $grossamount[$j] * (float) $tytax[$j] /100;
  $igstamt1 = $igstamt1 + (float) $grossamount[$j] * (float) $tytax[$j] /100;

}
else if($rowsled1['lstate']==99)
{

  $cgstamt2=0;
  $sgstamt2=0;
  $cgstamt1=0;
  $sgstamt1=0;
  $igstamt2 = 0 ;
  $igstamt1 = 0 ;


}
 else
 {

   $sgstamt2 = (float)$grossamount[$j] * (float)$tytax[$j] /200 ;
 $sgstamt1 = $sgstamt1 + $sgstamt2 ;
//echo $sgstamt1;
$cgstamt2 = (float)$grossamount[$j] * (float)$tytax[$j] /200 ;
$cgstamt1 = $cgstamt1 + $cgstamt2 ;


$igstamt2 =  $sgstamt2 + $cgstamt2 ;
$igstamt1 = $igstamt1 + $sgstamt2 + $cgstamt2 ;
 }
 $cgstamt2=$igstamt2/2;
 $sgstamt2=$cgstamt2;
 // echo $j;
 $sql22 =  "INSERT INTO cpodet (pid,ibarcode,icode,qty, uomid ,irate,amt,discper,discamt, igstamt, cgstamt,sgstamt,tamt,netamt,brid,yrid, itemid,adate,tottax,quotrate,taxtype,cess,lnotes) VALUES ('$idnoo','$bcode[$j]','$code[$j]','$qty[$j]','$unitmode[$j]','$salerate[$j]','$amount[$j]','$disc[$j]','$discamt[$j]','$igstamt2','$cgstamt2','$sgstamt2','$grossamount[$j]','$netamt1[$j]','$branch','$finyr','$itemid[$j]','$servertime','$taxable[$j]','$quotrate[$j]','$tytax[$j]','$cess[$j]','$lnotes[$j]')" ;
$connect->exec($sql22);
 
// $sql25="UPDATE `mst_item` SET `qoh` = `qoh` -  '$qty[$j]'  WHERE `mst_item`.`branch_id` = $branch and id='$itemid[$j]';";
// $connect->exec($sql25);
 $sql4="UPDATE `cpo` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `id`=".$idnoo."";
$connect->exec($sql4);

$sql="UPDATE `accledger` SET `phoneno` = '$contactno' , address = '$address' WHERE `accledger`.`lid` = $acid";
$connect->exec($sql);
  
}
}
  

$dta=[];
$dta['id']=$idnoo;

echo json_encode($dta);
}






else
{
  

if($acid == 0)
{
$acid = $custid;
}

$sql="INSERT INTO `cpo`( `entno`,`qtnid`, `edt`, `docno`, `etype`, `acid`, `acadd`, `acphno`, `tamt`,
    `tigst`, `tcgst`, `tsgst`,  `tdamt`, `tgamt`, `docdiscper`, `docdiscamt`, `odamt`, `oaamt`, `netamt`,`empid`, `lnotes`,
    `oadesc`, `oddesc`, `usrid`, `adate`, `brid`, `yrid`, `sterms`,`tqty`,`file_name`,`totcess`) VALUES ('$invoiceno101','$qtnid','$currentdate','$docno','$taxtype','$acid', '$address', '$contactno', '$totalamt1', '$totaltaxable', '$totaltaxable', '$totaltaxable', '$tdamount', '$grosstotal','$discoverer','$totaldiscountamt','$odamt','$oaamount', '$netamt','$employee', '$remarks',
    '$oadesc', '$oddesc', '$usrid', '$servertime', '$branch', '$finyr', '$sterms','$totqty','$newFileName','$totcess')";
 $connect->exec($sql);
 $pid= $connect->lastInsertId();

$barcode = $_REQUEST['barcode'];
$lnotes =  $_REQUEST['lnotes'];
$code = $_REQUEST['code'];
$qty = $_REQUEST['qty'];

$salerate = $_REQUEST['enqrate'];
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
$quotrate=$_REQUEST['enqrate'];
$unitmode = $_REQUEST['unitmode'];
$cess = $_REQUEST['cess1'];
$tytax = $_REQUEST['tytax'];

$smt_led = $connect->prepare("SELECT lstate from accledger where lid='$acid'");
$smt_led->execute();
$rowsled = $smt_led->fetch(PDO::FETCH_ASSOC);

$sgstamt1 = 0;
$cgstamt1 = 0;
$igstamt1 = 0;
  date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
for($i=0;$i<count($qty) ; $i++)
{
if($rowsled['lstate']!=13 OR $rowsled['lstate']=='')
{
  $cgstamt2=0;
 $sgstamt2=0;
  $cgstamt1=0;
  $sgstamt1=0;
  $igstamt2 = $grossamount[$i] * $tytax[$i] /100 ;
  $igstamt1 = $igstamt1 + $grossamount[$i] * $tytax[$i] /100 ;
}
else if($rowsled['lstate']==99)
{

 $cgstamt2=0;
   $sgstamt2=0;
  $cgstamt1=0;
  $sgstamt1=0;
  $igstamt2 = 0 ;
  $igstamt1 = 0 ;


}
 else
 {
   $sgstamt2 = $grossamount[$i] * $tytax[$i] /200 ;
 $sgstamt1 = $sgstamt1 + $sgstamt2 ;

$cgstamt2 = $grossamount[$i] * $tytax[$i] /200 ;
$cgstamt1 = $cgstamt1 + $cgstamt2 ;


$igstamt2 =  $sgstamt2 + $cgstamt2 ;
$igstamt1 = $igstamt1 + $sgstamt2 + $cgstamt2 ;
 }
 $cgstamt2=$igstamt2/2;
 $sgstamt2=$cgstamt2;

 if($salerate[$i] != '')
{ 
 $sql2 = "INSERT INTO cpodet (pid,ibarcode,icode,qty, uomid ,irate,amt,discper,discamt, igstamt, cgstamt,sgstamt,tamt, netamt,brid,yrid, `itemid`,adate,tottax,`quotrate`,`taxtype`,`cess`,`lnotes`) VALUES ('$pid','$bcode[$i]','$code[$i]','$qty[$i]','$unitmode[$i]','$salerate[$i]','$amount[$i]','$disc[$i]','$discamt[$i]','$igstamt2','$cgstamt2','$sgstamt2','$grossamount[$i]','$netamt1[$i]','$branch','$finyr','$itemid[$i]','$servertime','$taxable[$i]','$quotrate[$i]','$tytax[$i]','$cess[$i]','$lnotes[$i]')" ;
$connect->exec($sql2);

}


}
 
 
 $sql="UPDATE `branch` SET `cpono` = '$invoiceno' WHERE `branch`.`id` = $branch;";
$connect->exec($sql);
$sqll="UPDATE `branchfinsrno` SET `cpono`  = '$invoiceno' WHERE `brid` = '$branch' AND finid = '".$_SESSION['finid']."'";
$connect->exec($sqll);
 
 $sql="UPDATE `cpo` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `cpo`.`id` = $pid;";
$connect->exec($sql);

$sql="UPDATE `accledger` SET `phoneno` = '$contactno' , address = '$address' WHERE `accledger`.`lid` = $custid;";
$connect->exec($sql);
//echo $pid;

$dta=[];
$dta['id']=$pid;
$dta['invoiceno']=$invoiceno101;
echo json_encode($dta);
    exit;

}



?>