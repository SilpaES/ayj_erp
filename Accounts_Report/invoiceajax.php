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

if($_POST['account']==1)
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

 Profit & Loss Report from '.date('d-M-Y',strtotime($_POST['ddfrom'])).' to '.date('d-M-Y',strtotime($_POST['ddto'])).'</h5>

  </th>

  </tr>

  <tr>

  <th>Particulars</th>

  <th style="text-align: right;">Expense</th>

  <th style="text-align: right;">Income</th>

  

  </tr>

  </thead>

  <tbody>';



  

  $GrandTot=0;

  $GrandQty=0;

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

        <td style="text-align: right;">'.$row_inv['pur_netamt'].'</td>

        <td style="text-align: right;">0.00</td>';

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

        <td>Sales Account</td>

       <td style="text-align: right;">0.00</td>  

       <td style="text-align: right;">'.$row_inv['sal_netamt'].'</td>';



        $html.='

        </tr>';

       



      }

    
}
if($_POST['account']==4)
{

$html='

<style type="text/css">

  table, th, td {

    border-bottom: 1px solid black;

    padding: 8px;

    line-height: 1;

    font-size: 13px;

  }

  table {

    border-collapse: collapse;

  }



  @media print{@page {size: portrait}}



  </style>

 <span id="no_items1" style="margin-left:-1000px; color:red; font-weight:bold; font-family: Lucida Console, Courier, monospace; font-size: 20px;"></span>

 <center> 
<table style="width:70%;">

    <thead>

      <tr>

        <th colspan="7" style="text-align:center;">';



          $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";

          $statementbrnch = $connect->prepare($sqlbrnch);

          $statementbrnch->execute();

          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);

          $html.='

          <h4> <b>'.

  $rowbrnch['cmpname'].'</h4><h5>'.$rowbrnch['braddress'].'<br>

   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

   '.$rowbrnch['TINNO'].'</b><br>Itemwise Profit_Loss As On '.date("d/m/Y").'</h5>

        </th>

      </tr>
      <tr><th>Date </th><th>Item</th><th>Qty</th><th>Sale Amt</th><th>Pur.Amt</th><th>Margin</th><th>Profit/Loss(%)</th></tr>';
        $i=0;
$sql = "select DISTINCT cat.name as cat_name,cat.id as catid from sal s INNER JOIN saldet sd ON s.id=sd.pid INNER JOIN mst_item item ON sd.itemid=item.id INNER JOIN mst_category cat ON item.catid=cat.id where s.edate>='$from' ORDER BY cat_name ";

          $statement = $connect->prepare($sql);

          $statement->execute();

          while($row = $statement->fetch(PDO::FETCH_ASSOC))
{
$html.='  <tr class="border">

        <th colspan="7">'.$row['cat_name'].'</th></tr>';

        $sql1 = "select cat.name as cat_name, s.edate as date ,sd.itemid, item.name as item_name, sd.qty as qty, sd.amt as amt, (sd.qty*item.prate) as purrate, (amt-(sd.qty*item.prate)) as margin, (((amt-(sd.qty*item.prate))*100)/sd.amt) as perc from sal s INNER JOIN saldet sd ON s.id=sd.pid INNER JOIN mst_item item ON sd.itemid=item.id INNER JOIN mst_category cat ON item.catid=cat.id where s.edate>='$from' && cat.id='".$row['catid']."' ORDER BY cat_name ";

          $statement1 = $connect->prepare($sql1);

          $statement1->execute();

          while($row1 = $statement1->fetch(PDO::FETCH_ASSOC))
{
  $html.='<tr>

        <td>'.date("d-m-Y",strtotime($row1['date'])).'</td> 
          <td>'.$row1['item_name'].'</td>
            <td>'.$row1['qty'].'</td>  
            <td>'.$row1['amt'].'</td>  
            <td>'.$row1['purrate'].'</td>  
             <td>'.$row1['margin'].'</td>  
               <td>'.number_format($row1['perc'],2).'</td>  
      </tr>';
}
      }
}
if($_POST['account']==5)
{

$html='

<style type="text/css">

  table, th, td {

    border-bottom: 1px solid black;

    padding: 8px;

    line-height: 1;

    font-size: 13px;

  }

  table {

    border-collapse: collapse;

  }



  @media print{@page {size: portrait}}



  </style>

 <span id="no_items1" style="margin-left:-1000px; color:red; font-weight:bold; font-family: Lucida Console, Courier, monospace; font-size: 20px;"></span>

 <center> 
<table style="width:70%;">

    <thead>

      <tr>

        <th colspan="7" style="text-align:center;">';



          $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";

          $statementbrnch = $connect->prepare($sqlbrnch);

          $statementbrnch->execute();

          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);

          $html.='

          <h4> <b>'.

  $rowbrnch['cmpname'].'</h4><h5>'.$rowbrnch['braddress'].'<br>

   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

   '.$rowbrnch['TINNO'].'</b><br>Category Profit_Loss As On '.date("d/m/Y").'</h5>

        </th>

      </tr>
      <tr><th>Category </th><th style="text-align:right">Qty</th><th style="text-align:right">Sale Amt</th><th style="text-align:right">Pur.Amt</th><th style="text-align:right">Margin</th><th style="text-align:right">Profit/Loss(%)</th></tr>';
        $i=0;
$sql = "select DISTINCT cat.name as cat_name,cat.id as catid from sal s INNER JOIN saldet sd ON s.id=sd.pid INNER JOIN mst_item item ON sd.itemid=item.id INNER JOIN mst_category cat ON item.catid=cat.id where s.edate>='$from' AND s.edate<='$to' ORDER BY cat_name ";

          $statement = $connect->prepare($sql);

          $statement->execute();

          while($row = $statement->fetch(PDO::FETCH_ASSOC))
{

        $sql1 = "select cat.name as cat_name, SUM(sd.qty) as qty, SUM(sd.amt) as amt, (SUM(sd.qty)*item.prate) as purrate, (SUM(sd.amt)-(SUM(sd.qty)*item.prate)) as margin, (((SUM(sd.amt)-(SUM(sd.qty)*item.prate))*100)/SUM(sd.amt)) as perc from sal s INNER JOIN saldet sd ON s.id=sd.pid INNER JOIN mst_item item ON sd.itemid=item.id INNER JOIN mst_category cat ON item.catid=cat.id where s.edate>='$from' AND s.edate<='$to' AND cat.id='".$row['catid']."' ORDER BY cat_name ";

          $statement1 = $connect->prepare($sql1);

          $statement1->execute();

          $row1 = $statement1->fetch(PDO::FETCH_ASSOC);
  $html.='<tr>
          <td>'.$row['cat_name'].'</td>
            <td style="text-align:right">'.$row1['qty'].'</td>  
            <td style="text-align:right">'.$row1['amt'].'</td>  
            <td style="text-align:right">'.$row1['purrate'].'</td>  
            <td style="text-align:right">'.$row1['margin'].'</td>  
            <td style="text-align:right">'.number_format($row1['perc'],2).'</td>  
      </tr>';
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

        a.download = 'Profit_Loss ('+from+' TO '+to+').xls';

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

                    pdfMake.createPdf(docDefinition).download('Profit_Loss ('+from+' TO '+to+').pdf');

                }

            });



}

  });      



    </script> 

<?php

 echo $html;

