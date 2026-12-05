<?php
include('../config/database_connection.php');
session_start();
$vaiue = $_POST['itemid'];
$qty= $_POST['qty'];
$salesinvoice_id = $_POST['salesinvoice_id'];
$get_f = $_POST['get_f'];

$roleid = $_SESSION['role_id'];
if( $roleid == 1)
{
 $branch= $_SESSION['selbranch'] ;
}
else
{
  $branch=$_SESSION['branch'];
}
$bardid = $_POST['idx1'];
$qoh =0 ;

//Query to retrieve saldet table barcode from sal table id
$query_sales_pid = "select * from saldet where pid = '$salesinvoice_id' AND itemid='$vaiue' AND brid = '$branch'";
$statement_sales_pid = $connect->prepare($query_sales_pid);
$statement_sales_pid->execute();
$fetch_sales_pid = $statement_sales_pid->fetch(PDO::FETCH_ASSOC);
$saldet_barcode = $fetch_sales_pid['ibarcode'];
$saldet_qty = $fetch_sales_pid['qty'];
    //Query to retrieve salretdet table quantity from salretdet table id
$salret_qty = "select sum(qty) as qty from salretdet where ibarcode='$saldet_barcode' AND salid = '$salesinvoice_id' AND brid = '$branch'";
$statement_salret_qty = $connect->prepare($salret_qty);
$statement_salret_qty->execute();
$fetch_salret_qty= $statement_salret_qty->fetch(PDO::FETCH_ASSOC);
if($get_f==1)
{
	$saldet_qty = $fetch_sales_pid['qty'];
}
else
{
$saldet_qty = $fetch_sales_pid['qty']- $fetch_salret_qty['qty'];
}

$sql = "select id ,qoh,stkitm,staxincl from mst_item where id = '$vaiue' AND  branch_id = '$branch'";

$statement = $connect->prepare($sql);
$id1 = 0;
$stkitm = 0;
$staxincl = 0;

if($statement->execute())
{
  while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {


    $id1 = $row['id'];
    $qoh = $row['qoh'];
    $stkitm = $row['stkitm'];
    $staxincl = $row['staxincl'];
   
  }

}

if($id1 == 0)
{
  $sql = "select qoh , stkitm,staxincl from mst_item where id = '$vaiue' ";

  $statement = $connect->prepare($sql);
  $id1 = 0;
  if($statement->execute())
  {
    while($row = $statement->fetch(PDO::FETCH_ASSOC))
    {

      $qoh = $row['qoh'];
      $stkitm = $row['stkitm'];
      $staxincl = $row['staxincl'];
    }

  }  

}



$testary = array();
$testary['idx'] = $bardid;
$testary['no'] = $id1;
$testary['qoh'] = $qoh;
$testary['stkitm'] = $stkitm;
$testary['staxincl'] = $staxincl;
$testary['saldet_qty'] = $saldet_qty;
echo json_encode($testary);


exit;

?>


