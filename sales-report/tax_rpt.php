<?php  
session_start();
include('../config/database_connection.php');
 $role_id=$_SESSION['role_id'];
   if( $role_id == 1)
   {
   $branch= $_SESSION['selbranch'] ;
   }
   else
   {
   $branch=$_SESSION['branch'];
   }

$output = '';
   $dfrom = $_POST['ddfrom'];

   $ddto1 = $_POST['ddto'];
   $ddto2=explode("-",$ddto1 );
   $dto=$ddto2[2].'-'.$ddto2[1].'-'.$ddto2[0];
  $query = "
SELECT s.entno,l.name as customer,l.GSTno,s.edate as edate,sd.netamt,sd.taxtype,s.tamt,igstamt,cgstamt,sgstamt,cess,g.gcap from sal s LEFT JOIN accledger l ON s.acid=l.lid LEFT JOIN saldet sd ON s.id=sd.pid LEFT JOIN (select gcap,gid from genopt where glist='State') as g ON l.lstate=g.gid WHERE s.etype!=553 and s.edate BETWEEN '$dfrom' AND '$dto' and s.brid = '$branch'";
 $result = mysqli_query($con, $query);
 if(mysqli_num_rows($result) > 0)
 {
  $output .= '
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
   <table bordered="1" style="width:100%" id="tblCustomers">  
                    <tr>  
                         <th>Invoice No.</th>  
                         <th>Customer</th>  
                         <th>GSTIN</th>  
       <th>Invoice Date</th>
       <th>Inv.Value</th>
       <th>Tax Rate(%)</th>
       <th>Taxable Value</th>
       <th>IGST</th>
       <th>Central Tax</th>
       <th>State Tax</th>
       <th>Cess</th>
       <th>State of supply</th>
                    </tr>
  ';
  while($row = mysqli_fetch_array($result))
  {
   $output .= '
    <tr>  
                         <td>'.$row["entno"].'</td>  
                         <td>'.$row["customer"].'</td>  
                         <td>'.$row["GSTno"].'</td>  
       <td>'.date("d-m-Y",strtotime($row["edate"])).'</td>  
       <td>'.$row["netamt"].'</td>
      <td>'.$row["taxtype"].'</td>
       <td>'.$row["tamt"].'</td> <td>'.$row["igstamt"].'</td> <td>'.$row["cgstamt"].'</td> <td>'.$row["sgstamt"].'</td> <td>'.$row["cess"].'</td> <td>'.$row["gcap"].'</td>
                    </tr>
   ';
  }
  $output .= '</table>';
  echo $output;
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
        a.download = 'Tax_Report.xls';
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
                    pdfMake.createPdf(docDefinition).download('Tax_Report.pdf');
                }
            });

}
  });      

    </script> 

