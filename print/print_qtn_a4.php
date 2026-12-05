<?php
if(isset($_GET['id'])){
include('../config/database_connection.php');
include('../config/amount_format.php');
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
    <title>Print Quotation</title>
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
span{
    padding: 4px !important;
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
        <div style="width:100%; border-collapse: collapse;">
    <div style="text-align: center;
    font-weight: bold;
    font-size: 16px;
    padding: 3px;    border-top: 1px solid #b7bdc1;
    border-left: 1px solid #b7bdc1;
    border-right: 1px solid #b7bdc1;" class="text-center">Quotation</div>
    <?php
       session_start();
    include('../config/database_connection.php');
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

        $id=$_GET['id']; //1;

        $query_inv = "SELECT * FROM `quot` WHERE id='".$id."'";

        //echo $query_inv;

        $statement_inv = $connect->prepare($query_inv);

        if($statement_inv->execute())

        {

          $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);

          //print_r($row_inv);

 $originalDate = $row_inv['edt'];

     $newDate = date("d-m-Y", strtotime($originalDate));


$etype= $row_inv['paymode'];

    $sql3 = "select gcap from genopt where glist='PAYMODE' AND id ='$etype'";

    $statement3 = $connect->prepare($sql3);

    $statement3->execute();

    $row3 = $statement3->fetch(PDO::FETCH_ASSOC);
$branch_details='';
if($row_branch['email']!=''){
    $branch_details.=$row_branch['email'].',' ;
}
if($row_branch['website']!=''){ $branch_details.=$row_branch['website'].',<br>'; }
if($row_branch['tel']!=''){ $branch_details.='Phone:<span  style="font-weight: bold;">'.$row_branch['tel'].'</span>'; }

$acid= $row_inv['acid'];

$sql4 ="SELECT accledger.*,genopt.gtxt2 as gtxt3, genopt.gtxt3 as gtxt2 FROM `accledger` LEFT JOIN genopt ON accledger.country=genopt.gid WHERE accledger.lid='".$acid."'";


$statement4 = $connect->prepare($sql4);

$statement4->execute();

$row4 = $statement4->fetch(PDO::FETCH_ASSOC);
$tdate=date("d-m-Y");


    $enqid= $row_inv['enqid'];
    $sql5 ="SELECT * FROM `enq` WHERE id='".$enqid."'";
    //echo $sql4;
    $statement5 = $connect->prepare($sql5);
    $statement5->execute();
    $row5 = $statement5->fetch(PDO::FETCH_ASSOC);
    if($row5['enqdt']!=''){
        $enqdt=date("d-m-Y", strtotime($row5['enqdt']));
    }
    else{
        $enqdt="";
    }
if($row_branch ['name']!='' && $row_branch ['name']!=' '){
    $branchn='['.$row_branch ['name'].']';
}
else{
    $branchn='';
}
$custdet='';
if($row4['address']!=''){
    $custdet.='&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$row4['address'].'<br>';
}
if($row4['phoneno']!=''){
    $custdet.='&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Phone : '.$row4['phoneno'].'<br>';
}
if($row4['GSTno']!=''){
    $custdet.='&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;GSTNO. : '.$row4['GSTno'].'<br>';
}
?>
<table style="border:1px  solid #b7bdc1;  font-size: 12px; border-collapse: collapse; width:100%">
  <tr>
    <td rowspan="2" style="width:10%;"><img src="../uploads/logo.png" width="180px"></td>
    <th style="font-size:14px; width:50%;"><span style="font-size:14px;"><?php echo $row_com['name']; ?>
    
    </span></th>
    <td colspan="2" style="border:1px  solid #b7bdc1; font-size: 14px; border-collapse: collapse; width:20%;">Qtn.No.<br>&nbsp;&nbsp;<b><?php echo $row_inv['entno']; ?><b></td>
    <td colspan="2" style="border:1px  solid #b7bdc1; border-collapse: collapse; font-size: 14px; width:20%;">Dated : <br>&nbsp;&nbsp;<b><?php
    echo $newDate;
    ?></b></td>
  </tr>
  <tr>
    <td rowspan="2" style="width:30%; text-align: left;">
        <?php echo $row_com['address']; ?><br>
            <?php echo $row_com['email']; ?>,
            <?php echo $row_com['website']; ?><br>
            Phone:<span  style="font-weight: bold;"><?php echo $row_com['tel']; ?></span>, Mobile:<span  style="font-weight: bold;"><?php echo $row_com['mobile']; ?></span>
        </td>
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
    <td colspan="2" rowspan="7">Buyer&nbsp;&nbsp;:&nbsp;
    
      <?php 
            $acid= $row_inv['acid'];
            echo $row4['name'];
            ?><br>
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
      <?PHP 
      echo $row4['email']; ?><br>

  <?PHP }
  else{?>
    <br>
  <?php 
  }
  ?>


<?php
 $lstate= $row4['lstate'];
 $country= $row4['country'];
  $sqlstate ="SELECT gcap FROM `genopt` WHERE gid='".$lstate."' && glist='State'";
     $statementstate = $connect->prepare($sqlstate); 
            $statementstate->execute();
            $rowstate = $statementstate->fetch(PDO::FETCH_ASSOC);
$sqlcountry ="SELECT * FROM `genopt` WHERE gid='".$country."' && glist='country'";
$statement_country = $connect->prepare($sqlcountry); 
$statement_country->execute();
$row_country = $statement_country->fetch(PDO::FETCH_ASSOC);
            ?>


    State: &nbsp;:&nbsp;<?php  echo $rowstate['gcap']; ?><br>
    <?php 
     if($row4['GSTno']!='')
     { ?> 
  <b>GSTNO.&nbsp;:&nbsp;<?php  echo $row4['GSTno']; ?></b><?php } ?></td>
  
 
  </tr>
  <tr>
    <td colspan="2" style="border:1px  solid #b7bdc1; height: 30px; border-collapse: collapse;">Enq.No.<br>
        &nbsp;<?php echo $row5['enqno']; ?></td>
    <td colspan="2" style="border:1px  solid #b7bdc1; height: 30px; border-collapse: collapse;">Enq.Date : <br>&nbsp;&nbsp;<?php echo $enqdt; ?><br>
    </td>
  </tr>
  <tr>
    <td colspan="2" style="border:1px  solid #b7bdc1; height: 30px; border-collapse: collapse;">Credit days</td>
    <td colspan="2" style="border:1px  solid #b7bdc1; height: 30px; border-collapse: collapse;">Due Date : <br>&nbsp;&nbsp;<?php echo $tdate; ?><br>
    </td>
  </tr>
  
  <tr>
    <td colspan="4" style="border: 1px  solid #b7bdc1; border-collapse: collapse;">Terms<br>
    &nbsp;<?php echo $row_inv['sterms']; ?></td>
  </tr>

<table style="width:100%; font-size: 12px; border:1px  solid #b7bdc1; border-collapse: collapse;">
    <tr>
        <th style="border:1px  solid #b7bdc1; border-collapse: collapse; width:6%;">S.No.</th>
        <th style="border:1px  solid #b7bdc1; border-collapse: collapse;" colspan="5">Description of goods</th>
        <!--<th style="border:1px  solid #b7bdc1; border-collapse: collapse;">HSN/SAC</th>-->
        <!--<th style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align: center;">GST%</th>-->
        <th style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;">Qty</th>
        <!--<th style="border:1px  solid #b7bdc1; border-collapse: collapse; padding-left : 8px;">Unit</th>-->
        <th style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;">Rate</th>
        <th style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;">Amount</th>
        <th style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;">Discount</th>
        <th style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;">Tax</th>
        <th style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;">Tot.Amt</th>
    </tr>
    
    <?php
    $pidorg= $row_inv['id'];
    $query_itm = "SELECT * FROM `quotdet` WHERE pid='".$pidorg."' ORDER BY id ASC";
    //echo $query_itm;
    $statement_itm = $connect->prepare($query_itm);
    if($statement_itm->execute())
    {
        $n=1;
    ?>
    <td style="border-right:1px  solid #b7bdc1;border-left:1px  solid #b7bdc1;"><br></td>
    <td style="border-right:1px  solid #b7bdc1;" colspan="5"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <!--<td style="border-right:1px  solid #b7bdc1;"></td>-->
    <!--<td style="border-right:1px  solid #b7bdc1;"></td>-->
    <!--<td style="border-right:1px  solid #b7bdc1;"></td>-->
    <!--<td style="border-right:1px  solid #b7bdc1;"></td>-->
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <?php 
        while( $row_itm = $statement_itm->fetch(PDO::FETCH_ASSOC))
        { //print_r($row_inv);
        ?>
    
        <tr>
            <td style="border-right:1px  solid #b7bdc1;border-left:1px  solid #b7bdc1; text-align: center;"><?php echo $n++; ?></td>
            <td style="border-right:1px  solid #b7bdc1;" colspan="5">
            <?php
            $query_itmn = "SELECT * FROM `mst_item` WHERE id='".$row_itm['itemid']."'";
            $statement_itmn = $connect->prepare($query_itmn);
            if($statement_itmn->execute())
            {
              $row_itmn = $statement_itmn->fetch(PDO::FETCH_ASSOC);
              echo $row_itmn['name'];
              
            }
             ?>
            </td>
            <!--<td style="border-right:1px  solid #b7bdc1;"><?php echo $row_itmn['hsncode']; ?></td>-->
            <!--<td style="border-right:1px  solid #b7bdc1;text-align: right;"><?php echo $row_itm['taxtype']; ?>%</td>-->
            <td  style="border-right:1px  solid #b7bdc1; text-align: right;">
            <?php echo (int)$row_itm['qty']; ?>
            </td>
            <!--<td style="border-right:1px  solid #b7bdc1; padding-left : 8px;">-->
                <?php
            $query_unit = "SELECT * FROM `mst_unit` WHERE id='".$row_itmn['mainunit']."'";
            $statement_unit = $connect->prepare($query_unit);
            if($statement_unit->execute())
            {
              $row_unit = $statement_unit->fetch(PDO::FETCH_ASSOC);
              $unit=$row_unit['name'];
            //   echo $row_unit['name'];
            }
            ?>
            <!--</td>-->
            <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['quotrate']; ?></td>
            
            <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo amount_format($row_itm['amt'],$country); ?></td>
             <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['discamt']; ?></td>

                 <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['tottax']; ?></td>
            <!--<td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['discper'].'&nbsp;|&nbsp;'.$row_itm['discamt'].'%'; ?></td>-->
            <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo amount_format($row_itm['netamt'],$country); ?></td>
        </tr>

<tr>
        <td style="border-right:1px  solid #b7bdc1;border-left:1px  solid #b7bdc1;"><br></td>
    <td style="border-right:1px  solid #b7bdc1;" colspan="5">
      <?php if(!empty($row_itm['lnotes'])){
              echo $row_itm['lnotes'];} ?>
               </td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <td style="border-right:1px  solid #b7bdc1;"></td>
    <!--<td style="border-right:1px  solid #b7bdc1;"></td>-->
    <!--<td style="border-right:1px  solid #b7bdc1;"></td>-->
    <!--<td style="border-right:1px  solid #b7bdc1;"></td>-->
    <!--<td style="border-right:1px  solid #b7bdc1;"></td>-->
    <td style="border-right:1px  solid #b7bdc1;"></td>
</tr>

        <?php
        }
    }
    ?>




 <!--    <tr>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;" colspan="5">&nbsp;</td>
        <!--<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>-->
        <!--<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1 ; border-top: 1px  solid #b7bdc1; text-align: right;">Total</td>
        <td style="border-right:1px  solid #b7bdc1 ; border-top: 1px  solid #b7bdc1; text-align: right;"> <?php if($row_inv['docdiscamt']==0) { $disc =  $row_inv['tdamt']; } 
    else { $disc = $row_inv['docdiscamt']; }  $tott= $row_inv['tgamt']+$disc; 
        echo amount_format($tott,2) ?></td>
    <td style="border-right:1px  solid #b7bdc1 ; border-top: 1px  solid #b7bdc1; text-align: right;"> <?php echo amount_format($disc,2) ?></td>
        <td style="border-right:1px  solid #b7bdc1 ; border-top: 1px  solid #b7bdc1; text-align: right;"><?php if($row_inv['tigst']=='') { ?>0.00 <?php } else { echo $row_inv['tigst']; } ?></td>
    <td style="border-right:1px;"> </td>
        
        
    </tr> -->

 <!--    <tr>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;" colspan="5"></td>
  
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    
    <td style="border-right:1px  solid #b7bdc1;text-align: right;"><i>Other Addition</i></td>
    <td style="border-right:1px  solid #b7bdc1;  text-align: right;"><?php echo $row_inv['oaamt']; ?>
      </td>
  </tr> -->
<!--  <tr>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;" colspan="5"></td>

    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
 
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;text-align: right;"><i>Other Deduction</i></td>
    <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_inv['odamt']; ?>
      </td>
  </tr> -->
   <!-- <tr>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;" colspan="5"></td>
    <!--<td style="border-right:1px  solid #b7bdc1;"></td>-->
    <!--<td style="border-right:1px  solid #b7bdc1;"></td>-->
   <!--  <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td> -->
    <?php $per= $row_inv['docdiscper']; ?>
    <!-- <td style="border-right:1px  solid #b7bdc1;text-align: right;"><i>Tot.Discount -->
    <?php
    if($row_inv['docdiscper']!=0) { 
        $per1 =  explode(".",$per);
        echo $per1[0]."%"; 
        $amt = $row_inv['tgamt']-$row_inv['docdiscamt'];
        $taxper = ($row_inv['tigst']*100)/$row_inv['tgamt'];
        $tax = ($taxper*$amt)/100;
    } 
 ?>
<!-- </td> 
    <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php if($row_inv['docdiscamt']==0) { echo $row_inv['tdamt']; } 
    else { echo $row_inv['docdiscamt']; } ?>
      </td>
  </tr> -->










    
    <?php for($i=$n;$i<4;$i++){ ?>
    <!-- <tr>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;" colspan="5">&nbsp;</td>
    
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    </tr> -->
    <?php } 
  if($row4['lstate']==13)
  {
    ?>

    <!-- <tr>
     <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;" colspan="5">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
  <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1; text-align: right;">CGST</td>
        <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php if($row_inv['docdiscper']!=0) { echo $tax/2; } else if($row_inv['tcgst']=='') { ?>0.00 <?php } else { echo $row_inv['tcgst']; } ?></td>
    </tr>
    <tr>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;" colspan="5">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1; text-align: right;">SGST</td>
        <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php if($row_inv['docdiscper']!=0) { echo $tax/2; } else if($row_inv['tsgst']=='') { ?>0.00 <?php } else { echo $row_inv['tsgst']; } ?></td>
    </tr>
    <tr> -->
    <!-- <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;" colspan="5">&nbsp;</td>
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
  <!-- <tr>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;" colspan="5">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>-->
    <!--<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    <td style="border-right:1px  solid #b7bdc1; text-align: right;">Tot.GST</td>
    <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php if($row_inv['tigst']=='') { ?>0.00 <?php } else { echo $row_inv['tigst']; } ?></td>
  </tr> -->

 <?php }  ?>

    <?php for($i=$n;$i<3;$i++){ ?>
        <tr>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;" colspan="5">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
    </tr>
    <?php } ?>

    
    <tr style="border:1px solid #b7bdc1;">
        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <!--<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>-->
        <!--<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>-->
            <td style="border-right:1px  solid #b7bdc1; text-align: right;" colspan="5">Total</td>
        <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_inv['tqty']; ?></td>
       <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
        <td style="border-right:1px  solid #b7bdc1; text-align: right;"> <?php if($row_inv['docdiscamt']==0) { $disc =  $row_inv['tdamt']; } 
    else { $disc = $row_inv['docdiscamt']; }  $tott= $row_inv['tgamt']+$disc; 
        echo amount_format($tott,2) ?></td>
        <td style="border-right:1px  solid #b7bdc1; text-align: right;"> <?php echo amount_format($disc,2) ?></td>
        <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php if($row_inv['tigst']=='') { ?>0.00 <?php } else { echo $row_inv['tigst']; } ?></td>
        <td style="border-right:1px  solid #b7bdc1; text-align: right; "><?php echo $row4['gtxt2']; ?><?php echo amount_format($row_inv['netamt'],$country); ?></td>
    </tr>
    <tr>
        <td colspan="12" style="border:1px  solid #b7bdc1;">
            <span style="font-size: 8px;">Amount in words </span>
            <span style="float:right; text-align: right; font-style: italic;">E & O.E</span>
            <br>
            <span style="font-size: 14px; font-weight: bold;"><?php echo $row4['gtxt3']." "; ?> <?php echo convertToIndianCurrency($row_inv['netamt']); ?></span>

        </td>
    </tr>
</table>

  <?php 
  if($row4['lstate']==13)
  {
    ?>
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
    $query_itm = "SELECT * FROM `quotdet` WHERE pid='".$pidorg."' && itemid!='0'";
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

      $query_itmn1 = "SELECT * FROM `quotdet` WHERE ibarcode='".$row_itm['ibarcode']."' && pid='".$pidorg."'";
            $statement_itmn1 = $connect->prepare($query_itmn1);
          $statement_itmn1->execute();
            
              $row_itmn1 = $statement_itmn1->fetch(PDO::FETCH_ASSOC);
             
      $sgstper = $row_itm['taxtype']/2;
       $cgstper = $row_itm['taxtype']/2;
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
        <td style="border-right: 1px  solid #b7bdc1; text-align: right;"><?php echo amount_format($tamt,2); ?></td>
        <td style="border-right: 1px  solid #b7bdc1;"></td>
        <td style="text-align: right; border-right: 1px  solid #b7bdc1;"><?php echo amount_format($cgstamt,2); ?></td>
        <td style="border-right: 1px  solid #b7bdc1;"></td>
        <td style="text-align: right; border-right: 1px  solid #b7bdc1;"><?php echo amount_format($sgstamt,2); ?></td>
        <td style="text-align: right; border-right: 1px  solid #b7bdc1;"><?php echo amount_format($igstamt,2); ?></td>
      </tr>

    <?php
    }
      ?> 
<tr>
        <td colspan="9" style="border:1px  solid #b7bdc1;">
            <span style="font-size: 8px;">GST Amount in words</span>
            <span style="float:right; text-align: right; font-style: italic;">E & O.E</span>
            <br>
            <span style="font-size: 14px;"><?php echo $row_country['gtxt2']." ";?><?php echo convertToIndianCurrency($igstamt ); ?></span>

        </td>
    </tr>
</table>

<?php } else
{ ?>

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
  $query_itm = "SELECT * FROM `quotdet` WHERE pid='".$pidorg."' && itemid!='0'";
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

      $query_itmn1 = "SELECT * FROM `quotdet` WHERE ibarcode='".$row_itm['ibarcode']."' && pid='".$pidorg."'";
            $statement_itmn1 = $connect->prepare($query_itmn1);
          $statement_itmn1->execute();
            
              $row_itmn1 = $statement_itmn1->fetch(PDO::FETCH_ASSOC);
             
      $sgstper = $row_itm['taxtype']/2;
       $cgstper = $row_itm['taxtype']/2;
              ?>
      <tr>
        <td style="border:1px  solid #b7bdc1;"><?php echo $row_itmn['hsncode']; ?></td>
        <td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['tamt']; ?></td>
        <td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['taxtype']; ?>%</td>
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
      <td style="border-right: 1px  solid #b7bdc1; text-align: right;"><?php echo amount_format($tamt,2); ?></td>
      <td style="border-right: 1px  solid #b7bdc1;"></td>
      <td style="text-align: right; border-right: 1px  solid #b7bdc1;"><?php echo amount_format($igstamt,2); ?></td>
 
      <td style="text-align: right; border-right: 1px  solid #b7bdc1;"><?php echo amount_format($igstamt,2); ?></td>
    </tr>

  <?php
  }
    ?> 
<tr>
    <td colspan="9" style="border:1px  solid #b7bdc1;">
      <span style="font-size: 8px;">GST Amount in words</span>
      <span style="float:right; text-align: right; font-style: italic;">E & O.E</span>
      <br>
      <span style="font-size: 14px;"><?php echo $row_country['gtxt2']." "?> <?php echo convertToIndianCurrency($igstamt ); ?></span>

    </td>
  </tr>
</table>






  <?php } ?>



<table style="width: 100%; font-size: 12px; border: 1px  solid #b7bdc1;">
<?php
            $query_cl = "SELECT * FROM `accledger` WHERE lid='".$row_com['compbankid']."'";
            $statement_cl = $connect->prepare($query_cl);
            if($statement_cl->execute())
            {
              $row_cl = $statement_cl->fetch(PDO::FETCH_ASSOC);
            ?>
    <tr>
        <td style="padding-top:5px; width:50%;">
            <span style="font-weight: bold;">Company Bank Details:</span><br>
            <span>Account Number&nbsp;:&nbsp;<span style="font-weight: bold;"><?php echo $row_cl['bankacno']; ?></span></span><br>
            <span>Bank Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<span style="font-weight: bold;"><?php echo $row_cl['name']; ?></span></span><br>
            <span>Branch Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<span style="font-weight: bold;"><?php echo $row_cl['bankbr']; ?></span></span><br>
            <span>IFSC Code&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<span style="font-weight: bold;"><?php echo $row_cl['bankbrIFSC']; ?></span></span>
            <?php
        }
            ?><br>
            <span style="text-decoration: underline;
        text-decoration-color: #b7bdc1;
}">Declaration</span><br>
    <span >We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct. <br> &nbsp;</span></td>
        <td style="border-top: 1px solid #b7bdc1; border-left: 1px solid #b7bdc1; text-align: right; padding:5px;">For <span style="font-size: 14px; font-weight: bold;"><?php echo $row_com['name']; ?></span>
        <div id="companyseal"><img src='../uploads/seal.png'></div>
        <span style="">Authorised Signatory</span></td>
    </tr>
 </table>
 
<table style="width:100%; border-left:1px  solid #b7bdc1;border-right:1px solid #b7bdc1;border-bottom:1px  solid #b7bdc1;">
<tr><td style="text-align: center; font-size: 12px; padding: 4px;">This is a Computer Generated Document</td></tr>

</table>    
</div>
</div>
<table style="width:100%; border-left:1px solid #b7bdc1; border-top:1px solid #b7bdc1; border-right:1px solid #b7bdc1;border-bottom:1px solid #b7bdc1; clear: both; margin-bottom:20px;">
<tr><td style=" font-size: 12px; margin-bottom:20px; margin-top: -20px;">
    <span style="text-align: center; font-size:16px; font-weight: bold; padding: 4px;"><u>Terms and Conditions</u></span><br>
    <span style="color:#f00;">*</span> Subject to Thrissur Jurisdiction<br>
    <?php echo $row_inv['tcond']; ?> </td></tr>

</table>
<!--<div  id="footer">-->
<!--    <img src="../uploads/a4.png">-->
<!--    </div>-->

<?php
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
    return ($Rupees ? $Rupees : '') . $paise . " Only";
}

?>

<style type="text/css" media="print">

#footer {
    display: table-footer-group;
    position: fixed;
    clear: both;
    padding-top:40px;
    bottom: 0;
    width: 100%;
}
    </style>
</body>
</html>