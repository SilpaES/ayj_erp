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
  </style>
  <center><table style="width:80%;" id="tblCustomers">
    <thead>
      <tr>
        <th colspan="4" style="text-align:center">';

          $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);

          $html.='<h4><b>'.
  $rowbrnch['cmpname'].'<br></h4><h5>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
   '.$rowbrnch['TINNO'].'</b><br>Itemwise '.$r.' from '.date('d/m/Y',strtotime($_POST['ddfrom'])).' to '.date('d/m/Y',strtotime($_POST['ddto'])).'</h5>
        </th>
      </tr>
      <tr class="border">
        <th>Date</th>
        <th> Item </th>
        <th style="text-align:right">Qty</th>
        <th style="text-align:right"> Net Amount</th>
      </tr>
    </thead>
    <tbody>';  
      $i=0;
      $GrandTot=0;
      $GrandQty=0;
       if(isset($_POST['item'])&&($_POST['item']!='')){
      $sql_inv="SELECT ".$table.".edate, mst_item.name,".$table."det.qty,".$table."det.netamt FROM ".$table." LEFT JOIN ".$table."det ON ".$table.".id = ".$table."det.pid LEFT JOIN mst_item ON ".$table."det.itemid= mst_item.id WHERE (".$table.".edate BETWEEN '".$from."' AND '".$to."') AND ".$table.".brid='".$branch."' AND ".$table."det.itemid = '".$_POST['item']."' AND ".$table.".etype!=553 ORDER BY ".$table."det.qty DESC";
    }
    else
    {
      $sql_inv="SELECT ".$table.".edate, mst_item.name,".$table."det.qty,".$table."det.netamt FROM ".$table." LEFT JOIN ".$table."det ON ".$table.".id = ".$table."det.pid LEFT JOIN mst_item ON ".$table."det.itemid= mst_item.id WHERE (".$table.".edate BETWEEN '".$from."' AND '".$to."') AND ".$table.".etype!=553 AND ".$table.".brid='".$branch."' ORDER BY ".$table."det.qty DESC";
    }
    $statement_inv = $connect->prepare($sql_inv);
    if($statement_inv->execute())
    {
      while($row = $statement_inv->fetch(PDO::FETCH_ASSOC))
      {
      $i++;
        $cutomer_name="";
        $html.='
        <tr>
          <td>'.date('d/m/Y',strtotime($row['edate'])).'</td>
          <td style="text-align:right">'.$row['name'].'</td>
          <td style="text-align:right">'.$row['qty'].'</td>
          <td style="text-align:right">'.$row['netamt'].'</td>';
        $totatal_amt=$totatal_amt+$row['netamt'];
        $totatal_qty=$totatal_qty+$row['qty'];
      }
    }
    $html.='
    <tr class="border-qty"><td colspan="2" style="text-align:right"><b>Total</b></td>
      <td style="text-align: right;"> <b> '.number_format($totatal_qty, 3, '.', '').'</b></td>
      <td style="text-align: right;"><b> '.number_format($totatal_amt, 2, '.', '').'</b></td></tr>';
   $GrandTot=$GrandTot+$totatal_amt; 
   $GrandQty=$GrandQty+$totatal_qty; 


    $html.='
    <tr><td colspan="2" style="text-align:right"><b>Grand Total</b></td>
      <td style="text-align: right;"> <b> '.number_format($GrandQty, 3, '.', '').'</b></td>
      <td style="text-align: right;"><b> '.number_format($GrandTot, 2, '.', '').'</b></td></tr>
      
    </tbody>
      <tfoot>
                <tr>
                    <td colspan="4">'.date("d-m-Y h:i:sa").' </td>
                </tr>
            </tfoot>
  </table>';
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
        a.download = 'Itemwise_('+from+' TO '+to+').xls';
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
                    pdfMake.createPdf(docDefinition).download('Itemwise_('+from+' TO '+to+').pdf');
                }

            });
}

  });      

    </script> 
    <?php
if($GrandQty==0)        
{
  echo "<center><font style='color:red'>No Data Found";
}
else
{
echo $html;
}
