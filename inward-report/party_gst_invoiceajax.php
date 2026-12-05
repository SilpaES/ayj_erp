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
 if(isset($_POST['party'])&&($_POST['party']!='')){
$sql="SELECT DISTINCT edate  FROM ".$table." WHERE acid='".$_POST['party']."' AND brid='".$branch."' AND (edate BETWEEN '".$from."' AND '".$to."') AND etype!=553 ORDER BY edate ASC ";
}
else{
  $sql="SELECT DISTINCT edate  FROM ".$table." WHERE edate BETWEEN '".$from."' AND '".$to."' AND brid='".$branch."' AND etype!=553 ORDER BY edate ASC ";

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
        <th colspan="11" style="text-align:center">';

          $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
          
          $html.='
          <h4><b>'.
  $rowbrnch['cmpname'].'<br></h4><h5>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
   '.$rowbrnch['TINNO'].'</b><br>Partywise GST '.$table.' Report from '. date('d/m/Y',strtotime($_POST['ddfrom'])).' to '. date('d/m/Y',strtotime($_POST['ddto'])).'</h5>
        </th>
      </tr>
      <tr class="border">
        <th>Date</th>
        <th>Tax Type</th>
        <th> Invoice No</th>
        <th > Party </th>
        <th style="text-align:right">Net Amount</th>
        <th style="text-align:right">28%</th>
        <th style="text-align:right">18%</th>
        <th style="text-align:right">12%</th>
        <th style="text-align:right">5%</th>
        <th style="text-align:right">Exempt</th>
        <th style="text-align:right">Cess</th>
      </tr>
    </thead>
    <tbody>';

      $i=0;
      $GrandTot=0;
      $GrandQty=0;
      while($row = $statement->fetch(PDO::FETCH_ASSOC))
      {
        if(isset($_POST['party'])&&($_POST['party']!='')){
        $sql_inv="SELECT * FROM ".$table." WHERE edate='".$row['edate']."' AND brid='".$branch."' AND acid='".$_POST['party']."' AND etype!=553 ORDER BY length(entno),entno ";
      }
      else
      {
        $sql_inv="SELECT * FROM ".$table." WHERE edate='".$row['edate']."' AND brid='".$branch."' AND etype!=553 ORDER BY length(entno),entno";
      }
$statement_inv = $connect->prepare($sql_inv);
if($statement_inv->execute())
{
  $totatal_amt=0;
  $totatal_qty=0;
  while($row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC))
      {
        $i++; 
        $html.='
        <tr>
          <td>'. date('d/m/Y',strtotime($row_inv['edate'])).'</td>';

            $etype= $row_inv['etype'];
           $sql3 = "select gcap from genopt where glist='Etype' AND id ='$etype'";
           $statement3 = $connect->prepare($sql3);
           $statement3->execute();
           $row3 = $statement3->fetch(PDO::FETCH_ASSOC);
         
          $html.='<td>'. $row3['gcap'].'</td>
          <td>'. $row_inv['entno'].'</td>
          <td>';
            $acid= $row_inv['acid'];
            $sql4 = "select name from accledger where lid='".$acid."'";
            $statement4 = $connect->prepare($sql4);
            $statement4->execute();
            $row4 = $statement4->fetch(PDO::FETCH_ASSOC);
            $html.= $row4['name'].'
          </td>
          <td style="text-align:right">'. $row_inv['netamt'].'</td>';
         
          $pid=$row_inv['id'];
          $gst0=0;
          $gst28=0;
          $gst18=0;
          $gst12=0;
          $gst5=0;
          $cess=0;
          $sql3 = "select igstamt,taxtype,cess from ".$table."det where pid='".$pid."'";
            $statement3 = $connect->prepare($sql3);
            $statement3->execute();
            while($row3 = $statement3->fetch(PDO::FETCH_ASSOC))
            {
             if($row3['taxtype']==0)
             {
              $gst0=$gst0+$row3['igstamt'];
             }
             else if($row3['taxtype']==28)
             {
              $gst28=$gst28+$row3['igstamt'];
             }
             else if($row3['taxtype']==18)
             {
              $gst18=$gst18+$row3['igstamt'];
             }
             else if($row3['taxtype']==12)
             {
              $gst12=$gst12+$row3['igstamt'];
             }
             else if($row3['taxtype']==5)
             {
              $gst5=$gst5+$row3['igstamt'];
             }
             $cess=$cess+$row3['cess'];
            }
          $html.='
           <td style="text-align:right">'. $gst28.'</td>
           <td style="text-align:right">'. $gst18.'</td>
           <td style="text-align:right">'. $gst12.'</td>
           <td style="text-align:right">'. $gst5.'</td>.
           <td style="text-align:right">'. $gst0.'</td>
           <td style="text-align:right">'. $cess.'</td>
        </tr>';
        $totatal_amt=$totatal_amt+$row_inv['netamt'];
      }
    }
   $html.='
      <tr>
       <td colspan="4" style="text-align: right;"><b>Total</b></td>
       <td style="text-align: right;"><b> '. number_format($totatal_amt, 2, '.', '').'</b></td>
       <td colspan="6"></td>
    </tr>';
   $GrandTot=$GrandTot+$totatal_amt; 

  }
}
    $html.='
    <tr>
     <td colspan="4" style="text-align: right;"><b>Grand Total</b></td>
     <td style="text-align: right;"><b> '. number_format($GrandTot, 2, '.', '').'</b></td>
     <td colspan="6"></td>
    </tr>
    </tbody>
      <tfoot>
        <tr>
            <td colspan="11">'.date("d-m-Y h:i:sa").' </td>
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
        a.download = 'Partywise_GST_('+from+' TO '+to+').xls';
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
                    pdfMake.createPdf(docDefinition).download('Partywise_GST_'<?php echo $r; ?>' ('+from+' TO '+to+').pdf');
                }

            });
}

  });      

    </script> 
<?php
if($GrandTot==0)
{
  echo "<center><font style='color:red'>No Data Found";
}
else
{
  echo $html;
}

