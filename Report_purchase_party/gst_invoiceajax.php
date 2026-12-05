  <?php
  session_start();
  include('../config/database_connection.php');
  
  date_default_timezone_set('Asia/Kolkata');
  $from=date("Y-m-d",strtotime($_POST['ddfrom']));  
  $to=date("Y-m-d",strtotime($_POST['ddto']));
  $tax_type=isset($_POST['tax_type'])?$_POST['tax_type']:"";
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

</style>
<table style="width:100%;" id="tblCustomers">
<thead>
<tr>
<th colspan="10" style="text-align:center;">';
$branch= $_SESSION['branch'];
$sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
$statementbrnch = $connect->prepare($sqlbrnch);
$statementbrnch->execute();
$rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
$html.='<h4><b>'.
  $rowbrnch['cmpname'].'<br></h4><h5>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  '.$rowbrnch['TINNO'].'</b><br>GSTwise Purchase Report from '.date('d/M/Y',strtotime($_POST['ddfrom'])).' to '.date('d/M/Y',strtotime($_POST['ddto']));
$html.='
</h5>
</th>
</tr>
<tr>
<th>Date</th>
<th>Tax Type</th>
<th>Invoice No</th>
<th>Party</th>
<th style="text-align:right">Total Qty</th>
<th style="text-align:right">Net Amount</th>
<th style="text-align:right">GST</th>
<th style="text-align:right">CGST</th>
<th style="text-align:right">SGST</th>
<th style="text-align:right">Cess</th>
</tr>
</thead>
<tbody>';

$GrandTot=0;
$GrandQty=0;
$where=$tax_type!=""?"AND gval1='$tax_type'":"";
$statementtaxtype = $connect->prepare("select gcap,glist,gval1 from genopt where glist ='taxtype' ".$where." ORDER BY gval1 ASC");
$statementtaxtype->execute();
while($rowtaxtype = $statementtaxtype->fetch(PDO::FETCH_ASSOC))
{
  $statement = $connect->prepare("SELECT DISTINCT `purdet`.`pid`,entno,acid,edate,etype  FROM `pur` LEFT JOIN purdet ON `pur`.`id`=`purdet`.`pid` WHERE edate BETWEEN '".$from."' AND '".$to."' AND purdet.taxtype='".$rowtaxtype['gval1']."' AND pur.brid='".$branch."' AND pur.etype!=553 ORDER BY edate ASC,pur.id ASC");

 
  if($statement->execute())
  {
    $count= $statement->rowCount();
    if($count>0)
    {
      $html.='
      <tr><th colspan="10" style="text-align:left"> '.$rowtaxtype['gcap'].'</th></tr>'; 
      $i=0;
      $total_amt=0;
      $total_qty=0;
      while($row = $statement->fetch(PDO::FETCH_ASSOC))
      {

              // ----Fetch sum of tax and net amount ----
           $query5 = $connect->prepare("SELECT sum(qty) as qty, round(sum(netamt)) as netamt, sum(igstamt) as igstamt, sum(cgstamt) as cgstamt, sum(sgstamt) as sgstamt, sum(cess) as cess  FROM  `purdet`  WHERE  `pid` = '".$row['pid']."' AND taxtype='".$rowtaxtype['gval1']."'");
           $query5->execute();
           $tax_data = $query5->fetch(PDO::FETCH_BOTH);

           // ---- fetch customer name --
           $query2 = $connect->prepare("SELECT `name` FROM  `accledger`  WHERE  `lid` = '".$row['acid']."'");
           $query2->execute();
           $cutomer_data = $query2->fetch(PDO::FETCH_BOTH);
           $cutomer_name=$cutomer_data['name'];
           $html.='

           <tr>
           <td>'.date('d/m/Y',strtotime($row['edate'])).'</td>
           <td> ';
           
           $etype= $row['etype'];
           $sql3 = "select gcap from genopt where glist='Etype' AND id ='$etype'";
           $statement3 = $connect->prepare($sql3);
           $statement3->execute();
           $row3 = $statement3->fetch(PDO::FETCH_ASSOC);

           $html.= $row3['gcap'].'</td>
           <td>'.$row['entno'].'</td>
           <td>'.$cutomer_name.'</td>
           <td style="text-align:right">'.$tax_data['qty'].'</td>
           <td style="text-align:right">'.$tax_data['netamt'].'</td>
           <td style="text-align:right">'.$tax_data['igstamt'].'</td>
           <td style="text-align:right">'.$tax_data['cgstamt'].'</td>
           <td style="text-align:right">'.$tax_data['sgstamt'].'</td>
           <td style="text-align:right">'.$tax_data['cess'].'</td>';
           $total_amt=$total_amt+$tax_data['netamt'];
           $total_qty=$total_qty+$tax_data['qty'];
         
     }
     $html.='

     <tr>
     <td colspan="4" style="text-align: right;"><b>Total</b></td>
     <td style="text-align: right;"> <b> '.number_format($total_qty, 3  , '.', '').'</b></td>
     <td style="text-align: right;"><b> '.number_format($total_amt, 2, '.', '').'</b></td>
     <td colspan="4">&nbsp;</td></tr>';
     $GrandTot=$GrandTot+$total_amt; 
     $GrandQty=$GrandQty+$total_qty; 
   }
 }
}
$html.='
<tr>
<td colspan="4" style="text-align: right;"><b>Grand Total</b></td>
<td style="text-align: right;"> <b> '.number_format($GrandQty, 3, '.', '').'</b></td>
<td style="text-align: right;"><b> '.number_format($GrandTot, 2, '.', '').'</b></td>
<td colspan="4">&nbsp;</td></tr>
</tbody>
<tfoot>
<tr>
<td colspan="10">'.date("d-m-Y h:i:sA").'</td>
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
        a.download = 'GSTwise_Purchase ('+from+' TO '+to+').xls';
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
                    pdfMake.createPdf(docDefinition).download('GSTwise_Purchase ('+from+' TO '+to+') .pdf');
                }

            });
}

  });      

    </script> 
<?php
if($GrandQty==0)
{
  echo "<center><font style='color:red'>No Date Found";
}
else
{
  echo $html;
}
