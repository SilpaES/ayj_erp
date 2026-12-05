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
 $idnoo=$_REQUEST['idnoo'];
$finyr=$_SESSION['finid'];
$role_id=$_SESSION['role_id'];

$taxtype = $_REQUEST['taxtype'];
$invoiceno101=$_REQUEST['invoiceno1'];
$idnoo=$_REQUEST['idnoo'];
$invoiceno = trim($_REQUEST['invoiceno']);
$custname = $_REQUEST['custname'];
$smt = $connect->prepare("SELECT lid FROM `accledger` where name='$custname'" );
$smt->execute();
$custid= $smt->fetchAll();
$custid=$custid[0][lid];
$employee= $usrid = $_SESSION['userid'];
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
$transport_no = $_REQUEST['transport_no'];
$docno = $_REQUEST['docno'];
$docdate = $_REQUEST['docdate'];
$order_id = $_REQUEST['order_id'];
$order_type = $_REQUEST['order_type'];
if($docdate=="")
{
  $docdate=$currentdate;
}

 $cess_1=$_REQUEST['cess_1'];
 //print_r($cess_1);
$fbrid = $_REQUEST['fbrid'];
$docdate  = date('Y-m-d', strtotime($docdate));
$inwstatus=$_REQUEST['inwstatus'];

$acid = $_REQUEST['acid'];
//echo $acid;

if($acid == 0)
{
  $acid = $custid;
}
$sele_query="SELECT * FROM inw WHERE id=".$idnoo."";
$query = $connect->prepare($sele_query);
$result=$query->execute();
$entno_fetch= $query->fetchAll();  
if($entno_fetch && $_REQUEST['f']!="")
{

      $sql="UPDATE inw SET `edt`='$currentdate',`docno`='$docno',`docdt`='$docdate',`etype`='$taxtype',`acid`='$acid',`fbrid`='$fbrid',`acadd`='$address',`acphno`='$contactno',`tamt`='$totalamt1',`tqty`='$totqty',`tdamt`='$tdamount',`tgamt`='$grosstotal',`docdiscper`='$discoverer',`docdiscamt`='$totaldiscountamt',`odamt`='$odamt',`oaamt`='$oaamount',`netamt`='$netamt',`empid`='$employee',`lnotes`='$remarks',`brid`='$branch',`yrid`='$finyr',`transno`='$transport_no',`oadesc`='$oadesc',`oddesc`='$oddesc',`usrid`='$role_id',`adate`='$servertime',`totcess`='$cess_1'WHERE `id`=".$idnoo." ";
         $connect->exec($sql);
         $query2 = $connect->prepare($sql);
         $result2=$query2->execute();

          $fer="SELECT id FROM inw WHERE `id`=".$idnoo." ";
          $sele_ = $connect->prepare($fer);

           $sele_->execute();
           $row_ = $sele_->fetch(PDO::FETCH_ASSOC);


           $barcode = $_REQUEST['barcode'];
           $code = $_REQUEST['code'];
           $qty = $_REQUEST['qty'];
           $saldetid=$_REQUEST['saldetid'];

           $lnotes = $_REQUEST['lnotes'];
           $purrate = $_REQUEST['enqrate'];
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
           $tytax = $_REQUEST['tytax'];
           $cess = $_REQUEST['cess1'];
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

           $sele_id="SELECT id from inwdet WHERE pid=".$row_['id']."";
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
              $select_qoh="SELECT inwdet.qty,inwdet.icode,mst_item.code,mst_item.qoh FROM inwdet INNER JOIN mst_item ON inwdet.icode=mst_item.code WHERE inwdet.id NOT IN(".$c.") AND inwdet.pid=".$idnoo."";
  
              $for_up = $connect->prepare($select_qoh);
              $for_up->execute();
  
              $res_up1 = $for_up->fetchAll();

              foreach ($res_up1 as $resu) 
              {
       
              $quoh=$resu['qoh']-$resu['qty'];
              $cd1=$resu['code'];
              $cd2=$resu['icode'];
              if($docno!='')
              {
              $update_mst="UPDATE mst_item SET qoh=$quoh WHERE code=$cd2";
             $update_mst1 = $connect->prepare($update_mst);
             $update_mst1->execute();
           }
              }
            $del="DELETE FROM inwdet WHERE id NOT IN(".$c.") AND pid=".$idnoo."";
            $connect->exec($del);
            $delet = $connect->prepare($del);
            $res_dele=$delet->execute();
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
//echo $sgstamt1;
$cgstamt2 = $grossamount[$i] * $tytax[$i] /200 ;
$cgstamt1 = $cgstamt1 + $cgstamt2 ;


$igstamt2 =  $sgstamt2 + $cgstamt2 ;
$igstamt1 = $igstamt1 + $sgstamt2 + $cgstamt2 ;
 }
 
    $cgstamt2=$igstamt2/2;
    $sgstamt2=$cgstamt2;

    $sql_tig1="UPDATE `inw` SET `tIgst` = '$igstamt2' , tcgst = '$cgstamt2', tsgst = '$sgstamt2' WHERE `id`=".$idnoo."";
      $connect->exec($sql_tig1);  
         $sele_qty="SELECT icode,qty FROM inwdet WHERE `id`=".$datas[$i]."";
          $sele_item = $connect->prepare($sele_qty);
        $sele_item->execute();
        $rows_item = $sele_item->fetchAll();
         foreach ($rows_item as $item) {

          $quantity=0;
        
          //echo $qty[$i];

    if($item['icode']==$code[$i] && $item['qty']!=$qty[$i])
    {
      
  $sele_mst="SELECT qoh FROM mst_item WHERE code=".$item['icode']."";
  $sele_mstitm = $connect->prepare($sele_mst);
  $sele_mstitm->execute();
  $rows_mst = $sele_mstitm->fetchAll();
     foreach ($rows_mst as $mst) {
         $up_item=$mst['qoh'];
    }


      if($item['qty']> $qty[$i])
      {
        $up_item1=$item['qty']-$qty[$i];
        $up_item=$up_item-$up_item1;

if($docno!='')
              {

        $up_mstitm="UPDATE mst_item SET qoh=".$up_item." WHERE code=".$item['icode']."";
        //echo $up_mstitm; 
        $up_mstitem = $connect->prepare($up_mstitm);
        $up_mstitem->execute();
}
      }
      else if($item['qty']< $qty[$i])
      {
        $up_item1=$qty[$i]-$item['qty'];
        $up_item=$up_item+$up_item1;

if($docno!='')
              {
        $up_mstitm="UPDATE mst_item SET qoh=".$up_item." WHERE code=".$item['icode']."";
        //echo $up_mstitm; 
        $up_mstitem = $connect->prepare($up_mstitm);
        $up_mstitem->execute();
}
      }

      

      
  }//itemcodecheck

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
    if($docno!='')
              {
   $up_mstitm="UPDATE mst_item SET qoh=".$up_item." WHERE code=".$code[$i]."";
  // echo $up_mstitm; 
   $up_mstitem = $connect->prepare($up_mstitm);
   $up_mstitem->execute();
 }
}//elseif close

//echo $code[$i];

  }//rowforeach


$sql23 = "UPDATE inwdet SET `ibarcode`='$bcode[$i]',`icode`='$code[$i]',`qty`='$qty[$i]',`uomid`='$mainunit[$i]' ,`irate`='$salerate[$i]',`amt`='$amount[$i]',`discper`='$disc[$i]',`discamt`='$discamt[$i]', `igstamt`='$igstamt2', `cgstamt`='$cgstamt2',`sgstamt`='$sgstamt2',`tamt`='$grossamount[$i]',`netamt`='$netamt1[$i]',`brid`='$branch',`yrid`='$finyr',`tottax`='$taxable[$i]',`itemid`='$itemid[$i]',`adate`='$servertime',`taxtype`='$tytax[$i]',`Inotes`='$lnotes[$i]',`cess`='$cess[$i]' WHERE  `id`=".$datas[$i]." " ;
$query23 = $connect->prepare($sql23);
$result23=$query23->execute();

$sql="UPDATE `accledger` SET `phoneno` = '$mobileno' , address = '$address' WHERE `accledger`.`lid` = $custid;";
$connect->exec($sql);


}
}

for($i=0;$i<count($qty) ; $i++)
 {
  //echo $saldetid[$i];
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


$sql22 = "INSERT INTO inwdet(pid,ibarcode,icode,qty, uomid ,irate,amt,discper,discamt, igstamt, cgstamt,sgstamt,tamt,netamt,brid,yrid,`itemid`,adate,tottax,`taxtype`,`Inotes`,`cess`)VALUES (".$row_['id'].",'$bcode[$j]','$code[$j]','$qty[$j]','$mainunit[$j]','$salerate[$j]','$amount[$j]','$disc[$j]','$discamt[$j]','$igstamt2','$cgstamt2','$sgstamt2','$grossamount[$j]','$netamt1[$j]','$branch','$finyr','$itemid[$j]','$servertime','$taxable[$j]','$tytax[$j]','$lnotes[$j]','$cess[$j]')" ;
      
$connect->exec($sql22);
 if($docno!='')
{
$sql25="UPDATE `mst_item` SET `qoh` = `qoh` +  '$qty[$j]'  WHERE `mst_item`.`branch_id` = $branch and id='$itemid[$j]';";
$connect->exec($sql25);
}


$sql="UPDATE `accledger` SET `phoneno` = '$mobileno' , address = '$address' WHERE `accledger`.`lid` = $custid;";
$connect->exec($sql);
 
 $sql_tig="UPDATE `inw` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `id`=".$idnoo."";
$connect->exec($sql_tig);
}
}
$dta=[];
$dta['id']=$idnoo;

echo json_encode($dta);
}
else
{
  
   $invidno = 0;
   $smt_led = $connect->prepare("SELECT lstate from accledger where lid='$acid'");
   $smt_led->execute();
   $rowsled = $smt_led->fetch(PDO::FETCH_ASSOC);


   $smt5 = $connect->prepare("SELECT entno FROM `inw` where entno='$invoiceno' and netamt= '$netamt'");
   $smt5->execute();
     $invid= $smt5->fetchAll();
     $invidno=$invid[0][entno];
    $smt_sno = $connect->prepare("SELECT ino FROM `branch` where id='$branch'" );
    $smt_sno->execute();
    $rowsno = $smt_sno->fetch(PDO::FETCH_ASSOC);
    $ino=$rowsno['ino'];
    $sinv=$ino+1;
    if($sinv!=$invoiceno){
        $invoiceno=$sinv;
    }

    if($invidno == 0 ) 
  {
    $smt_sno = $connect->prepare("SELECT ino FROM `branch` where id='$branch '");    $smt_sno->execute();
    $rowsno = $smt_sno->fetch(PDO::FETCH_ASSOC);
    $sno=$rowsno['ino'];
    $sinv=$sno+1;
    if($sinv!=$invoiceno){
        $invoiceno=$sinv;
    }
      $sql = "INSERT INTO inw (etype,entno,edt,docno,docdt,acid,acadd, acphno,`order_id`,`order_type`, lnotes,tgamt,tamt,tdamt,odamt,oaamt, netamt,empid,oadesc,oddesc,usrid,brid,yrid,transno,docdiscamt,docdiscper,adate,pterms,fbrid,tqty,inwstatus,totcess)

    VALUES ('$taxtype','$invoiceno101','$currentdate','$docno','$docdate','$acid', '$address' ,'$contactno','$order_id','$order_type','$remarks', '$grosstotal', '$totalamt1','$tdamount','$odamt','$oaamount' ,'$netamt','$employee','$oadesc','$oddesc','$usrid','$branch','$finyr','$transno','$totaldiscountamt','$discoverer','$servertime','$sterms','$fbrid','$totqty','$inwstatus','$cess_1')";
      $connect->exec($sql);
      $pid= $connect->lastInsertId();
      $confrm =  $_REQUEST['confrm'];
      $sql="UPDATE `branch` SET `ino` = '$invoiceno' WHERE `id` = $branch;";
      $connect->exec($sql);
      $sqll="UPDATE `branchfinsrno` SET `ino`  = '$invoiceno' WHERE `brid` = '$branch' AND finid = '".$_SESSION['finid']."'";
$connect->exec($sqll);
    if($confrm==1){
    $remlist='INW no. '.$invoiceno101.' Name: '.$custname.', Ph.no. '.$acphno;
    $rsql="INSERT INTO `remindr`(`rdt`, `remfrom`, `remlist`, `rstatus`, `inwid`,`brid`,`uid`) VALUES('$servertime', 'INW ','$remlist', '$inwstatus','$pid','$branch','$usrid')";

      $connect->exec($rsql);
    
      }
        $barcode = $_REQUEST['barcode'];
        $cess = $_REQUEST['cess1'];
        $code = $_REQUEST['code'];
        $qty = $_REQUEST['qty'];
        $salerate = $_REQUEST['salerate'];
        $purrate = $_REQUEST['purrate'];
        $amount = $_REQUEST['amount'];
        $grossamount = $_REQUEST['grossamount'];
        $disc = $_REQUEST['disc'];
        $discamt = $_REQUEST['discamt'];
        $ptotal = $_REQUEST['ptotal'];
        $mainunit = $_REQUEST['mainunit'];
        $bcode = $_REQUEST['bcode'];
        $SGST = $_REQUEST['sgst'];
        $cgst = $_REQUEST['cgst'];
        $lnotes = $_REQUEST['lnotes'];
        $netamt1 = $_REQUEST['ptotal'];
        $taxable = $_REQUEST['taxable'];
        $itemid =  $_REQUEST['itemid'];
        $tytax = $_REQUEST['tytax'];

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
        if($rowsled['lstate']!=13 OR $rowsled['lstate']==0)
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
          
    
          $sql2 = "INSERT INTO inwdet(pid,ibarcode,icode,qty,uomid ,irate,amt,discper,discamt, igstamt, cgstamt,sgstamt,tamt,netamt,brid,yrid,itemid,tottax,taxtype,Inotes,cess) VALUES ('$pid','$bcode[$i]','$code[$i]','$qty[$i]', '$mainunit[$i]','$salerate[$i]','$amount[$i]','$disc[$i]','$discamt[$i]','$igstamt2','$cgstamt2','$sgstamt2','$grossamount[$i]','$netamt1[$i]','$branch','$finyr','$itemid[$i]','$taxable[$i]','$tytax[$i]','$lnotes[$i]','$cess[$i]') " ;
            $connect->exec($sql2);

            $confrm =  $_REQUEST['confrm'];
            if($confrm==1 && $lnotes[$i]){
             $rsql1="INSERT INTO `remindr`(`rdt`, `remfrom`, `remlist`, `rstatus`, `inwid`,`brid`,`uid`) VALUES('$servertime', 'INW ','$lnotes[$i]', '$inwstatus','$pid','$branch','$usrid')";
                 $connect->exec($rsql1);
               
            }




        if($docno!='')
              {
         $sql="UPDATE `mst_item` SET `qoh` = `qoh` +  '$qty[$i]'  WHERE `mst_item`.`branch_id` = '$branch' and `id`='$itemid[$i]'";

        $connect->exec($sql);
      }
        $netamtsal = $netamtsal + $netamt1[$i]; 
        $totsal = $totsal + $amount[$i]; 
        $tqtysal = $tqtysal + $qty[$i];
          }

          
     $mobileno=$_REQUEST['contactno'];
      $address=$_REQUEST['address'];
 $sql="UPDATE `inw` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `inw`.`id` = $pid;";
      $connect->exec($sql);

      if($tqtysal!=$totqty)
      {
        $sql="UPDATE `inw` SET `tqty` = '$tqtysal' WHERE `inw`.`id` = $pid;";
        $connect->exec($sql);
      }
      if($totsal!=$totalamt1)
      {
        $sql="UPDATE `inw` SET `tamt` = '$totsal' WHERE `inw`.`id` = $pid;";
        $connect->exec($sql);
      }

      $dta=[];
      $dta['id']=$pid;
      $dta['invoiceno']=$invoiceno101;


    echo json_encode($dta);
     exit;
}
}


?>
















