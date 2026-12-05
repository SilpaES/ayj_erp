<!-- print -->
   <?php
   session_start();
include('../config/database_connection.php');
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
 $roleid=$_SESSION['role_id'];
if( $roleid == 1)
{
 $branch= $_SESSION['selbranch'] ;
}
else
{
  $branch=$_SESSION['branch'];
}
 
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
$query_branch = "SELECT * FROM `branch` WHERE id='".$_SESSION['branch']."'";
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
            GST.No.:<span  style="font-weight: bold;"><?php echo $row_branch['GSTNO']; ?></span>
        </div>
      </div>

<!--<div style="font-weight: bold; font-size:14px; ">GST.No.:<?php echo $row_branch['GSTNO']; ?></div>-->
<?php
}
$id=$_GET['id'];
$query_inv = "SELECT * FROM fprd WHERE id='".$id."'";
//echo $query_inv ;
$statement_inv = $connect->prepare($query_inv);
if($statement_inv->execute())
{
  $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
// print_r($row_inv);
  ?>



      <div  style="text-align:center; width:100%; margin-top: 5px; float:center; font-size:10px;"> BILL</div>
      
        
    
      <div  style="float:center; font-size: 10px;">
     
   </div>
      


      <table style="">
        <thead>

          <tr>
            <th>Sr.No</th>
            <th style="text-align: left;">Item</th>
             <th style="text-align: left;">UOM</th>
            <th style="text-align: right;">Qty</th>
            <th style="text-align: right;">Rate</th>
           
             <th style="text-align: right;">Barcode</th>
            <th style="text-align: right;">Expiry date</th>
            <th style="text-align: right;">Batchcode</th>
          </tr>
        </thead>
        <tbody>

<?php
$pid= $row_inv['id'];
$query_itm = "SELECT * FROM fprd WHERE id='".$id."'";
$statement_itm = $connect->prepare($query_itm);
if($statement_itm->execute())
{
    
$i=1;
 while( $row_itm = $statement_itm->fetch(PDO::FETCH_ASSOC))
 { 
  ?>

          <tr>
            <td><?php echo $i++; ?></td>
            <td>
            <?php
           $str = $row_itm['product'];
              echo $str;
            
             ?>
            </td>
           
            <td>
            <span style="font-size: 7px;"><?php
            $query_unit = "SELECT * FROM `mst_unit` WHERE id='".$row_itm['uid']."'";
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
             <td style="text-align: right;">
            <?php echo $row_itm['qty']; ?>
            </td>
            <td style="text-align: right;"><?php echo $row_itm['rate']; ?></td>
            <td style="text-align: right;"><?php echo $row_itm['barcode']; ?></td>
            <td style="text-align: right;"><?php echo $row_itm['expdt']; ?></td>
            
            <?php
            $batchid = $row_itm['batchno'];
            $smt = $connect->prepare("select id , batchno from itc where id ='$batchid'");
$smt->execute();
$batchno = $smt->fetchAll();
$batchname = $batchno[0]['batchno'];
            ?>
             <td style="text-align: right;"><?php echo $batchname; ?></td>
           </tr>
<?php
}
}
?>
        </tbody>
      </table>
      
         
       <!--   <div style="width:75.5%; margin-top: 5px; float: left; text-align: right; font-size: 10px;">Tot.Qty:<?php echo $row_inv['tqty']; ?></div>
          
          <div style="font-size: 10px; margin-top: 5px; text-align: right; float:right; width:20%;">Tot.Amt.&nbsp;:<?php echo $row_inv['tamt']; ?></div> -->
<br>
        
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
    <div style="text-align: center; font-size: 10px;"><b>"Thank You "</b></div>

    </div>
   <!-- end print -->
 </body>
 </html>
   