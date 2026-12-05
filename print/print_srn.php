<!-- print -->
<?php
session_start();
if(empty($_SESSION['username'])&&(empty($_SESSION['branch']))) {
    ?><script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
   //header('Location:../login.php');
   exit;
}
?>
<?php
include('../config/database_connection.php');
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
  <title>Print Invoice</title>
  <script>
  window.onload = function() {
     window.print();
    //document.getElementById('printMe').style.display = 'none';
  };
  function printDiv(divName){ 
    var printContents = document.getElementById(divName).innerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
  }
  </script>
  <style>
  div{
    font-weight: 600;
  }
  body{
    /*font-family:  Verdana, Geneva, sans-serif;*/
    font-family: Arial, Helvetica, sans-serif;
  }
  @page{
    margin-left: 1px;
    margin-right: 1px;
    margin-top: 1px;
    margin-bottom: 1px;
  }
  table,  th {  
  border-top: 1px solid #000000;
  border-bottom: 1px solid #000000;
  text-align: left;
}

table {
  border-collapse: collapse;
  width: 100%;
}
/*@page{
margin-left: 0px;
margin-right: 0px;
margin-top: 0px;
margin-bottom: 0px;
}*/
</style>
  <?php 
 //print_r($_SESSION);
$query_com = "SELECT * FROM `company` WHERE id='".$_SESSION['company']."'";
$statement_company = $connect->prepare($query_com);
if($statement_company->execute())
{
  $row_com = $statement_company->fetch(PDO::FETCH_ASSOC);
  //print_r($row_com);
  ?>
  </head>
<body>
  <div id="printMe" style="width:100%; font-size:10px;">
      
        

          <div  style="font-size:18px; float: center;
      text-align: center;"><b>
            <?php echo $row_com['name']; ?></b><br>
            <span style="font-size:11px; padding-top: 15px; float: center;
      text-align: center;">
      
 <?php     
$query_branch = "SELECT * FROM `branch` WHERE id='".$branch."'";
$statement_branch = $connect->prepare($query_branch );
if($statement_branch ->execute())
{
  $row_branch = $statement_branch ->fetch(PDO::FETCH_ASSOC);
  //print_r($row_com);
echo $row_branch ['name']; 
}
?>
          </span>
                        
          </div>
          
      <div style="float: center;text-align: center;">
          <div style="font-size:10px;">
          <?php echo $row_branch['address']; ?>
          </div>
          <div style="font-size:10px;">
            <?php echo $row_branch['email']; ?>,
            </span><?php echo $row_branch['website']; ?><br>
            Phone:<span  style="font-weight: bold;"><?php echo $row_branch['tel']; ?></span><br>
            GST.NO.:<span  style="font-weight: bold;"><?php echo $row_branch['GSTNO']; ?></span>
        </div>
      </div>

<!--<div style="font-weight: bold; font-size:14px; ">GST.No.:<?php echo $row_branch['GSTNO']; ?></div>-->
<?php
}
$id=$_GET['id'];
$query_inv = "SELECT * FROM `salret` WHERE id='".$id."'";
$statement_inv = $connect->prepare($query_inv);
if($statement_inv->execute())
{
  $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
  //print_r($row_inv);
  ?>



      <div  style="text-align:center; width:100%; margin-top: 5px; float:center; font-size:10px;">SALES RETURN</div>
      
        
        <div style="float:left;
     
      text-align:left; font-size: 10px;">Inv.No.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo str_pad($row_inv['entno'], 4, '0', STR_PAD_LEFT); ?></div>


      <?php
      $originalDate = $row_inv['edt'];
  $newDate = date("d/m/Y", strtotime($originalDate));
      ?>

        <div style="float:right; font-size: 10px;

      text-align:right;">Date : <?php echo $newDate; ?></div><br>
        <div style="float:left; font-size: 10px;
     
      text-align:left;">Customer:

          <?php
            $query_custs = "SELECT * FROM `accledger` WHERE lid='".$row_inv['acid']."'";
            //echo $query_custs;
            $statement_custs = $connect->prepare($query_custs);
            if($statement_custs->execute())
            {
              //echo "sdfsad";
              $row_custs = $statement_custs->fetch(PDO::FETCH_ASSOC);
              echo $row_custs['name'];
              $lstate=$row_custs['lstate'];
            }
          ?>

    </div>
      <div  style="float:center; font-size: 10px;
     
      text-align:right;">User : 
      <?php
            $query_user = "SELECT * FROM `mst_user` WHERE userid='".$row_inv['usrid']."'";
            //echo $query_user;
            $statement_user = $connect->prepare($query_user );
            if($statement_user ->execute())
            {
              $row_user = $statement_user ->fetch(PDO::FETCH_ASSOC);
              echo $row_user ['username'];
            }
          ?></div>
      


      <table style="width: 100%; margin-top: 5px; font-size: 9px;">
        <thead>

          <tr>
            <th>Sr.</th>
            <th style="text-align: left;">Item</th>
            <th style="text-align: right;">Qty</th>
            <th style="text-align: right;">Rate</th>
            <th style="text-align: right;">Amt</th>
            <th style="text-align: right;">&nbsp;Tax(%)</th>
            <th style="text-align: right;">Net Amt</th>
          </tr>
        </thead>
        <tbody>

<?php
$pid= $row_inv['id'];
$query_itm = "SELECT * FROM `salretdet` WHERE pid='".$pid."'";
$statement_itm = $connect->prepare($query_itm);
if($statement_itm->execute())
{
$i=1;
 while( $row_itm = $statement_itm->fetch(PDO::FETCH_ASSOC))
 { //print_r($row_inv);
  ?>

          <tr>
            <td><?php echo $i++; ?></td>
            <td>
            <?php
            if($row_itm['icode']==100)
            {
              $str="Vegitables & Fruits";  
            }
            else{
            $query_itmn = "SELECT * FROM `mst_item` WHERE id='".$row_itm['itemid']."'";
            $statement_itmn = $connect->prepare($query_itmn);
            if($statement_itmn->execute())
            {
              $row_itmn = $statement_itmn->fetch(PDO::FETCH_ASSOC);
              $str=$row_itmn['name'];
              if (strlen($str) > 10){
              $str = substr($str, 0, 10);
            }
            }
            }
              echo $str;
            
             ?>
            </td>
            <td style="text-align: right;">
            <?php echo $row_itm['qty']; ?>
            <span style="font-size: 7px;"><?php
            $query_unit = "SELECT * FROM `mst_unit` WHERE id='".$row_itmn['mainunit']."'";
            $statement_unit = $connect->prepare($query_unit);
            if($statement_unit->execute())
            {
              $row_unit = $statement_unit->fetch(PDO::FETCH_ASSOC);
              $unit=$row_unit['name'];
              if($unit!=''){
              echo '('.$row_unit['name'].')';
            }
          }
             ?></span></td>
            <td style="text-align: right;"><?php echo $row_itm['irate']; ?></td>
            <td style="text-align: right;"><?php echo $row_itm['amt']; ?></td>
            <td style="text-align: right;"><?php echo $row_itmn['igstper']; ?>%</td>
            <td style="text-align: right;"><?php echo $row_itm['netamt']; ?></td>
          </tr>
<?php
}
}
?>
        </tbody>
      </table>
      
         
          <div style="width:45%; margin-top: 5px; float: left; text-align: right; font-size: 10px;">Tot.Qty:<?php echo $row_inv['tqty']; ?></div>
          
          <div style="font-size: 10px; margin-top: 5px; text-align: right; float:left; width:30%;">Tot.Amt.&nbsp;:</div><div style="font-size: 10px; margin-top: 5px; text-align: right; float:right; width:25%;"><?php echo $row_inv['tgamt']; ?></div><br>
         <div style="font-size: 10px; text-align: right; float:left; width:75%;">Disc.Amt.&nbsp;:</div><div style="font-size: 10px; text-align: right; float:right; width:25%;"><?php if($row_inv['docdiscamt']=='') { ?>0.00 <?php } else { echo $row_inv['docdiscamt']; } ?></div><br>
          <?php if( $lstate!=13)
          {
            ?>
          <div style="font-size: 10px; text-align: right; float:left; width:75%;">Tax.Amt.&nbsp;:</div><div style="font-size: 10px; text-align: right; float:right; width:25%;">
            <?php if($row_inv['tigst']=='') { ?>0.00 <?php } else { echo $row_inv['tigst']; } ?></div><br>
          <?php } ?>
          
          <div style="font-size: 10px; text-align: right; float:left; width:75%;">CGST&nbsp;:</div><div style="font-size: 10px; text-align: right; float:right; width:25%;">
            <?php if($row_inv['tcgst']=='') { ?>0.00 <?php } else { echo $row_inv['tcgst']; } ?></div><br>
          
          <div style="font-size: 10px; text-align: right; float:left; width:75%;">SGST&nbsp;:
           </div><div style="font-size: 10px; text-align: right; float:right; width:25%;"> <?php if($row_inv['tsgst']=='') { ?>0.00 <?php } else { echo $row_inv['tsgst']; } ?></div><br>


           <div style="font-size: 10px; text-align: right; float:left; width:75%;">Other Addition&nbsp;:
           </div><div style="font-size: 10px; text-align: right; float:right; width:25%;"> <?php if($row_inv['oaamt']=='') { ?>0.00 <?php } else { echo $row_inv['oaamt']; } ?></div><br>
           <div style="font-size: 10px; text-align: right; float:left; width:75%;">Other Deduction&nbsp;:
           </div><div style="font-size: 10px; text-align: right; float:right; width:25%;"> <?php if($row_inv['odamt']=='') { ?>0.00 <?php } else { echo $row_inv['odamt']; } ?></div><br>
           



            <div style="font-size: 10px; text-align: right; float:left; width:75%;">CESS&nbsp;:</div><div style="font-size: 10px; text-align: right; float:right; width:25%;">
            <?php if($row_inv['totcess']=='') { ?>0.00 <?php } else { echo $row_inv['totcess']; } ?></div><br><br>
         
          <div style="float: left; text-align: left; font-size: 10px;">Received Amount.:<?php echo $row_inv['rcvamt']; ?></div><br>
          
          <div style="float: left; text-align: left; font-size: 10px;">Balance Amount:<?php echo $row_inv['balamt']; ?></div>
          <div style="float: right; text-align: right; font-size: 18px;">Net.Amt.:
            <?php echo number_format(round($row_inv['netamt']),2); ?></div>
         
<?php
}
?>  
<br>
<div style="float: left; text-align: left; font-size: 10px;">
<?php 
$date = date_default_timezone_set('Asia/Kolkata');
echo $today = date("d/m/Y g:i a");
 ?></div>
   <br><br>
    <div style="text-align: center; font-size: 10px;"><b>"Thank You Visit Again"</b></div>

    </div>
   <!-- end print -->
 </body>
 </html>
   