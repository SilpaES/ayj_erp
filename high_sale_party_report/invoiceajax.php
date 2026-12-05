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
$html="";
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
  <div><br><br>
  <table style="width:100%" id="tblCustomers">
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
  Partywise Higher Sales Report from '.date('d-M-Y',strtotime($_POST['ddfrom'])).' to '.date('d-M-Y',strtotime($_POST['ddto'])).'</h5>
  </th>
  </tr>
 
  <tr>
  <th>Date</th>
  <th>Sale</th>
  <th>Type</th>
  <th style="text-align: right;">Invoice No</th>
  <th>Party</th>
  <th style="text-align: right;">Tot.Qty</th>
  <th style="text-align: right;">Net Amount</th>
  <th style="text-align: right;">Tax</th>
  <th style="text-align: right;">Disc</th>
  <th style="text-align: right;">Tot Amt</th>
  <th style="text-align: right;">Other Add</th>
  <th style="text-align: right;">Other Ded</th>
  <th style="text-align: right;">Cash Recv</th>
  <th style="text-align: left;">PayMode</th>
 
  </tr>
  </thead>
  <tbody>';

  $i=0;
  $GrandTot=0;
  $GrandQty=0;

    if(isset($_POST['party'])&&($_POST['party']!='')){
      $sql_inv="SELECT * FROM `sal` WHERE (edate BETWEEN '".$from."' AND '".$to."') AND brid='".$branch."' AND acid='".$_POST['party']."' ORDER BY netamt DESC";
    }
    else
    {
      $sql_inv="SELECT * FROM `sal` WHERE (edate BETWEEN '".$from."' AND '".$to."') AND brid='".$branch."' ORDER BY netamt DESC";
    }
    $statement_inv = $connect->prepare($sql_inv);
    if($statement_inv->execute())
    {
      $totatal_amt=0;
      $totatal_qty=0;
      while($row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC))
      {
        $i++;

        $html.=' <tr>
        <td>'.date('d/m/Y',strtotime($row_inv['edate'])).'</td>
        <td>';

        $doctype= $row_inv['doctype'];
        $sql2 = "select gcap from genopt where glist='salemode' AND id ='$doctype'";
        $statement2 = $connect->prepare($sql2);
        $statement2->execute();
        $row2 = $statement2->fetch(PDO::FETCH_ASSOC);
        $salesmode= $row2['gcap'];
        if($row2['gcap']=="DS-Direct Sale"){
          $salesmode="DS";
        }
        $html.= $salesmode;

        $html.='</td>
        <td> ';
        $etype= $row_inv['etype'];
        $sql3 = "select gcap from genopt where glist='Etype' AND id ='$etype'";
        $statement3 = $connect->prepare($sql3);
        $statement3->execute();
        $row3 = $statement3->fetch(PDO::FETCH_ASSOC);
        $html.= $row3['gcap'];

        $html.='</td>
        <td class="text-right">'.$row_inv['entno'].'</td>
        <td>';
        $acid= $row_inv['acid'];
        $sql4 = "select name from accledger where lid='".$acid."'";
        $statement4 = $connect->prepare($sql4);
        $statement4->execute();
        $row4 = $statement4->fetch(PDO::FETCH_ASSOC);
        $html.= $row4['name'];
        $html.='
        </td>
        <td style="text-align: right;">'.$row_inv['tqty'].'</td>
        <td style="text-align: right;">'.$row_inv['netamt'].'</td>
        <td style="text-align: right;">'.$row_inv['tigst'].'</td>
        <td style="text-align: right;">'.$row_inv['tdamt'].'</td>
        <td style="text-align: right;">'.$row_inv['tamt'].'</td>
        <td style="text-align: right;">'.$row_inv['oadesc'].'</td>
        <td style="text-align: right;">'.$row_inv['oddesc'].'</td>
        <td style="text-align: right;">'.$row_inv['rcvamt'].'</td>
        <td>';

        $paymode= $row_inv['paymode'];
        $sql3 = "select gcap from genopt where glist='PAYMODE' AND id ='$paymode'";
        $statement3 = $connect->prepare($sql3);
        $statement3->execute();
        $row3 = $statement3->fetch(PDO::FETCH_ASSOC);
        $html.= $row3['gcap'];
        $html.='
        </td>';

        $emp= $row_inv['empid'];
        $sql1 = "select * from emp where emp_id ='$emp'";
        $statement1 = $connect->prepare($sql1);
        $statement1->execute();
        $row1 = $statement1->fetch(PDO::FETCH_ASSOC);

        $html.='
        </tr>';
        $totatal_amt=$totatal_amt+$row_inv['netamt'];
        $totatal_qty=$totatal_qty+$row_inv['tqty'];

      }
    }

    $GrandTot=$GrandTot+$totatal_amt; 
    $GrandQty=$GrandQty+$totatal_qty; 

$html.='
<tr>
<td colspan="5" style="text-align: right;"> <b>Grand Total</b> </td>
<td style="text-align: right;"> <b> '.number_format($GrandQty, 3, '.', '').'</b></td>
<td style="text-align: right;"><b> '.number_format($GrandTot, 2, '.', '').'</b></td>
<td colspan="8"></td>
</tr>
</tbody>
<tfoot>
<tr>
<td colspan="15">'.date("d-m-Y h:i:sa").'</td>
</tr>
</tfoot>
</table>
</div>';
?>
 <script type="text/javascript">
       $("body").on("change", "#export", function () {
       var export_val = document.getElementById("export").value;
        var from = document.getElementById("dfrom").value;
    var to = document.getElementById("dto").value;
       if(export_val==2)
       {
     var a = document.createElement('a');
        //getting data from our div that contains the HTML table
        var data_type = 'data:application/vnd.ms-excel';
        var table_div = document.getElementById('tblCustomers');
        var table_html = table_div.outerHTML.replace(/ /g, '%20');
        a.href = data_type + ', ' + table_html;
        //setting the file name
        a.download = 'Partywise_Higher_Sales ('+from+' TO '+to+').xls';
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
                    pdfMake.createPdf(docDefinition).download('Partywise_Higher_Sales ('+from+' TO '+to+').pdf');
                }

            });
}

  });      

    </script> 
<?php
if($GrandQty==0)
{
  echo "<center><font style='color:red'> No Data Found";
}
else
{
 echo $html; 
}
