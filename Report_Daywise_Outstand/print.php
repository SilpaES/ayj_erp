  <?php
  session_start();
  include('../config/database_connection.php');
  date_default_timezone_set('Asia/Kolkata');
 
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
if($_POST['ledger']!=0)
{
$total=0;
$GrandTot1=0;$GrandTot2=0;$GrandTot3=0;$GrandTot4=0;$GrandTot5=0;

    $from1 = date('Y-m-d', strtotime('-30 days'));
    $to1 = date('Y-m-d', strtotime(date("Y-m-d")));
    $sql1="SELECT SUM(netamt) AS netamt1 FROM `sal` WHERE edate BETWEEN '".$from1."' AND '".$to1."' AND acid='".$_POST['ledger']."' AND brid='".$branch."' ORDER BY edate DESC ";
    $statement1 = $connect->prepare($sql1);
    $statement1->execute();
    $row1 = $statement1->fetch(PDO::FETCH_ASSOC);
    
    $from2 = date('Y-m-d', strtotime('-60 days'));
    $to2 = date('Y-m-d', strtotime('-30 days'));
    $sql2="SELECT SUM(netamt) AS netamt2 FROM `sal` WHERE edate BETWEEN '".$from2."' AND '".$to2."' AND acid='".$_POST['ledger']."' AND brid='".$branch."' ORDER BY edate DESC ";
  $statement2 = $connect->prepare($sql2);
  $statement2->execute();
  $row2 = $statement2->fetch(PDO::FETCH_ASSOC);

    $from3 = date('Y-m-d', strtotime('-90 days'));
    $to3 = date('Y-m-d', strtotime('-60 days'));
    $sql3="SELECT SUM(netamt) AS netamt3 FROM `sal` WHERE edate BETWEEN '".$from3."' AND '".$to3."' AND acid='".$_POST['ledger']."' AND brid='".$branch."' ORDER BY edate DESC ";
    $statement3 = $connect->prepare($sql3);
    $statement3->execute();
    $row3 = $statement3->fetch(PDO::FETCH_ASSOC);
   
    $to4 = date('Y-m-d', strtotime('-90 days'));
    $from4= "";
    $sql4="SELECT SUM(netamt) AS netamt4 FROM `sal` WHERE edate BETWEEN '".$from4."' AND '".$to4."' AND acid='".$_POST['ledger']."' AND brid='".$branch."' ORDER BY edate DESC ";
    $statement4 = $connect->prepare($sql4);
    $statement4->execute();
    $row4 = $statement4->fetch(PDO::FETCH_ASSOC);
    if($row1['netamt1']=="") { $row1['netamt1']="0.00"; }
      if($row2['netamt2']=="") { $row2['netamt2']="0.00"; }
        if($row3['netamt3']=="") { $row3['netamt3']="0.00"; }
          if($row4['netamt4']=="") { $row4['netamt4']="0.00"; }
          $total = round($row1['netamt1']+$row2['netamt2']+$row3['netamt3']+$row4['netamt4'],2);
  $html.='
  <style type="text/css">
  table, th, td {
    border: 1px solid black;
    padding: 8px;
    line-height: 1.42857143;
    font-size: 13px;
  }
  table {
    border-collapse: collapse;
  }

  @media print{@page {size: portrait}}

  </style>
  <div>
  <table style="width:100%;">
  <tr>
  <th colspan="6" style="text-align:center">';

  $branch= $_SESSION['branch'];
  $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
  $statementbrnch = $connect->prepare($sqlbrnch);
  $statementbrnch->execute();
  $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
  $html.=' <h4><b>'.
  $rowbrnch['cmpname'].'<br></h4><h5>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
 '.$rowbrnch['TINNO'].'</b></th></tr></table>
 <table style="width:100%;">
  <thead>
  <tr>
  <th colspan="6" style="text-align:center">
  Daywise Outstanding As of '.date("F j, Y, g:i a").'</h5>
  </th>
  </tr>

  <tr>
  <th>Customer</th>
  <th>1-30 Days</th>
  <th>30-60 Days</th>
  <th>60-90 Days</th>
  <th>90 Days Over</th>
  <th>Total</th>
  </tr>
  </thead>
  <tbody>';
        $html.=' <tr>
        <td>';
        $acid= $row_inv['acid'];
        $sql5 = "select name from accledger where lid='".$_POST['ledger']."'";
        $statement5 = $connect->prepare($sql5);
        $statement5->execute();
        $row5 = $statement5->fetch(PDO::FETCH_ASSOC);
        $html.= $row5['name'];
        $html.='
        </td>
        <td style="text-align: right;">'.$row1['netamt1'].'</td>
        <td style="text-align: right;">'.$row2['netamt2'].'</td>
        <td style="text-align: right;">'.$row3['netamt3'].'</td>
        <td style="text-align: right;">'.$row4['netamt4'].'</td>
        <td style="text-align: right;">'.$total.'</td>';
    $html.='
        </tr>';
$GrandTot1=$GrandTot1+$row1['netamt1'];
$GrandTot2=$GrandTot2+$row1['netamt2'];
$GrandTot3=$GrandTot3+$row1['netamt3'];
$GrandTot4=$GrandTot4+$row1['netamt4'];
$GrandTot5=$GrandTot5+$total;
$html.='
<tr>
<th>Grand Total</th>
<th style="text-align: right;">'.$GrandTot1.'</th>
<th style="text-align: right;">'.$GrandTot2.'</th>
<th style="text-align: right;">'.$GrandTot3.'</th>
<th style="text-align: right;">'.$GrandTot4.'</th>
<th style="text-align: right;">'.$GrandTot5.'</th>
</tr>
</tbody>
<tfoot>
<tr>
<td colspan="6">'.date("d-m-Y h:i:sa").'</td>
</tr>
</tfoot>
</table>
</div>';
}

//for all list of customers...
else
{
   $html.='
  <style type="text/css">
  table, th, td {
    border: 1px solid black;
    padding: 8px;
    line-height: 1.42857143;
    font-size: 13px;
  }
  table {
    border-collapse: collapse;
  }

  @media print{@page {size: portrait}}

  </style>
  <div>
  <table style="width:100%;">
  <tr>
  <th colspan="6" style="text-align:center">';

  $branch= $_SESSION['branch'];
  $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
  $statementbrnch = $connect->prepare($sqlbrnch);
  $statementbrnch->execute();
  $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
  $html.=' <h4><b>'.
  $rowbrnch['cmpname'].'<br></h4><h5>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
 '.$rowbrnch['TINNO'].'</b></th></tr></table>
 <table style="width:100%;">
  <thead>
  <tr>
  <th colspan="6" style="text-align:center">
  Daywise Outstanding As of '.date("F j, Y, g:i a").'</h5>
  </th>
  </tr>

  <tr>
  <th>Customer</th>
  <th>1-30 Days</th>
  <th>30-60 Days</th>
  <th>60-90 Days</th>
  <th>90 Days Over</th>
  <th> Total</th>
  </tr>
  </thead>
  <tbody>';
$GrandTot1=0;$GrandTot2=0;$GrandTot3=0;$GrandTot4=0;$GrandTot5=0;
  $sql= "select distinct acid,lid,name from sal left join accledger on sal.acid=accledger.lid ORDER BY name ASC";
  $statement = $connect->prepare($sql);
  $statement->execute();
  while($row = $statement->fetch(PDO::FETCH_ASSOC))
{
  $total=0;
  $from1 = date('Y-m-d', strtotime('-30 days'));
    $to1 = date('Y-m-d', strtotime(date("Y-m-d")));
    $sql1="SELECT SUM(netamt) AS netamt1 FROM `sal` WHERE edate BETWEEN '".$from1."' AND '".$to1."' AND acid='".$row['acid']."' AND brid='".$branch."' ORDER BY edate DESC ";
    $statement1 = $connect->prepare($sql1);
    $statement1->execute();
    $row1 = $statement1->fetch(PDO::FETCH_ASSOC);
    
    $from2 = date('Y-m-d', strtotime('-60 days'));
    $to2 = date('Y-m-d', strtotime('-30 days'));
    $sql2="SELECT SUM(netamt) AS netamt2 FROM `sal` WHERE edate BETWEEN '".$from2."' AND '".$to2."' AND acid='".$row['acid']."' AND brid='".$branch."' ORDER BY edate DESC ";
  $statement2 = $connect->prepare($sql2);
  $statement2->execute();
  $row2 = $statement2->fetch(PDO::FETCH_ASSOC);

    $from3 = date('Y-m-d', strtotime('-90 days'));
    $to3 = date('Y-m-d', strtotime('-60 days'));
    $sql3="SELECT SUM(netamt) AS netamt3 FROM `sal` WHERE edate BETWEEN '".$from3."' AND '".$to3."' AND acid='".$row['acid']."' AND brid='".$branch."' ORDER BY edate DESC ";
    $statement3 = $connect->prepare($sql3);
    $statement3->execute();
    $row3 = $statement3->fetch(PDO::FETCH_ASSOC);
   
    $to4 = date('Y-m-d', strtotime('-90 days'));
    $from4= "";
    $sql4="SELECT SUM(netamt) AS netamt4 FROM `sal` WHERE edate BETWEEN '".$from4."' AND '".$to4."' AND acid='".$row['acid']."' AND brid='".$branch."' ORDER BY edate DESC ";
    $statement4 = $connect->prepare($sql4);
    $statement4->execute();
    $row4 = $statement4->fetch(PDO::FETCH_ASSOC);
    if($row1['netamt1']=="") { $row1['netamt1']="0.00"; }
      if($row2['netamt2']=="") { $row2['netamt2']="0.00"; }
        if($row3['netamt3']=="") { $row3['netamt3']="0.00"; }
          if($row4['netamt4']=="") { $row4['netamt4']="0.00"; }
 $total = round($row1['netamt1']+$row2['netamt2']+$row3['netamt3']+$row4['netamt4'],2);
        $html.=' <tr>
        <td>'.$row['name'].'</td>
        <td style="text-align: right;">'.$row1['netamt1'].'</td>
        <td style="text-align: right;">'.$row2['netamt2'].'</td>
        <td style="text-align: right;">'.$row3['netamt3'].'</td>
        <td style="text-align: right;">'.$row4['netamt4'].'</td>
        <td style="text-align: right;">'.$total.'</td>';
    $html.='
        </tr>';
$GrandTot1=$GrandTot1+$row1['netamt1'];
$GrandTot2=$GrandTot2+$row1['netamt2'];
$GrandTot3=$GrandTot3+$row1['netamt3'];
$GrandTot4=$GrandTot4+$row1['netamt4'];
$GrandTot5=$GrandTot5+$total;
}
$html.='
<tr>
<th>Grand Total</th>
<th style="text-align: right;">'.$GrandTot1.'</th>
<th style="text-align: right;">'.$GrandTot2.'</th>
<th style="text-align: right;">'.$GrandTot3.'</th>
<th style="text-align: right;">'.$GrandTot4.'</th>
<th style="text-align: right;">'.$GrandTot5.'</th>
</tr>
</tbody>
<tfoot>
<tr>
<td colspan="6">'.date("d-m-Y h:i:sa").'</td>
</tr>
</tfoot>
</table>
</div>';
}
if (isset($_POST['export'])) 
{
  header('Content-Type: application/xls');
  header('Content-Disposition: attachment;filename="'.$rowbrnch['brname'].'-DailyWise-Outstand-Report.xls"');
}

echo $html;