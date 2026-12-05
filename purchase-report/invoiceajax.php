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
$type_rpt = $_POST['type_rpt'];
$report = $_POST['report'];
if($report==13)
{
  $r = "Sales";
  $table = "sal";
}
else if($report==14)
{
  $r = "Purchase";
  $table = "pur";
}
if($type_rpt==1)
{
  $date = date("Y-m-d");
   $sql_inv="SELECT IFNULL(SUM(netamt),0.00) as netamt FROM ".$table." WHERE edate='".$date."' AND brid='".$branch."' AND etype!=553";
    
   $statement_inv = $connect->prepare($sql_inv);
   $statement_inv->execute(); 
  $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
  $html.='
  <style type="text/css">
  table, th, td {
    border: 1px solid black;
    padding: 8px;
    line-height: 1.12857143;
    font-size: 13px;
  }
  table {
    border-collapse: collapse;
  }

  @media print{@page {size: portrait}}

  </style>
  <div id="demo">
  <center><table style="width:60%" id="tblCustomers">
 <thead>
  <tr>
  <th colspan="2" style="text-align:center">';

  $branch= $_SESSION['branch'];
 $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
  $statementbrnch = $connect->prepare($sqlbrnch);
  $statementbrnch->execute();
  $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
  $html.=' <h4><b>'.
  $rowbrnch['cmpname'].'</h4><h5>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
   '.$rowbrnch['TINNO'].'</b><br>Daily '.$r. ' Report</h5>
  </th>
  </tr>
 
  <tr>
  <th>Date</th>
  <th style="text-align: right;">Net Amount</th>
  </tr>
  </thead>
  <tbody>';

        $html.='<tr>
        <td>'.date('d/m/Y',strtotime($date)).'</td>
       
        <td style="text-align: right;">'.$row_inv['netamt'].'</td></tr>';

$html.='
</tbody>
<tfoot>
<tr>
<td colspan="2">'.date("d-m-Y h:i:sa").'</td>
</tr>
</tfoot>
</table>
</div>';

     echo $html;
}
else if($type_rpt==2)
{
$firstday = date('Y-m-d', strtotime("this week"));
$lastday = date('Y-m-d', strtotime("+1 week")); 
  $sql_inv="SELECT IFNULL(SUM(netamt),0.00) as netamt FROM ".$table." WHERE edate>='".$firstday."' AND edate<'".$lastday."' AND brid='".$branch."' AND etype!=553";
    
   $statement_inv = $connect->prepare($sql_inv);
   $statement_inv->execute(); 

  $html.='
  <style type="text/css">
  table, th, td {
    border: 1px solid black;
    padding: 8px;
    line-height: 1.12857143;
    font-size: 13px;
  }
  table {
    border-collapse: collapse;
  }

  @media print{@page {size: portrait}}

  </style>
  <div id="demo">
  <center><table style="width:60%" id="tblCustomers">
 <thead>
  <tr>
  <th colspan="2" style="text-align:center">';

  $branch= $_SESSION['branch'];
 $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
  $statementbrnch = $connect->prepare($sqlbrnch);
  $statementbrnch->execute();
  $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
  $html.=' <h4><b>'.
  $rowbrnch['cmpname'].'</h4><h5>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
   '.$rowbrnch['TINNO'].'</b><br>Weekly '.$r.' Report</h5>
  </th>
  </tr>
 
  <tr>
  <th>Date</th>
  <th style="text-align: right;">Net Amount</th>
  </tr>
  </thead>
  <tbody>';
  while($row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC))
    {
        $html.='<tr>
        <td>'.date('d/m/Y',strtotime($firstday)).' TO '.date('d/m/Y',strtotime($lastday)).'</td>
       
        <td style="text-align: right;">'.$row_inv['netamt'].'</td></tr>';

      }

$html.='
</tbody>
<tfoot>
<tr>
<td colspan="2">'.date("d-m-Y h:i:sa").'</td>
</tr>
</tfoot>
</table>
</div>';
 echo $html;
}
else if($type_rpt==3)
{
  if($_POST['year']=="")
  {
    if(date("m")<4)
    {
    $f_year = date("Y")-1;
    $l_year = date("Y");
    }
    else
    {
    $f_year = date("Y");
    $l_year = date("Y")+1;
    }
  }
  else
  {
    $year = explode("-",$_POST['year']);
    $f_year = $year[0];
    $l_year = $year[1];
  }
  $html.='
  <style type="text/css">
  table, th, td {
    border: 1px solid black;
    padding: 6px;
    line-height: 1.12857143;
    font-size: 13px;
  }
  table {
    border-collapse: collapse;
  }

  @media print{@page {size: portrait}}

  </style>
  <div id="demo">
  <center><table style="width:100%" id="tblCustomers">
 <thead>
  <tr>
  <th colspan="13" style="text-align:center">';

  $branch= $_SESSION['branch'];
 $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
  $statementbrnch = $connect->prepare($sqlbrnch);
  $statementbrnch->execute();
  $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
  $html.=' <h4><b>'.
  $rowbrnch['cmpname'].'</h4><h5>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
   '.$rowbrnch['TINNO'].'</b><br>Monthly '.$r.' Report</h5>
  </th>
  </tr>
 
  <tr style="color:red">
  <th>Date</th>';

  $html.='
  <th >Apr '.$f_year.'</th>
  <th>May '.$f_year.'</th>
  <th >Jun '.$f_year.'</th>
  <th>July '.$f_year.'</th>
  <th>Aug '.$f_year.'</th>
  <th>Sept '.$f_year.'</th>
  <th >Oct '.$f_year.'</th>
  <th >Nov '.$f_year.'</th>
  <th>Dec '.$f_year.'</th>
  <th>Jan '.$l_year.'</th>
  <th >Feb '.$l_year.'</th>
  <th>Mar '.$l_year.'</th>
  ';

   $html.='</tr>
  </thead>
  <tbody>';
  for($j=1;$j<=31;$j++)
  {
 
     $html.='<tr><td style="color:red">'.$j.'</td>';
  for($k=4;$k<=12;$k++)
  {
 
     $sql_inv="SELECT IFNULL(SUM(netamt),0.00) as netamt FROM ".$table." WHERE edate ='$f_year-$k-$j' AND brid='".$branch."' AND etype!=553"; 
   $statement_inv = $connect->prepare($sql_inv);
   $statement_inv->execute(); 
   $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
     $html.='<td style="text-align: right;">'.$row_inv['netamt'].'</td>';


  }
    for($k=1;$k<=3;$k++)
  {
 
     $sql_inv="SELECT IFNULL(SUM(netamt),0.00) as netamt FROM ".$table." WHERE edate ='$l_year-$k-$j' AND brid='".$branch."' AND etype!=553"; 
   $statement_inv = $connect->prepare($sql_inv);
   $statement_inv->execute(); 
   $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
     $html.='<td style="text-align: right;">'.$row_inv['netamt'].'</td>';


  }
    $html.='</tr>';  
  }
 

$html.='
<tr><th>Total</th>';
$grand_total =0;
for($l=4;$l<=12;$l++)
{
   if($l<10)
        {
          $month="0".$l;
        }
        else
        {
          $month=$l;
        }
  $sql_inv="SELECT IFNULL(SUM(netamt),0.00) as netamt FROM ".$table." WHERE edate like '$f_year-$month%' AND brid='".$branch."' AND etype!=553";
        
    
   $statement_inv = $connect->prepare($sql_inv);
   $statement_inv->execute(); 
   $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
   $grand_total = $grand_total+$row_inv['netamt'];
  $html.='<th style="text-align: right;">'.$row_inv['netamt'].'</th>';

}
for($l=1;$l<=3;$l++)
{

  $month="0".$l;
  $sql_inv="SELECT IFNULL(SUM(netamt),0.00) as netamt FROM ".$table." WHERE edate like '$l_year-$month%' AND brid='".$branch."' AND etype!=553";
        
    
   $statement_inv = $connect->prepare($sql_inv);
   $statement_inv->execute(); 
   $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
   $grand_total = $grand_total+$row_inv['netamt'];
  $html.='<th style="text-align: right;">'.$row_inv['netamt'].'</th>';

}

$html.='<tr><th colspan="13" style="text-align:center"> Grand Total :'.$grand_total.'</th></tr>
</tbody>
<tfoot>
<tr>
<td colspan="13">'.date("d-m-Y h:i:sa").'</td>
</tr>
</tfoot>
</table>
</div>';
echo $html;
}
else if($type_rpt==4)
{
  $html.='
  <style type="text/css">
  table, th, td {
    border: 1px solid black;
    padding: 6px;
    line-height: 1.12857143;
    font-size: 13px;
  }
  table {
    border-collapse: collapse;
  }

  @media print{@page {size: portrait}}

  </style>
  <div id="demo">
  <center><table style="width:100%" id="tblCustomers">
 <thead>
  <tr>
  <th colspan="14" style="text-align:center">';

  $branch= $_SESSION['branch'];
 $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
  $statementbrnch = $connect->prepare($sqlbrnch);
  $statementbrnch->execute();
  $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
  $html.=' <h4><b>'.
  $rowbrnch['cmpname'].'</h4><h5>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
   '.$rowbrnch['TINNO'].'</b><br>Annual '.$r.' Report</h5>
  </th>
  </tr>
   <tr style="color:red">
  <th>YEARS</th>
  
  <th >Apr</th>
  <th>May</th>
  <th >Jun</th>
  <th>July</th>
  <th>Aug</th>
  <th>Sept</th>
  <th >Oct</th>
  <th >Nov</th>
  <th>Dec</th><th>Jan</th>
  <th >Feb</th>
  <th>Mar</th>
   <th>Annual</th>
  ';
  $grand_total = 0;
$sql="SELECT LEFT(from_date,4) as fromdate FROM `fin_yr`";
    
   $statement = $connect->prepare($sql);
   $statement->execute(); 
   
   while($row = $statement->fetch(PDO::FETCH_ASSOC))
    {
      $total = 0;
      $f_year = $row['fromdate'];
      $l_year = $row['fromdate']+1;
      $html.='<tr><td style="color:red">'.$f_year."/".$l_year.'</td>';
      for($i=4;$i<=12;$i++)
      {
        if($i<10)
        {
          $month="0".$i;
        }
        else
        {
          $month=$i;
        }
  $sql_inv="SELECT IFNULL(SUM(netamt),0.00) as netamt FROM ".$table." WHERE edate like '".$f_year."-".$month."%"."' AND brid='".$branch."' AND etype!=553";
    
   $statement_inv = $connect->prepare($sql_inv);
   $statement_inv->execute(); 
   $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
     $total = $total+$row_inv['netamt'];
     $html.= '<td>'.$row_inv['netamt'].'</td>';
   }
   for($i=1;$i<=3;$i++)
      {
        
          $month="0".$i;

  $sql_inv="SELECT IFNULL(SUM(netamt),0.00) as netamt FROM ".$table." WHERE edate like '".$l_year."-".$month."%"."' AND brid='".$branch."' AND etype!=553";
    
   $statement_inv = $connect->prepare($sql_inv);
   $statement_inv->execute(); 
   $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
     $total = $total+$row_inv['netamt'];
     $html.= '<td>'.$row_inv['netamt'].'</td>';
   }
   $grand_total = $grand_total+$total;
    $html.= '<td style="font-weight:bold">'.$total.'</td></tr>';
    }
    
  $html.= '<tr><th colspan="13" style="text-align:right"> Grand Total</th><td>'.$grand_total.'</td></tr>';   
 echo $html;
}
?>
 <script type="text/javascript">
       $("body").on("change", "#export", function () {
    var from = document.getElementById("dfrom").value;
    var to = document.getElementById("dto").value;
    var export_val = document.getElementById("export").value;

       if(export_val==2)
       {
    var a = document.createElement('a');
        //getting data from our div that contains the HTML table
        var data_type = 'data:application/vnd.ms-excel';
        var table_div = document.getElementById('tblCustomers');
        var table_html = table_div.outerHTML.replace(/ /g, '%20');
        a.href = data_type + ', ' + table_html;
        //setting the file name
        a.download = 'Report.xls';
        //triggering the function
        a.click();
       }

      else if(export_val==1)
       {  
 html2canvas($('#tblCustomers')[0], {
                onrendered: function (canvas) {
                    var data = canvas.toDataURL();
                    var docDefinition = {
                        content: [{
                            image: data,
                            width: 500
                        }]
                    };
                    pdfMake.createPdf(docDefinition).download('Report.pdf');
                }
            });

}
  });      

    </script> 


  


