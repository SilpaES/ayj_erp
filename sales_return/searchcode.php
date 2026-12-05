<?php

include('../config/database_connection.php');
session_start();
$vaiue = $_POST['userid'];
$roleid = $_SESSION['role_id'];
if( $roleid == 1)
{
 $branch= $_SESSION['selbranch'] ;
}
else
{
  $branch=$_SESSION['branch'];
}


$bardid = $_POST['barid'];
$testary = array();
$salesinvoice_id = $_POST['salesinvoice_id'];

//Query to retrieve saldet table barcode from sal table id
$query_sales_pid = "select * from saldet where pid = '$salesinvoice_id' AND brid = '$branch' AND itemid = '$vaiue'";
$statement_sales_pid = $connect->prepare($query_sales_pid);
$statement_sales_pid->execute();
while($fetch_sales_pid = $statement_sales_pid->fetch(PDO::FETCH_ASSOC))
{
  $saldet_barcode = $fetch_sales_pid['ibarcode'];
  $saldet_qty = $fetch_sales_pid['qty'];
  
      //Query to retrieve salretdet table quantity from salretdet table id
  $salret_qty = "select sum(qty) as qty from salretdet where ibarcode='$saldet_barcode' AND salid = '$salesinvoice_id' AND brid = '$branch'";
  //echo $salret_qty;
  $statement_salret_qty = $connect->prepare($salret_qty);
  $statement_salret_qty->execute();
  $fetch_salret_qty= $statement_salret_qty->fetch(PDO::FETCH_ASSOC);
  $saldet_qty = $fetch_sales_pid['qty']- $fetch_salret_qty['qty'];


//Query to retrieve Item Details from mst_item
  $sql = "select id,barcode , code,name, mrp,srate ,cessper,catid, stkitm,locksrate,qoh,  slastrate, mainunit,cgstper,sgstper , staxincl from mst_item where id = '$vaiue' and branch_id = '$branch' ";
  //echo $sql;
//$sql = "select code,name, mrp,srate from mst_item";
  $statement = $connect->prepare($sql);
  preg_match('/\d+/', $bardid, $m);
  $testary['barid'] = $m[0];
  if($statement->execute())
  {
    while($row = $statement->fetch(PDO::FETCH_ASSOC))
    {
      $id = $row['id'];
      $code = $row['code'];
      $name = $row['name'];
      $srate = $row['srate'];
      $prate = $row['mrp'];
      $barcode = $row['barcode'];
      $mainunit = $row['mainunit'];
      $cgstper = $row['cgstper'];
      $sgstper = $row['sgstper'];
      $staxincl = $row['staxincl'];
      $slastrate =  $row['slastrate'];
      $cess =  $row['cessper'];
      if($mainunit > 0)
      {
        $smt = $connect->prepare("select name from  mst_unit where id =  " . $mainunit);
        $smt->execute();
        $unit = $smt->fetchColumn();
      }
      else
      {
        $unit = "";
      }

      $smt = $connect->prepare("select id , gval1 from  genopt where glist='InTaxper'");
      $smt->execute();
      $taxvalue = $smt->fetchAll();
      $taxrate = $taxvalue[0]['gval1'];


      $testary['id'] = $row['id'];
      $testary['code'] = $row['code'];
      $testary['name'] = $row['name'];
      $testary['srate'] = $row['srate'];
      $testary['mrp'] = $row['mrp'];
      $testary['unit'] = $unit;
      $testary['mainunit'] = $mainunit;
      $testary['barcode'] = $row['barcode'];
      $testary['cgstper'] = $row['cgstper'];
      $testary['sgstper'] = $row['sgstper'];
      $testary['slastrate'] = $row['slastrate'];
      $testary['staxincl'] = $row['staxincl'];
      $testary['taxrate'] = $taxrate;
      $testary['qoh'] = $row['qoh'];
      $testary['stkitm'] =  $row['stkitm'];
      $testary['locksrate'] = $row['locksrate'];
      $testary['catid'] = $row['catid'];
      
      $testary['cess'] = $cess;
      $testary['saldet_qty' ] = $saldet_qty ;

    }
  }
}
// print_r($testary);
echo json_encode($testary);
exit;


