<?php
if(isset($_GET['id'])){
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
$branch=$_SESSION['branch'];
$role_id=$_SESSION['role_id'];
if( $role_id == 1)
{
    $branch= $_SESSION['selbranch'] ;
}
else
{
    $branch=$_SESSION['branch'];
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>PROFORMA INVOICE</title>
<style>
body{
    /*font-family:  Verdana, Geneva, sans-serif;*/
    font-family: Arial, Helvetica, sans-serif;
    font-size: 12px;
  }
.text-center{
  text-align: center;
}
td{
  padding-left: 4px !important;
  padding-right: 4px !important;
}
th{
    padding-left: 4px !important;
  padding-right: 4px !important;
}
.left_padding{
      padding-left: 8px !important;
}
</style>
<script>
window.onload = function() {
    r=confirm("Want Company seal?");
    if(r==true){
    }
    else{
        document.getElementById('companyseal').innerHTML = "<br><br><br><br><br><br>";
    }
  window.print();
};
</script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</head>
<body>
<div style="width:100%; border-collapse: collapse;">
  <div style="text-align: center;
    font-weight: bold;
    font-size: 16px;
    padding: 3px;    border-top: 1px solid #b7bdc1;
    border-left: 1px solid #b7bdc1;
    border-right: 1px solid #b7bdc1;" class="text-center">PROFORMA INVOICE
  <?php
     session_start();
  include('../config/database_connection.php');
  include('../config/amount_format.php');
  //print_r($_SESSION);
  $query_com = "SELECT * FROM `company` WHERE id='".$_SESSION['company']."'";
  $statement_company = $connect->prepare($query_com);
  if($statement_company->execute())
  {
    $row_com = $statement_company->fetch(PDO::FETCH_ASSOC);
    //print_r($row_com);

          $query_branch = "SELECT * FROM `branch` WHERE id='".$branch."'";
      $statement_branch = $connect->prepare($query_branch );
      if($statement_branch ->execute())
      {
        $row_branch = $statement_branch ->fetch(PDO::FETCH_ASSOC);
        //print_r($row_com);
       
    }
    $id=$_GET['id'];
    $query_inv = "SELECT * FROM `salor` WHERE id='".$id."'";
    //echo $query_inv;
    $statement_inv = $connect->prepare($query_inv);
    if($statement_inv->execute())
    {
      $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
     $acid= $row_inv['acid'];
     $sql4 ="SELECT accledger.*,genopt.gtxt2 as gtxt3, genopt.gtxt3 as gtxt2 FROM `accledger` LEFT JOIN genopt ON accledger.country=genopt.gid WHERE accledger.lid='".$acid."'";
            $statement4 = $connect->prepare($sql4);
            $statement4->execute();
            $row4 = $statement4->fetch(PDO::FETCH_ASSOC);
            $country=$row4['country'];
            
    if($acid=='380')
    {
?>
<!-- intercard print format -->
<br>
 <div style="text-align: left;"> <img src="../uploads/intercard.png" width="250px" height="100px"></div>
</div>
   <table style="border:2px  solid #b7bdc1;  font-size: 18px; border-collapse: collapse; width:100%">
  <tr>
    <th width="350px" style="border: 1px solid #b7bdc1;">
    Exporter : <?php echo $row4['name'] ?>
  </th>
   <th style="border: 1px solid #b7bdc1;">
    Importer : <?php echo $row_com['name'] ?>
  </th>
  </tr>
  <tr>
     <td style="border: 1px solid #b7bdc1;">
   <?php echo $row4['address'] ?>
  </td>
   <td style="border: 1px solid #b7bdc1;">
  <?php echo $row_com['address'] ?>
  </td>
  </tr>
   <th style="border: 1px solid #b7bdc1;">
    BILL TO : IAPSIT
  </th>
   <th style="border: 1px solid #b7bdc1;">
    Customer Acc # : 
  </th>
  
  <tr>
     <td style="border: 1px solid #b7bdc1;">
   <?php echo $row_inv['lnotes'] ?>
  </td>
   <td style="border: 1px solid #b7bdc1;">
   <?php echo $row_inv['sterms'] ?>
  </td>
  </tr>
</table>
<br>
<table style="width:100%; font-size: 12px; border:1px  solid #b7bdc1; border-collapse: collapse;">
  <tr>
    <th style="border:1px  solid #b7bdc1; border-collapse: collapse; width:6%;">Stock No.</th>
    <th style="border:1px  solid #b7bdc1; border-collapse: collapse;">Description</th>
    <th style="border:1px  solid #b7bdc1; border-collapse: collapse;">Qty</th>
    <th style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;">Unit Price</th>
    <th style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;">Ext. Price</th>
  </tr>
  <?php
  $pidorg= $row_inv['id'];
  $query_itm = "SELECT * FROM `salordet` WHERE pid='".$pidorg."'";
  //echo $query_itm;
  $statement_itm = $connect->prepare($query_itm);
  if($statement_itm->execute())
  {
    $n=1;
    while( $row_itm = $statement_itm->fetch(PDO::FETCH_ASSOC))
    { 
      ?>
    <tr>
      <td style="border-right:1px  solid #b7bdc1;border-left:1px  solid #b7bdc1;">
        <?php echo $row_itm['icode'] ?></td>
        <td style="border-right:1px  solid #b7bdc1;border-left:1px  solid #b7bdc1;">
        <?php echo $row_itm['lnotes'] ?></td>
     <td style="border-right:1px  solid #b7bdc1; padding-left : 8px;">
            <?php
            $query_unit = "SELECT * FROM `mst_unit` WHERE id='".$row_itm['uomid']."'";
            $statement_unit = $connect->prepare($query_unit);
            if($statement_unit->execute())
            {
              $row_unit = $statement_unit->fetch(PDO::FETCH_ASSOC);
              $unit=$row_unit['name'];
              echo  $row_itm['qty']." ".$row_unit['name'];
            }
          ?>
          </td>
          <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['irate']; ?></td>
          
          <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo amount_format($row_itm['netamt'],2); ?></td>
    </tr>
    <?php
    }
  }
  ?>
 <tr style="border:1px  solid #b7bdc1;">
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
     <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>   
    <td style="border-right:1px  solid #b7bdc1; text-align: right;">Total</td>
 <td style="border-right:1px  solid #b7bdc1; text-align: right; font-weight: bold; font-size: 16px;"><?php echo $row4['gtxt2']; ?><?php echo $row_inv['netamt']?></td>
  </tr>
  <tr>
  <td colspan="10" style="border:1px  solid #b7bdc1;">
      <span style="font-size: 8px;">Amount in words</span>
      <span style="float:right; text-align: right; font-style: italic;">E & O.E</span>
      <br>
    
      <span style="font-size: 14px; font-weight: bold;">
       <?php echo $row4['gtxt3']." "; ?> <?php echo convertToIndianCurrency($row_inv['netamt'])." Only"; ?></span>

    </td>
  </tr>
</table>

 <br><br>
 <span style="text-decoration: underline;text-decoration-color: #b7bdc1;">
  <b>TERMS AND CONDITIONS</b></span>
  <br><br>
<p>1) 100% Down Payment Bank Transfer</p>
<p>2) Bank Deatails given below</p>
  <br>
<span style="text-decoration: underline;text-decoration-color: #b7bdc1;"><b>BANK DETAILS : </b></span>  <br>
<?php
            $query_bank = "SELECT name FROM `accledger` WHERE lid='".$row4['bankid']."'";
            $statement_bank = $connect->prepare($query_bank);
            if($statement_bank->execute())
            {
              $row_bank = $statement_bank->fetch(PDO::FETCH_ASSOC);
            }
            ?>
<span style="text-decoration-color: #b7bdc1;"><b>Beneficiary Bank Information :</b> Bank :
 <?php echo $row_bank['name']; ?><br>
 &ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp; <?php echo "Branch :".$row4['bankbr']; ?> </span>  <br>
<span style="text-decoration-color: #b7bdc1;"><b>Beneficiary : <?php echo $row4['name']." (Address :". $row4['address']. ")" ?></b></span>   <br> 
<span style="text-decoration-color: #b7bdc1;">Bank Account holder Name : 
  <?php echo $row4['name'] ?></span>  <br>
<span style="text-decoration-color: #b7bdc1;">Intercard Bank Account Number : 
  <?php echo $row4['bankacno'] ?></span> 

  <div  id="footer" style="text-align: center;">
 &nbsp;<span style="color:#f00;">
    <img src="../uploads/intercard.png"  width="200px" >
    <div>
 <!-- intercard print end -->
<?php
    }
    else
    {
    ?>
<table style="border:1px  solid #b7bdc1;  font-size: 12px; border-collapse: collapse; width:100%">
  <tr>
    <td rowspan="2" style="width:10%;"><img src="../uploads/logo.png" width="180px"></th>
   <th style="text-align: left; width:50%"><span style="font-size:14px"><?php echo $row_com['name']; ?><?php if($row_branch ['name']!='' AND $row_branch ['name']!=' ') { //echo "[".$row_branch ['name']."]";
    } ?>
    </span></th>
    <td colspan="2" style="border:1px  solid #b7bdc1; font-size: 14px; border-collapse: collapse; width: 20%;">Order No.<br><b class="left_padding"><?php echo $row_inv['entno']; ?><b></td>
    <td colspan="2" style="border:1px  solid #b7bdc1; border-collapse: collapse; font-size: 14px; width: 20%;">Dated : <br><b class="left_padding"><?php
              $originalDate = $row_inv['edt'];
            $newDate = date("d-m-Y", strtotime($originalDate));
            echo $newDate;
            ?></b></td>
  </tr>
  <tr>
    <td rowspan="2" style="width:30%; text-align: left;">
      <?php echo $row_branch['address']; ?><br>
        <?php if($row_branch['email']!='') echo $row_branch['email'].",<br>"; ?>
            <?php if($row_branch['website']!='') echo $row_branch['website'].",<br>";?>
            <?php if($row_branch['tel']!='') {?>Phone:<span  style="font-weight: bold;"><?php echo $row_branch['tel']; ?></span>
            , Mobile :<span  style="font-weight: bold;"><?php echo $row_branch['tel']; ?>

      <?php } ?></td>
    <td colspan="2" style="border:1px  solid #b7bdc1; border-collapse: collapse;">Mode/Terms of Payment</td>
    <td colspan="2" style="border:1px  solid #b7bdc1; font-weight: bold; border-collapse: collapse;"><?php 
    $etype= $row_inv['paymode'];
    $sql3 = "select gcap from genopt where glist='PAYMODE' AND id ='$etype'";
    $statement3 = $connect->prepare($sql3);
    $statement3->execute();
    $row3 = $statement3->fetch(PDO::FETCH_ASSOC);
    echo $row3['gcap'];
    ?></td>
  </tr>

  <tr style="border-bottom:1px  solid #b7bdc1; border-collapse: collapse;">
    <td>
    <b>GSTNO.&nbsp;:&nbsp;<?php echo $row_branch['GSTNO']; ?></b></td>
    
    <td colspan="2">Other Reference(s) </td>
    <td colspan="2" style="border:1px  solid #b7bdc1; border-collapse: collapse;"><?php echo $row_inv['lnotes']; ?></td>
  </tr>
  <tr>
    <td colspan="2" rowspan="5">
        <?php
        if($row_inv['order_type']=='cpo'){
            ?>To&nbsp;&nbsp;:&nbsp;
            <?php
        }
        if($row_inv['order_type']=='dpo'){
            ?>From&nbsp;&nbsp;:&nbsp;
            <?php
        }?>
            <b style="font-size: 14px;"><?php 
           echo $row4['name'];
            ?></b><br>
    <?php  echo $row4['address']; ?><br> 
   <?php
    if($row4['phoneno']!='')
     {?>
      <b>Phone</b>&nbsp;:&nbsp;<?php  echo $row4['phoneno']; 
    } 
    if($row4['mobileno']!='')
     {?>
      <b>Mobile</b>&nbsp;:&nbsp;<?php  echo $row4['mobileno']; 
    }?> 
    <?php 
     if($row4['email']!='')
     {?>

      <b>Email</b>&nbsp;:&nbsp;
      <?php 
      echo $row4['email']; ?><br>

  <?php }

  ?> <?php
   if($row4['GSTno']!='')
     { ?> 
  <b>GSTNO.&nbsp;:&nbsp;<?php  echo $row4['GSTno']; ?></b>
  <?php } ?></td>
   <!-- state: <?php  echo $row4['lstate']; ?> -->
  
  <td style="border:1px  solid #b7bdc1; height: 30px; border-collapse: collapse; border-collapse: collapse;">
    Qtn.No.<br><?php
    if(isset($row_inv['order_type'])=='cpo'){
    $cpoid= $row_inv['order_id'];
    $sqlqtn ="SELECT * FROM `cpo` WHERE id='".$cpoid."'";
   
    }
    if(isset($row_inv['order_type'])=='dpo'){
    $cpoid= $row_inv['order_id'];
    $sqlqtn ="SELECT * FROM `dpo` WHERE id='".$cpoid."'";
   
    }
    $statementqtn = $connect->prepare($sqlqtn);
    $statementqtn->execute();
    $rowqtn = $statementqtn->fetch(PDO::FETCH_ASSOC);
    $cpoDate = $rowqtn['edt'];
    if($cpoDate!=''){
      $cpodate = date("d-m-Y", strtotime($cpoDate));
    }
    else{
      $cpodate="";
    }
    //$cpodate = date("d-m-Y", strtotime($cpoDate));
    if(isset($rowqtn['qid'])){
    $qid= $rowqtn['qid'];
    }
    if(isset($rowqtn['qtnid'])){
    $qid= $rowqtn['qtnid'];
    }
            $sql41 ="SELECT * FROM `salor` WHERE id='".$qid."'";
            //echo $sql4;
            $statement41 = $connect->prepare($sql41);
            $statement41->execute();
            $row41 = $statement41->fetch(PDO::FETCH_ASSOC);
            echo $row41['entno'];
        if($row41['edt']!=''){
           $qdate=date("d-m-Y", strtotime($row41['edt']));
        }
        else{
          $qdate="";
        }
           
    ?></span>
  </td>
  <td colspan="1" style="border:1px  solid #b7bdc1; height: 30px; border-collapse: collapse;">dated&nbsp;:&nbsp;<br>
  <span  class="left_padding"><?php echo $qdate; ?></span></td>
  <td style="border:1px  solid #b7bdc1; height: 30px; border-collapse: collapse; border-collapse: collapse;">
    OrderNo.<?php
    if($row_inv['order_type']=='cpo'){
    $cpoid= $row_inv['order_id'];
    $sqlqtn ="SELECT * FROM `cpo` WHERE id='".$cpoid."'";
   
    }
    if($row_inv['order_type']=='dpo'){
    $cpoid= $row_inv['order_id'];
    $sqlqtn ="SELECT * FROM `dpo` WHERE id='".$cpoid."'";
   
    }
    $statementqtn = $connect->prepare($sqlqtn);
    $statementqtn->execute();
    $rowqtn = $statementqtn->fetch(PDO::FETCH_ASSOC);
    $cpoDate = $rowqtn['edt'];
    //$cpodate = date("d-m-Y", strtotime($cpoDate));
    if($cpoDate!=''){
      $cpodate = date("d-m-Y", strtotime($cpoDate));
    }
    else{
      $cpodate="";
    }
    ?>
      <br>
    <span  class="left_padding"><?php echo $rowqtn['entno']; ?></span>(<span style="text-transform: uppercase;"><?php echo $row_inv['order_type']; ?></span>)
  </td>
  <td style="border:1px  solid #b7bdc1; height: 30px; border-collapse: collapse;">dated&nbsp;:&nbsp;<br>
  <span  class="left_padding"><?php echo $cpodate; ?></span></td>
  </tr>
  
  <tr>
    <td colspan="2" style="border:1px  solid #b7bdc1; height: 30px; border-collapse: collapse;">Credit days</td>
    <td colspan="2" style="border:1px  solid #b7bdc1; height: 30px; border-collapse: collapse;">Due Date : <br><span  class="left_padding"><?php echo Date('d-m-Y'); ?></span><br>
    </td>
  </tr>
  
  
  
  <tr>
    <td colspan="4" style="border: 1px  solid #b7bdc1; border-collapse: collapse;">Terms<br>
    <span  class="left_padding"><?php echo $row_inv['sterms']; ?></span></td>
  </tr>
</table>
<table style="width:100%; font-size: 12px; border:1px  solid #b7bdc1; border-collapse: collapse;">
  <tr>
    <th style="border:1px  solid #b7bdc1; border-collapse: collapse; width:6%;">S.No.</th>
    <th style="border:1px  solid #b7bdc1; border-collapse: collapse;">Description of goods</th>
    <th style="border:1px  solid #b7bdc1; border-collapse: collapse;">HSN/SAC</th>
    <th style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align: center;">GST%</th>
    <th style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;">Qty</th>
    <th style="border:1px  solid #b7bdc1; border-collapse: collapse; padding-left : 8px;">Unit</th>
    <th style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;">Rate</th>
    <th style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;">Amount</th>
    <th style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right; width:4%;">Disc.Amt</th>
    <th style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;">Tot.Amt</th>
  </tr>
  <?php
  $pidorg= $row_inv['id'];
  $query_itm = "SELECT * FROM `salordet` WHERE pid='".$pidorg."'";
  //echo $query_itm;
  $statement_itm = $connect->prepare($query_itm);
  if($statement_itm->execute())
  {
    $n=1;
    ?>
    <td style="border-right:1px  solid #b7bdc1;border-left:1px  solid #b7bdc1;"><br></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <?php 
    while( $row_itm = $statement_itm->fetch(PDO::FETCH_ASSOC))
    { //print_r($row_inv);
      ?>
    <tr>
      <td style="border-right:1px  solid #b7bdc1;border-left:1px  solid #b7bdc1;"><?php echo $n++; ?></td>
      <td style="border-right:1px  solid #b7bdc1;">
            <?php
            $query_itmn = "SELECT * FROM `mst_item` WHERE id='".$row_itm['itemid']."'";
            $statement_itmn = $connect->prepare($query_itmn);
            if($statement_itmn->execute())
            {
              $row_itmn = $statement_itmn->fetch(PDO::FETCH_ASSOC);
              echo '<b>'.$row_itmn['name'].'</b>';
             echo '<br>'.$row_itm['lnotes'];
            }
             ?>
            </td>
            <td style="border-right:1px  solid #b7bdc1;"><?php echo $row_itmn['hsncode']; ?></td>
            <td style="border-right:1px  solid #b7bdc1;"><?php echo $row_itm['taxtype']; ?>%</td>
            <td  style="border-right:1px  solid #b7bdc1; text-align: right;">
            <?php echo $row_itm['qty']; ?>
            </td>
          <td style="border-right:1px  solid #b7bdc1; padding-left : 8px;">
            <?php
            $query_unit = "SELECT * FROM `mst_unit` WHERE id='".$row_itmn['mainunit']."'";
            $statement_unit = $connect->prepare($query_unit);
            if($statement_unit->execute())
            {
              $row_unit = $statement_unit->fetch(PDO::FETCH_ASSOC);
              $unit=$row_unit['name'];
              echo $row_unit['name'];
            }
          ?>
          </td>
          <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['quotrate']; ?></td>
          
          <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['amt']; ?></td>
          <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['discamt'].'<br>'.$row_itm['discper'].'%'; ?></td>
          <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo amount_format($row_itm['netamt'],2); ?></td>
    </tr>
    <?php
    }
  }
  ?>

  <tr>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1; border-top: 1px  solid #b7bdc1; text-align: right;">
      <?php echo amount_format($row_inv['tgamt'],2); ?></td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    
 <!--  </tr>
    <tr>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;text-align: right;"><i>Other Addition</i></td>
    <td style="border-right:1px  solid #b7bdc1;  text-align: right;"><?php echo $row_inv['oaamt']; ?>
      </td>
  </tr> -->
<!--  <tr>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;text-align: right;"><i>Other Deduction</i></td>
    <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_inv['odamt']; ?>
      </td>
  </tr> 
   <tr>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;text-align: right;"><i>Discount</i></td>
    <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_inv['docdiscamt']; ?>
      </td>
  </tr>-->



  
  <?php for($i=$n;$i<2;$i++){ ?>
  <!-- <tr>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
  </tr> -->
<?php } 

   $sql44 ="SELECT * FROM `accledger` WHERE lid='".$acid."'";
            //echo $sql4;
            $statement44 = $connect->prepare($sql44);
            $statement44->execute();
            $row44 = $statement44->fetch(PDO::FETCH_ASSOC);



   if($row44['lstate']==13)
  {

  ?>

  <!-- <tr>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1; text-align: right;">CGST</td>
    <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php if($row_inv['tcgst']=='') { ?>0.00 <?php } else { echo $row_inv['tcgst']; } ?></td>
  </tr>
  <tr>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1; text-align: right;">SGST</td>
    <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php if($row_inv['tsgst']=='') { ?>0.00 <?php } else { echo $row_inv['tsgst']; } ?></td>
  </tr>

    <tr>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1; text-align: right;">CESS</td>
    <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php if($row_inv['totcess']=='') { ?>0.00 <?php } else { echo $row_inv['totcess']; } ?></td>
  </tr> -->


     <?php }
 else { ?>
   <!--  <tr>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1; text-align: right;">GST</td>
    <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php if($row_inv['tigst']=='') { ?>0.00 <?php } else { echo $row_inv['tigst']; } ?></td>
  </tr> -->

 <?php }  ?>
  <?php for($i=$n;$i<2;$i++){ ?>
 <!--  <tr>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
  </tr> -->
  <?php } ?>

  
  <tr style="border:1px  solid #b7bdc1;">
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1; text-align: right;">Total</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_inv['tqty']; ?></td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1; text-align: right; font-weight: bold; font-size: 16px;"><?php echo $row4['gtxt2']; ?><?php echo amount_format($row_inv['netamt'],$country); ?></td>
  </tr>
  <tr>
  <td colspan="10" style="border:1px  solid #b7bdc1;">
      <span style="font-size: 8px;">Amount in words</span>
      <span style="float:right; text-align: right; font-style: italic;">E & O.E</span>
      <br>
      <!-- Amount in words countrywise -->
      <span style="font-size: 14px; font-weight: bold;">
      <?php echo $row4['gtxt3']." "; ?> <?php echo convertToIndianCurrency($row_inv['netamt'])." "."Only"; ?></span>

    </td>
  </tr>
</table>
<?php if($row44['lstate']==13){ ?>
<table style="width:100%; font-size: 12px;  border-collapse: collapse;">
  <tr>
    <tr style="border:1px  solid #b7bdc1;">
    <th style="width:15%; border-left:1px  solid #b7bdc1;">HSN/SAC</th>
    <th style="width:15%; border-left:1px  solid #b7bdc1; text-align: right;">Taxable Value</th>
    <th style="width:20%; border:1px  solid #b7bdc1; text-align: center;" colspan="2">Central Tax (CGST)</th>
    <th style="width:20%; border:1px  solid #b7bdc1; text-align: center;" colspan="2">State Tax (SGST)</th>
    <th style="width:15%; border-right: 1px solid #b7bdc1; text-align: right;">Total Tax Amount</th>
  </tr>
  <tr>
    <tr>
    <th style="border-left:1px  solid #b7bdc1; border-right:1px  solid #b7bdc1;"></th>
    <th></th>
    <th style="border:1px  solid #b7bdc1; text-align: right;">Rate</th>
    <th style="border:1px  solid #b7bdc1; text-align: right;">Amount</th>
    <th style="border:1px  solid #b7bdc1; text-align: right;">Rate</th>
    <th style="border:1px  solid #b7bdc1; text-align: right;">Amount</th>
    <th style="border-right: 1px  solid #b7bdc1;"></th>
  </tr>
  <?php
  $pidorg= $row_inv['id'];
  $query_itm = "SELECT * FROM `salordet` WHERE pid='".$pidorg."' && itemid!='0'";
  //echo $query_itm;
  $statement_itm = $connect->prepare($query_itm);
  if($statement_itm->execute())
  {
    $i=1;
    $tamt=0.00;
    $sgstamt=0.00;
    $cgstamt=0.00;
    $igstamt=0.00;
    while( $row_itm = $statement_itm->fetch(PDO::FETCH_ASSOC))
    { //print_r($row_inv);
            $query_itmn = "SELECT * FROM `mst_item` WHERE barcode='".$row_itm['ibarcode']."'";
            $statement_itmn = $connect->prepare($query_itmn);
            if($statement_itmn->execute())
            {
              $row_itmn = $statement_itmn->fetch(PDO::FETCH_ASSOC);
        /*$sgstperd = floor($row_itmn['sgstper']);      
        $sgstperf = $row_itmn['sgstper'] - $sgstperd; 
        if($sgstperf=".00")
        {
          $sgstper=$sgstperd;
        }
        else{
          $sgstper=$row_itmn['sgstper'];
        } 
        $cgstperd = floor($row_itmn['cgstper']);      
        $cgstperf = $row_itmn['cgstper'] - $cgstperd; 
        if($sgstperf=".00")
        {
          $cgstper=$cgstperd;
        }
        else{
          $cgstper=$row_itmn['cgstper'];
        } */
      $query_itmn1 = "SELECT * FROM `salordet` WHERE ibarcode='".$row_itm['ibarcode']."' && pid='".$pidorg."'";
            $statement_itmn1 = $connect->prepare($query_itmn1);
          $statement_itmn1->execute();
            
              $row_itmn1 = $statement_itmn1->fetch(PDO::FETCH_ASSOC);
             
      $sgstper = $row_itmn1['taxtype']/2;
       $cgstper = $row_itmn1['taxtype']/2;
              ?>
      <tr>
        <td style="border:1px  solid #b7bdc1;"><?php echo $row_itmn['hsncode']; ?></td>
        <td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['tamt']; ?></td>
        <td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $sgstper; ?>%</td>
        <td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['sgstamt']; ?></td>
        
        <td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $cgstper; ?>%</td>
        <td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['cgstamt']; ?></td>
        <td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['tottax']; ?></td>
      </tr>
      <?php
      $tamt=$tamt+$row_itm['tamt'];
      $sgstamt=$sgstamt+$row_itm['sgstamt'];
      $cgstamt=$cgstamt+$row_itm['cgstamt'];
      $igstamt=$igstamt+$row_itm['tottax'];
    
    }
    }
    ?>
    <tr>
      <td style="border-left: 1px  solid #b7bdc1; border-right: 1px  solid #b7bdc1; text-align: right;">Total</td>
      <td style="border-right: 1px  solid #b7bdc1; text-align: right;"><?php echo number_format($tamt,2); ?></td>
      <td style="border-right: 1px  solid #b7bdc1;"></td>
      <td style="text-align: right; border-right: 1px  solid #b7bdc1;"><?php echo number_format($cgstamt,2); ?></td>
      <td style="border-right: 1px  solid #b7bdc1;"></td>
      <td style="text-align: right; border-right: 1px  solid #b7bdc1;"><?php echo number_format($sgstamt,2); ?></td>
      <td style="text-align: right; border-right: 1px  solid #b7bdc1;"><?php echo number_format($igstamt,2); ?></td>
    </tr>

  <?php
  }
    ?> 
<tr>
    <td colspan="9" style="border:1px  solid #b7bdc1;">
      <span style="font-size: 8px;">GST Amount in words</span>
      <span style="float:right; text-align: right; font-style: italic;">E & O.E</span>
      <br>
      <span style="font-size: 14px;"><?php echo $row4['gtxt3']." "; ?> <?php echo convertToIndianCurrency($igstamt )." "."Only"; ?></span>

    </td>
  </tr>
</table>

<?php } else {
?>


<table style="width:100%; font-size: 12px;  border-collapse: collapse;">
  <tr>
    <tr style="border:1px  solid #b7bdc1;">
    <th style="width:15%; border-left:1px  solid #b7bdc1;">HSN/SAC</th>
    <th style="width:15%; border-left:1px  solid #b7bdc1; text-align: right;">Taxable Value</th>
    <th style="width:20%; border:1px  solid #b7bdc1; text-align: center;" colspan="2"> Tax</th>
  
    <th style="width:15%; border-right: 1px solid #b7bdc1; text-align: right;">Total Tax Amount</th>
  </tr>
  <tr>
    <tr>
    <th style="border-left:1px  solid #b7bdc1; border-right:1px  solid #b7bdc1;"></th>
    <th></th>
    <th style="border:1px  solid #b7bdc1; text-align: right;">Rate</th>
    <th style="border:1px  solid #b7bdc1; text-align: right;">Amount</th>
   
    <th style="border-right: 1px  solid #b7bdc1;"></th>
  </tr>
  <?php
  $pidorg= $row_inv['id'];
  $query_itm = "SELECT * FROM `salordet` WHERE pid='".$pidorg."' && itemid!='0'";
  //echo $query_itm;
  $statement_itm = $connect->prepare($query_itm);
  if($statement_itm->execute())
  {
    $i=1;
    $tamt=0.00;
    $sgstamt=0.00;
    $cgstamt=0.00;
    $igstamt=0.00;
    while( $row_itm = $statement_itm->fetch(PDO::FETCH_ASSOC))
    { //print_r($row_inv);
            $query_itmn = "SELECT * FROM `mst_item` WHERE barcode='".$row_itm['ibarcode']."'";
            $statement_itmn = $connect->prepare($query_itmn);
            if($statement_itmn->execute())
            {
              $row_itmn = $statement_itmn->fetch(PDO::FETCH_ASSOC);
        /*$sgstperd = floor($row_itmn['sgstper']);      
        $sgstperf = $row_itmn['sgstper'] - $sgstperd; 
        if($sgstperf=".00")
        {
          $sgstper=$sgstperd;
        }
        else{
          $sgstper=$row_itmn['sgstper'];
        } 
        $cgstperd = floor($row_itmn['cgstper']);      
        $cgstperf = $row_itmn['cgstper'] - $cgstperd; 
        if($sgstperf=".00")
        {
          $cgstper=$cgstperd;
        }
        else{
          $cgstper=$row_itmn['cgstper'];
        } */
      $query_itmn1 = "SELECT * FROM `salordet` WHERE ibarcode='".$row_itm['ibarcode']."' && pid='".$pidorg."'";
            $statement_itmn1 = $connect->prepare($query_itmn1);
          $statement_itmn1->execute();
            
              $row_itmn1 = $statement_itmn1->fetch(PDO::FETCH_ASSOC);
             
      $sgstper = $row_itmn1['taxtype']/2;
       $cgstper = $row_itmn1['taxtype']/2;
              ?>
      <tr>
        <td style="border:1px  solid #b7bdc1;"><?php echo $row_itmn['hsncode']; ?></td>
        <td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['tamt']; ?></td>
        <td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo  $row_itmn1['taxtype']; ?>%</td>
        <td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['tottax']; ?></td>
      
        <td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['tottax']; ?></td>
      </tr>
      <?php
      $tamt=$tamt+$row_itm['tamt'];
      $sgstamt=$sgstamt+$row_itm['sgstamt'];
      $cgstamt=$cgstamt+$row_itm['cgstamt'];
      $igstamt=$igstamt+$row_itm['tottax'];
    
    }
    }
    ?>
    <tr>
      <td style="border-left: 1px  solid #b7bdc1; border-right: 1px  solid #b7bdc1; text-align: right;">Total</td>
      <td style="border-right: 1px  solid #b7bdc1; text-align: right;"><?php echo number_format($tamt,2); ?></td>
      <td style="border-right: 1px  solid #b7bdc1;"></td>
      <td style="text-align: right; border-right: 1px  solid #b7bdc1;"><?php echo number_format($igstamt,2); ?></td>
   
      <td style="text-align: right; border-right: 1px  solid #b7bdc1;"><?php echo number_format($igstamt,2); ?></td>
    </tr>

  <?php
  }
    ?> 
<tr>
    <td colspan="9" style="border:1px  solid #b7bdc1;">
      <span style="font-size: 8px;">GST Amount in words</span>
      <span style="float:right; text-align: right; font-style: italic;">E & O.E</span>
      <br>
      <span style="font-size: 14px;"><?php echo $row4['gtxt2']; ?> <?php echo convertToIndianCurrency($igstamt )." Only"; ?></span>

    </td>
  </tr>
</table>
<?php } ?>


<table style="width: 100%; font-size: 12px; border: 1px solid #b7bdc1;">
<tr>
    <td width="50%">
     Declaration<br>
  We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct. </td>
    <td style="border-top: 1px  solid #b7bdc1; border-left: 1px  solid #b7bdc1; text-align: right;">For <span style="font-size: 14px; font-weight: bold;"><?php echo $row_com['name']; ?></span>
    <div id="companyseal"><img src='../uploads/seal.png'></div>
    
    <span style="">Authorised Signatory</span></td>
  </tr>
 </table>
 
<table style="width:100%; border-left:1px  solid #b7bdc1;border-right:1px  solid #b7bdc1;border-bottom:1px  solid #b7bdc1;">
<tr><td style="text-align: center; font-size: 12px;">This is a Computer Generated Document</td></tr></table>  
</div>

<br>
<div  id="footer">
<div>&nbsp;<span style="color:#f00;">*</span> Subject to Thrissur Jurisdiction</div><br>

   <!--  <img src="../uploads/a4.png"> -->
    </div>



<?php
}
}
  }
}
else
{
  echo '<p style="text-align:center; color:red">Print Error!...</p>';
}

function convertToIndianCurrency($number) {
    $no = round($number);
    $decimal = round($number - ($no = floor($number)), 2) * 100;    
    $digits_length = strlen($no);    
    $i = 0;
    $str = array();
    $words = array(
        0 => '',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety');
    $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
    while ($i < $digits_length) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += $divider == 10 ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;            
            $str [] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural : $words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural;
        } else {
            $str [] = null;
        }  
    }
    
    $Rupees = implode(' ', array_reverse($str));
    $paise = ($decimal) ? "And Paise " . ($words[$decimal - $decimal%10]) ." " .($words[$decimal%10])  : '';
    return ($Rupees ? $Rupees : '') . $paise ;
}

?>

<style type="text/css" media="print">

#footer {
    display: table-footer-group;
    position: fixed;
    bottom: 0;
    width: 100%;
}
    </style>

</body>
</html>