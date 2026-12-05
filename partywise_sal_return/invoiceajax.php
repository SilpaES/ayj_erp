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
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}
if(isset($_POST['party'])&&($_POST['party']!='')){
     
$sql="SELECT DISTINCT DATE(edt) AS idate  FROM `purret` WHERE (DATE(edt) BETWEEN '".$from."' AND '".$to."') AND acid='".$_POST['party']."' AND brid='".$branch."' ORDER BY edt ASC ";
}
else{
 $sql="SELECT DISTINCT DATE(edt) AS idate FROM `purret` WHERE (DATE(edt) BETWEEN '".$from."' AND '".$to."') AND brid='".$branch."' ORDER BY edt ASC ";

}

$statement = $connect->prepare($sql);
if($statement->execute())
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
  <table style="width:100%;" id="tblCustomers">
    <thead>
      <tr>
        <th colspan="7" style="text-align:center">';
          
          $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
          $html.=' <h4><b>'.
  $rowbrnch['cmpname'].'<br></h4><h5>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    '.$rowbrnch['TINNO'].'</b><br>
   Partywise Purchase Return Report from '. date('d/M/Y',strtotime($_POST['ddfrom'])).' to '. date('d/M/Y',strtotime($_POST['ddto'])).'</h5>'.'
        </th>
      </tr>
      <tr class="border">
        <th>Date</th>
        <th>Entry No</th>
        <th> Party </th>
        <th>Tot.Qty</th>
        <th style="text-align:right">Amount</th>
        <th style="text-align:right">Net Amount</th>
        <th> To Branch</th>
      </tr>
    </thead>
    <tbody>';

      $i=0;
      $GrandTot=0;
      $GrandQty=0;
      while($row = $statement->fetch(PDO::FETCH_ASSOC))
      {
  if(isset($_POST['party'])&&($_POST['party']!=''))
    {
if($_POST['taxtype']!='')
{
   $sql_inv="SELECT * FROM `purret` WHERE edt='".$row['idate']."' AND brid='".$branch."' AND acid='".$_POST['party']."' AND etype='".$_POST['taxtype']."' ORDER BY length(entno),entno ";
}
 else{
  $sql_inv="SELECT * FROM `purret` WHERE edt='".$row['idate']."' AND brid='".$branch."' AND acid='".$_POST['party']."' ORDER BY length(entno),entno ";
 }    
    }
    else
    {
      if($_POST['taxtype']!='')
      {
        $sql_inv="SELECT * FROM `purret` WHERE edt='".$row['idate']."' AND brid='".$branch."' AND etype='".$_POST['taxtype']."' ORDER BY length(entno),entno";
      }
      else
      {
        $sql_inv="SELECT * FROM `purret` WHERE edt='".$row['idate']."' AND brid='".$branch."' ORDER BY length(entno),entno";
      }
      }
$statement_inv = $connect->prepare($sql_inv);


if($statement_inv->execute())
{
  $count_inv = $statement_inv->rowCount();
 
  $totatal_amt=0;
  $totatal_qty=0;
  while($row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC))
      {
      
        $i++;
        $html.='
        <tr>
          <td>'. date('d/m/Y',strtotime($row_inv['edt'])).'</td>
          <td>';
            $html.=$row_inv['entno'].'
          </td>
          <td>';

            $sql3 = "select name from accledger where lid='".$row_inv['acid']."'";
            $statement3 = $connect->prepare($sql3);
            $statement3->execute();
            $row3 = $statement3->fetch(PDO::FETCH_ASSOC);
            $html.= $row3['name'];
			$html.='</td>
          
          <td style="text-align:right">'. $row_inv['tqty'].'</td>
          
          <td style="text-align:right">'. $row_inv['tamt'].'</td>
          <td style="text-align:right">'. $row_inv['netamt'].'</td>
          <td>';

            $tbrid= $row_inv['brid'];
            $sqltbrid = "select name from branch where id='".$tbrid."'";
            $statementtbrid = $connect->prepare($sqltbrid);
            $statementtbrid->execute();
            $rowtbrid = $statementtbrid->fetch(PDO::FETCH_ASSOC);
            $html.= $rowtbrid['name'].'</td>';
            
          
        $totatal_amt=$totatal_amt+$row_inv['netamt'];
        $totatal_qty=$totatal_qty+$row_inv['tqty'];

     }
     $html.='
    <tr class="border-qty"><td colspan="3" style="text-align:right"><b>Total</b></td>
      <td style="text-align:right"> <b> '. number_format($totatal_qty,3, '.', '').'</b></td>
      <td></td>
      <td style="text-align:right"><b> '. number_format($totatal_amt, 2, '.', '').'</b></td>
      <td></td></tr>';

   $GrandTot=$GrandTot+$totatal_amt; 
   $GrandQty=$GrandQty+$totatal_qty; 

    }
  }
    $html.='
    <tr><td colspan="3" style="text-align:right"><b>Grand Total</b></td>
      <td style="text-align:right"> <b> '. number_format($GrandQty, 3, '.', '').'</b></td>
      <td></td>
      <td style="text-align:right"><b> '. number_format($GrandTot, 2, '.', '').'</b></td>
      <td></td></tr>
    </tbody>
      <tfoot>
                <tr>
                    <td colspan="7">'.date("d-m-Y h:i:sa").'</td>
                </tr>
            </tfoot>
  </table>';


}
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
        a.download = 'Partywise_Purchase_Return ('+from+' TO '+to+').xls';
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
                    pdfMake.createPdf(docDefinition).download('Partywise_Purchase_Return ('+from+' TO '+to+').pdf');
                }

            });
       }

  });      

    </script> 
<?php

if($i==0)
{
  echo "<center><font style='color:red'>No data Found";
}
else
{
  echo $html;
}
