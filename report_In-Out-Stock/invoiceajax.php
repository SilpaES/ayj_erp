<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
<script type="text/javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
  $(document).ready(function() {
    $('#example').DataTable();
} );
</script>
<?php

  session_start();

  include('../config/database_connection.php');

  date_default_timezone_set('Asia/Kolkata');

 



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

$value= $_POST['value'];

$s= $_POST['s'];

$tot_qty=0;

$tot=0;

$i=0;

if($value==0)

{

  if($s=="s")

  {

$sql="SELECT i.code,i.barcode,i.name as name,i.rol,i.qoh as qoh,i.prate,i.srate,i.mrp, u.name as unit,i.qoh*i.srate as Amount, cat.name as cat_name FROM mst_item i INNER JOIN mst_unit u ON i.mainunit=u.id INNER JOIN mst_category cat ON i.catid=cat.id WHERE i.qoh=0 && i.branch_id='$branch' ORDER BY i.qoh DESC";

  }

  if($s=="p")

  {

$sql="SELECT i.code,i.barcode,i.name as name,i.rol,i.qoh as qoh,i.prate,i.srate,i.mrp, u.name as unit,i.qoh*i.prate as Amount FROM cat.name as cat_name  mst_item i INNER JOIN mst_unit u ON i.mainunit=u.id  INNER JOIN mst_category cat ON i.catid=cat.id WHERE i.qoh=0 && i.branch_id='$branch' ORDER BY i.qoh DESC";

}

}

else

{

  if($s=="s")

  {

  $sql="SELECT i.code,i.barcode,i.name as name,i.rol,i.qoh as qoh,i.prate,i.srate,i.mrp, u.name as unit,i.qoh*i.srate as Amount FROM mst_item i LEFT JOIN mst_unit u ON i.mainunit=u.id WHERE i.qoh>0 && i.branch_id='$branch' ORDER BY i.qoh DESC";

}

if($s=="p")

{

  $sql="SELECT i.code,i.barcode,i.name as name,i.rol,i.qoh as qoh,i.prate,i.srate,i.mrp, u.name as unit,i.qoh*i.prate as Amount FROM mst_item i LEFT JOIN mst_unit u ON i.mainunit=u.id WHERE i.qoh>0 && i.branch_id='$branch' ORDER BY i.qoh DESC";

}

}



$statement = $connect->prepare($sql);

if($statement->execute())

{

    $count = $statement->rowCount();

    if($count==0)

    {

      $html="No data Found";

    

    }

    else{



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
<table style="width:100%;" id="example">

    <thead>
    <tr>
     <th colspan="2">
      <div class="col-md-4" id="stock_image">
 <span id="no_items1" style="margin-left:-1000px; color:red; font-weight:bold; font-family: Lucida Console, Courier, monospace; font-size: 20px;"></span></div>
      </th>
        <th colspan="7" style="text-align:center;">';



          $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";

          $statementbrnch = $connect->prepare($sqlbrnch);

          $statementbrnch->execute();

          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);

          $html.='

          <h4> <b>'.

  $rowbrnch['cmpname'].'</h4><h5>'.$rowbrnch['braddress'].'<br>

   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

   '.$rowbrnch['TINNO'].'</b><br>Stock Report As On '.date("d/m/Y").'</h5>

        </th>

      </tr>

      <tr class="border">

        <th>Code</th> 

        <th> BarCode</th>

        <th> Name</th>

        <th> Unit </th>

        <th class="text-right">Pur.Rate </th>

        <th class="text-right">Sale.Rate </th>

        <th class="text-right">MRP</th>

      <th style="text-align:right">Q.O.H</th>

      <th style="text-align:right">Amount</th>

      

      </tr>

    </thead>

    <tbody>';

      while($row = $statement->fetch(PDO::FETCH_ASSOC))

      {

        $i++;

        $tot_qty=$tot_qty+$row['qoh'];

        $tot=$tot+$row['Amount'];

        $html.='

        <tr>

          <td>'. $row['code'].'</td>

         <td>'. $row['barcode'].'</td>

         <td>'. $row['name'].'</td>

         <td>'. $row['unit'].'</td>

         <td class="text-right">'. $row['prate'].'</td>

         <td class="text-right">'. $row['srate'].'</td>

         <td class="text-right">'. $row['mrp'].'</td>

         <td class="text-right">'. $row['qoh'].'</td>

         <td class="text-right">'. $row['Amount'].'</td>';

  }

    $html.='

    </tbody>

      <tfoot>

       <tr>

        <td colspan="7" align="right"><b>Tot.Qty</td>

        <td align="right"><b>'.$tot_qty.'</td>

        <td></td>

      </tr>

      <tr>

        <td colspan="8" align="right"><b>Tot.Amt</td>

        <td align="right"><b>'.number_format($tot).'</td>

      </tr>

                <tr>

                    <td colspan="9" align="right">'.date("d-m-Y h:i:sa").'</td>

                </tr>

            </tfoot>

  </table>';



}

}
if($value==3)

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
<table style="width:70%; id="example">

    <thead>

      <tr>

        <th colspan="9" style="text-align:center;">';



          $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";

          $statementbrnch = $connect->prepare($sqlbrnch);

          $statementbrnch->execute();

          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);

          $html.='

          <h4> <b>'.

  $rowbrnch['cmpname'].'</h4><h5>'.$rowbrnch['braddress'].'<br>

   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

   '.$rowbrnch['TINNO'].'</b><br>Category Stock As On '.date("d/m/Y").'</h5>

        </th>

      </tr>
       <tr class="border">

        <th >Category</th> 

        <th style="text-align:right"> Quantity</th></tr>';
        $i=0;
$sql = "select DISTINCT cat.name as cat_name,SUM(item.qoh) as tot_qoh from mst_category as cat INNER JOIN mst_item as item ON cat.id=item.catid where item.qoh>0 GROUP BY item.catid  ORDER BY tot_qoh DESC";

          $statement = $connect->prepare($sql);

          $statement->execute();

          while($row = $statement->fetch(PDO::FETCH_ASSOC))
{
  $i= $i+$row['tot_qoh'];
$html.='<tr class="border">

        <td>'.$row['cat_name'].'</td> 

        <td align="right">'.$row['tot_qoh'].'</td></tr>';
      }
}
if($value==4)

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

        <th colspan="9" style="text-align:center;">';



          $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";

          $statementbrnch = $connect->prepare($sqlbrnch);

          $statementbrnch->execute();

          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);

          $html.='

          <h4> <b>'.

  $rowbrnch['cmpname'].'</h4><h5>'.$rowbrnch['braddress'].'<br>

   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

   '.$rowbrnch['TINNO'].'</b><br>Category Stock As On '.date("d/m/Y").'</h5>

        </th>

      </tr>
       <tr class="border">

        <th >Category</th> 

        <th style="text-align:right"> Quantity</th></tr>';
        $i=0;
$sql = "select DISTINCT cat.name as cat_name,cat.id as cat_id,SUM(item.qoh) as tot_qoh from mst_category as cat INNER JOIN mst_item as item ON cat.id=item.catid where item.qoh>0 GROUP BY item.catid  ORDER BY tot_qoh DESC";

          $statement = $connect->prepare($sql);

          $statement->execute();

          while($row = $statement->fetch(PDO::FETCH_ASSOC))
{
  $i= $i+$row['tot_qoh'];
$html.='<tr class="border" style="background-color:lightblue">

        <th>'.$row['cat_name'].'</th> 

        <th style="text-align=right">'.$row['tot_qoh'].'</th></tr>';

        $sql1 = "select name, qoh from mst_item as item  WHERE qoh>0 && catid='".$row['cat_id']."'ORDER BY qoh DESC";

          $statement1 = $connect->prepare($sql1);

          $statement1->execute();

          while($row1 = $statement1->fetch(PDO::FETCH_ASSOC))
{
  $html.='<tr>

        <td>'.$row1['name'].'</td> 

        <td align="right">'.$row1['qoh'].'</td></tr>';
}
      }
}
if($value==5)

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

        <th colspan="9" style="text-align:center;">';



          $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";

          $statementbrnch = $connect->prepare($sqlbrnch);

          $statementbrnch->execute();

          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);

          $html.='

          <h4> <b>'.

  $rowbrnch['cmpname'].'</h4><h5>'.$rowbrnch['braddress'].'<br>

   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

   '.$rowbrnch['TINNO'].'</b><br>Category Stock As On '.date("d/m/Y").'</h5>

        </th>

      </tr>
       <tr class="border">

        <th >Category</th> 

        <th style="text-align:right"> Quantity</th></tr>';
        $i=0;
$sql = "select DISTINCT cat.name as cat_name,cat.id as cat_id,SUM(item.qoh) as tot_qoh from mst_category as cat INNER JOIN mst_item as item ON cat.id=item.catid where item.qoh>0 GROUP BY item.catid  ORDER BY tot_qoh DESC";

          $statement = $connect->prepare($sql);

          $statement->execute();

          while($row = $statement->fetch(PDO::FETCH_ASSOC))
{
  $i= $i+$row['tot_qoh'];
$html.='<tr class="border" style="background-color:lightblue">

        <th>'.$row['cat_name'].'</th> 

        <th style="text-align=right">'.$row['tot_qoh'].'</th></tr>';

        $sql1 = "select name, qoh from mst_item as item  WHERE qoh>0 && catid='".$row['cat_id']."'ORDER BY qoh DESC";

          $statement1 = $connect->prepare($sql1);

          $statement1->execute();

          while($row1 = $statement1->fetch(PDO::FETCH_ASSOC))
{
  $html.='<tr>

        <td>'.$row1['name'].'</td> 

        <td align="right">'.$row1['qoh'].'</td></tr>';
}
      }
}
if(isset($_POST['export'])) 

{

  header('Content-Type: application/xls');



header('Content-Disposition: attachment;filename="'.date("d/m/Y").'-Stock-Report.xls"');

}



echo $html;

?>

<script>

$('#no_items1').html(<?php echo $i?>+" Items");
</script>
