<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
<script type="text/javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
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
 $branch= $_SESSION['selbranch'];
 }
 else
 {
$branch=$_SESSION['branch'];
}
if(isset($_POST['out_standing']) && $_POST['out_standing']==2)
  {
    $html='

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
  <table id="example" class="display" style="width:100%;">
    <thead>
      <tr>
        <th colspan="9" style="text-align:center">';

          $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
          
          $html.='
         <h4><b>'.
  $rowbrnch['cmpname'].'<br>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  '.$rowbrnch['TINNO'].'</b><br>Creditors Outstanding from '. date('d/m/Y',strtotime($_POST['ddfrom'])).' to '. date('d/m/Y',strtotime($_POST['ddto'])).'</h4>
        </th>
      </tr>
      <tr class="border">
        <th> Creditor </th>
         <th style="text-align:right">Payable Amt </th>
        <th style="text-align:right">Debit Amt</th>
        <th style="text-align:right">Paid Amt </th>
        <th style="text-align:right">Outstanding</th>
      </tr>
    </thead>
    <tbody>';
$sql="SELECT distinct a.lid as acid, a.name as name FROM accledger a LEFT JOIN pur on a.lid=pur.acid WHERE a.branch_id='$branch' AND a.lid>200 AND a.accgroupid=20 AND pur.edate>0 AND pur.edate BETWEEN '$from' AND '$to' ORDER BY pur.netamt DESC";
$statement = $connect->prepare($sql);
$statement->execute();
 while($row = $statement->fetch(PDO::FETCH_ASSOC))
      {
      
        $acid=$row['acid'];
$sql1="SELECT  SUM(netamt) AS sal_netamt  FROM sal WHERE acid='".$acid."' AND brid='".$branch."' AND (edate BETWEEN '".$from."' AND '".$to."')";

$sql2="SELECT  SUM(netamt) AS pur_netamt  FROM pur WHERE acid='".$acid."' AND brid='".$branch."' AND (edate BETWEEN '".$from."' AND '".$to."')";

$sql5="SELECT SUM(netamt) AS salret_netamt FROM salret WHERE acid='".$acid."' AND brid='".$branch."' AND (edt BETWEEN '".$from."' AND '".$to."')";

$sql6="SELECT SUM(netamt) AS purret_netamt FROM purret WHERE acid='".$acid."' AND brid='".$branch."' AND (edt BETWEEN '".$from."' AND '".$to."')";


$sql8="SELECT SUM(pamt) AS pay_netamt FROM rcppay WHERE accid='".$acid."' AND brid='".$branch."' AND (edate BETWEEN '".$from."' AND '".$to."')";

$statement1 = $connect->prepare($sql1);
$statement2 = $connect->prepare($sql2);
$statement5 = $connect->prepare($sql5);
$statement6 = $connect->prepare($sql6);
$statement8 = $connect->prepare($sql8);

$statement1->execute();
$statement2->execute();
$statement5->execute();
$statement6->execute();
$statement8->execute();

     $row1 = $statement1->fetch(PDO::FETCH_ASSOC);
     $row2 = $statement2->fetch(PDO::FETCH_ASSOC);
     $row5 = $statement5->fetch(PDO::FETCH_ASSOC);
     $row6 = $statement6->fetch(PDO::FETCH_ASSOC);
     $row8 = $statement8->fetch(PDO::FETCH_ASSOC);

$payment = $row2['pur_netamt'];
$payment = $payment!=""?$payment:0;

$debit = $row1['sal_netamt']+$row6['purret_netamt'];
$debit = $debit!=""?$debit:0;

$paid = $row8['pay_netamt'];
$paid = $paid!=""?$paid:0;

$outstand = $payment-($debit+$paid);

        $html.='<tr> <td>';
        $html.= $row['name'].'</td>
          <td style="text-align:right">'. $payment.'</td>';
          $html.='
           <td style="text-align:right">'. $debit.'</td>
           <td style="text-align:right">'. $paid.'</td>
           <td style="text-align:right">'. $outstand.'</td>
        </tr>';
       
}
  }
  else if(isset($_POST['out_standing']) && $_POST['out_standing']==3)
  {
    $html='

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
  <table id="example" class="display" style="width:100%;">
    <thead>
      <tr>
        <th colspan="9" style="text-align:center">';

          $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
          
          $html.='
         <h4><b>'.
  $rowbrnch['cmpname'].'<br>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  '.$rowbrnch['TINNO'].'</b><br>Creditors Outstanding from '. date('d/m/Y',strtotime($_POST['ddfrom'])).' to '. date('d/m/Y',strtotime($_POST['ddto'])).'</h4>
        </th>
      </tr>
      <tr class="border">
        <th> Creditor </th>
         <th style="text-align:right">Receivable Amt </th>
        <th style="text-align:right">Credit Amt</th>
        <th style="text-align:right">Receipt Amt </th>
        <th style="text-align:right">Outstanding</th>
      </tr>
    </thead>
    <tbody>';
$sql="SELECT distinct a.lid as acid, a.name as name FROM accledger a LEFT JOIN sal on a.lid=sal.acid WHERE a.branch_id='$branch' AND a.lid>200 AND a.accgroupid=21 AND sal.netamt>0 AND sal.edate BETWEEN '$from' AND '$to' ORDER BY sal.netamt DESC";
$statement = $connect->prepare($sql);
$statement->execute();
 while($row = $statement->fetch(PDO::FETCH_ASSOC))
      {
      
        $acid=$row['acid'];
 $sql1="SELECT  SUM(netamt) AS sal_netamt  FROM sal WHERE acid='".$acid."' AND brid='".$branch."' AND (edate BETWEEN '".$from."' AND '".$to."')";

$sql2="SELECT  SUM(netamt) AS pur_netamt  FROM pur WHERE acid='".$acid."' AND brid='".$branch."' AND (edate BETWEEN '".$from."' AND '".$to."')";

$sql5="SELECT SUM(netamt) AS salret_netamt FROM salret WHERE acid='".$acid."' AND brid='".$branch."' AND (edt BETWEEN '".$from."' AND '".$to."')";

$sql6="SELECT SUM(netamt) AS purret_netamt FROM purret WHERE acid='".$acid."' AND brid='".$branch."' AND (edt BETWEEN '".$from."' AND '".$to."')";


$sql8="SELECT SUM(pamt) AS rec_netamt FROM rcppay WHERE accid='".$acid."' AND brid='".$branch."' AND (edate BETWEEN '".$from."' AND '".$to."')";

$statement1 = $connect->prepare($sql1);
$statement2 = $connect->prepare($sql2);
$statement5 = $connect->prepare($sql5);
$statement6 = $connect->prepare($sql6);
$statement8 = $connect->prepare($sql8);

$statement1->execute();
$statement2->execute();
$statement5->execute();
$statement6->execute();
$statement8->execute();

     $row1 = $statement1->fetch(PDO::FETCH_ASSOC);
     $row2 = $statement2->fetch(PDO::FETCH_ASSOC);
     $row5 = $statement5->fetch(PDO::FETCH_ASSOC);
     $row6 = $statement6->fetch(PDO::FETCH_ASSOC);
     $row8 = $statement8->fetch(PDO::FETCH_ASSOC);

$payment = $row1['sal_netamt'];
$payment = $payment!=""?$payment:0;

$debit = $row2['pur_netamt']+$row5['salret_netamt'];
$debit = $debit!=""?$debit:0;

$paid = $row8['rec_netamt'];
$paid = $paid!=""?$paid:0;

$outstand = $payment-($debit+$paid);

        $html.='<tr> <td>';
        $html.= $row['name'].'</td>
          <td style="text-align:right">'. $payment.'</td>';
          $html.='
           <td style="text-align:right">'. $debit.'</td>
           <td style="text-align:right">'. $paid.'</td>
           <td style="text-align:right">'. $outstand.'</td>
        </tr>';
       
}
  }
  else
  {
 if(isset($_POST['party'])&&($_POST['party']!='')){
$sql1="SELECT  SUM(netamt) AS sal_netamt  FROM sal WHERE acid='".$_POST['party']."' AND brid='".$branch."' AND (edate BETWEEN '".$from."' AND '".$to."')";

$sql2="SELECT  SUM(netamt) AS pur_netamt  FROM pur WHERE acid='".$_POST['party']."' AND brid='".$branch."' AND (edate BETWEEN '".$from."' AND '".$to."')";

$sql3="SELECT SUM(netamt) AS inw_netamt FROM inw WHERE acid='".$_POST['party']."' AND brid='".$branch."' AND (edt BETWEEN '".$from."' AND '".$to."')";

$sql4="SELECT SUM(netamt) AS iout_netamt FROM iout WHERE acid='".$_POST['party']."' AND brid='".$branch."' AND (edt BETWEEN '".$from."' AND '".$to."')";

$sql5="SELECT SUM(netamt) AS salret_netamt FROM salret WHERE acid='".$_POST['party']."' AND brid='".$branch."' AND (edt BETWEEN '".$from."' AND '".$to."')";

$sql6="SELECT SUM(netamt) AS purret_netamt FROM purret WHERE acid='".$_POST['party']."' AND brid='".$branch."' AND (edt BETWEEN '".$from."' AND '".$to."')";

$sql7="SELECT SUM(ramt) AS rec_netamt FROM rcppay WHERE accid='".$_POST['party']."' AND brid='".$branch."' AND (edate BETWEEN '".$from."' AND '".$to."')";

$sql7="SELECT SUM(pamt) AS pay_netamt FROM rcppay WHERE accid='".$_POST['party']."' AND brid='".$branch."' AND (edate BETWEEN '".$from."' AND '".$to."')";

$statement1 = $connect->prepare($sql1);
$statement2 = $connect->prepare($sql2);
$statement3 = $connect->prepare($sql3);
$statement4 = $connect->prepare($sql4);
$statement5 = $connect->prepare($sql5);
$statement6 = $connect->prepare($sql6);
$statement7 = $connect->prepare($sql7);
$statement8 = $connect->prepare($sql8);

$statement1->execute();
$statement2->execute();
$statement3->execute();
$statement4->execute();
$statement5->execute();
$statement6->execute();
$statement7->execute();
$statement8->execute();
$html='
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
  <table style="width:100%;">
    <thead>
      <tr>
        <th colspan="9" style="text-align:center">';

          $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
          
          $html.='
          <h4><b>'.
  $rowbrnch['cmpname'].'<br>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
   '.$rowbrnch['TINNO'].'</b><br>Outstanding Report from '. date('d/m/Y',strtotime($_POST['ddfrom'])).' to '. date('d/m/Y',strtotime($_POST['ddto'])).'</h4>
        </th>
      </tr>
      <tr class="border">
        <th> Customer </th>
        <th style="text-align:right">Opening Balance </th>
        <th style="text-align:right">Debit</th>
        <th style="text-align:right">Credit</th>
        <th style="text-align:right">Balance</th>
      </tr>
    </thead>
    <tbody>';

    
      $row1 = $statement1->fetch(PDO::FETCH_ASSOC);
    
      $row2 = $statement2->fetch(PDO::FETCH_ASSOC);
  
    $row3 = $statement3->fetch(PDO::FETCH_ASSOC);
    
     $row4 = $statement4->fetch(PDO::FETCH_ASSOC);
  
    $row5 = $statement5->fetch(PDO::FETCH_ASSOC);
    $row6 = $statement6->fetch(PDO::FETCH_ASSOC);
    $row7 = $statement7->fetch(PDO::FETCH_ASSOC);
    $row8 = $statement8->fetch(PDO::FETCH_ASSOC);
 $dr=$row1['sal_netamt']+$row6['purret_netamt']+$row7['rec_netamt'];
 $cr= $row2['pur_netamt']+$row5['salret_netamt']+$row8['pay_netamt'];
 $acid= $_POST['party'];
            $sql_ledger = "select name,opbal,crdr from accledger where lid='".$acid."'";
            $stmt_ledger = $connect->prepare($sql_ledger);
            $stmt_ledger->execute();
            $row_ledger = $stmt_ledger->fetch(PDO::FETCH_ASSOC);
            if($row_ledger['crdr']==1)
            {
            $bal= ($row_ledger['opbal']+$cr)-$dr; 
            }
            else if($row_ledger['crdr']==2) 
            {
               $bal= ($row_ledger['opbal']+$dr)-$cr; 
            }
            else
            {
              $bal= ($row_ledger['opbal']+$cr)-$dr;
            }
    if($bal!=0)
        {
        $html.='
        <tr>
          <td>';
       $html.= $row_ledger['name'].'</td>
          <td style="text-align:right">'. $row_ledger['opbal'].'</td>
           <td style="text-align:right">'. $dr.'</td>
           <td style="text-align:right">'. $cr.'</td>
           <td style="text-align:right">'. $bal.'</td>
        </tr>';
      }
      else
      {
        $html.='
        <tr>
          <td colspan="5" align="center"> ..No Data Found...</td></tr>';
      }
}
else{

	$html='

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
  <table id="example" class="display" style="width:100%;">
    <thead>
      <tr>
        <th colspan="9" style="text-align:center">';

          $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
          
          $html.='
         <h4><b>'.
  $rowbrnch['cmpname'].'<br>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  '.$rowbrnch['TINNO'].'</b><br>Outstanding Report from '. date('d/m/Y',strtotime($_POST['ddfrom'])).' to '. date('d/m/Y',strtotime($_POST['ddto'])).'</h4>
        </th>
      </tr>
      <tr class="border">
        <th> Customer </th>
         <th style="text-align:right">Opening Balance </th>
        <th style="text-align:right">Debit</th>
        <th style="text-align:right">Credit</th>
        <th style="text-align:right">Balance</th>
      </tr>
    </thead>
    <tbody>';
$sql="SELECT lid as acid, name as name, opbal as opbal,crdr FROM accledger WHERE branch_id='".$branch."' AND lid>200 ORDER BY name ASC";
$statement = $connect->prepare($sql);
$statement->execute();
 while($row = $statement->fetch(PDO::FETCH_ASSOC))
      {
      
      	$acid=$row['acid'];
$sql1="SELECT  SUM(netamt) AS sal_netamt  FROM sal WHERE acid='".$acid."' AND brid='".$branch."' AND (edate BETWEEN '".$from."' AND '".$to."')";

$sql2="SELECT  SUM(netamt) AS pur_netamt  FROM pur WHERE acid='".$acid."' AND brid='".$branch."' AND (edate BETWEEN '".$from."' AND '".$to."')";

$sql3="SELECT SUM(netamt) AS inw_netamt FROM inw WHERE acid='".$acid."' AND brid='".$branch."' AND (edt BETWEEN '".$from."' AND '".$to."')";

$sql4="SELECT SUM(netamt) AS iout_netamt FROM iout WHERE acid='".$acid."' AND brid='".$branch."' AND (edt BETWEEN '".$from."' AND '".$to."')";

$sql5="SELECT SUM(netamt) AS salret_netamt FROM salret WHERE acid='".$acid."' AND brid='".$branch."' AND (edt BETWEEN '".$from."' AND '".$to."')";

$sql6="SELECT SUM(netamt) AS purret_netamt FROM purret WHERE acid='".$acid."' AND brid='".$branch."' AND (edt BETWEEN '".$from."' AND '".$to."')";

$sql7="SELECT SUM(ramt) AS rec_netamt FROM rcppay WHERE accid='".$acid."' AND brid='".$branch."' AND (edate BETWEEN '".$from."' AND '".$to."')";

$sql7="SELECT SUM(pamt) AS pay_netamt FROM rcppay WHERE accid='".$acid."' AND brid='".$branch."' AND (edate BETWEEN '".$from."' AND '".$to."')";
$statement1 = $connect->prepare($sql1);
$statement2 = $connect->prepare($sql2);
$statement3 = $connect->prepare($sql3);
$statement4 = $connect->prepare($sql4);
$statement5 = $connect->prepare($sql5);
$statement6 = $connect->prepare($sql6);
$statement7 = $connect->prepare($sql7);
$statement8 = $connect->prepare($sql8);

$statement1->execute();
$statement2->execute();
$statement3->execute();
$statement4->execute();
$statement5->execute();
$statement6->execute();
$statement7->execute();
$statement8->execute();

     $row1 = $statement1->fetch(PDO::FETCH_ASSOC);
     $row2 = $statement2->fetch(PDO::FETCH_ASSOC);
     $row3 = $statement3->fetch(PDO::FETCH_ASSOC);
     $row4 = $statement4->fetch(PDO::FETCH_ASSOC);
     $row5 = $statement5->fetch(PDO::FETCH_ASSOC);
     $row6 = $statement6->fetch(PDO::FETCH_ASSOC);
      $row7 = $statement7->fetch(PDO::FETCH_ASSOC);
    $row8 = $statement8->fetch(PDO::FETCH_ASSOC);
    $dr=$row1['sal_netamt']+$row6['purret_netamt']+$row7['rec_netamt'];
$cr= $row2['pur_netamt']+$row5['salret_netamt']+$row8['pay_netamt'];
$bal=0;
            if($row['crdr']==1)
            {
            $bal= ($row['opbal']+$cr)-$dr; 
            }
            else if($row['crdr']==2) 
            {
               $bal= ($row['opbal']+$dr)-$cr; 
            }
            else
            {
            $bal= ($row['opbal']+$cr)-$dr; 
            }
    if($bal!=0)
        {
        $html.='<tr> <td>';
        $html.= $row['name'].'</td>
          <td style="text-align:right">'. $row['opbal'].'</td>';
          $html.='
           <td style="text-align:right">'. $dr.'</td>
           <td style="text-align:right">'. $cr.'</td>
           <td style="text-align:right">'. $bal.'</td>
        </tr>';
        }
}
}
}

    $html.='
    </tbody>
      <tfoot>
        <tr>
            <td colspan="9">'.date("d-m-Y h:i:sa").' </td>
        </tr>
      </tfoot>
  </table>';

  if (isset($_POST['export'])) 
{
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment;filename="'.$rowbrnch['brname'].'-Outstanding-Report.xls"');
}
echo $html;
?>

