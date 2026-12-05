
<?php
  session_start();
  include('../config/database_connection.php');
  date_default_timezone_set('Asia/Kolkata'); 
 if($_POST['days']!="")
  {
  $days=$_POST['days'];
  $no_items=$_POST['no_items'];

 $to=date("Y-m-d");
 $from=date("Y-m-d",strtotime('-'.$days.'days')); 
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
 $tot_qty=0;
$tot=0;
$html='
<style type="text/css">
  table, th, td {
    border-bottom: 1px solid black;
    padding: 8px;
    line-height: 1;
    font-size: 13px;
  }
  table {
    border-collapse: collapse;
  }

  @media print{@page {size: portrait}}

  </style>
  <table style="width:100%;">
      <tr>
        <th colspan="9" style="text-align:center;">';

          $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
          $html.='
          <h4> <b>'.
  $rowbrnch['cmpname'].'</h4><h5>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
   '.$rowbrnch['TINNO'].'</b></th></tr></table>
    <table style="width:100%;">
    <thead>
      <tr>
        <th colspan="9" style="text-align:center;">'.$days.' Days Fast-Moving Item Report</h5>
        </th>
      </tr>
      <tr class="border">
        <th>Code</th> 
        <th> BarCode</th>
        <th> Name</th>
        <th class="text-right"> Percent Of Sale</th>
      <th class="text-right"> Quantity</th>
       <th class="text-right"> Total Stock</th>
        <th style="text-align:right">Net Amt</th>
      
      </tr>
    </thead>
    <tbody>';
  $query1="SELECT sd.itemid as itemid, SUM(sd.qty) AS tqty, SUM(sd.netamt) AS tamt
FROM sal LEFT JOIN saldet sd ON sal.id=sd.pid 
WHERE sal.brid='$branch' AND sal.edate >= '$from'
GROUP BY sd.itemid
ORDER BY SUM(sd.qty) DESC
LIMIT $no_items";
$stmt1 = $connect->prepare($query1);
$stmt1->execute();
while($r= $stmt1->fetch(PDO::FETCH_ASSOC))
{

$sql="SELECT i.id as id,i.code,i.barcode,i.name as name,i.rol,i.qoh as qoh,i.prate,i.srate,i.mrp, u.name as unit FROM mst_item i LEFT JOIN mst_unit u ON i.mainunit=u.id WHERE i.branch_id='$branch' AND i.id= '".$r['itemid']."'";
$statement = $connect->prepare($sql);
$statement->execute(); 

$row = $statement->fetch(PDO::FETCH_ASSOC);

if($row['qoh']>0)
{
$tot_qoh=0;
$perc_qoh=0;
$tot_qoh = $r['tqty']+$row['qoh'];
$perc_qoh = round(($r['tqty']*100)/$tot_qoh,2);
$tot_qty=$tot_qty+$r['tqty'];
$tot=$tot+$r['tamt'];
   $html.='
        <tr>
          <td>'. $row['code'].'</td>
         <td>'. $row['barcode'].'</td>
         <td>'. $row['name'].'</td>
         <td align="center"><div style="background-color:green; width:'.$perc_qoh.'%; height:20%;color:red" title="Sale Rate:'. $row['srate'].'">'.$perc_qoh.'%</div></td>
         <td class="text-right">'. $r['tqty'].'</td>
         <td class="text-right">'. $tot_qoh.'</td>
         <td class="text-right">'. $r['tamt'].'</td></tr>';
  }      
        
    }    
 
    $html.='
    </tbody>
      <tfoot>
                <tr>
        <td colspan="4" align="right"><b>Tot.Qty</td>
        <td align="right"><b>'.$tot_qty.'</td>
        <td></td>
      </tr>
      <tr>
        <td colspan="6" align="right"><b>Tot.Amt</td>
        <td align="right"><b>'.number_format($tot).'</td>
      </tr>
       <tr>
                    <td colspan="7" align="right">'.date("d-m-Y h:i:sa").'</td>
                </tr>
            </tfoot>
  </table>';



if(isset($_POST['export'])) 
{
  header('Content-Type: application/xls');
  header('Content-Disposition: attachment;filename="'.$days.' Days Fast-Moving Item Report.xls"');
}
if($tot_qty==0)
{
  echo "No Data Found";
}
else
{
  echo $html;
}

}