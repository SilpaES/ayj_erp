<style>
.padding_report{
     padding-left:2px;
     padding-right:2px;"
}
</style>
<?php
  session_start();
  include('../config/database_connection.php');
 $from=date("Y-m-d",strtotime($_POST['ddfrom']));  
  $to=date("Y-m-d",strtotime($_POST['ddto']));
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
if(isset($_POST['item'])&&($_POST['item']!='')){
     
$sql="SELECT DISTINCT DATE(adate) AS idate  FROM `inwdet` WHERE itemid='".$_POST['item']."' AND brid='".$branch."' AND (DATE(adate) BETWEEN '".$from."' AND '".$to."') ORDER BY adate ASC ";
}
else{
  $sql="SELECT DISTINCT DATE(adate) AS idate FROM `inwdet` WHERE (DATE(adate) BETWEEN '".$from."' AND '".$to."') AND brid='".$branch."' ORDER BY adate ASC ";

}
//echo $sql;
//exit;
//echo $_POST['party'];
$statement = $connect->prepare($sql);
if($statement->execute())
{
?>
<form id="form1" runat="server">
<div class="text-center"><b>Inward Report from <?php echo date('d/m/Y',strtotime($_POST['ddfrom']));?> to <?php echo date('d/m/Y',strtotime($_POST['ddto']));?></b></div>
  <table style="width:100%;">
    <thead>
      <tr>
        <th colspan="16" class="text-right">
          <?php
          //$branch= $_SESSION['branch'];
          $sqlbrnch = "select name from branch where id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
          echo $rowbrnch['name'];
          ?>
        </th>
      </tr>
      <tr class="border">
        <th class="padding_report">Date</th>
        <th class="padding_report" class="padding_report"> Bill No.</th>
        <th class="padding_report"> Item Name </th>
        <th class="text-right padding_report padding_report">Qty</th>
        <th class="text-right padding_report">Amt</th>
        <th class="text-right padding_report"> NetAmt</th>
      </tr>
    </thead>
    <tbody>
      
      <?php 
      $i=0;
      $GrandTot=0;
      $GrandQty=0;
      while($row = $statement->fetch(PDO::FETCH_ASSOC))
      {
        if(isset($_POST['item'])&&($_POST['item']!='')){
        $sql_inv="SELECT * FROM `inwdet` WHERE DATE(adate)='".$row['idate']."'AND brid='".$branch."' AND itemid='".$_POST['item']."'
         ORDER BY length(pid),pid ";
      }
      else
      {
        $sql_inv="SELECT * FROM `inwdet` WHERE DATE(adate)='".$row['idate']."' AND brid='".$branch."' ORDER BY length(pid),pid";
      }
//echo $sql_inv;
$statement_inv = $connect->prepare($sql_inv);
if($statement_inv->execute())
{
  $totatal_amt=0;
  $totatal_qty=0;
  while($row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC))
      {
        $i++;
        ?>
        <tr>
          <td class="padding_report"><?php echo date('d/m/Y',strtotime($row_inv['adate']));?></td>
          <td class="padding_report">
            <?php 
            $inv= $row_inv['pid'];
            $sql2 = "select entno from inw where id='".$inv."'";
            $statement2 = $connect->prepare($sql2);
            $statement2->execute();
            $row2 = $statement2->fetch(PDO::FETCH_ASSOC);
            $entno= $row2['entno'];
            echo $entno;
            ?>
          </td>
          
          <td class="padding_report"><?php 
          if( $row_inv['icode']==100)
          {
              echo "Vegitables & Fruits";
              $mrp=$row_inv['amt'];
          }
          else{
            $itid= $row_inv['itemid'];
            $sql3 = "select name,mrp from mst_item where id='".$itid."'";
            $statement3 = $connect->prepare($sql3);
            $statement3->execute();
            $row3 = $statement3->fetch(PDO::FETCH_ASSOC);
            echo $row3['name'];
            $mrp=$row3['mrp'];
            }
            ?></td>
          
          <td class="text-right padding_report"><?php echo $row_inv['qty']?></td>
          
          <td class="text-right padding_report"><?php echo $mrp;?></td>
          <td class="text-right padding_report"><?php echo $row_inv['netamt']?></td>
          
        <?php
        $totatal_amt=$totatal_amt+$row_inv['netamt'];
        $totatal_qty=$totatal_qty+$row_inv['qty'];

      }
    }
    ?>

    <tr class="border-qty"><td colspan="3" class="text-right"><b>Total</b></td>
      <td class="total"> <b> <?php echo number_format($totatal_qty, 0, '.', ''); ?></b></td>
      <td colspan="2">&nbsp;</td></tr>
      <tr class="border-tot"><td class="total" colspan="6"><b> <?php echo number_format($totatal_amt, 2, '.', ''); ?></b></td>
      </tr>
    <?php
   $GrandTot=$GrandTot+$totatal_amt; 
   $GrandQty=$GrandQty+$totatal_qty; 

  }
}
    ?>
    <tr><td colspan="3" class="text-right"><b>Grand Total</b></td>
      <td class="total"> <b> <?php echo number_format($GrandQty, 0, '.', ''); ?></b></td>
      <td colspan="2">&nbsp;</td></tr>
      <tr><td class="total" colspan="6"><b> <?php echo number_format($GrandTot, 2, '.', ''); ?></b></td>
      </tr>
    </tbody>
      <tfoot>
                <tr>
                    <td colspan="16">
                        <?php 
                        date_default_timezone_set('Asia/Kolkata');
                        echo date("d-m-Y h:i:sa"); ?>
                    </td>
                </tr>
            </tfoot>
  </table>
</form>
<style>
.border{
  border-top:1px solid #848484;
  border-bottom:1px solid #848484;
}
.border-qty{
     border-top:1px solid #848484;
  }
  .border-tot{
     border-bottom:1px solid #848484;
  }
.total{
    text-align: right;
  }
  th,div{
    font-size: 10px;
  }
  td{
    font-size: 9px;
  }

  </style>
<style type="text/css" media="print">
        
        thead
        {
            display: table-header-group;

        }
        tfoot
        {
            display: table-footer-group;
        }
    </style>
        
        
        
     
  <style>
.border{
  border-top:1px solid #848484;
  border-bottom:1px solid #848484;
}
.border-qty{
     border-top:1px solid #848484;
  }
  .border-tot{
     border-bottom:1px solid #848484;
  }
.total{
    text-align: right;
  }
  th,div{
    font-size: 10px;
  }
  td{
    font-size: 9px;
  }

  </style>
<style type="text/css" media="print">
        
        thead
        {
            display: table-header-group;

        }
        tfoot
        {
            display: table-footer-group;
        }
    </style>
        

