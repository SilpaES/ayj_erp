<?php
  session_start();
  include('../config/database_connection.php');
   date_default_timezone_set('Asia/Kolkata');
 $from=date("Y-m-d",strtotime($_POST['ddfrom']));  
  $to=date("Y-m-d",strtotime($_POST['ddto']));
    $branch=0;
  $role_id=$_SESSION['role_id'];
  

 if( $role_id == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}
$Grand_total_prate = 0;
$Grand_total_mrp = 0;
$Grand_total_srate = 0;
$Grand_total_qty = 0;
$Grand_total_sales = 0;
$Grand_total_cost = 0;
$Grand_total_GP1 = 0;
$Grand_total_Gross_margin_perc= 0;
$Grand_total_GP2 = 0;
$Grand_total_Perc_of_GP = 0;
$Grand_total_margin_on_MRP = 0;

  $sql="SELECT DISTINCT DATE(stm) AS idate FROM `saldet` WHERE (DATE(stm) BETWEEN '".$from."' AND '".$to."') AND brid='".$_SESSION['branch']."' ORDER BY stm ASC ";

$statement = $connect->prepare($sql);
if($statement->execute())
{
$html.='
<style type="text/css">
  table, th, td {
    border-bottom: 1px solid black;

    padding: 8px;
    line-height: 1.5;
    font-size: 13px;
  }
  table {
    border-collapse: collapse;
  }
  </style>
  <table style="width:100%;">
    <thead>
      <tr>
        <th colspan="14" style="text-align:center">';

          $sqlbrnch = "select name from branch where id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);

          $html.='<h4>GP Report from '.date('d/m/Y',strtotime($_POST['ddfrom'])).' to '.date('d/m/Y',strtotime($_POST['ddto'])).' - '.$rowbrnch['name'].'</h4>
        </th>
      </tr>
      <tr class="border">
      <th> Item/Barcode</th>
        <th> Vendor </th>
         <th> Category </th>
         <th style="text-align:right">Pur.Rate</th>
         <th style="text-align:right">MRP</th>
         <th style="text-align:right">Sale Rate</th>
        <th style="text-align:right">Sale Qty</th>
        <th style="text-align:right">Sales</th>
        <th style="text-align:right">Cost</th>
        <th style="text-align:right">GP</th>
        <th style="text-align:right"> Gross Margin%</th>
        <th style="text-align:right"> GP</th>
        <th style="text-align:right">% of GP</th>
        <th style="text-align:right"> Margin on MRP</th>
      </tr>
    </thead>
    <tbody>';
      
      
      $i=0;
      
      while($row = $statement->fetch(PDO::FETCH_ASSOC))
      {
      
        $sql_inv="SELECT * FROM `saldet` WHERE DATE(stm)='".$row['idate']."' AND brid='".$_SESSION['branch']."' ORDER BY length(pid),pid";
$statement_inv = $connect->prepare($sql_inv);
if($statement_inv->execute())
{
  $totatal_amt=0;
  $totatal_qty=0;
  $bill_number_check="";
  while($row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC))
      {
       $i++;
        $cutomer_name="";
        $html.='
        <tr>
        <td><b>';
          $itid= $row_inv['itemid'];
           $sql3 = "select i.name as name,i.barcode as barcode,i.prate as prate,i.srate as srate,i.mrp as mrp,cat.name as category from mst_item as i LEFT JOIN mst_category as cat ON i.catid=cat.id where i.id='".$itid."'";
            $statement3 = $connect->prepare($sql3);
            $statement3->execute();
            $row3 = $statement3->fetch(PDO::FETCH_ASSOC);
            $html.= $row3['name'].'/</b>'.$row3['barcode'].'</td>';
            // --- fetches the customer name --
             $query2 = $connect->prepare("SELECT `name` FROM `sal` JOIN `accledger` ON acid=lid  WHERE  `id` = '".$row_inv['pid']."'");
              $query2->execute();
              $cutomer_data = $query2->fetch(PDO::FETCH_BOTH);
              $cutomer_name=$cutomer_data['name'];
           
          $html.='<td>'.$cutomer_name.'</td>
           <td>'.$row3['category'].'</td>
          <td style="text-align:right">'.$row3['prate'].'</td> 
           <td style="text-align:right">'.$row3['mrp'].'</td>
          <td style="text-align:right">'.$row3['srate'].'</td>
          <td style="text-align:right">'.$row_inv['qty'].'</td>
          <td style="text-align:right">'.$row_inv['qty']*$row3['srate'].'</td>
          <td style="text-align:right">'.$row_inv['qty']*$row3['prate'].'</td>';
          $GP1= number_format($row3['srate']-($row_inv['qty']*$row3['prate']),2);
          $html.='     
           <td style="text-align:right">'.$GP1.'</td>';
           $Gross_margin_perc= number_format(($GP1*100)/$row3['mrp'],2);
          $html.='     
           <td style="text-align:right">'.$Gross_margin_perc.'</td>';
            $GP2= number_format(($row_inv['qty']*$row3['srate'])-($row_inv['qty']*$row3['prate']),2);
          $html.='     
           <td style="text-align:right">'.$GP2.'</td>';
           $Perc_of_GP= number_format(($GP2*100)/($row_inv['qty']*$row3['srate']),2);
          $html.='     
           <td style="text-align:right">'.$Perc_of_GP.'</td>';
           $margin_on_MRP= number_format((($row3['mrp']-$row3['prate'])/($row3['mrp']))*100,2);
          $html.='     
           <td style="text-align:right">'.number_format($margin_on_MRP,2).'</td></tr>';
            $Grand_total_prate = $Grand_total_prate+$row3['prate'];
       $Grand_total_mrp = $Grand_total_mrp+ $row3['mrp'];
       $Grand_total_srate = $Grand_total_srate+$row3['srate'];
       $Grand_total_qty = $Grand_total_qty+ $row_inv['qty'];
       $Grand_total_sales = $Grand_total_sales+($row_inv['qty']*$row3['srate']);
      $Grand_total_cost = $Grand_total_cost+($row_inv['qty']*$row3['prate']);
      $Grand_total_GP1 = $Grand_total_GP1+$GP2;
      $Grand_total_Gross_margin_perc= $Grand_total_Gross_margin_perc+$Gross_margin_perc;
      $Grand_total_GP2 = $Grand_total_GP2+$total_GP2;
      $Grand_total_Perc_of_GP = $Grand_total_Perc_of_GP+$Perc_of_GP;
      $Grand_total_margin_on_MRP = $Grand_total_margin_on_MRP+$margin_on_MRP; 
       
      }


    }
   
  }

}
 
    $html.='
    
    </tbody>
      <tfoot>
       <tr>
                    <th colspan="3" rowspan="2">Grand Total</th>
                    <th style="text-align:right">'.$Grand_total_prate.'</th>
                    <th></th>
                    <th style="text-align:right">'.$Grand_total_srate.'</th>
                    <th></th>
                    <th style="text-align:right">'.$Grand_total_sales.'</th>
                    <th colspan="2"></th>
                    <th style="text-align:right">'.$Grand_total_Gross_margin_perc.'</th>
                    <th></th>
                    <th style="text-align:right">'. $Grand_total_Perc_of_GP.'</th>
                </tr>
                <tr>
                <th></th>
                  <th style="text-align:right">'.$Grand_total_mrp.'</th>
                  <th></th>
                   <th style="text-align:right">'.$Grand_total_qty.'</th>
                   <th></th>
                  <th style="text-align:right">'.$Grand_total_cost.'</th>
                  <th colspan="4"></th>
                  <th style="text-align:right">'.$Grand_total_margin_on_MRP.'</th>
                </tr>
                <tr>
                    <td colspan="14">'.date("d-m-Y h:i:sa").' </td>
                </tr>
            </tfoot>
  </table>';

  if (isset($_POST['export'])) 
{
  header('Content-Type: application/xls');
  header('Content-Disposition: attachment;filename="'.$rowbrnch['name'].'-Item-Details-report.xls"');
}
        

echo $html;
