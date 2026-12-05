<?php
include('../config/database_connection.php');
session_start();
if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {
  ?><script type='text/javascript'> alert('Session time out!');
  window.location.href="../login.php";
</script>
<?php
   //header('Location:../login.php');
exit;
}
?>
<?php
$idnoo=$_REQUEST['idnoo'];
$finyr=$_SESSION['finid'];
$branch=$_SESSION['branch'];
$role_id=$_SESSION['role_id'];
$usrid=$_SESSION['userid'];
if( $role_id == 1)
{
  $branch= $_SESSION['selbranch'] ;
}
else
{
  $branch=$_SESSION['branch'];
}
$salid=$_REQUEST['salid'];
$taxtype = $_REQUEST['taxtype'];
$invoiceno = trim($_REQUEST['invoiceno']);
$invno=$invoiceno;
$custname = $_REQUEST['custname'];
$smt = $connect->prepare("SELECT lid FROM `accledger` where name='$custname '" );
$smt->execute();
$custid= $smt->fetchAll();
$custid=$custid[0][lid];

date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 



$employee= $_REQUEST['employee'];
$contactno = $_REQUEST['contactno'];
$address = $_REQUEST['address'];
//$duedate = $_REQUEST['duedate'];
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
$duedate = $_REQUEST['duedate'];
$saletype = $_REQUEST['saletype'];
$totqty = $_REQUEST['totqty'];
$sterms = $_REQUEST['sterms'];
$totaltaxable= $_REQUEST['totaltaxable'];
$balamt = $netamt - $rcvamt ;
$totaldiscountamt =  $_REQUEST['totaldiscountamt'];
$discoverer =  $_REQUEST['discountper'];
$acid = $_REQUEST['acid'];
$ordtype=$_REQUEST['order_type'];
$ordid=$_REQUEST['order_id'];
$qtnid=$_REQUEST['qtnid'];
$sale_inv=$_REQUEST['salid'];
$cess_1=$_REQUEST['cess_1'];

$oataxtype=$_REQUEST['oataxtype'];
$odtaxtype=$_REQUEST['odtaxtype'];

//print_r($cess_1);

$smt = $connect->prepare("select id, gid , gval1 from  genopt where glist='taxtype' and id='$oataxtype'");
$smt->execute();
$taxper = $smt->fetchAll();
$oataxval=$taxper[0]['gval1'];

$smt = $connect->prepare("select id, gid , gval1 from  genopt where glist='taxtype' and id='$odtaxtype'");
$smt->execute();
$taxper = $smt->fetchAll();
$odtaxval=$taxper[0]['gval1'];

if($acid == 0)
{
  $acid = $custid;
}


$sele_sta="SELECT lstate from accledger where lid='$acid'";
$smt_led1 = $connect->prepare($sele_sta);
$smt_led1->execute();
$rowsled = $smt_led1->fetch(PDO::FETCH_ASSOC);

$invidno = 0;
$smt5 = $connect->prepare("SELECT entno FROM `salret` where entno='$invoiceno' AND brid='".$branch."'");
$smt5->execute();
$invid= $smt5->fetchAll();
$invidno=$invid[0][entno];
$smt_sno = $connect->prepare("SELECT srno FROM `branch` where id='$branch '" );

$smt_sno->execute();
$rowsno = $smt_sno->fetch(PDO::FETCH_ASSOC);
$sno=$rowsno['srno'];
$sinv=$sno+1;
if($sinv!=$invoiceno){
  $invoiceno=$sinv;
}

$sql_fetch=$connect->prepare("SELECT * FROM salret WHERE id=".$idnoo."");
$sql_fetch->execute();
$sql_res = $sql_fetch->fetch(PDO::FETCH_ASSOC);

if($sql_res)
{
  $sql_up="UPDATE `salret` SET `docno`='', `docdt`='', `salid`='$salid', 
  `etype`='$taxtype', `acid`='$acid', `acadd`='$address', `acphno`='$contactno', `tamt`='$totalamt1',`tigst`='$totaltaxable',
  `tcgst`='$totaltaxable', `tsgst`='$totaltaxable',`tdamt`='$tdamount', `tgamt`='$grosstotal', `docdiscper`='$discoverer', 
  `docdiscamt`='$totaldiscountamt', `odamt`='$odamt', `oaamt`='$oaamount', `netamt`='$netamt', `paymode`='$mop',
  `rcvamt`='$rcvamt', `balamt`='$balamt', `empid`='$employee', `lnotes`='$remarks', `crdays`='$crdays', `oadesc`='$oadesc',
  `oddesc`='$oddesc', `usrid`='$usrid', `adate`='$servertime', `brid`='$branch',`yrid`='$finyr', `doctype`='$address',
  `sterms`='$sterms' ,ordtype='$ordtype',ordid='$ordid',qtnid='$qtnid', tcond='$tcond',`oataxtype`='$oataxtype', `odtaxtype`='$odtaxtype', `oataxval`='$oataxval', `odtaxval`='$odtaxval',`totcess`='$cess_1',`saleinv_id`='$sale_inv' WHERE `id`=".$idnoo."";

  $connect->exec($sql_up);
  $query_up = $connect->prepare($sql);
  $result_up=$query_up->execute();

  $sele_ = $connect->prepare("SELECT id FROM salret WHERE `id`=".$idnoo." ");

  $sele_->execute();
  $row_ = $sele_->fetch(PDO::FETCH_ASSOC);

  $barcode = $_REQUEST['barcode'];

  $code = $_REQUEST['code'];
  $qty = $_REQUEST['qty'];
  $fqty = $_REQUEST['fqty'];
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
  $cess=$_REQUEST['cess1'];
  $idnoo=$_REQUEST['idnoo'];

  $taxable = $_REQUEST['taxable'];
  $saldetid = $_REQUEST['saldetid'];
  $itemid = $_REQUEST['itemid'];
  $tytax = $_REQUEST['tytax'];
  $sgstamt1 = 0;
  $cgstamt1 = 0;
  $igstamt1 = 0;
  $sele_id="SELECT id from salretdet WHERE pid=".$row_['id']."";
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

   $select_qoh="SELECT salretdet.qty,salretdet.icode,mst_item.code,mst_item.qoh FROM salretdet INNER JOIN mst_item ON salretdet.icode=mst_item.code WHERE salretdet.id NOT IN(".$c.") AND salretdet.pid=".$idnoo."";
  
    $for_up = $connect->prepare($select_qoh);
    $for_up->execute();
  
   $res_up1 = $for_up->fetchAll();
  
  foreach ($res_up1 as $resu) {
        // echo "hioi"
       $quoh=$resu['qoh']-$resu['qty'];
       $cd1=$resu['code'];
       $cd2=$resu['icode'];
       //echo $cd2;
      // echo $quoh;
         $update_mst="UPDATE mst_item SET qoh=$quoh WHERE code=$cd2";
         //echo $update_mst;
         $update_mst1 = $connect->prepare($update_mst);
   $update_mst1->execute();
         //echo $update_mst;

    # code...
  }



 //print_r($datas);
       $del="DELETE FROM salretdet WHERE id NOT IN(".$c.") AND pid=".$idnoo."";
   // echo $del;
     $connect->exec($del);
$delet = $connect->prepare($del);
$res_dele=$delet->execute();




 // echo "hii";

for($i=0;$i<count($datas);$i++)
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
         $cgstamt2 = $grossamount[$i] * $tytax[$i] /200 ;
         $cgstamt1 = $cgstamt1 + $cgstamt2 ;
         $igstamt2 =  $sgstamt2 + $cgstamt2 ;
         $igstamt1 = $igstamt1 + $sgstamt2 + $cgstamt2 ;
       }
       $cgstamt2=$igstamt2/2;
       $sgstamt2=$cgstamt2;
       if($salerate[$i] != '')
       {

         $itemidsr=$itemid[$i];
         if(substr($bcode[$i], 0, 4) == "9991") 
         {
          $smt_itid = $connect->prepare("SELECT id FROM `mst_item` WHERE code=100
            AND barcode=100 AND branch_id='$branch'" );
          $smt_itid->execute();
          $rowitid = $smt_itid->fetch(PDO::FETCH_ASSOC); 
          $itemidsr=$rowitid['id'];
        }
        $sele_qty="SELECT icode,qty FROM salretdet WHERE `id`=".$datas[$i]."";
        $sele_item = $connect->prepare($sele_qty);
        $sele_item->execute();
        $rows_item = $sele_item->fetchAll();
        //print_r($rows_item);
        foreach ($rows_item as $item) {
           //echo "hii";

          $quantity=0;
          if($item['icode']==$code[$i] && $item['qty']!=$qty[$i])
          {
            
            switch ($item['qty']) {
              case $item['qty']<$qty[$i]:
              $quantity=$qty[$i]-$item['qty'];
              break;
              case $item['qty']>$qty[$i]:
              $quantity=$qty[$i]-$item['qty'];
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

            foreach ($rows_mst as $mst) {
             $up_item=$mst['qoh']+$quantity;


           }
           $up_mstitm="UPDATE mst_item SET qoh=".$up_item." WHERE code=".$item['icode']."";
           $up_mstitem = $connect->prepare($up_mstitm);
           $up_mstitem->execute();
         }

         else if($item['icode']!=$code[$i])
         {
           // echo "hii";
           $sele_mst1="SELECT qoh FROM mst_item WHERE code=".$item['icode']."";
          // echo $sele_mst1;
          $sele_mstitm1 = $connect->prepare($sele_mst1);
          $sele_mstitm1->execute();
           $rows_mst1 = $sele_mstitm1->fetch(PDO::FETCH_ASSOC);


          $sele_mst="SELECT qoh FROM mst_item WHERE code=".$code[$i]."";
          $sele_mstitm = $connect->prepare($sele_mst);
          $sele_mstitm->execute();
          $rows_mst = $sele_mstitm->fetchAll();
          foreach ($rows_mst as $mst) {
           $up_item=$mst['qoh']+$qty[$i];
             //echo $rows_mst1['qoh'];
              
           $up_previous=$rows_mst1['qoh']-$item['qty'];
           // echo $up_previous;

         }
        //echo $up_item;
         $up_mstitm="UPDATE mst_item SET qoh=".$up_item." WHERE code=".$code[$i]."";
         $up_mstitem = $connect->prepare($up_mstitm);
         $up_mstitem->execute();

         $up_mstitm1="UPDATE mst_item SET qoh=".$up_previous." WHERE code=".$item['icode']."";
         $up_mstitem1 = $connect->prepare($up_mstitm1);
         $up_mstitem1->execute();

       }
     }
     $sql23 = "UPDATE salretdet SET ibarcode='$bcode[$i]',icode='$code[$i]',qty='$qty[$i]',`fqty`='$fqty[$i]', 
     uomid='$mainunit[$i]' ,irate='$salerate[$i]',amt='$amount[$i]',discper='$disc[$i]',discamt='$discamt[$i]',igstamt='$igstamt2', cgstamt='$cgstamt2',sgstamt='$sgstamt2',tamt='$grossamount[$i]',netamt='$netamt1[$i]',brid='$branch',yrid='$finyr',`salid`='$salid', `saldetid`='$saldetid[$i]', `itemid`='$itemid[$i]',`adate`='$servertime',`taxtype`='$tytax[$i]',`cess`='$cess[$i]' WHERE `id`=".$datas[$i]." " ;
     $query23 = $connect->prepare($sql23);
     $result23=$query23->execute();
     $sql4="UPDATE `salret` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `id`=".$idnoo."";
     $connect->exec($sql4);

     $sql="UPDATE `accledger` SET `phoneno` = '$mobileno' , address = '$address' WHERE `accledger`.`lid` = $custid;";
     $connect->exec($sql);
    
  }
}
}


















  for($i=0;$i<count($qty);$i++)
  {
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
 $sql22 = "INSERT INTO salretdet(pid,ibarcode,icode,qty,saldetqty, uomid ,irate,amt,discper,discamt, igstamt, cgstamt,sgstamt,tamt,netamt,brid,yrid,salid, saldetid, itemid,adate,taxtype,tottax,cess) VALUES (".$row_['id'].",'$bcode[$j]','$code[$j]','$qty[$j]','$fqty[$j]', '$mainunit[$j]','$salerate[$j]','$amount[$j]','$disc[$j]','$discamt[$j]','$igstamt2','$cgstamt2','$sgstamt2','$grossamount[$j]','$netamt1[$j]','$branch',
 '$finyr','$salid','$saldetid[$j]','$itemid[$j]','$servertime','$tytax[$j]','$taxable[$j]','$cess[$j]')" ;
 $connect->exec($sql22);
 
 $sql25="UPDATE `mst_item` SET `qoh` = `qoh` +  '$qty[$j]'  WHERE `mst_item`.`branch_id` = $branch and id='$itemid[$j]';";
 $connect->exec($sql25);
 $sql4="UPDATE `salret` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `id`=".$idnoo."";
 $connect->exec($sql4);

 $sql="UPDATE `accledger` SET `phoneno` = '$mobileno' , address = '$address' WHERE `accledger`.`lid` = $custid;";
 $connect->exec($sql);
   }
}



$dta=[];
$dta['id']=$no;
echo json_encode($dta);
}
else
{
  if(!isset($_REQUEST['f'])) {

    $smt_sno = $connect->prepare("SELECT srno FROM `branch` where id='$branch '" );
    $smt_sno->execute();
    $rowsno = $smt_sno->fetch(PDO::FETCH_ASSOC);
    $sno=$rowsno['srno'];
    $sinv=$sno+1;
    if($sinv!=$invoiceno){
      $invoiceno=$sinv;
    }


    $cess_1=$_REQUEST['cess_1'];
    foreach ($cess_1 as $k) {

  # code...
    }
    $sql="INSERT INTO `salret`( `entno`, `edt`, `docno`, `docdt`, `salid`, `etype`, `acid`, `acadd`, `acphno`, `tamt`,`tigst`, `tcgst`, `tsgst`,    `tdamt`, `tgamt`, `docdiscper`, `docdiscamt`, `odamt`, `oaamt`, `netamt`, `paymode`, `rcvamt`, `balamt`, `empid`, `lnotes`, `crdays`, `oadesc`, `oddesc`, `usrid`, `adate`, `brid`,`yrid`, `doctype`, `sterms`, `ordtype`,`ordid`,`qtnid`, `tcond`, `oataxtype`, `odtaxtype`, `oataxval`, `odtaxval`,`tqty`,`totcess`,`saleinv_id`) VALUES ('$invoiceno','$currentdate','','','$salid','$taxtype','$acid', '$address', '$contactno', '$totalamt1', '$totaltaxable', '$totaltaxable', '$totaltaxable', '$tdamount', '$grosstotal','$discoverer','$totaldiscountamt','$odamt','$oaamount', '$netamt', '$mop', '$rcvamt', '$balamt', '$employee', '$remarks', '$crdays','$oadesc', '$oddesc', '$usrid', '$servertime', '$branch', '$finyr', '$address', '$sterms','$ordtype','$ordid','$qtnid','$tcond','$oataxtype', '$odtaxtype', '$oataxval', '$odtaxval','$totqty','$cess_1','$sale_inv')";
    $connect->exec($sql);
    $pid= $connect->lastInsertId();
    $barcode = $_REQUEST['barcode'];
    $code = $_REQUEST['code'];
    $qty = $_REQUEST['qty'];
    $fqty = $_REQUEST['fqty'];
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
    $saldetid = $_REQUEST['saldetid'];
    $itemid = $_REQUEST['itemid'];
    $tytax = $_REQUEST['tytax'];
    $cess = $_REQUEST['cess1'];
    $sgstamt1 = 0;
    $cgstamt1 = 0;
    $igstamt1 = 0;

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
      $itemidsr=$itemid[$i];
      if(substr($bcode[$i], 0, 4) == "9991") 
      {
        $smt_itid = $connect->prepare("SELECT id FROM `mst_item` WHERE code=100
          AND barcode=100 AND branch_id='$branch'" );
        $smt_itid->execute();
        $rowitid = $smt_itid->fetch(PDO::FETCH_ASSOC); 
        $itemidsr=$rowitid['id'];
      }

      $sql2 = "INSERT INTO salretdet(pid,ibarcode,icode,qty,`saldetqty`, uomid ,irate,amt,discper,discamt, igstamt, cgstamt,sgstamt,tamt,
      netamt,brid,yrid,`salid`, `saldetid`, `itemid`,`adate`,`taxtype`,`tottax`,`cess`) VALUES ('$pid','$bcode[$i]','$code[$i]','$qty[$i]','$fqty[$i]', '$mainunit[$i]','$salerate[$i]',
      '$amount[$i]','$disc[$i]','$discamt[$i]','$igstamt2','$cgstamt2','$sgstamt2','$grossamount[$i]','$netamt1[$i]','$branch',
      '$finyr','$salid','$saldetid[$i]','$itemid[$i]','$servertime','$tytax[$i]','$taxable[$i]','$cess[$i]') " ;

      $connect->exec($sql2);
      $sql="UPDATE `mst_item` SET `qoh` = `qoh` +  '$qty[$i]'  WHERE `mst_item`.`branch_id` = $branch and id='$itemid[$i]';";

      $connect->exec($sql);
    }




  }
  $mobileno=$_REQUEST['contactno'];
  $address=$_REQUEST['address'];

  $sql="UPDATE `branch` SET `srno` = '$invoiceno' WHERE `branch`.`id` = $branch;";
  $connect->exec($sql);
  $sqll="UPDATE `branchfinsrno` SET `srno`  = '$invoiceno' WHERE `brid` = '$branch' AND finid = '".$_SESSION['finid']."'";
$connect->exec($sqll);

  $sql="UPDATE `salret` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `salret`.`id` = $pid;";
  $connect->exec($sql);


/*$sql="UPDATE `accledger` SET `phoneno` = '$mobileno' , address = '$address' WHERE `accledger`.`lid` = $custid;";
$connect->exec($sql);*/

$dta=[];
$dta['id']=$pid;
$dta['invoiceno']=$invoiceno;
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

}









?>