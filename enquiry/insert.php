<?php

include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
session_start();
$roleid =$_SESSION['role_id'];
$usrid=$_SESSION['userid'];

 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {  
$branch=$_SESSION['branch'];
}

$finyr=$_SESSION['finid'];
$role_id=$_SESSION['role_id'];

$type_of_enq = $_REQUEST['type_of_enq'];

$enqtype = $_REQUEST['enqtype'];
$enqstatus= $_REQUEST['enqstatus'];
$taxtype = $_REQUEST['taxtype'];
$invoiceno101=$_REQUEST['invoiceno1'];
$idnoo=$_REQUEST['idnoo'];
$invoiceno = trim($_REQUEST['invoiceno']);
$custname = $_REQUEST['custname'];
$smt = $connect->prepare("SELECT lid FROM `accledger` where name='$custname'" );
$smt->execute();
$custid= $smt->fetchAll();
$custid=$custid[0]['lid'];
$employee= $_REQUEST['employee'];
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
$mop =  $_REQUEST['payment'];
//$crdays = $_REQUEST['crdays'];
$remarks = $_REQUEST['remarks'];
$grosstotal =  $_REQUEST['grosstotal'];
$totalamt1 = $_REQUEST['totalamt1'];
$tdamount = $_REQUEST['tdamount'];
$odamt = $_REQUEST['odamt'];
$oaamount = $_REQUEST['oaamount'];
$netamt = $_REQUEST['netamount'];
$rcvamt = $_REQUEST['rcvamt'];
$netamt_1 =  $_REQUEST['netamt1'];

$oadesc = $_REQUEST['oadesc'];
$oddesc = $_REQUEST['oddesc'];
$cardno = $_REQUEST['cardno'];
$crcard = $_REQUEST['cardname'];

$contactno=$_REQUEST['contactno'];
$enqby = $_SESSION['username'];
$enqattby = $_SESSION['userid'];

$saletype = $_REQUEST['saletype'];

$totqty = $_REQUEST['totqty'];
$sterms = $_REQUEST['sterms'];
$totaltaxable= $_REQUEST['totaltaxable'];
//$balamt = $netamt - $rcvamt  ;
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

$sele_query="SELECT * FROM enq WHERE id='$idnoo'";

$query = $connect->prepare($sele_query);
$result=$query->execute();
$entno_fetch= $query->fetchAll();  

if(!empty($entno_fetch))
{

 $sql="UPDATE `enq` SET `enqtype`='$enqtype', `enqno`='$invoiceno101',  `acid`= '$acid', `acadd`='$address', `acphno`='$contactno', `enqby`='$enqby', `enqattby`='$enqattby',`tgamt`='$grosstotal',
    `enqstatus`='$enqstatus', `usrid`= '$usrid', `brid`='$branch', `yrid`='$finyr', `adate`='$servertime', `tqty`='$totqty', `sterms`='$sterms', `remarks`='$remarks', `filename`='$newFileName',
    `tamt`='$totalamt1',`netamt`='$netamt_1', `tcond`='$tcond',`totcess`='$totcess' WHERE  `id`='$idnoo'";

$connect->exec($sql);
$query2 = $connect->prepare($sql);
$result2=$query2->execute();
$sele_ = $connect->prepare("SELECT id FROM enq WHERE `id`='$idnoo'");
$sele_->execute();
$row_ = $sele_->fetch(PDO::FETCH_ASSOC);
$barcode = $_REQUEST['barcode'];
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
$lnotes = $_REQUEST['lnotes'];
$enqby =  $_REQUEST['enqby'];
$quotrate=$_REQUEST['enqrate'];
$unitmode = $_REQUEST['unitmode'];
$tytax = $_REQUEST['tytax'];
$sele_sta="SELECT lstate from accledger where lid='$acid'";
$smt_led1 = $connect->prepare($sele_sta);
$smt_led1->execute();
$rowsled1 = $smt_led1->fetch(PDO::FETCH_ASSOC);
$sgstamt1 = 0;
$cgstamt1 = 0;
$igstamt1 = 0;
  date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
$sele_id="SELECT id from enqdet WHERE pid='$row_[id]'";
$sele_ids = $connect->prepare($sele_id);
$sele_ids->execute();
$rows_id = $sele_ids->fetchAll();
$cout=count($rows_id);

 $c="0";
$datas=array();
   for($k=0;$k<count($saldetid);$k++)
   {
       $c.=",".$saldetid[$k];
       $datas[]=$saldetid[$k];    
   }  


for($i=0;$i<count($datas);$i++)
{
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



 if($salerate[$i] != ''  && $itemid[$i]>0)
{ 
  


$sql23 = "UPDATE enqdet SET ibarcode='$bcode[$i]',icode='$code[$i]',qty='$qty[$i]',uomid='$unitmode[$i]' ,irate='$salerate[$i]', `enqrate`='$quotrate[$i]', amt='$amount[$i]',discper='$disc[$i]',discamt='$discamt[$i]', igstamt='$taxable[$i]', cgstamt='$cgstamt2',sgstamt='$sgstamt2',tamt='$grossamount[$i]',netamt='$netamt1[$i]',brid='$branch',yrid='$finyr', `itemid`='$itemid[$i]', `adate`='$servertime',tottax='$taxable[$i]',`taxtype`='$tytax[$i]',`cess`='$cess[$i]',lnotes='$lnotes[$i]' WHERE `id`=".$datas[$i]." " ;

        
$query23 = $connect->prepare($sql23);
$result23=$query23->execute();

 $sql4="UPDATE `enq` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `id`=".$idnoo."";
$connect->exec($sql4);

$sql="UPDATE `accledger` SET `phoneno` = '$contactno' , address = '$address' WHERE `accledger`.`lid` = $custid;";
$connect->exec($sql);
}
  }
}
for($i=0;$i<count($qty) ; $i++)
{
 if($saldetid[$i]=="")
 {
  $j=$i;

  if($rowsled1['lstate']!=13 OR $rowsled1['lstate']=='')
{
  $cgstamt2=0;
 $sgstamt2=0;
  $cgstamt1=0;
  $sgstamt1=0;
  $igstamt2 = $grossamount[$j] * $tytax[$j] /100 ;
  $igstamt1 = $igstamt1 + $grossamount[$j] * $tytax[$j] /100 ;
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

   $sgstamt2 = $grossamount[$j] * $tytax[$j] /200 ;
 $sgstamt1 = $sgstamt1 + $sgstamt2 ;
//echo $sgstamt1;
$cgstamt2 = $grossamount[$j] * $tytax[$j] /200 ;
$cgstamt1 = $cgstamt1 + $cgstamt2 ;


$igstamt2 =  $sgstamt2 + $cgstamt2 ;
$igstamt1 = $igstamt1 + $sgstamt2 + $cgstamt2 ;
 }
 $cgstamt2=$igstamt2/2;
 $sgstamt2=$cgstamt2;
 if($itemid[$j]>0)
 {
 $sql22 = "INSERT INTO enqdet(pid,ibarcode,icode,qty, uomid ,irate, enqrate,amt,discper,discamt, igstamt, cgstamt,sgstamt,tamt,netamt,brid,yrid, itemid,adate,tottax,taxtype,cess,lnotes) VALUES ('$idnoo','$bcode[$j]','$code[$j]','$qty[$j]','$unitmode[$j]','$salerate[$j]', '$quotrate[$j]', '$amount[$j]','$disc[$j]','$discamt[$j]','$igstamt2','$cgstamt2','$sgstamt2','$grossamount[$j]','$netamt1[$j]','$branch','$finyr','$itemid[$j]','$servertime','$taxable[$j]','$tytax[$j]','$cess[$j]','$lnotes[$j]')" ;
$connect->exec($sql22);
}
// $sql25="UPDATE `mst_item` SET `qoh` = `qoh` -  '$qty[$j]'  WHERE `mst_item`.`branch_id` = $branch and id='$itemid[$j]';";
//$connect->exec($sql25);
 $sql4="UPDATE `enq` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `id`=".$idnoo."";
$connect->exec($sql4);

$sql="UPDATE `accledger` SET `phoneno` = '$contactno' , address = '$address' WHERE `accledger`.`lid` = $custid;";
$connect->exec($sql);

 }

}




$dta=[];
$dta['id']=$idnoo;
$dta['invoiceno']=$invoiceno101;
echo json_encode($dta);
}


//insert
else
{
if($acid == 0)
{
$acid = $custid;
}
$sql="INSERT INTO `enq`(`enqtype`, `enqno`, `enqdt`, `acid`, `acadd`, `acphno`, `enqby`, `enqattby`, 
    `enqstatus`, `usrid`, `brid`, `yrid`, `adate`, `tqty`, `sterms`, `tamt`, `netamt`,remarks,filename, tcond,tgamt,`totcess`,`enqenttype`) VALUES('$enqtype','$invoiceno101','$currentdate', '$acid', '$address', 
    '$contactno', '$enqby', '$enqattby', '$enqstatus', '$usrid',  '$branch', '$finyr', '$servertime','$totqty', '$sterms', '$totalamt1', '$netamt_1', '$remarks', '$newFileName','$tcond','$grosstotal','$totcess','$type_of_enq')";

 $connect->exec($sql);
 $pid= $connect->lastInsertId();

$confrm =  $_REQUEST['confrm'];
if($confrm==1){
    $remlist='ENQ no. '.$enqno.' Name: '.$custname.', Ph.no. '.$contactno;
    $rsql="INSERT INTO `remindr`(`rdt`, `remfrom`, `remlist`, `rstatus`, `enqid`,`brid`,`uid`) VALUES('$servertime', 'ENQ','$remlist', '$enqstatus','$pid','$branch','$usrid')";
    $connect->exec($rsql);
}




$barcode = $_REQUEST['barcode'];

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
//print_r($itemid);
$quotrate=$_REQUEST['enqrate'];
$unitmode = $_REQUEST['unitmode'];
$cess = $_REQUEST['cess1'];
$tytax = $_REQUEST['tytax'];
$lnotes = $_REQUEST['lnotes'];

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

 if($salerate[$i] != '' && $itemid[$i]>0)
{ 
$sql2 = "INSERT INTO enqdet(pid,ibarcode,icode,qty, uomid ,irate, `enqrate`,amt,discper,discamt, igstamt, cgstamt,sgstamt,tamt,netamt,brid,yrid, `itemid`,adate,tottax,taxtype,cess,`lnotes`) VALUES ('$pid','$bcode[$i]','$code[$i]','$qty[$i]','$unitmode[$i]','$salerate[$i]', '$quotrate[$i]', '$amount[$i]','$disc[$i]','$discamt[$i]','$igstamt2','$cgstamt2','$sgstamt2','$grossamount[$i]','$netamt1[$i]','$branch','$finyr','$itemid[$i]','$servertime','$taxable[$i]','$tytax[$i]','$cess[$i]','$lnotes[$i]')" ;
    //echo $sql2;
$connect->exec($sql2);

}


}
 
 
$sqll="UPDATE `branch` SET `branch`.`enqno`  = '$invoiceno' WHERE `branch`.`id` = $branch;";
 //echo $sql;
$connect->exec($sqll);
$sqll="UPDATE `branchfinsrno` SET `enqno`  = '$invoiceno' WHERE `brid` = '$branch' AND finid = '".$_SESSION['finid']."'";
$connect->exec($sqll);
 
 $sqll="UPDATE `enq` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `enq`.`id` = $pid;";
$connect->exec($sqll);

$sqll="UPDATE `accledger` SET `phoneno` = '$contactno' , address = '$address' WHERE `accledger`.`lid` = $acid;";
$connect->exec($sqll);
//echo $pid;

$dta=[];
$dta['id']=$pid;
$dta['invoiceno']=$invoiceno101;
 echo json_encode($dta);

    exit;

}

?>