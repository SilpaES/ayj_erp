<!-- print -->
   <?php
   session_start();
include('../config/database_connection.php');
?>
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
  <?php 
 //print_r($_SESSION);
$query_com = "SELECT * FROM `company` WHERE id='".$_SESSION['company']."'";
$statement_company = $connect->prepare($query_com);
if($statement_company->execute())
{
  $row_com = $statement_company->fetch(PDO::FETCH_ASSOC);
  //print_r($row_com);
  ?>
  <div id="printMe" style="width:272px; font-size:10px;">
      
        

<div style="float:left;
    text-align:left; width:60px;">
          <img src="../uploads/nisarga-logo.png" width="50px"> 
        </div>

          <div  style="font-size:12px; float: center;
      text-align: center;"><b>
            <?php echo $row_com['name']; ?></b>
            
            
             <div style="float: right;
      text-align: right;">
      
 <?php     
$query_branch = "SELECT * FROM `branch` WHERE id='".$_SESSION['branch']."'";
$statement_branch = $connect->prepare($query_branch );
if($statement_branch ->execute())
{
  $row_branch = $statement_branch ->fetch(PDO::FETCH_ASSOC);
  //print_r($row_com);
echo $row_branch ['name']; 
}
?>
          </div>
            
            
          </div>
         
          <br>
      <div style="float: center;
      text-align: center;">
          <div style="font-size:10px;">
          <?php echo $row_com['address']; ?>
          </div>
          <div style="font-size:10px;">
            <?php echo $row_com['email']; ?>,
            </span><?php echo $row_com['website']; ?><br>
            Phone:<span  style="font-weight: bold;"><?php echo $row_com['tel']; ?></span>
        </div>
      </div>

<div style="font-weight: bold; font-size:10px;">GST.No.:<?php echo $row_branch['GSTNO']; ?></div>
<?php
}
$id=$_GET['id'];
$query_inv = "SELECT * FROM `sal` WHERE entno='".$id."' AND `doctype`=1";
$statement_inv = $connect->prepare($query_inv);
if($statement_inv->execute())
{
  $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
  //print_r($row_inv);
  ?>



      <div  style="text-align:center; width:100%; float:center; font-size:10px;">CASH BILL</div>
      
        
        <div style="float:left;
     
      text-align:left; font-size: 10px;">Inv.No.:<?php echo $row_inv['entno']; ?></div>


      <?php
      $originalDate = $row_inv['edate'];
  $newDate = date("d/m/Y", strtotime($originalDate));
      ?>

        <div style="float:right; font-size: 10px;

      text-align:right;">Date/Time:<?php echo $newDate; ?></div><br>
        <div style="float:left; font-size: 10px;
     
      text-align:left;">Customer:

          <?php
            $query_cust = "SELECT * FROM `accledger` WHERE lid='".$row_inv['acid']."'";
            $statement_cust = $connect->prepare($query_cust);
            if($statement_cust->execute())
            {
              $row_cust = $statement_cust->fetch(PDO::FETCH_ASSOC);
              echo $row_cust['name'];
            }
          ?>

    </div>
      <div  style="float:right; font-size: 10px;
     
      text-align:right;">User:
      <?php
            $query_user = "SELECT * FROM `e_users` WHERE e_user_email='".$_SESSION['username']."'";
           // echo $query_user;
            $statement_user = $connect->prepare($query_user );
            if($statement_user ->execute())
            {
              $row_user = $statement_user ->fetch(PDO::FETCH_ASSOC);
              echo $row_user ['e_user_name'];
            }
          ?></div>
      

<br>
      <table style="width: 272px; font-size: 10px;">
        <thead>

          <tr style="border: 1px solid #000;">
            <th>Sr.</th>
            <th style="text-align: left;">Item</th>
            <th style="text-align: right;">Qty</th>
            <th style="text-align: right;">Rate</th>
            <th style="text-align: right;">Amt</th>
            <th style="text-align: right;">Dis</th>
            <th style="text-align: right;">Net Amt</th>
          </tr>
        </thead>
        <tbody>

<?php
$pid= $row_inv['id'];
$query_itm = "SELECT * FROM `saldet` WHERE pid='".$pid."'";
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
            $query_itmn = "SELECT * FROM `mst_item` WHERE code='".$row_itm['ibarcode']."'";
            $statement_itmn = $connect->prepare($query_itmn);
            if($statement_itmn->execute())
            {
              $row_itmn = $statement_itmn->fetch(PDO::FETCH_ASSOC);
              echo $row_itmn['name'].'<br>';
              echo $row_itm['icode'];
            }
             ?>
            </td>
            <td style="text-align: right;">
            <?php echo $row_itm['qty']; ?>
            <?php
            $query_unit = "SELECT * FROM `mst_unit` WHERE id='".$row_itm['uomid']."'";
            $statement_unit = $connect->prepare($query_unit);
            if($statement_unit->execute())
            {
              $row_unit = $statement_unit->fetch(PDO::FETCH_ASSOC);
              $unit=$row_unit['name'];
              echo $row_unit['name'];
          }
             ?></td>
            <td style="text-align: right;"><?php echo $row_itm['irate']; ?></td>
            <td style="text-align: right;"><?php echo $row_itm['amt']; ?></td>
            <td style="text-align: right;"><?php echo round($row_itm['discamt']); ?></td>
            <td style="text-align: right;"><?php echo $row_itm['netamt']; ?></td>
          </tr>
<?php
}
}
?>
        </tbody>
      </table>
      
          
          <div style="margin-left:80px; float: left; text-align: left; font-size: 10px;">Tot.Qty:<?php echo $row_inv['tqty']; ?></div>
          
          <div style="margin-left:165px; font-size: 10px;"><span style="text-align: right;">Tot.Amt.:</span><span style="text-align: right; float:right;"><?php echo $row_inv['tamt']; ?></span></div>
         <div style="margin-left:160px; font-size: 10px;"><span style="text-align: left;">Disc.Amt.:</span><span style="text-align: right; float:right;"><?php if($row_inv['docdiscamt']=='') { ?>0.00 <?php } else { echo $row_inv['docdiscamt']; } ?></span></div>
          
          <div style="margin-left:163px; font-size: 10px;"><span style="text-align: left;">Tax.Amt.:</span><span style="text-align: right; float:right;">
            <?php if($row_inv['tigst']=='') { ?>0.00 <?php } else { echo $row_inv['tigst']; } ?></span></div>
         
          <div style="margin-left:177px; font-size: 10px;"><span style="text-align: left;">SGST:</span><span style="text-align: right; float:right;">
            <?php if($row_inv['tsgst']=='') { ?>0.00 <?php } else { echo $row_inv['tsgst']; } ?></span></div>
          
          <div style="margin-left:177px; font-size: 10px;"><span style="text-align: left;">CGST:</span><span style="text-align: right; float:right;">
            <?php if($row_inv['tcgst']=='') { ?>0.00 <?php } else { echo $row_inv['tcgst']; } ?></span></div>
          
          
         
          <div style="float: left; text-align: left; font-size: 10px;">Receive Amt.:<?php echo $row_inv['rcvamt']; ?></div><br>
          
          <div style="float: left; text-align: left; font-size: 10px;">Balance Paid:<?php echo $row_inv['balamt']; ?></div>
          <div style="float: right; text-align: right; font-size: 12px;">Net.Amt.:
            <?php echo round($row_inv['netamt']); ?></div>
         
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
   