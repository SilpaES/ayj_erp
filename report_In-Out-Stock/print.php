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
$value= $_POST['value'];
$s= $_POST['s'];
$tot_qty=0;
$tot=0;
$i=0;
if($value==0)
{
  if($s=="s")
  {
$sql="SELECT i.code,i.barcode,i.name as name,i.rol,i.qoh as qoh,i.prate,i.srate,i.mrp, u.name as unit,i.qoh*i.srate as Amount FROM mst_item i LEFT JOIN mst_unit u ON i.mainunit=u.id WHERE i.qoh=0 && i.branch_id='$branch' ORDER BY i.qoh DESC";
  }
  if($s=="p")
  {
$sql="SELECT i.code,i.barcode,i.name as name,i.rol,i.qoh as qoh,i.prate,i.srate,i.mrp, u.name as unit,i.qoh*i.prate as Amount FROM mst_item i LEFT JOIN mst_unit u ON i.mainunit=u.id WHERE i.qoh=0 && i.branch_id='$branch' ORDER BY i.qoh DESC";
}
}
else
{
  if($s=="s")
  {
  $sql="SELECT i.code,i.barcode,i.name as name,i.rol,i.qoh as qoh,i.prate,i.srate,i.mrp, u.name as unit,i.qoh*i.srate as Amount FROM mst_item i LEFT JOIN mst_unit u ON i.mainunit=u.id WHERE i.qoh>0 && i.branch_id='$branch' ORDER BY i.qoh DESC";
}
if($s=="p")
{
  $sql="SELECT i.code,i.barcode,i.name as name,i.rol,i.qoh as qoh,i.prate,i.srate,i.mrp, u.name as unit,i.qoh*i.prate as Amount FROM mst_item i LEFT JOIN mst_unit u ON i.mainunit=u.id WHERE i.qoh>0 && i.branch_id='$branch' ORDER BY i.qoh DESC";
}
}

$statement = $connect->prepare($sql);
if($statement->execute())
{
    $count = $statement->rowCount();
    if($count==0)
    {
      $html="No data Found";
    
    }
    else{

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
 <span id="no_items1" style="margin-left:-1000px; color:red; font-weight:bold; font-family: Lucida Console, Courier, monospace; font-size: 20px;"></span>
  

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
        <th colspan="9" style="text-align:center;">Stock Report As On '.date("d/m/Y").'</h5>
        </th>
      </tr>
      <tr class="border">
        <th>Code</th> 
        <th> BarCode</th>
        <th> Name</th>
        <th> Unit </th>
        <th class="text-right">Pur.Rate </th>
        <th class="text-right">Sale.Rate </th>
        <th class="text-right">MRP</th>
      <th style="text-align:right">Q.O.H</th>
      <th style="text-align:right">Amount</th>
      
      </tr>
    </thead>
    <tbody>';
      while($row = $statement->fetch(PDO::FETCH_ASSOC))
      {
        $i++;
        $tot_qty=$tot_qty+$row['qoh'];
        $tot=$tot+$row['Amount'];
        $html.='
        <tr>
          <td>'. $row['code'].'</td>
         <td>'. $row['barcode'].'</td>
         <td>'. $row['name'].'</td>
         <td>'. $row['unit'].'</td>
         <td class="text-right">'. $row['prate'].'</td>
         <td class="text-right">'. $row['srate'].'</td>
         <td class="text-right">'. $row['mrp'].'</td>
         <td class="text-right">'. $row['qoh'].'</td>
         <td class="text-right">'. $row['Amount'].'</td>';
  }
    $html.='
    </tbody>
      <tfoot>
       <tr>
        <td colspan="7" align="right"><b>Tot.Qty</td>
        <td align="right"><b>'.$tot_qty.'</td>
        <td></td>
      </tr>
      <tr>
        <td colspan="8" align="right"><b>Tot.Amt</td>
        <td align="right"><b>'.number_format($tot).'</td>
      </tr>
                <tr>
                    <td colspan="9" align="right">'.date("d-m-Y h:i:sa").'</td>
                </tr>
            </tfoot>
  </table>';

}
}
if(isset($_POST['export'])) 
{
  header('Content-Type: application/xls');

header('Content-Disposition: attachment;filename="'.date("d/m/Y").'-Stock-Report.xls"');
}

echo $html;
?>
<script>
  $('#no_items1').html(<?php echo $i?>+" Items");
</script>

