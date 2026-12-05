<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
<script type="text/javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<style>
  table.timecard {
  margin: auto;
  width: 1000px;
  border-collapse: collapse;
  border: 1px solid #fff; /*for older IE*/
  border-style: hidden;
  margin-left: 150px;

}

table.timecard caption {
  background-color: #f79646;
  color: #fff;
  font-size: x-large;
  font-weight: bold;
  letter-spacing: .1em;
}

table.timecard thead th {
  padding: 8px;
  background-color: #fde9d9;
  font-size: large;
}

table.timecard thead th#thDay {
  width: 40%; 
}

table.timecard thead th#thRegular, table.timecard thead th#thOvertime, table.timecard thead th#thTotal {
  width: 20%;
}

table.timecard th, table.timecard td {
  padding: 3px;
  border-width: 1px;
  border-style: solid;
  border-color: #f79646 #ccc;
}

/*table.timecard td {
  text-align: right;
}*/

table.timecard tbody th {
  text-align: left;
  font-weight: normal;
}

table.timecard tfoot {
  font-weight: bold;
  font-size: large;
  background-color: #687886;
  color: #fff;
}

table.timecard tr.even {
  background-color: #fde9d9;
}
</style>
  <?php
 
   if(isset($_POST['party'])&&($_POST['party']!='')){
 $acid= $_POST['party'];

include("fetch_opbal.php");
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
$tot_bal=0;
$tot_dr=0;
$tot_cr=0;

if($row_ledger['accgroupid']==20)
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

  @media print{@page {size: landscape}}

  </style>
 <center> <table  style="width:70%;" class="timecard" border="1">
    <thead>
      <tr>
        <th colspan="6" style="text-align:center">';

          $sqlbrnch = "select name from branch where id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
          
          $html.='
          <h4><span style="color:red;">'.$row_ledger['name'].'</span> Ledger Report from '. date('d/m/Y',strtotime($_POST['ddfrom'])).' to '. date('d/m/Y',strtotime($_POST['ddto'])).' - '.$rowbrnch['name'].'</h4>
        </th>
      </tr>
      <tr class="border">
        <th> Date </th>
         <th> Particulars </th>
       <th>Vch Type </th>
        <th>Vch No </th>
        <th style="text-align:right">Debit</th>
        <th style="text-align:right">Credit</th>
      </tr>
    </thead>
    <tbody>';
    $opbalcr = 0;
     $opbaldr = 0;
     if($row_ledger['crdr']==1)
    {
$opbalcr = $row_ledger['opbal'];
     $html.='
         <tr>
           <td>'. date("d-m-Y",strtotime($from)).'</td>
          <td>'. "Opening Balance".'</td>
          <td></td> <td></td>
         <td>'. "0.00".'</td>
         <td>'. $row_ledger['opbal'].'</td>
         ';
    }
    else if($row_ledger['crdr']==2)
    {
      $opbaldr = $row_ledger['opbal'];
     $html.='
         <tr>
         <td>'. date("d-m-Y",strtotime($from)).'</td>
          <td>'. "Opening Balance".'</td>
          <td></td> <td></td>
         <td>'. $row_ledger['opbal'].'</td>
          <td>'. "0.00".'</td>
         ';
    }
     $bal=0;
     $tot_debit =$opbaldr;
     $tot_credit =$opbalcr;
    $date_from = strtotime($_POST['ddfrom']);
    $date_to = strtotime($_POST['ddto']);

// Loop from the start date to end date and output all dates in between  
for ($i=$date_from; $i<=$date_to; $i+=86400) 
{ 
   $real_date = date("Y-m-d", $i);
 $bal1=0;
 $bal2=0;
 $j=0;
  //sales det from sales if partricular customer chooses

  $sql1="SELECT id, entno,netamt AS sal_netamt, accledger.name as custname  FROM sal LEFT JOIN accledger ON sal.acid=accledger.lid WHERE acid='".$acid."' AND brid='".$branch."' AND edate='$real_date' AND sal_netamt>0";
  $statement1 = $connect->prepare($sql1);
   $statement1->execute();
   $row1 = $statement1->fetch(PDO::FETCH_ASSOC);
   
     if($row1['sal_netamt']==NULL) { 
    $row1['sal_netamt']=0;
    }
    $bal1=$row_ledger['opbal']-$row1['sal_netamt'];
    if($bal1!=0)
    {
      $j=$j++;
    }
    //purchase
     $sql2="SELECT  id,entno,netamt AS pur_netamt, accledger.name as custname  FROM pur LEFT JOIN accledger ON pur.acid=accledger.lid WHERE acid='".$acid."' AND brid='".$branch."' AND edate='$real_date'";
  $statement2 = $connect->prepare($sql2);
   $statement2->execute();
   $row2 = $statement2->fetch(PDO::FETCH_ASSOC);
    
     if($row2['pur_netamt']==NULL) { 
    $row2['pur_netamt']=0;
    }
    $bal2=$row_ledger['opbal']+$row2['pur_netamt'];
    if($bal2!=0)
    {
      $j=$j++;
    }
    //
    $sql1_sal="SELECT id, entno,netamt AS sal_netamt, accledger.name as custname  FROM salret LEFT JOIN accledger ON salret.acid=accledger.lid WHERE acid='".$acid."' AND brid='".$branch."' AND edt='$real_date' AND sal_netamt>0";
  $statement1_sal = $connect->prepare($sql1_sal);
   $statement1_sal->execute();
   $row1_sal = $statement1_sal->fetch(PDO::FETCH_ASSOC);
   
     if($row1_sal['sal_netamt']==NULL) { 
    $row1_sal['sal_netamt']=0;
    }
    $bal1_sal=$row_ledger['opbal']-$row1_sal['sal_netamt'];
    if($bal1_sal!=0)
    {
      $j=$j++;
    }
    //purchase
      $sql2_pur="SELECT  id,entno,netamt AS pur_netamt, accledger.name as custname  FROM purret LEFT JOIN accledger ON purret.acid=accledger.lid WHERE acid='".$acid."' AND brid='".$branch."' AND edt='$real_date'";
  $statement2_pur = $connect->prepare($sql2_pur);
   $statement2_pur->execute();
   $row2_pur = $statement2_pur->fetch(PDO::FETCH_ASSOC);
    
     if($row2_pur['pur_netamt']==NULL) { 
    $row2_pur['pur_netamt']=0;
    }
    $bal2_pur=$row_ledger['opbal']+$row2_pur['pur_netamt'];
    if($bal2_pur!=0)
    {
      $j=$j++;
    }
    //
    $sql7="SELECT entno,ramt AS rec_netamt , accledger.name as custname  FROM rcppay LEFT JOIN accledger ON rcppay.laccid=accledger.lid WHERE accid='".$acid."' AND brid='".$branch."' AND edate='$real_date'";
  $statement7 = $connect->prepare($sql7);
   $statement7->execute();
   $row7 = $statement7->fetch(PDO::FETCH_ASSOC);
    
     if($row7['rec_netamt']==NULL) { 
    $row7['rec_netamt']=0;
    }
    $bal7=$row_ledger['opbal']+$row7['rec_netamt'];
    if($bal7!=0)
    {
      $j=$j++;
    }
    //
     $sql8="SELECT entno, pamt AS pay_netamt , accledger.name as custname  FROM rcppay LEFT JOIN accledger ON rcppay.laccid=accledger.lid  WHERE accid='".$acid."' AND brid='".$branch."' AND edate='$real_date'";
  $statement8 = $connect->prepare($sql8);
   $statement8->execute();
   $row8 = $statement8->fetch(PDO::FETCH_ASSOC);
    
     if($row8['pay_netamt']==NULL) { 
    $row8['pay_netamt']=0;
    }
    $bal8=$row_ledger['opbal']-$row8['pay_netamt'];
    if($bal8!=0)
    {
      $j=$j++;
    }

     $sql9="SELECT jno as entno, cr AS netamt, dr AS drnetamt , accledger.name as custname  FROM journal LEFT JOIN accledger ON journal.ledger=accledger.lid  WHERE custid='".$acid."' AND brid='".$branch."' AND date='$real_date'";
  $statement9= $connect->prepare($sql9);
   $statement9->execute();
   $row9 = $statement9->fetch(PDO::FETCH_ASSOC);
    
     
    $bal9=$row_ledger['opbal']-$row9['netamt']+$row9['drnetamt'];
    if($bal9!=0)
    {
      $j=$j++;
    }

   
    // if($bal!=0 || $bal2!=0 || $bal7!=0 || $bal8!=0)
    // {

    //   if($row9['netamt']>0 || $row9['drnetamt']>0)
    // {
         $sql9="SELECT jno as entno, cr AS netamt, dr AS drnetamt , ledger1.name as custname, ledger2.name as custname2  FROM journal LEFT JOIN accledger as ledger1 ON journal.ledger=ledger1.lid LEFT JOIN accledger as ledger2 ON journal.custid=ledger2.lid  WHERE (custid='".$acid."' AND brid='".$branch."' AND date='$real_date') OR (ledger='".$acid."' AND brid='".$branch."' AND date='$real_date')  ";
  $statement9= $connect->prepare($sql9);
   $statement9->execute();
   while($row9 = $statement9->fetch(PDO::FETCH_ASSOC))
   {
  $html.='
         <tr>
          <td>'. date("d-m-Y",$i).'</td>
           <td>'. $row9['custname'] .'</td>
          <td>'. "journal" .'</td>
          <td>'. $row9['entno'] .'</td>
         <td>'. $row9['drnetamt'].'</td>
         <td>'. $row9['netamt'].'</td>
         ';
         $tot_debit =  $tot_debit + $row9['drnetamt'];
          $tot_credit = $tot_credit + $row9['netamt'];
}
// }
      if($row7['rec_netamt']!=0)
    {
      $sql7="SELECT entno,ramt AS rec_netamt , accledger.name as custname  FROM rcppay LEFT JOIN accledger ON rcppay.laccid=accledger.lid WHERE accid='".$acid."' AND brid='".$branch."' AND edate='$real_date'";
  $statement7 = $connect->prepare($sql7);
   $statement7->execute();
  while($row7 = $statement7->fetch(PDO::FETCH_ASSOC))
  {
  $html.='
         <tr>
          <td>'. date("d-m-Y",$i).'</td>
           <td>'. $row7['custname'] .'</td>
          <td>'. "Receipt" .'</td>
           <td>'. $row7['entno'] .'</td>
         <td>'. "0.00".'</td>
         <td>'. $row7['rec_netamt'].'</td>
         ';
          $tot_credit = $tot_credit + $row7['rec_netamt'];
}
}
          if($row1['sal_netamt']!=0)
    {
      $sql1="SELECT id, entno,netamt AS sal_netamt, accledger.name as custname  FROM sal LEFT JOIN accledger ON sal.acid=accledger.lid WHERE acid='".$acid."' AND brid='".$branch."' AND edate='$real_date' AND sal_netamt>0";
  $statement1 = $connect->prepare($sql1);
   $statement1->execute();
   while($row1 = $statement1->fetch(PDO::FETCH_ASSOC))
   {
  $html.='
          <tr>
          <td>'. date("d-m-Y",$i).'</td>
           <td>'. "Sale GST @18%" .'</td>
          <td><a href="#" title="ledger details" onClick=window.open("sale_ledger_details.php?id='.$row1[id].'","_blank","resizable=yes,scrollbars=yes,titlebar=yes,width=800,height=800");>'. "Sales" .'</td>
           <td>'. $row1['entno'] .'</td>
          <td>'. $row1['sal_netamt'].'</td>
          <td>'. "0.00".'</td>
         ';
          $tot_debit =  $tot_debit + $row1['sal_netamt'];
 }
}
 if($row2['pur_netamt']!=0)
    {
       $sql2="SELECT  id,entno,netamt AS pur_netamt, accledger.name as custname  FROM pur LEFT JOIN accledger ON pur.acid=accledger.lid WHERE acid='".$acid."' AND brid='".$branch."' AND edate='$real_date'";
  $statement2 = $connect->prepare($sql2);
   $statement2->execute();
   while($row2 = $statement2->fetch(PDO::FETCH_ASSOC))
   {
  $html.='
        <tr>
          <td>'. date("d-m-Y",$i).'</td>
           <td>'. "Pur.GST @18%" .'</td>
         <td><a href="#" title="ledger details" onClick=window.open("pur_ledger_details.php?id='.$row2[id].'","_blank","resizable=yes,scrollbars=yes,titlebar=yes,width=800,height=800");>'. "Purchase" .' </a></td>
           <td>'. $row2['entno'] .'</td>
         <td>'. "0.00".'</td>
         <td>'. $row2['pur_netamt'].'</td>
     ';
     $tot_credit = $tot_credit + $row2['pur_netamt'];
          //
}
}
//
 if($row1_sal['sal_netamt']!=0)
    {
      $sql1_sal="SELECT id, entno,netamt AS sal_netamt, accledger.name as custname  FROM salret LEFT JOIN accledger ON salret.acid=accledger.lid WHERE acid='".$acid."' AND brid='".$branch."' AND edt='$real_date' AND sal_netamt>0";
  $statement1_sal = $connect->prepare($sql1_sal);
   $statement1_sal->execute();
   while($row1_sal = $statement1_sal->fetch(PDO::FETCH_ASSOC))
   {
  $html.='
          <tr>
          <td>'. date("d-m-Y",$i).'</td>
           <td>'. "Sale Ret GST @18%" .'</td>
          <td>'. "Sales Ret" .'</td>
           <td>'. $row1_sal['entno'] .'</td>
          
          <td>'. "0.00".'</td>
          <td>'. $row1_sal['sal_netamt'].'</td>
         ';
          $tot_credit =  $tot_credit + $row1_sal['sal_netamt'];
 }
}
 if($row2_pur['pur_netamt']!=0)
    {
      $sql2_pur="SELECT  id,entno,netamt AS pur_netamt, accledger.name as custname  FROM purret LEFT JOIN accledger ON purret.acid=accledger.lid WHERE acid='".$acid."' AND brid='".$branch."' AND edt='$real_date'";
  $statement2_pur = $connect->prepare($sql2_pur);
   $statement2_pur->execute();
   while($row2_pur = $statement2_pur->fetch(PDO::FETCH_ASSOC))
   {
  $html.='
        <tr>
          <td>'. date("d-m-Y",$i).'</td>
           <td>'. "Pur Ret.GST @18%" .'</td>
         <td>'. "Purchase Ret" .' </a></td>
           <td>'. $row2_pur['entno'] .'</td> 
           <td>'. $row2_pur['pur_netamt'].'</td>
         <td>'. "0.00".'</td>
        
     ';
     $tot_debit = $tot_debit + $row2_pur['pur_netamt'];
          //
}
}
if($row8['pay_netamt']!=0)
    {
       $sql8="SELECT entno, pamt AS pay_netamt , accledger.name as custname  FROM rcppay LEFT JOIN accledger ON rcppay.laccid=accledger.lid  WHERE accid='".$acid."' AND brid='".$branch."' AND edate='$real_date'";
  $statement8 = $connect->prepare($sql8);
   $statement8->execute();
   while($row8 = $statement8->fetch(PDO::FETCH_ASSOC))
   {
  $html.='
        <tr>
          <td>'. date("d-m-Y",$i).'</td>
           <td>'. $row8['custname'] .'</td>
          <td>'. "Payment" .'</td> 
           <td>'. $row8['entno'] .'</td>
          <td>'. $row8['pay_netamt'].'</td>
         <td>'. "0.00".'</td>';
         $tot_debit =  $tot_debit + $row8['pay_netamt'];
        } 

        $html.='  </tr>'; 
        }
// }
}
 $html.='
        <tr>
          <th colspan=4 style="text-align:right; font-weight:bold">'. "Total" .'</th> 
          <th style="text-align:right; font-weight:bold">'. number_format($tot_debit,2).'</th>
         <th style="text-align:right; font-weight:bold">'. number_format($tot_credit,2) .'</th>';
        $html.='  </tr>'; 
        if($tot_debit>=$tot_credit)
        {
        $html.='
        <tr>
          <th colspan=4; style="text-align:right; font-weight:bold">'. "Closing Balance" .'</th> 
          
         <th style="text-align:right; font-weight:bold"></th>
         <th style="text-align:right; font-weight:bold">'. number_format($tot_debit-$tot_credit,2).'</th>';
        $html.='  </tr>'; 
        }
        if($tot_debit<$tot_credit)
        {
        $html.='
        <tr>
          <th colspan=4; style="text-align:right; font-weight:bold">'. "Closing Balance" .'</th> 
          <th style="text-align:right; font-weight:bold">'. number_format($tot_credit-$tot_debit,2) .'</th>
          <th style="text-align:right; font-weight:bold"></th>';
        $html.='  </tr>'; 
        }
        // last

        if($tot_debit>=$tot_credit)
        {
        $html.='
        <tr>
          <th colspan=4; style="text-align:right; font-weight:bold"></th> 
          
        
         <th style="text-align:right; font-weight:bold">'. number_format($tot_debit,2).'</th>
          <th style="text-align:right; font-weight:bold">'. number_format($tot_debit,2).'</th>';
        $html.='  </tr>'; 
        }
        if($tot_debit<$tot_credit)
        {
        $html.='
        <tr>
          <th colspan=4; style="text-align:right; font-weight:bold"></th> 
          
          <th style="text-align:right; font-weight:bold">'. number_format($tot_credit,2) .'</th>
          <th style="text-align:right; font-weight:bold">'. number_format($tot_credit,2) .'</th>';
        $html.='  </tr>'; 
        }
    
            }

            else if($row_ledger['accgroupid']==21) 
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

  @media print{@page {size: landscape}}

  </style>
  <center><table  style="width:70%;" class="timecard" border="1">
    <thead>
      <tr>
        <th colspan="6" style="text-align:center">';

          $sqlbrnch = "select name from branch where id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);

          $html.='
          <h4><span style="color:red;">'.$row_ledger['name'].'</span> Ledger Report from '. date('d/m/Y',strtotime($_POST['ddfrom'])).' to '. date('d/m/Y',strtotime($_POST['ddto'])).' - '.$rowbrnch['name'].'</h4>
        </th>
      </tr>
      <tr class="border">
        <th> Date </th>
         <th> Particulars </th>
       <th>Vch Type </th>
        <th>Vch No </th>
        <th style="text-align:right">Debit</th>
        <th style="text-align:right">Credit</th>
      </tr>

    </thead>
    <tbody>';

        $opbalcr = 0;
     $opbaldr = 0;
     if($row_ledger['crdr']==1)
    {
$opbalcr = $row_ledger['opbal'];
     $html.='
         <tr>
           <td>'. date("d-m-Y",strtotime($from)).'</td>
          <td>'. "Opening Balance".'</td>
          <td></td> <td></td>
         <td>'. "0.00".'</td>
         <td>'. $row_ledger['opbal'].'</td>
         ';
    }
    else if($row_ledger['crdr']==2)
    {
      $opbaldr = $row_ledger['opbal'];
     $html.='
         <tr>
         <td>'. date("d-m-Y",strtotime($from)).'</td>
          <td>'. "Opening Balance".'</td>
          <td></td> <td></td>
         <td>'. $row_ledger['opbal'].'</td>
          <td>'. "0.00".'</td>
         ';
    }
     $bal=0;
     $tot_debit =$opbaldr;
     $tot_credit =$opbalcr;
    $date_from = strtotime($_POST['ddfrom']);
    $date_to = strtotime($_POST['ddto']);

// Loop from the start date to end date and output all dates inbetween  
for ($i=$date_from; $i<=$date_to; $i+=86400) 
{ 
   $real_date = date("Y-m-d", $i);
 $bal1=0;
 $bal2=0;
 $j=0;
  //
    $sql1="SELECT  id,entno,netamt AS sal_netamt, accledger.name as custname  FROM sal LEFT JOIN accledger ON sal.acid=accledger.lid WHERE acid='".$acid."' AND brid='".$branch."' AND edate='$real_date'";
  $statement1 = $connect->prepare($sql1);
   $statement1->execute();
   $row1 = $statement1->fetch(PDO::FETCH_ASSOC);
     if($row1['sal_netamt']==NULL) { 
    $row1['sal_netamt']=0;
    }
     $bal1=$row_ledger['opbal']+$row1['sal_netamt'];
    $sql2="SELECT entno,netamt AS pur_netamt, accledger.name as custname  FROM pur LEFT JOIN accledger ON pur.acid=accledger.lid  WHERE acid='".$acid."' AND brid='".$branch."' AND edate='$real_date'";
  $statement2 = $connect->prepare($sql2);
   $statement2->execute();
   $row2 = $statement2->fetch(PDO::FETCH_ASSOC);
    
     if($row2['pur_netamt']==NULL) { 
    $row2['pur_netamt']=0;
    }
    $bal2=$row_ledger['opbal']-$row2['pur_netamt'];
    $sql1_sal="SELECT  id,entno,netamt AS sal_netamt, accledger.name as custname  FROM salret LEFT JOIN accledger ON salret.acid=accledger.lid WHERE acid='".$acid."' AND brid='".$branch."' AND edt='$real_date'";
  $statement1_sal = $connect->prepare($sql1_sal);
   $statement1_sal->execute();
   $row1_sal= $statement1_sal->fetch(PDO::FETCH_ASSOC);
     if($row1_sal['sal_netamt']==NULL) { 
    $row1_sal['sal_netamt']=0;
    }
     $bal1_sal=$row_ledger['opbal']+$row1_sal['sal_netamt'];
    $sql2_pur="SELECT entno,netamt AS pur_netamt, accledger.name as custname  FROM purret LEFT JOIN accledger ON purret.acid=accledger.lid  WHERE acid='".$acid."' AND brid='".$branch."' AND edt='$real_date'";
  $statement2_pur = $connect->prepare($sql2_pur);
   $statement2_pur->execute();
   $row2_pur = $statement2_pur->fetch(PDO::FETCH_ASSOC);
    
     if($row2_pur['pur_netamt']==NULL) { 
    $row2_pur['pur_netamt']=0;
    }
    $bal2_pur=$row_ledger['opbal']-$row2_pur['pur_netamt'];
  
    $sql7="SELECT entno,ramt AS rec_netamt , accledger.name as custname  FROM rcppay LEFT JOIN accledger ON rcppay.laccid=accledger.lid WHERE accid='".$acid."' AND brid='".$branch."' AND edate='$real_date'";
  $statement7 = $connect->prepare($sql7);
   $statement7->execute();
   $row7 = $statement7->fetch(PDO::FETCH_ASSOC);
    
     if($row7['rec_netamt']==NULL) { 
    $row7['rec_netamt']=0;
    }
    $bal7=$row_ledger['opbal']-$row7['rec_netamt'];
    $sql8="SELECT entno,pamt AS pay_netamt , accledger.name as custname  FROM rcppay LEFT JOIN accledger ON rcppay.laccid=accledger.lid WHERE accid='".$acid."' AND brid='".$branch."' AND edate='$real_date'";
  $statement8 = $connect->prepare($sql8);
   $statement8->execute();
   $row8 = $statement8->fetch(PDO::FETCH_ASSOC);
   
     if($row8['pay_netamt']==NULL) { 
    $row8['pay_netamt']=0;
    }
    $bal8=$row_ledger['opbal']+$row8['pay_netamt'];

    $sql9="SELECT jno as entno,cr AS netamt, dr AS drnetamt , accledger.name as custname  FROM journal LEFT JOIN accledger ON journal.ledger=accledger.lid WHERE custid='".$acid."' AND brid='".$branch."' AND date='$real_date'";
  $statement9= $connect->prepare($sql9);
   $statement9->execute();
   $row9 = $statement9->fetch(PDO::FETCH_ASSOC);
    
     if($row9['netamt']==0) { 
    $row9['netamt'] = $row9['drnetamt'];
    }
    $bal9=$row_ledger['opbal']-$row9['netamt'];
    if($bal9!=0)
    {
      $j=$j++;
    }

   
   
    
    $sql9="SELECT jno as entno, cr AS netamt, dr AS drnetamt , ledger1.name as custname, ledger2.name as custname2  FROM journal LEFT JOIN accledger as ledger1 ON journal.ledger=ledger1.lid LEFT JOIN accledger as ledger2 ON journal.custid=ledger2.lid  WHERE (custid='".$acid."' AND brid='".$branch."' AND date='$real_date') OR (ledger='".$acid."' AND brid='".$branch."' AND date='$real_date')  ";

      //$sql9="SELECT jno as entno,cr AS netamt, dr AS drnetamt , accledger.name as custname  FROM journal LEFT JOIN accledger ON journal.ledger=accledger.lid WHERE custid='".$acid."' AND brid='".$branch."' AND date='$real_date'";
  $statement9= $connect->prepare($sql9);
   $statement9->execute();
   while($row9 = $statement9->fetch(PDO::FETCH_ASSOC))
   {
    if($row9['netamt']!=0 || $row9['drnetamt']!=0)
    {
  $html.='
         <tr>
          <td>'. date("d-m-Y",$i).'</td>
           <td>'. $row9['custname'] .'</td>
          <td>'. "journal" .'</td>
          <td>'. $row9['entno'] .'</td>
         <td>'. $row9['drnetamt'].'</td>
         <td>'. $row9['netamt'].'</td>
         ';
          $tot_debit =  $tot_debit + $row9['drnetamt'] ;
    $tot_credit = $tot_credit + $row9['netamt'] ;
}
 }
      if($row7['rec_netamt']!=0)
    {
      $sql7="SELECT entno,ramt AS rec_netamt , accledger.name as custname  FROM rcppay LEFT JOIN accledger ON rcppay.laccid=accledger.lid WHERE accid='".$acid."' AND brid='".$branch."' AND edate='$real_date'";
  $statement7 = $connect->prepare($sql7);
   $statement7->execute();
   while($row7 = $statement7->fetch(PDO::FETCH_ASSOC))
   {
  $html.='
         <tr>
          <td>'. date("d-m-Y",$i).'</td>
           <td>'. $row7['custname'] .'</td>
          <td>'. "Receipt" .'</td>
           <td>'. $row7['entno'] .'</td>
         <td>'. "0.00".'</td>
         <td>'. $row7['rec_netamt'].'</td>
         ';
          
    $tot_credit = $tot_credit + $row7['rec_netamt'] ;
}
}

          if($row1['sal_netamt']!=0)
    {
        $sql1="SELECT id,  entno,netamt AS sal_netamt, accledger.name as custname  FROM sal LEFT JOIN accledger ON sal.acid=accledger.lid WHERE acid='".$acid."' AND brid='".$branch."' AND edate='$real_date'";
  $statement1 = $connect->prepare($sql1);
   $statement1->execute();
   while($row1 = $statement1->fetch(PDO::FETCH_ASSOC))
   {
  $html.='
          <tr>
          <td>'. date("d-m-Y",$i).'</td>
           <td>'. "Sale GST @18%" .'</td>
          <td><a href="#" title="ledger details" onClick=window.open("sale_ledger_details.php?id='.$row1[id].'","_blank","resizable=yes,scrollbars=yes,titlebar=yes,width=800,height=800");>'. "Sales" .'</a></td>
           <td>'. $row1['entno'] .'</td>
          <td>'. $row1['sal_netamt'].'</td>
          <td>'. "0.00".'</td>
         ';
           $tot_debit =  $tot_debit + $row1['sal_netamt'];
   
 }
}
 if($row2['pur_netamt']!=0)
    {
      $sql2="SELECT entno,netamt AS pur_netamt, accledger.name as custname  FROM pur LEFT JOIN accledger ON pur.acid=accledger.lid  WHERE acid='".$acid."' AND brid='".$branch."' AND edate='$real_date'";
  $statement2 = $connect->prepare($sql2);
   $statement2->execute();
   while($row2 = $statement2->fetch(PDO::FETCH_ASSOC))
   {
  $html.='
        <tr>
          <td>'. date("d-m-Y",$i).'</td>
           <td>'. "Pur.GST @18%" .'</td>
            <td><a href="#" title="ledger details" onClick=window.open("pur_ledger_details.php?id='.$row2[id].'","_blank","resizable=yes,scrollbars=yes,titlebar=yes,width=800,height=800");>'. "Purchase" .' </a></td>
           <td>'. $row2['entno'] .'</td>
          
         <td>'. "0.00".'</td>
         <td>'. $row2['pur_netamt'].'</td>
     ';
     
    $tot_credit = $tot_credit + $row2['pur_netamt'];
}
}
//
if($row1_sal['sal_netamt']!=0)
    {
       $sql1_sal="SELECT id,  entno,netamt AS sal_netamt, accledger.name as custname  FROM salret LEFT JOIN accledger ON salret.acid=accledger.lid WHERE acid='".$acid."' AND brid='".$branch."' AND edt='$real_date'";
  $statement1_sal = $connect->prepare($sql1_sal);
   $statement1_sal->execute();
   while($row1_sal = $statement1_sal->fetch(PDO::FETCH_ASSOC))
   {
  $html.='
          <tr>
          <td>'. date("d-m-Y",$i).'</td>
           <td>'. "Sale Ret GST @18%" .'</td>
          <td>'. "Sales Ret" .'</a></td>
           <td>'. $row1_sal['entno'] .'</td>
            <td>'. "0.00".'</td>
          <td>'. $row1_sal['sal_netamt'].'</td>
         
         ';
           $tot_credit =  $tot_credit + $row1_sal['sal_netamt'];
   
 }
}
 if($row2['pur_netamt']!=0)
    {
      $sql2_pur="SELECT entno,netamt AS pur_netamt, accledger.name as custname  FROM purret LEFT JOIN accledger ON purret.acid=accledger.lid  WHERE acid='".$acid."' AND brid='".$branch."' AND edt='$real_date'";
  $statement2_pur = $connect->prepare($sql2_pur);
   $statement2_pur->execute();
   while($row2_pur = $statement2_pur->fetch(PDO::FETCH_ASSOC))
   {
  $html.='
        <tr>
          <td>'. date("d-m-Y",$i).'</td>
           <td>'. "Pur Ret.GST @18%" .'</td>
            <td>'. "Purchase Ret" .' </a></td>
           <td>'. $row2_pur['entno'] .'</td>
           <td>'. $row2_pur['pur_netamt'].'</td>
         <td>'. "0.00".'</td>
        
     ';
     
    $tot_debit = $tot_debit + $row2_pur['pur_netamt'];
}
}

     

       $sql8="SELECT entno,pamt AS pay_netamt , accledger.name as custname  FROM rcppay LEFT JOIN accledger ON rcppay.laccid=accledger.lid WHERE accid='".$acid."' AND brid='".$branch."' AND edate='$real_date'";
  $statement8 = $connect->prepare($sql8);
   $statement8->execute();
   while($row8 = $statement8->fetch(PDO::FETCH_ASSOC))
   {
    if($row8['pay_netamt']!=0)
    {
  $html.='
        <tr>
          <td>'. date("d-m-Y",$i).'</td>
           <td>'. $row8['custname'] .'</td>
          <td>'. "Payment" .'</td> 
           <td>'. $row8['entno'] .'</td>
          <td>'. $row8['pay_netamt'].'</td>
         <td>'. "0.00".'</td>';
          $tot_debit =  $tot_debit + $row8['pay_netamt'];
        
         
   
    $html.='  </tr>'; 
       }   }
      }

 $html.='
        <tr>
          <th colspan=4 style="text-align:right; font-weight:bold">'. "Total" .'</th> 
          <th style="text-align:right; font-weight:bold">'. number_format($tot_debit,2).'</th>
         <th style="text-align:right; font-weight:bold">'. number_format($tot_credit,2) .'</th>';
        $html.='  </tr>'; 
        if($tot_debit>=$tot_credit)
        {
        $html.='
        <tr>
          <th colspan=4; style="text-align:right; font-weight:bold">'. "Closing Balance" .'</th> 
          
         <th style="text-align:right; font-weight:bold"></th>
         <th style="text-align:right; font-weight:bold">'. number_format($tot_debit-$tot_credit,2).'</th>';
        $html.='  </tr>'; 
        }
        if($tot_debit<$tot_credit)
        {
        $html.='
        <tr>
          <th colspan=4; style="text-align:right; font-weight:bold">'. "Closing Balance" .'</th> 
          
         <th style="text-align:right; font-weight:bold">'. number_format($tot_credit-$tot_debit,2) .'</th>
         <th style="text-align:right; font-weight:bold"></th>';
        $html.='  </tr>'; 
        }
         if($tot_debit>=$tot_credit)
        {
        $html.='
        <tr>
          <th colspan=4; style="text-align:right; font-weight:bold"></th> 
          
        
         <th style="text-align:right; font-weight:bold">'. number_format($tot_debit,2).'</th>
          <th style="text-align:right; font-weight:bold">'. number_format($tot_debit,2).'</th>';
        $html.='  </tr>'; 
        }
        if($tot_debit<$tot_credit)
        {
        $html.='
        <tr>
          <th colspan=4; style="text-align:right; font-weight:bold"></th> 
          
          <th style="text-align:right; font-weight:bold">'. number_format($tot_credit,2) .'</th>
          <th style="text-align:right; font-weight:bold">'. number_format($tot_credit,2) .'</th>';
        $html.='  </tr>'; 
        }
    
            }
            else if($row_ledger['accgroupid']==5) 
            {
           
            $sql8="SELECT * FROM rcppay WHERE laccid='".$_POST['party']."' AND brid='".$branch."' AND (edate BETWEEN '".$from."' AND '".$to."') ORDER BY edate,Id ASC";
           
            $statement8 = $connect->prepare($sql8);
           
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

  @media print{@page {size: landscape}}

  </style>
  <table  style="width:70%;" class="display timecard" border="1">
    <thead>
      <tr>
        <th colspan="7" style="text-align:center">';

          $sqlbrnch = "select name from branch where id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
          
          $html.='
          <h4><span style="color:red;">'.$row_ledger['name'].'</span> Ledger Report from '. date('d/m/Y',strtotime($_POST['ddfrom'])).' to '. date('d/m/Y',strtotime($_POST['ddto'])).' - '.$rowbrnch['name'].'</h4>
        </th>
      </tr>
      <tr class="border">
        <th> Date </th>
         <th style="text-align:right"> Voucher No</th>
        <th>From</th>
        <th>Account</th>
        <th>Narration</th>
        <th style="text-align:right">Debit</th>
        <th style="text-align:right">Credit</th>
        
      </tr>
    </thead>
    <tbody>';
      $opbalcr = 0;
     $opbaldr = 0;
     if($row_ledger['crdr']==1)
    {
$opbalcr = $row_ledger['opbal'];
     $html.='
         <tr>
           <td>'. date("d-m-Y",strtotime($from)).'</td>
          <td></td> <td>'. "Opening Balance".'</td>
          <td></td>  <td></td>
         <td style="text-align:right">'. "0.00".'</td>
         <td style="text-align:right">'. $row_ledger['opbal'].'</td>
         ';
    }
    else if($row_ledger['crdr']==2)
    {
      $opbaldr = $row_ledger['opbal'];
     $html.='
         <tr>
         <td>'. date("d-m-Y",strtotime($from)).'</td>
           <td></td>  <td></td><td>'. "Opening Balance".'</td>
          <td></td>
         <td style="text-align:right">'. $row_ledger['opbal'].'</td>
          <td style="text-align:right">'. "0.00".'</td>
         ';
    }
     $bal=0;
     $tot_debit =$opbaldr;
     $tot_credit =$opbalcr;
     $bal=0;
    
    while($row8 = $statement8->fetch(PDO::FETCH_ASSOC))
    {
      $dr=$row8['ramt'];
      $cr=$row8['pamt'];
      $bal= $bal+($row_ledger['opbal']+$cr)-$dr; 
      // echo $bal."<br>";
      if($cr!=0 || $dr!=0)
    {
        $html.='
        <tr>
          <td>';
       $html.= date("d-m-Y",strtotime($row8['edate'])).'</td>
          <td>'. $row8['entno'].'</td>';
         if($dr!=0)
         {

           $html.='<td>'." Receipt".'</td>';
         }
         else if($cr!=0)
         {
          $html.='<td>'. " Payment " .'</td>';
         }
          else if($row8['etype']==3)
         {
          $html.='<td>'. " Contra " .'</td>';
         }
         $sqlaccount = "select name from accledger where lid ='".$row8['accid']."'";
          $statementaccount = $connect->prepare($sqlaccount);
          $statementaccount->execute();
          $rowaccount = $statementaccount->fetch(PDO::FETCH_ASSOC);
          
          $html.='<td>'. $rowaccount['name'].'</td>
          <td>'. $row8['narr'].'</td>
           <td style="text-align:right">'. $dr.'</td>
           <td style="text-align:right">'. $cr.'</td>
        </tr>';
     }
     $tot_dr= $tot_dr+$dr;
   $tot_cr = $tot_cr+$cr;
}

    $html.='
    </tbody>
      <tfoot>
       <tr>
            <td colspan="5" style="text-align:right;"><b>Total</td>
            <td style="text-align:right"><b>'.number_format($tot_dr,2).' </td>
            <td style="text-align:right"><b>'.number_format($tot_cr,2).' </td>

        </tr>';
  

            }
            else
            {
            $bal= ($row_ledger['opbal']+$cr)-$dr; 
            }
     
}

        $html.= '<tr>
            <td colspan="7">'.date("d-m-Y h:i:sa").' </td>
        </tr>
      </tfoot>
  </table>';

  if (isset($_POST['export'])) 
{
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment;filename="'.$rowbrnch['name'].'-Ledger-Report.xls"');
}
echo $html;

?>
<script>
  $(document).ready(function() {
    $('#example').DataTable();
} );
</script>
