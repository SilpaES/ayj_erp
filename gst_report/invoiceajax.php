  <?php
  session_start();
  include('../config/database_connection.php');
 date_default_timezone_set('Asia/Kolkata');
   $from=date("Y-m-d",strtotime($_POST['ddfrom']));  
   $to=date("Y-m-d",strtotime($_POST['ddto']));
  
$role_id=$_SESSION['role_id'];
if($role_id == 1)
{
 $branch= $_SESSION['selbranch'] ;
}
else
{
  $branch=$_SESSION['branch'];
}
// sales gst

 $html='<style type="text/css">
  table, th, td {
    border: 1px solid black;
    padding: 8px;
    line-height: 1.42857143;
    font-size: 13px;
    font-family: "Times New Roman", Times, serif;
  }
  table {
    border-collapse: collapse;
  }

  @media print{@page {size: portrait}}

  </style>';
  $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
        

        $html.=  '<table style="width:100%;" border="1">
    <thead>
      <tr>
        <th colspan="14" style="text-align: center;">';
          
         
         
          $html.='
          <h4><b>'.
  $rowbrnch['cmpname'].'<br></h4><h5>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  '.$rowbrnch['TINNO'].'</b><br> Sales from '. date('d/m/Y',strtotime($_POST['ddfrom'])).' to '. date('d/m/Y',strtotime($_POST['ddto'])).' - '.$rowbrnch['brname'].'</h5>
        </th>
      </tr>
      <tr class="border">
        <th style="text-align: center; width:200px">DATE</th>
       
        <th style="text-align: center;"> BUYER</th>
         <th style="text-align: center;"> VOUCHER TYPE</th>
       


        <th style="text-align: center; width:200px">INVOICE NO</th>
        <th style="text-align: center; width:200px">GSTIN/UIN</th>
        
        <th style="text-align: center; width:100px">SALES </th>
        <th style="text-align: center;width:100px">OUPUT CGST</th>
             <th style="text-align: center;width:100px">OUTPUT SGST</th>
        <th style="text-align: center;width:100px">COURIER CHARGES</th>
         <th style="text-align: center;width:100px">INTERSTATE SALES</th>
      <th style="text-align: center;width:100px">OUPUT IGST</th>
            
             <th style="text-align: center;width:100px">ROUND OFF</th>
             <th style="text-align: center;width:100px">DISCOUNT</th>
             <th style="text-align: center;width:100px">GROSS TOTAL</th>
      </tr>
    </thead><tbody>';

$totall1=0;
$totall2=0;
$totall3=0;
$totall4=0;
$totall5=0;
$totall6=0;
$totall7=0;
$totallgst=0;
$totalinter=0;
  $sql="SELECT a2.d,a2.gcap,s.*,l.name as customer ,l.GSTno as gstno,l.lstate as state,e.username as employee,rcppayid from sal s LEFT JOIN accledger l ON s.acid=l.lid LEFT JOIN mst_user e ON s.empid=e.userid LEFT join (select id as d,gcap,glist,gid from genopt where glist='etype') a2 ON s.etype=a2.d  WHERE  (edate BETWEEN '$from' AND '$to'  ) AND netamt>0 ORDER BY id ASC";
//echo $sql;
//exit;

$statement = $connect->prepare($sql);

if($statement->execute())
{
    
            while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {
      
      //print_r($row);
      
         $sql1="SELECT tamt from saldet WHERE pid='$row[id]' && itemid=200";
$statement1 = $connect->prepare($sql1);
$statement1->execute();
$row1 = $statement1->fetch(PDO::FETCH_ASSOC);
if($row1['tamt']=='')
{
    $row1['tamt']=0;
}
if($row['state']==13)
{
    $row['tigst']=0;
    $amt = $row['tamt']-$row1['tamt'];
    $purchase = 0;
}
else
{
     $row['tcgst']=0;
      $row['tsgst']=0;
      $purchase = $row['tamt']-$row1['tamt'];
      
}
$inter=0;
 if($purchase>0) { $amt =  $purchase; }
 If($row['tigst']!=0) { $amt = 0; $inter = ($row["netamt"]+$row['docdiscamt'])-($row["tigst"]+$row1['tamt']); }
$totall1= $totall1+$row['netamt'];
$totall2= $totall2+$amt;
$totall3= $totall3+$row1['tamt'];
$totallgst= $totallgst+$row['tigst'];
$totall4= $totall4+$row['tcgst'];
$totall5= $totall5+$row['tsgst'];
$totall6= $totall6+$row['oaamt'];
$totall7= $totall7+$row['docdiscamt'];
$totalinter= $totalinter+$inter;
  
      $html.= '<tr>
          <td style="text-align: center;">'.date("d-m-Y", strtotime($row['edate'])).'</td>
         
          <td style="text-align: center;">'. $row['customer'] .'</td>
          <td style="text-align: center;">Sales</td>
          <td style="text-align: right;">'. $row['entno'].'</td>
          <td style="text-align: center">'. $row['gstno'].'</td>
         
          <td style="text-align: right;">'.$amt. '</td>
          <td style="text-align: right;">'. $row['tcgst'].'</td>
             <td style="text-align: right;">'.$row['tsgst'].'</td>
           <td style="text-align: right;">'. $row1['tamt'].'</td>
            <td style="text-align: right;">'.$inter.'</td>
           <td style="text-align: right;">'. $row['tigst'].'</td>
            
              <td style="text-align: right;">'. $row['oaamt'].'</td>
             <td style="text-align: right;">'.$row['docdiscamt'].'</td>
              <td style="text-align: right;">'.$row['netamt']. '</td>

        </tr>';
  }
}
    
    $html.='
    <tr></tr>
    </tbody>
      <tfoot>
       <tr>
       <td colspan="5"> Grand Total </td>
       
         <td>'.$totall2.' </td>
          <td> '.$totall4.' </td>
            <td> '.$totall5.' </td>
          <td style="text-align: right;"> '.$totall3.' </td>
            <td style="text-align: right;"> '.$totalinter.' </td>
           <td> '.$totallgst.' </td>
          
             <td> '.$totall6.' </td>
              <td> '.$totall7.' </td>
               <td> '.$totall1.' </td>
       
       
       </tr>
               
            </tfoot>
  </table>';
  // purchase gst


          
 $html.='<table style="width:100%;" border="1">
    <thead>
      <tr>
        <th colspan="14" style="text-align: center;">';
          
         
         
          $html.='
          <h4><b>'.
  $rowbrnch['cmpname'].'<br></h4><h5>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  '.$rowbrnch['TINNO'].'</b><br> Purchase from '. date('d/m/Y',strtotime($_POST['ddfrom'])).' to '. date('d/m/Y',strtotime($_POST['ddto'])).' - '.$rowbrnch['brname'].'</h5>
        </th>
      </tr>
      <tr class="border">
        <th style="text-align: center; width:200px">DATE</th>
       
        <th style="text-align: center;"> SUPPLIER</th>
         <th style="text-align: center;"> VOUCHER TYPE</th>
        <th style="text-align: center;width:200px ">INVOICE NO</th>
        <th style="text-align: center; width:200px">GSTIN/UIN</th>
        <th style="text-align: center; width:100px">PURCHASE</th>
         <th style="text-align: center; width:100px">INPUT CGST</th>
             <th style="text-align: center; width:100px">INPUT SGST</th>
             <th style="text-align: center;width:100px">COURIER CHARGES</th>
              <th style="text-align: center; width:100px">INTER STATE PURCHASE</th>
               <th style="text-align: center; width:100px">INPUT IGST</th>
                <th style="text-align: center;width:100px">ROUND OFF</th>
                 <th style="text-align: center;width:100px">DISCOUNT</th>
        <th style="text-align: center; width:100px">GROSS TOTAL </th>
       
        
      
         
          
           
      </tr>
    </thead><tbody>';

$total1=0;
$total2=0;
$total3=0;
$total4=0;
$total5=0;
$total6=0;
$total7=0;
$total8=0;
  $sql="SELECT a2.d,a2.gcap,s.*,l.name as customer ,l.GSTno as gstno,l.lstate as state,e.username as employee,rcppayid from pur s LEFT JOIN accledger l ON s.acid=l.lid LEFT JOIN mst_user e ON s.empid=e.userid LEFT join (select id as d,gcap,glist,gid from genopt where glist='etype') a2 ON s.etype=a2.d  WHERE  (edate BETWEEN '$from' AND '$to'  ) ORDER BY id ASC";
//echo $sql;
//exit;

$statement = $connect->prepare($sql);

if($statement->execute())
{
    
            while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {
      $amt=0;
      //print_r($row);
      
         $sql1="SELECT tamt from purdet WHERE pid='$row[id]' && itemid=200";
$statement1 = $connect->prepare($sql1);
$statement1->execute();

$row1 = $statement1->fetch(PDO::FETCH_ASSOC);
$gst = round($row['tigst']/ 2, 2);
if($row1['tamt']=='')
{
    $row1['tamt']=0;
}
if($row['state']==13)
{
    $row['tigst']=0;
    
    $amt = $row['tamt']-$row1['tamt'];
    $purchase = 0;
}
else
{
  $gst = 0;
     $row['tcgst']=0;
      $row['tsgst']=0;

      
}
$inter=0;
If($row['tigst']!=0) { $amt = 0; $inter = ($row["netamt"]+$row['docdiscamt'])-($row["tigst"]+$row1['tamt']); }
$total1= $total1+$amt;
$total2= $total2+$gst;
$total3= $total3+$row1['tamt'];
$total5= $total5+$inter;
$total4= $total4+$row['tigst'];

$total6= $total6+$row['oaamt'];
$total7= $total7+$row['docdiscamt'];
$total8= $total8+$row['netamt'];
      $html.= '<tr>
          <td style="text-align: center;">'.date("d-m-Y", strtotime($row['edate'])).'</td>
         
          <td style="text-align: center;">'. $row['customer'] .'</td>
          <td style="text-align: center;">Purchase</td>
          <td style="text-align: right;">'. $row['entno'].'</td>
          <td style="text-align: center">'. $row['gstno'].'</td>
           <td style="text-align: center">'. $amt.'</td>
          <td style="text-align: right;">'. $gst.'</td>
             <td style="text-align: right;">'.$gst.'</td>
          <td style="text-align: right;">'. $row1['tamt'].'</td>
           
           <td style="text-align: right;">'. $inter.'</td>
           
           <td style="text-align: right;">'. $row['tigst'].'</td>
            <td style="text-align: right;">'. $row['oaamt'].'</td>
             <td style="text-align: right;">'.$row['docdiscamt'].'</td>
            
             <td style="text-align: center;">'.$row['netamt']. '</td>

        </tr>';
  }
}
    
    $html.='
    <tr></tr>
    </tbody>
      <tfoot>
       <tr>
       <td colspan="5"> Grand Total </td>
        <td> '.$total1.' </td>
         <td>'.$total2.' </td>
          <td> '.$total2.' </td>
           <td> '.$total3.' </td>
            <td> '.$total4.' </td>
             <td> '.$total5.' </td>
              <td> '.$total6.' </td>
               <td> '.$total7.' </td>
                <td> '.$total8.' </td>
       
      
       </tr>
               
            </tfoot>
  </table>';



  
  $salegst= $totall4+$totall5+$totallgst;
  $purgst= $total2+$total2+$total4;
  $gsttotal= $salegst-$purgst;
  $html.='<center><table style="width:60%;" border="1">
    <thead>
      <tr>
        <th colspan="2" style="text-align: center;">GST Report</th></tr>
        <tr><td colspan="2">SALE</td></tr>
        <tr><td>CGST</td><td>'.$totall4.'</td></tr>
        <tr><td>SGST</td><td>'.$totall5.'</td></tr>
        <tr><td>IGST</td><td>'.$totallgst.'</td></tr>
        <tr><th>TOTAL</th><th>'.$salegst.'</th></tr>
        
        <tr><td colspan="2">PURCHASE</td></tr>
      
        <tr><td>CGST</td><td>'.$total2.'</td></tr>
        <tr><td>SGST</td><td>'.$total2.'</td></tr>
          <tr><td>IGST</td><td>'.$total4.'</td></tr>
            <tr><th>TOTAL</th><th>'.$purgst.'</th></tr>
         <th>GST PAYABLE</th><th>'.$gsttotal.'</th></tr>';
  
if (isset($_POST['export'])) 
{
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment;filename="'.$rowbrnch['name'].'gst-Report.xls"');
}
if($Grandamt2==0 AND $Grandamt1=0)
{
  echo "<span style='color:red;'><center>No Data Found</center></span>";
}
else
{
echo $html;
}