<?php
session_start();
include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 

$roleid =$_SESSION['role_id'];
$finid= $_SESSION['finid'];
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
$idnoo=$_REQUEST['idnoo'];
$tcond=$_REQUEST['tcond'];

$finyr=$_SESSION['finid'];
$role_id=$_SESSION['role_id'];
$taxtype = $_REQUEST['taxtype'];
$taxtype_edit = $_REQUEST['taxtype_edit'];
$inv_numbr = trim($_REQUEST['invoiceno1']);
$invoiceno = trim($_REQUEST['invoiceno']);
$invno = $invoiceno;
$sprfx = trim($_REQUEST['invoiceno1']);
$custname = $_REQUEST['custname'];
$smt = $connect->prepare("SELECT lid FROM `accledger` where name='$custname'" );
$smt->execute();
$custid= $smt->fetchAll();
$custid=$custid[0]['lid'];
$usrid = $employee= $_SESSION['userid'];

$transno= $_REQUEST['transno'];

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
$delvby = $_REQUEST['delvby'];
$recvby = $_REQUEST['recvby'];
$crdays = $_REQUEST['crdays'];

$totqty = $_REQUEST['totqty'];
//echo $totqty;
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
$smt_led = $connect->prepare("SELECT lstate from accledger where lid='$acid'");
$smt_led->execute();
$rowsled = $smt_led->fetch(PDO::FETCH_ASSOC);


$ordtype=$_REQUEST['order_type'];
$ordid=$_REQUEST['order_id'];
$qtnid=$_REQUEST['qtnid'];

$cess_1=$_REQUEST['cess_1'];

$oataxtype =  $_REQUEST['oataxtype']!=""?$_REQUEST['oataxtype']:0;
$odtaxtype =  $_REQUEST['odtaxtype']!=""?$_REQUEST['odtaxtype']:0;

$smt_oa = $connect->prepare("SELECT id, gid, gval1 from genopt where glist='taxtype' AND id='".$oataxtype."'");
$smt_oa->execute();
$rowsoa = $smt_oa->fetch(PDO::FETCH_ASSOC);
$oataxval = $rowsoa['gval1']!=""?$rowsoa['gval1']:0;

$smt_od = $connect->prepare("SELECT id, gid, gval1 from genopt where glist='taxtype' AND id='".$odtaxtype."'");
$smt_od->execute();
$rowsod = $smt_od->fetch(PDO::FETCH_ASSOC);
$odtaxval = $rowsod['gval1']!=""?$rowsod['gval1']:0;


     $invidno = 0;
     $smt5 = $connect->prepare("SELECT entno FROM `sal` where entno='$invoiceno' and netamt= '$netamt'");
     $smt5->execute();
     $invid= $smt5->fetchAll();
     $invidno=$invid[0]['entno'];
    $smt_sno = $connect->prepare("SELECT sno, sprfx FROM `branch` where id='$branch '" );
    //echo "SELECT sno FROM ` branch` where id='$branch '" ;
    //die();
    $smt_sno->execute();
    $rowsno = $smt_sno->fetch(PDO::FETCH_ASSOC);
    $sno=$rowsno['sno'];
    $sinv=$sno+1;
    if($sinv!=$invoiceno){
        // $invoiceno=$sinv;
        $sprfx=$rowsno['sprfx'];
    }


    $sql_fetch=$connect->prepare("SELECT * FROM sal WHERE id='".$idnoo."'");
   $sql_fetch->execute();
  $sql_res = $sql_fetch->fetch(PDO::FETCH_ASSOC);
  if($_REQUEST['f']==2)
{

     
     $sql_up="UPDATE sal SET `edate`='$currentdate',`acid`='$acid',`acadd`='$address',`acphno`='$contactno',`paymode`='$mop',`lnotes`='$remarks',`tgamt`='$grosstotal',`tamt`='$totalamt1',`tdamt`='$tdamount',`odamt`='$odamt',`oaamt`='$oaamount',`netamt`='$netamt',`rcvamt`='$rcvamt',`balamt`='$balamt',`empid`='$employee',`oadesc`='$oadesc',`oddesc`='$oddesc',`transno`='$transno',`delvby`='$delvby',`recvby`='$recvby',`usrid`='$usrid',`crdays`='$crdays',`duedate`='$duedate',`brid`='$branch',`yrid`='$finyr',`tqty`='$totqty',`docdiscamt`='$totaldiscountamt',`docdiscper`='$discoverer',`adate`='$servertime',`sterms`='$sterms',`ordtype`='$ordtype',`ordid`='$ordid',`qtnid`='$qtnid',`tcond`='$tcond',`oataxtype`='$oataxtype',`odtaxtype`='$odtaxtype',`oataxval`='$oataxval',`odtaxval`='$odtaxval',`totcess`='$cess_1' WHERE `id`='".$idnoo."'";
   

      $connect->exec($sql_up);

      // $query_up = $connect->prepare($sql);
      // $result_up=$query_up->execute();

      $sele_ = $connect->prepare("SELECT id FROM sal WHERE `id`='".$idnoo."'");


      $sele_->execute();
      $row_ = $sele_->fetch(PDO::FETCH_ASSOC);


$barcode = $_REQUEST['barcode'];
$lnotes = $_REQUEST['lnotes'];
$code = $_REQUEST['code'];
//print_r($code);
$qty = $_REQUEST['qty'];
$saldetid=$_REQUEST['saldetid'];

$salerate = $_REQUEST['enqrate'];    
$amount = $_REQUEST['amount'];
$grossamount = $_REQUEST['grossamount'];
//print_r($grossamount);

$disc = $_REQUEST['disc'];
$discamt = $_REQUEST['discamt'];
$ptotal = $_REQUEST['ptotal'];
$mainunit = $_REQUEST['mainunit'];
$bcode = $_REQUEST['bcode'];
//print_r($bcode);
$SGST = $_REQUEST['sgst'];
$cgst = $_REQUEST['cgst'];
$netamt1 = $_REQUEST['ptotal'];
//print_r($netamt1);
$taxable = $_REQUEST['taxable'];
$tytax = $_REQUEST['tytax']!=""?$_REQUEST['tytax']:0;
$itemid =  $_REQUEST['itemid'];
$cess=$_REQUEST['cess1'];
$idnoo=$_REQUEST['idnoo'];



$sgstamt1 = 0;
$cgstamt1 = 0;
$igstamt1 = 0;

$netamtsal = 0;
$tqtysal=0;
$totsal=0;


date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 

$sele_id="SELECT id from saldet WHERE pid=".$row_['id']."";
//echo $sele_id;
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

 
   $select_qoh="SELECT saldet.qty,saldet.icode,mst_item.code,mst_item.qoh FROM saldet INNER JOIN mst_item ON saldet.icode=mst_item.code WHERE saldet.id NOT IN(".$c.") AND saldet.pid='$idnoo'";

    $for_up = $connect->prepare($select_qoh); 
   $res_up1 = $for_up->fetchAll();
 
  foreach ($res_up1 as $resu) {

       $quoh=$resu['qoh']+$resu['qty'];
       $cd1=$resu['code'];
       $cd2=$resu['icode'];

       if($taxtype!='553' || $taxtype!='561')
       {
         $update_mst="UPDATE mst_item SET qoh=$quoh WHERE code=$cd2";
         //echo $update_mst;
         $update_mst1 = $connect->prepare($update_mst);
   $update_mst1->execute();
       }

  }

 //print_r($datas);
     //   $del="DELETE FROM saldet WHERE id NOT IN(".$c.") AND pid=".$idnoo."";

     // $connect->exec($del);





 // echo "hii";

for($i=0;$i<=count($datas);$i++)
{
  //echo $datas[$i];
  if($datas[$i])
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
//echo $sgstamt1;
$cgstamt2 = $grossamount[$i] * $tytax[$i] /200 ;
$cgstamt1 = $cgstamt1 + $cgstamt2 ;


$igstamt2 =  $sgstamt2 + $cgstamt2 ;
$igstamt1 = $igstamt1 + $sgstamt2 + $cgstamt2 ;
 }
 $cgstamt2=$igstamt2/2;
 $sgstamt2=$cgstamt2;



 if($salerate[$i] != '')
{ 

  $sele_qty="SELECT icode,qty FROM saldet WHERE `id`=".$datas[$i]."";
 // echo $sele_qty;
  $sele_item = $connect->prepare($sele_qty);
$sele_item->execute();
$rows_item = $sele_item->fetchAll();

foreach ($rows_item as $item) {
  # code...
$quantity=0;

if($item['icode']==$bcode[$i] && $item['qty']!=$qty[$i])
{//echo $item['qty'];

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
  //echo $quantity;

  $sele_mst="SELECT qoh FROM mst_item WHERE code=".$item['icode']."";
  $sele_mstitm = $connect->prepare($sele_mst);
  $sele_mstitm->execute();
  $rows_mst = $sele_mstitm->fetchAll();
//  print_r($rows_mst);

     foreach ($rows_mst as $mst) {
         $up_item=$mst['qoh']+$quantity;
       

    }
   // echo $up_item;
    if($taxtype!='553' || $taxtype!='561')
    {
   $up_mstitm="UPDATE mst_item SET qoh=".$up_item." WHERE code=".$item['icode']."";
   //echo $up_mstitm; 
   $up_mstitem = $connect->prepare($up_mstitm);
   $up_mstitem->execute();
}
}

else if($item['icode']!=$code[$i])
{


    $sele_mst="SELECT qoh FROM mst_item WHERE code=".$code[$i]."";
    //echo $sele_mst;
  $sele_mstitm = $connect->prepare($sele_mst);
  $sele_mstitm->execute();
  $rows_mst = $sele_mstitm->fetchAll();
  foreach ($rows_mst as $mst) {
         $up_item=$mst['qoh']-$qty[$i];
       

    }
    if($taxtype!='553' || $taxtype!='561')
    {
   $up_mstitm="UPDATE mst_item SET qoh=".$up_item." WHERE code=".$code[$i]."";
  // echo $up_mstitm; 
   $up_mstitem = $connect->prepare($up_mstitm);
   $up_mstitem->execute();
}


}
}

$sql23 = "UPDATE saldet SET `ibarcode`='$bcode[$i]',`icode`='$bcode[$i]',`qty`='$qty[$i]',`uomid`='$mainunit[$i]' ,`irate`='$salerate[$i]',`amt`='$amount[$i]',`discper`='$disc[$i]',`discamt`='$discamt[$i]', `igstamt`='$igstamt2', `cgstamt`='$cgstamt2',`sgstamt`='$sgstamt2',`tamt`='$grossamount[$i]',`netamt`='$netamt1[$i]',`brid`='$branch',`yrid`='$finyr',`tottax`='$taxable[$i]',`itemid`='$itemid[$i]',`adate`='$servertime',`taxtype`='$tytax[$i]' ,`cess`='$cess[$i]',`lnotes`='$lnotes[$i]' WHERE  `id`=".$datas[$i]." " ; 

$query23 = $connect->prepare($sql23);
// echo $sql23;
$result23=$query23->execute();
for($k=0;$k<$qty[$i];$k++)
          {
          $generated = $_REQUEST['text_'.$code[$i].$k];
          if(!empty($generated))
          {
$query = "UPDATE mst_item_serials SET salid=NULL, sdt=NULL WHERE ItemID='$itemid[$i]'";
  $statement = $connect->prepare($query);
  $statement->execute();
}
}

for($k=0;$k<$qty[$i];$k++)
          {
          $generated = $_REQUEST['text_'.$code[$i].$k];
          if(!empty($generated))
          {
          $sql_serials = "UPDATE mst_item_serials SET sdt = '$currentdate', salid= '$idnoo' WHERE ItemID = '$itemid[$i]' AND serial_no='$generated'";
          $connect->exec($sql_serials);
      
          }
          }

 $sql4="UPDATE `sal` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `id`=".$idnoo."";
 //echo $sql4;
$connect->exec($sql4);

$sql="UPDATE `accledger` SET `mobileno` = '$contactno' , address = '$address' WHERE `accledger`.`lid` = $acid;";
$connect->exec($sql);
}
   
   }
 }



for($i=0;$i<count($qty) ; $i++)
{
   //echo $rowsled['lstate'];
  // echo "hii";
  if($saldetid[$i]=="")
{
  $j=$i;

if($rowsled['lstate']!=13 OR $rowsled['lstate']=='')
{
  $cgstamt2=0;
 $sgstamt2=0;
  $cgstamt1=0;
  $sgstamt1=0;
  $igstamt2 = $grossamount[$j] * $tytax[$j] /100 ;
  $igstamt1 = $igstamt1 + $grossamount[$j] * $tytax[$j] /100 ;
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

   $sgstamt2 = $grossamount[$j] * $tytax[$j] /200 ;
 $sgstamt1 = $sgstamt1 + $sgstamt2 ;
$cgstamt2 = $grossamount[$j] * $tytax[$j] /200 ;
$cgstamt1 = $cgstamt1 + $cgstamt2 ;


$igstamt2 =  $sgstamt2 + $cgstamt2 ;
$igstamt1 = $igstamt1 + $sgstamt2 + $cgstamt2 ;

 }
 $cgstamt2=$igstamt2/2;
 $sgstamt2=$cgstamt2;
$sql22 = "INSERT INTO saldet(pid,ibarcode,icode,qty,uomid ,irate,amt,discper,discamt, igstamt, cgstamt,sgstamt,tamt,netamt,brid,yrid,pidorg,tottax,adate,itemid,taxtype,cess,lnotes) VALUES (".$row_['id'].",'$code[$j]','$code[$j]','$qty[$j]', '$mainunit[$j]','$salerate[$j]','$amount[$j]','$disc[$j]','$discamt[$j]','$igstamt2','$cgstamt2','$sgstamt2','$grossamount[$j]','$netamt1[$j]','$branch','$finid',".$row_['id'].",'$taxable[$j]','$servertime','$itemid[$j]','$tytax[$j]','$cess[$j]','$lnotes[$j]')";
  
$connect->exec($sql22);
for($k=0;$k<$qty[$j];$k++)
          {
          $generated = $_REQUEST['text_'.$code[$j].$k];
          if(!empty($generated))
          {
          $sql_serials = "UPDATE mst_item_serials SET sdt = '$currentdate', salid= '$idnoo' WHERE ItemID = '$itemid[$j]' AND serial_no='$generated'";
          $connect->exec($sql_serials);
      
          }
          }
        if($taxtype!='553'|| $taxtype!='561')
    {
$sql25="UPDATE `mst_item` SET `qoh` = `qoh` -  '$qty[$j]'  WHERE `mst_item`.`branch_id` = $branch and id='$itemid[$j]';";
$connect->exec($sql25);
}


 $sql4="UPDATE `sal` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `entno`=".$invno."";
 //echo $sql4;
$connect->exec($sql4);

$sql="UPDATE `accledger` SET `mobileno` = '$contactno' , address = '$address' WHERE `accledger`.`lid` = $custid;";
$connect->exec($sql);
}


}



$dta=[];
$dta['id']=$no;
$dta['pid'] = $row_['id'];
$dta['inv_numbr']= $inv_numbr;    
echo json_encode($dta);


  }
  else if($_REQUEST['c']==2)
{
     if($invidno == 0 ) 
    {
    $smt_sno = $connect->prepare("SELECT sno, sprfx FROM `branch` where id='$branch'" );
    $smt_sno->execute();
    $rowsno = $smt_sno->fetch(PDO::FETCH_ASSOC);
    $sno=$rowsno['sno'];
    $sinv=$sno+1;
    if($sinv!=$invoiceno){
        // $invoiceno=$sinv;
        $sprfx=$rowsno['sprfx'];
    }
    $smt_check = $connect->prepare("SELECT entno FROM `sal` where brid='$branch' AND entno='$inv_numbr'" );
    $smt_check->execute();
    $row_check = $smt_check->fetch(PDO::FETCH_ASSOC);
    if(empty($row_check))
    {
 $sql = "INSERT INTO sal (etype,entno, edate, acid, acadd, acphno ,paymode , lnotes,tgamt,tamt,tdamt,odamt,oaamt, netamt,rcvamt,balamt,empid,oadesc,oddesc,transno,delvby,recvby,usrid,crdays, duedate,brid,yrid,tqty,docdiscamt,docdiscper,adate,sterms,ordtype,ordid,qtnid, tcond,`oataxtype`, `odtaxtype`, `oataxval`, `odtaxval`,`totcess`)
  VALUES ('$taxtype','$inv_numbr','$currentdate', '$acid', '$address' ,'$contactno' ,'$mop' ,'$remarks', '$grosstotal', '$totalamt1','$tdamount','$odamt','$oaamount' ,'$netamt','$rcvamt','$balamt','$employee','$oadesc','$oddesc','$transno','$delvby','$recvby','$usrid','$crdays','$duedate','$branch','$finid','$totqty','$totaldiscountamt','$discoverer','$servertime','$sterms','$ordtype','$ordid','$qtnid','$tcond', '$oataxtype', '$odtaxtype', '$oataxval', '$odtaxval','$cess_1')";

 $connect->exec($sql);
$pid= $connect->lastInsertId();
if($mop==55 && $rcvamt>0)
{
$smt1 = $connect->prepare("SELECT rcpno from `branch` where id ='$branch'");
$smt1->execute(); 
$invl1 = $smt1->fetchAll();
$rcpno = $invl1[0]['rcpno'];
$rcpno = $rcpno+1;
$sql="INSERT INTO rcppay(edate, entno, etype, accid,narr,ramt, pamt, laccid, brid, usrid, salid, purid, docamt, docfrom, paymode, adate, balamt) VALUES
('$currentdate','$rcpno', '1', '$acid','cash received against Doc.No:".$sprfx."','$netamt', 0, '18', '$branch', '$usrid', '$invoiceno', 0,'$netamt','sal','$mop','$servertime','$balamt')";
  $connect->exec($sql);
  $rcppayid= $connect->lastInsertId();
  $sql2="UPDATE  branch SET rcpno='$rcpno' where id ='$branch'";
$connect->exec($sql2);
$sqll="UPDATE `branchfinsrno` SET `rcpono`  = '$rcpno' WHERE `brid` = '$branch' AND finid = '".$_SESSION['finid']."'";
$connect->exec($sqll);
$sql3="UPDATE  sal SET rcppayid='$rcppayid' where brid ='$branch' && entno='$invoiceno'";
$connect->exec($sql3);
$remlist='SALES no:'.$invoiceno.', Name: '.$custname.', Ph.no: '.$contactno.'';
$sql_rem="INSERT INTO `remindr`(`rdt`, `remfrom`, `remlist`, `rstatus`, `salid`,brid) VALUES ('$duedate','SALES','$remlist', '1','$pid','$branch')";
    //echo $sql;
    //exit;
    $connect->exec($sql_rem);
}
$barcode = $_REQUEST['barcode'];
$lnotes = $_REQUEST['lnotes'];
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
$tytax = $_REQUEST['tytax'];
$itemid =  $_REQUEST['itemid'];
$cess= $_REQUEST['cess1'];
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
 if($itemid[$i]>0)
 {
  // fqty and rcppayid doesnot have default value
$sql2 = "INSERT INTO saldet(pid,ibarcode,icode,qty,uomid ,irate,amt,discper,discamt, igstamt, cgstamt,sgstamt,tamt,netamt,brid,yrid,pidorg,tottax,adate,itemid,taxtype,cess,lnotes) VALUES ('$pid','$code[$i]','$code[$i]','$qty[$i]', '$mainunit[$i]','$salerate[$i]','$amount[$i]','$disc[$i]','$discamt[$i]','$igstamt2','$cgstamt2','$sgstamt2','$grossamount[$i]','$netamt1[$i]','$branch','$finyr','$pid','$taxable[$i]','$servertime','$itemid[$i]','$tytax[$i]','$cess[$i]','$lnotes[$i]')";
// echo $sql2;
$connect->exec($sql2);
for($k=0;$k<$qty[$i];$k++)
          {
          $generated = $_REQUEST['text_'.$code[$i].$k];
          if(!empty($generated))
          {
          $sql_serials = "UPDATE mst_item_serials SET sdt = '$currentdate', salid= '$pid' WHERE ItemID = '$itemid[$i]' AND serial_no='$generated'";
          $connect->exec($sql_serials);
      
          }
          }
}
if($taxtype!='553' || $taxtype!='561')
    {
$sql="UPDATE `mst_item` SET `qoh` = `qoh` -  '$qty[$i]'  WHERE `mst_item`.`branch_id` = $branch and id='$itemid[$i]';";
$connect->exec($sql);
}

$netamtsal = $netamtsal + $netamt1[$i]; 
$totsal = $totsal + $amount[$i]; 
$tqtysal = $tqtysal + $qty[$i];

}
 $mobileno=$_REQUEST['contactno'];
  $address=$_REQUEST['address'];
  if($taxtype!='553' || $taxtype!='561')    
 {

$sql="UPDATE `branch` SET `sno` = '$invoiceno' WHERE `branch`.`id` = $branch;";
$connect->exec($sql);
$sqll="UPDATE `branchfinsrno` SET `sno`  = '$invoiceno' WHERE `brid` = '$branch' AND finid = '".$_SESSION['finid']."'";
$connect->exec($sqll);
}
$sql="UPDATE `sal` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `sal`.`id` = $pid;";
$connect->exec($sql);

$sql="UPDATE `accledger` SET `mobileno` = '$mobileno' , address = '$address' WHERE `accledger`.`lid` = $custid;";
$connect->exec($sql);


if($netamtsal!=$netamt)
{
  $sql="UPDATE `sal` SET `netamt` = '$netamtsal' WHERE `sal`.`id` = $pid;";
  $connect->exec($sql);
}
if($tqtysal!=$totqty)
{
  $sql="UPDATE `sal` SET `tqty` = '$tqtysal' WHERE `sal`.`id` = $pid;";
  $connect->exec($sql);
}
if($totsal!=$totalamt1)
{
  $sql="UPDATE `sal` SET `tamt` = '$totsal' WHERE `sal`.`id` = $pid;";
  $connect->exec($sql);
}

$invoiceno=$sprfx.'/'.$invoiceno;

$dta=[];
$dta['pid'] = $pid;
$dta['invoiceno']=$invoiceno;
$dta['inv_numbr']= $inv_numbr;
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
$dta['pid']= $pid;
$dta['invoiceno']= $invoiceno;
$dta['inv_numbr']= $inv_numbr;    
echo json_encode($dta);
    exit;
}
  }
  }
 else
{
     if($invidno == 0 ) 
    {
    $smt_sno = $connect->prepare("SELECT sno, sprfx FROM `branch` where id='$branch'" );
    $smt_sno->execute();
    $rowsno = $smt_sno->fetch(PDO::FETCH_ASSOC);
    $sno=$rowsno['sno'];
    $sinv=$sno+1;
    if($sinv!=$invoiceno){
        // $invoiceno=$sinv;
        $sprfx=$rowsno['sprfx'];
    }
    $smt_check = $connect->prepare("SELECT entno FROM `sal` where brid='$branch' AND entno='$inv_numbr'" );
    $smt_check->execute();
    $row_check = $smt_check->fetch(PDO::FETCH_ASSOC);
    if(empty($row_check))
    {
  $sql = "INSERT INTO sal (etype,entno, edate, acid, acadd, acphno ,paymode , lnotes,tgamt,tamt,tdamt,odamt,oaamt, netamt,rcvamt,balamt,empid,oadesc,oddesc,transno,delvby,recvby,usrid,crdays, duedate,brid,yrid,tqty,docdiscamt,docdiscper,adate,sterms,ordtype,ordid,qtnid, tcond,`oataxtype`, `odtaxtype`, `oataxval`, `odtaxval`,`totcess`)
  VALUES ('$taxtype','$inv_numbr','$currentdate', '$acid', '$address' ,'$contactno' ,'$mop' ,'$remarks', '$grosstotal', '$totalamt1','$tdamount','$odamt','$oaamount' ,'$netamt','$rcvamt','$balamt','$employee','$oadesc','$oddesc','$transno','$delvby','$recvby','$usrid','$crdays','$duedate','$branch','$finid','$totqty','$totaldiscountamt','$discoverer','$servertime','$sterms','$ordtype','$ordid','$qtnid','$tcond', '$oataxtype', '$odtaxtype', '$oataxval', '$odtaxval','$cess_1')";
 $connect->exec($sql);
$pid= $connect->lastInsertId();
if($mop==55 && $rcvamt>0)
{
$smt1 = $connect->prepare("SELECT rcpno from `branch` where id ='$branch'");
$smt1->execute(); 
$invl1 = $smt1->fetchAll();
$rcpno = $invl1[0]['rcpno'];
$rcpno = $rcpno+1;
$sql="INSERT INTO rcppay(edate, entno, etype, accid,narr,ramt, pamt, laccid, brid, usrid, salid, purid, docamt, docfrom, paymode, adate, balamt) VALUES
('$currentdate','$rcpno', '1', '$acid','cash received against Doc.No:".$sprfx."','$netamt', 0, '18', '$branch', '$usrid', '$invoiceno', 0,'$netamt','sal','$mop','$servertime','$balamt')";
  $connect->exec($sql);
  $rcppayid= $connect->lastInsertId();
  $sql2="UPDATE  branch SET rcpno='$rcpno' where id ='$branch'";
$connect->exec($sql2);
$sqll="UPDATE `branchfinsrno` SET `rcpono`  = '$rcpno' WHERE `brid` = '$branch' AND finid = '".$_SESSION['finid']."'";
$connect->exec($sqll);
$sql3="UPDATE  sal SET rcppayid='$rcppayid' where brid ='$branch' && entno='$invoiceno'";
$connect->exec($sql3);
$remlist='SALES no:'.$invoiceno.', Name: '.$custname.', Ph.no: '.$contactno.'';
$sql_rem="INSERT INTO `remindr`(`rdt`, `remfrom`, `remlist`, `rstatus`, `salid`,brid) VALUES ('$duedate','SALES','$remlist', '1','$pid','$branch')";
    //echo $sql;
    //exit;
    $connect->exec($sql_rem);
}
$barcode = $_REQUEST['barcode'];
$lnotes = $_REQUEST['lnotes'];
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
$tytax = $_REQUEST['tytax'];
$itemid =  $_REQUEST['itemid'];
$cess= $_REQUEST['cess1'];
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
 if($itemid[$i]>0)
 {
  // fqty and rcppayid doesnot have default value
$sql2 = "INSERT INTO saldet(pid,ibarcode,icode,qty,uomid ,irate,amt,discper,discamt, igstamt, cgstamt,sgstamt,tamt,netamt,brid,yrid,pidorg,tottax,adate,itemid,taxtype,cess,lnotes) VALUES ('$pid','$code[$i]','$code[$i]','$qty[$i]', '$mainunit[$i]','$salerate[$i]','$amount[$i]','$disc[$i]','$discamt[$i]','$igstamt2','$cgstamt2','$sgstamt2','$grossamount[$i]','$netamt1[$i]','$branch','$finyr','$pid','$taxable[$i]','$servertime','$itemid[$i]','$tytax[$i]','$cess[$i]','$lnotes[$i]')";
// echo $sql2;
$connect->exec($sql2);
for($k=0;$k<$qty[$i];$k++)
          {
          $generated = $_REQUEST['text_'.$code[$i].$k];
          if(!empty($generated))
          {
          $sql_serials = "UPDATE mst_item_serials SET sdt = '$currentdate', salid= '$pid' WHERE ItemID = '$itemid[$i]' AND serial_no='$generated'";
          $connect->exec($sql_serials);
      
          }
          }
}
if($taxtype!='553' || $taxtype!='561')
    {
$sql="UPDATE `mst_item` SET `qoh` = `qoh` -  '$qty[$i]'  WHERE `mst_item`.`branch_id` = $branch and id='$itemid[$i]';";
$connect->exec($sql);
}

$netamtsal = $netamtsal + $netamt1[$i]; 
$totsal = $totsal + $amount[$i]; 
$tqtysal = $tqtysal + $qty[$i];

}
 $mobileno=$_REQUEST['contactno'];
  $address=$_REQUEST['address'];
  if($taxtype!='553' || $taxtype!='561')    
 {

$sql="UPDATE `branch` SET `sno` = '$invoiceno' WHERE `branch`.`id` = $branch;";
$connect->exec($sql);
$sqll="UPDATE `branchfinsrno` SET `sno`  = '$invoiceno' WHERE `brid` = '$branch' AND finid = '".$_SESSION['finid']."'";
$connect->exec($sqll);
}
$sql="UPDATE `sal` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `sal`.`id` = $pid;";
$connect->exec($sql);

$sql="UPDATE `accledger` SET `mobileno` = '$mobileno' , address = '$address' WHERE `accledger`.`lid` = $custid;";
$connect->exec($sql);


if($netamtsal!=$netamt)
{
  $sql="UPDATE `sal` SET `netamt` = '$netamtsal' WHERE `sal`.`id` = $pid;";
  $connect->exec($sql);
}
if($tqtysal!=$totqty)
{
  $sql="UPDATE `sal` SET `tqty` = '$tqtysal' WHERE `sal`.`id` = $pid;";
  $connect->exec($sql);
}
if($totsal!=$totalamt1)
{
  $sql="UPDATE `sal` SET `tamt` = '$totsal' WHERE `sal`.`id` = $pid;";
  $connect->exec($sql);
}

$invoiceno=$sprfx.'/'.$invoiceno;

$dta=[];
$dta['pid'] = $pid;
$dta['invoiceno']=$invoiceno;
$dta['inv_numbr']= $inv_numbr;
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
$dta['pid']= $pid;
$dta['invoiceno']= $invoiceno;
$dta['inv_numbr']= $inv_numbr;    
echo json_encode($dta);
    exit;
}
  }
  }




?>