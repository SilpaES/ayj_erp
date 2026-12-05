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

  $sql="SELECT DISTINCT acid as custid, L.name  as custname FROM sal S INNER JOIN accledger L ON S.acid = L.lid where S.edate BETWEEN '$from' AND '$to'
UNION
SELECT DISTINCT acid as custid, L.name  as custname FROM salret SR INNER JOIN accledger L ON SR.acid = L.lid where SR.edt BETWEEN '$from' AND '$to'
UNION
SELECT DISTINCT acid as custid, L.name  as custname FROM pur P INNER JOIN accledger L ON P.acid = L.lid where P.edate BETWEEN '$from' AND '$to'
UNION
SELECT DISTINCT acid as custid, L.name  as custname FROM purret PR INNER JOIN accledger L ON PR.acid = L.lid  where PR.edt BETWEEN '$from' AND '$to' ";


$html="";
$statement = $connect->prepare($sql);
if($statement->execute())
{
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
 Partywise Report from '.date('d-M-Y',strtotime($_POST['ddfrom'])).' to '.date('d-M-Y',strtotime($_POST['ddto'])).'</h5>
  </th>
  </tr>
 
  <tr>
  <th>Party</th>
  <th style="text-align: right;">Tot.Sale Amt</th>
  <th style="text-align: right;">Tot.Pur Amt</th>
  <th style="text-align: right;">Tot.Sale.Ret Amt</th>
  <th style="text-align: right;">Tot.Pur.Ret Amt</th>
  </tr>
  </thead>
  <tbody>';

  
  $GrandTot=0;
  $GrandQty=0;
  while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {

 $sql_inv = "SELECT SUM(netamt) as sal_netamt FROM sal S where S.acid='".$row['custid']."' AND S.edate BETWEEN '$from' AND '$to'
UNION
SELECT SUM(netamt) as salret_netamt FROM salret SR where SR.acid='".$row['custid']."' AND SR.edt BETWEEN '$from' AND '$to'
UNION
SELECT SUM(netamt) as pur_netamt FROM pur P where P.acid='".$row['custid']."' AND P.edate BETWEEN '$from' AND '$to'
UNION
SELECT SUM(netamt) as purret_netamt FROM purret PR where PR.acid='".$row['custid']."' AND PR.edt BETWEEN '$from' AND '$to'";
      
 
    
    $statement_inv = $connect->prepare($sql_inv);
    if($statement_inv->execute())
    {
      $i=0;
     $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
      
        $i++;

        $html.='
        <tr>
        <td>'.$row['custname'].'</td>
        <td style="text-align: right;">'.$row_inv['sal_netamt'].'</td>
        <td style="text-align: right;">'.$row_inv['salret_netamt'].'</td>
         <td style="text-align: right;">'.$row_inv['pur_netamt'].'</td>
          <td style="text-align: right;">'.$row_inv['purret_netamt'].'</td>';

        $html.='
        </tr>';
       

      }
    }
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
        a.download = 'Partywise_Sales ('+from+' TO '+to+').xls';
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
                    pdfMake.createPdf(docDefinition).download('Partywise_Sales ('+from+' TO '+to+').pdf');
                }
            });

}
  });      

    </script> 
<?php
 echo $html;
