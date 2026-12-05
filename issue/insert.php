<?php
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

$taxtype = $_REQUEST['taxtype'];
$no=$_REQUEST['invoiceno'];
$invoiceno = trim($_REQUEST['invoiceno']);
$custname = $_REQUEST['custname'];
$smt = $connect->prepare("SELECT lid FROM `accledger` where name='$custname'" );
$smt->execute();
$custid= $smt->fetchAll();
$custid=$custid[0][lid];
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
//$balamt = $_REQUEST['balamt'];
$oadesc = $_REQUEST['oadesc'];
$oddesc = $_REQUEST['oddesc'];
$cardno = $_REQUEST['cardno'];
$crcard = $_REQUEST['cardname'];
//$crdays = $_REQUEST['crdays'];
//$duedate = $_REQUEST['duedate'];
$saletype = $_REQUEST['saletype'];
$totqty = $_REQUEST['totqty'];
$sterms = $_REQUEST['sterms'];
$totaltaxable= $_REQUEST['totaltaxable'];
//$balamt = $netamt - $rcvamt  ;
$totaldiscountamt =  $_REQUEST['totaldiscountamt'];
$discoverer =  $_REQUEST['discountper'];
$transport_no = $_REQUEST['transno'];
$docno = $_REQUEST['docno'];
$docdate = $_REQUEST['docdate'];
$fbrid = $_REQUEST['fbrid'];
$docdate  = date('Y-m-d', strtotime($docdate));
$cess_1=$_REQUEST['cess_1'];

$acid = $_REQUEST['acid'];

if($acid == 0)
{
$acid = $custid;
}
$sele_query="SELECT * FROM isu WHERE id=".$idnoo."";

$query = $connect->prepare($sele_query);
$result=$query->execute();
 $entno_fetch= $query->fetchAll();  

if($entno_fetch)
{
  $sql="UPDATE isu SET `edt`='$currentdate',`docno`='$docno',`docdt`='$docdate',`etype`='$taxtype',`acid`='$acid',`tbrid`='$fbrid',`acadd`='$address',`acphno`='$contactno',`tamt`='$totalamt1',`tqty`='$totqty',`tdamt`='$tdamount',`tgamt`='$grosstotal',`docdiscper`='$discoverer',`docdiscamt`='$totaldiscountamt',`odamt`='$odamt',`oaamt`='$oaamount',`netamt`='$netamt',`empid`='$employee',`lnotes`='$remarks',`brid`='$branch',`yrid`='$finyr',`transno`='$transport_no',`oadesc`='$oadesc',`oddesc`='$oddesc',`usrid`='$role_id',`adate`='$servertime',`pterms`='$sterms', `totcess`='$cess_1' WHERE `id`=".$idnoo." ";
  $connect->exec($sql);
$query2 = $connect->prepare($sql);
$result2=$query2->execute();
  $sele_ = $connect->prepare("SELECT id FROM isu WHERE `id`=".$idnoo." ");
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

$cess=$_REQUEST['cess1'];
$idnoo=$_REQUEST['idnoo'];


$mainunit = $_REQUEST['mainunit'];
$bcode = $_REQUEST['bcode'];
$SGST = $_REQUEST['sgst'];
$cgst = $_REQUEST['cgst'];
$netamt1 = $_REQUEST['ptotal'];
$taxable = $_REQUEST['taxable'];
$itemid =  $_REQUEST['itemid'];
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
$sele_id="SELECT id from isudet WHERE pid=".$row_['id']."";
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

   $select_qoh="SELECT isudet.qty,isudet.icode,mst_item.code,mst_item.qoh FROM isudet INNER JOIN mst_item ON isudet.icode=mst_item.code WHERE isudet.id NOT IN(".$c.") AND isudet.pid=".$idnoo."";
  
    $for_up = $connect->prepare($select_qoh);
    $for_up->execute();
  
   $res_up1 = $for_up->fetchAll();
  
  foreach ($res_up1 as $resu) {
       $quoh=$resu['qoh']+$resu['qty'];
       $cd1=$resu['code'];
       $cd2=$resu['icode'];

         $update_mst="UPDATE mst_item SET qoh=$quoh WHERE code=$cd2";
         $update_mst1 = $connect->prepare($update_mst);
   $update_mst1->execute();

    # code...
  }





       $del="DELETE FROM isudet WHERE id NOT IN(".$c.") AND pid=".$idnoo."";
     $connect->exec($del);
$delet = $connect->prepare($del);
$res_dele=$delet->execute();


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
 if($salerate[$i] != '')
{ 

   $sele_qty="SELECT icode,qty FROM isudet WHERE `id`=".$datas[$i]."";
  $sele_item = $connect->prepare($sele_qty);
$sele_item->execute();
$rows_item = $sele_item->fetchAll();




foreach ($rows_item as $item) {
  # code...
$quantity=0;

if($item['icode']==$code[$i] && $item['qty']!=$qty[$i])
{

  switch ($item['qty']) {
    case $item['qty']<$qty[$i]:
      $quantity=$item['qty']-$qty[$i];
      break;

      case $item['qty']>$qty[$i]:
      $quantity=$item['qty']-$qty[$i];
      break;
    
    default:
      $quantity=0;
      break;
  }

  $sele_mst="SELECT qoh FROM mst_item WHERE code=".$item['icode']."";
  $sele_mstitm = $connect->prepare($sele_mst);
  $sele_mstitm->execute();
  $rows_mst = $sele_mstitm->fetchAll();

     foreach ($rows_mst as $mst) {
         $up_item=$mst['qoh']+$quantity;
       

    }
   $up_mstitm="UPDATE mst_item SET qoh=".$up_item." WHERE code=".$item['icode']."";
   $up_mstitem = $connect->prepare($up_mstitm);
   $up_mstitem->execute();




}

else if($item['icode']!=$code[$i])
{


    $sele_mst="SELECT qoh FROM mst_item WHERE code=".$code[$i]."";
  $sele_mstitm = $connect->prepare($sele_mst);
  $sele_mstitm->execute();
  $rows_mst = $sele_mstitm->fetchAll();
  foreach ($rows_mst as $mst) {
         $up_item=$mst['qoh']-$qty[$i];
       

    }
   $up_mstitm="UPDATE mst_item SET qoh=".$up_item." WHERE code=".$code[$i]."";
   $up_mstitem = $connect->prepare($up_mstitm);
   $up_mstitem->execute();



}
}











$sql23 = "UPDATE isudet SET `ibarcode`='$bcode[$i]',`icode`='$code[$i]',`qty`='$qty[$i]',`uomid`='$mainunit[$i]' ,`irate`='$salerate[$i]',`amt`='$amount[$i]',`discper`='$disc[$i]',`discamt`='$discamt[$i]', `igstamt`='$igstamt2', `cgstamt`='$cgstamt2',`sgstamt`='$sgstamt2',`tamt`='$grossamount[$i]',`netamt`='$netamt1[$i]',`brid`='$branch',`yrid`='$finyr',`tottax`='$taxable[$i]',`itemid`='$itemid[$i]',`adate`='$servertime',`userid`='$roleid',`taxtype`='$tytax[$i]',`cess`='$cess[$i]' WHERE  `id`=".$datas[$i]." " ;
$query23 = $connect->prepare($sql23);
$result23=$query23->execute();

 $sql4="UPDATE `isu` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `id`=".$idnoo."";
$connect->exec($sql4);

$sql="UPDATE `accledger` SET `phoneno` = '$mobileno' , address = '$address' WHERE `accledger`.`lid` = $custid;";
$connect->exec($sql);
//$i++;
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
$cgstamt2 = $grossamount[$j] * $tytax[$j] /200 ;
$cgstamt1 = $cgstamt1 + $cgstamt2 ;


$igstamt2 =  $sgstamt2 + $cgstamt2 ;
$igstamt1 = $igstamt1 + $sgstamt2 + $cgstamt2 ;
 }
 $cgstamt2=$igstamt2/2;
 $sgstamt2=$cgstamt2;

$sql22 = "INSERT INTO isudet(pid,ibarcode,icode,qty,uomid ,irate,amt,discper,discamt, igstamt, cgstamt,sgstamt,tamt,netamt,brid,yrid,tottax,itemid,adate,userid,taxtype,cess) VALUES (".$row_['id'].",'$bcode[$j]','$code[$j]','$qty[$j]', '$mainunit[$j]','$salerate[$j]','$amount[$j]','$disc[$j]','$discamt[$j]','$igstamt2','$cgstamt2','$sgstamt2','$grossamount[$j]','$netamt1[$j]','$branch','$finyr','$taxable[$j]','$itemid[$j]','$servertime',$roleid,'$tytax[$j]','$cess[$j]') " ;
$connect->exec($sql22);
 
$sql25="UPDATE `mst_item` SET `qoh` = `qoh` -  '$qty[$j]'  WHERE `mst_item`.`branch_id` = $branch and id='$itemid[$j]';";
$connect->exec($sql25);
 $sql4="UPDATE `isu` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `id`=".$idnoo."";
$connect->exec($sql4);

$sql="UPDATE `accledger` SET `phoneno` = '$mobileno' , address = '$address' WHERE `accledger`.`lid` = $custid;";
$connect->exec($sql);



}

}


$dta=[];
$dta['id']=$no;
//$dta['invoiceno']=$invoiceno;
 echo json_encode($dta);

}
else
{
  

if($acid == 0)
{
$acid = $custid;
}

$sql = "INSERT INTO  isu (entno,edt,docno,docdt,etype,acid,tbrid, acadd,acphno,tamt, tqty ,tdamt,tgamt,docdiscper,docdiscamt,odamt,oaamt,netamt,empid,lnotes	,brid,yrid,transno,oadesc,oddesc,usrid,adate,pterms,totcess) values
('$invoiceno','$currentdate','$docno','$docdate','$taxtype','$acid','$fbrid','$address','$contactno','$totalamt1','$totqty','$tdamount','$grosstotal','$discoverer','$totaldiscountamt','$odamt','$oaamount','$netamt','$employee','$remarks','$branch','$finyr','$transport_no','$oadesc','$oddesc','$role_id','$servertime','$sterms','$cess_1')";
 $connect->exec($sql);

 
 $pid= $connect->lastInsertId();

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
$sql2 = "INSERT INTO isudet(pid,ibarcode,icode,qty,uomid ,irate,amt,discper,discamt, igstamt, cgstamt,sgstamt,tamt,netamt,brid,yrid,tottax,itemid,adate,userid,taxtype,cess) VALUES ('$pid','$bcode[$i]','$code[$i]','$qty[$i]', '$mainunit[$i]','$salerate[$i]','$amount[$i]','$disc[$i]','$discamt[$i]','$igstamt2','$cgstamt2','$sgstamt2','$grossamount[$i]','$netamt1[$i]','$branch','$finyr','$taxable[$i]','$itemid[$i]','$servertime',$roleid,'$tytax[$i]','$cess[$i]') " ;
$connect->exec($sql2);

$sql="UPDATE `mst_item` SET `qoh` = `qoh` -  '$qty[$i]'  WHERE `mst_item`.`branch_id` = $branch and id='$itemid[$i]';";
 $connect->exec($sql);
 }


}


 $sql="UPDATE `branch` SET `ono` = '$invoiceno' WHERE `branch`.`id` = $branch;";
$connect->exec($sql);
 
 $sql="UPDATE `isu` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `isu`.`id` = $pid;";
$connect->exec($sql);

$sql="UPDATE `accledger` SET `phoneno` = '$mobileno' , address = '$address' WHERE `accledger`.`lid` = $custid;";
$connect->exec($sql);

$dta=[];
$dta['id']=$pid;
$dta['invoiceno']=$invoiceno;
 echo json_encode($dta);
    exit;

}


?>