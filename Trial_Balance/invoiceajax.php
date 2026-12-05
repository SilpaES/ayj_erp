  <?php
  session_start();
  include('../config/database_connection.php');
  date_default_timezone_set('Asia/Kolkata');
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
  <div id="demo"><br><br>
  <center><table style="width:60%" id="tblCustomers">
 <thead>
  <tr>
  <th colspan="15" style="text-align:center">';

  $branch= $_SESSION['branch'];
 $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
  $statementbrnch = $connect->prepare($sqlbrnch);
  $statementbrnch->execute();
  $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
  $html.=' <h4><b>'.
  $rowbrnch['cmpname'].'</h4><h5>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
   '.$rowbrnch['TINNO'].'</b><br>
 Trial Balance Report from '.date('d-M-Y',strtotime($_POST['ddfrom'])).' to '.date('d-M-Y',strtotime($_POST['ddto'])).'</h5>
  </th>
  </tr>
  <tr>
  <th>Particulars</th>
  <th style="text-align: right;">Debit</th>
  <th style="text-align: right;">Credit</th>
  
  </tr>
  </thead>
  <tbody>';

  
  $GrandTot=0;
  $GrandQty=0;
  $sql_inv = "SELECT SUM(netamt) as sal_netamt FROM sal S where S.edate BETWEEN '$from' AND '$to' AND S.acid='185'";
$statement_inv = $connect->prepare($sql_inv);
    if($statement_inv->execute())
    {
      $i=0;
     $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
      
        $i++;

        $html.='
        <tr>
        <td>Cash In Hand</td>
        <td style="text-align: right;">'.$row_inv['sal_netamt'].'</td>
        <td style="text-align: right;">0.00</td>';
      }
 $sql_inv = "SELECT SUM(netamt) as pur_netamt FROM pur P where P.edate BETWEEN '$from' AND '$to'";
$statement_inv = $connect->prepare($sql_inv);
    if($statement_inv->execute())
    {
      $i=0;
     $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
      
        $i++;

        $html.='
        <tr>
        <td>Purchase Account</td>
        <td style="text-align: right;">'.$row_inv['pur_netamt'].'</td><td style="text-align: right;">0.00</td>';
      }
 $sql_inv = "SELECT SUM(netamt) as sal_netamt FROM sal S where S.edate BETWEEN '$from' AND '$to'";
    $statement_inv = $connect->prepare($sql_inv);
    if($statement_inv->execute())
    {
      $i=0;
     $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
        $html.='
        </tr>';
         $html.='
        <tr>
        <td>Sales Account</td> <td style="text-align: right;">0.00</td>
        <td style="text-align: right;">'.$row_inv['sal_netamt'].'</td>
       ';

        $html.='
        </tr>';
       

      }
    $sql_inv = "SELECT SUM(netamt) as pur_netamt FROM pur P where P.edate BETWEEN '$from' AND '$to' AND P.acid!='185'";
 
    
    $statement_inv = $connect->prepare($sql_inv);
    if($statement_inv->execute())
    {
      $i=0;
     $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
        $html.='
        </tr>';
         $html.='
        <tr>
        <td>Sundry Creditors</td> <td style="text-align: right;">0.00</td>
        <td style="text-align: right;">'.$row_inv['sal_netamt'].'</td>
       ';

        $html.='
        </tr>';
       

      }
      $sql_inv = "SELECT SUM(netamt) as sal_netamt FROM sal S where S.edate BETWEEN '$from' AND '$to' AND S.acid!='185'";
 
    
    $statement_inv = $connect->prepare($sql_inv);
    if($statement_inv->execute())
    {
      $i=0;
     $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
        $html.='
        </tr>';
         $html.='
        <tr>
        <td>Sundry Debtors</td>
        <td style="text-align: right;">'.$row_inv['sal_netamt'].'</td>
        <td style="text-align: right;">0.00</td>';

        $html.='
        </tr>';
       

      }

 
$html.='

</tbody>
<tfoot>
<tr>
<td colspan="15" style="text-align: right">'.date("d-m-Y h:i:sa").'</td>
</tr>
</tfoot>
</table>
</div>';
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
        a.download = 'Trail_Balance ('+from+' TO '+to+').xls';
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
                    pdfMake.createPdf(docDefinition).download('Trail_Balance ('+from+' TO '+to+').pdf');
                }
            });

}
  });      

    </script> 
<?php
 echo $html;
