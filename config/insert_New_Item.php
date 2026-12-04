<?php
session_start();
include('../config/database_connection.php');
$finid=$_SESSION['finid'];
$roleid =$_SESSION['role_id'];
 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}

$catid=$_POST['catid'];
$code=trim($_POST['code'],' ');
$name=$_POST['name'];
$mainunit=$_POST['mainunit'];
$prate=$_POST['prate']!=""?$_POST['prate']:0;
$srate=$_POST['srate']!=""?$_POST['srate']:0;
$mrp=$_POST['mrp']!=""?$_POST['mrp']:0;
$hsncode=$_POST['hsncode'];
$barcode=trim($_POST['barcode'],' ');
$rack=$_POST['rack'];
$rol=$_POST['rol']!=""?$_POST['rol']:0;
$qoh=$_POST['qoh']!=""?$_POST['qoh']:0;$_POST['qoh'];
$tax=$_POST['tax'];

$cgstper=$_POST['cgstper']!=""?$_POST['cgstper']:0;
$sgstper=$_POST['sgstper']!=""?$_POST['sgstper']:0;
$igstper=$_POST['igstper']!=""?$_POST['igstper']:0;
if(isset($_POST['staxincl']))
{
  $staxincl=1;
}
else
{
    $staxincl=0;
}
if(isset($_POST['ptaxincl']))
{
    $ptaxincl=1;
}
else
{
     $ptaxincl=0;
}
if(isset($_POST['stockitem1']))
{
    $stockitem1=1;
}
else{
     $stockitem1=0;
}
if(isset($_POST['locksrate1']))
{
    $locksrate1=1;
}
else{
     $locksrate1=0;
}
if(isset($_POST['nonqty']))
{
    $nonqty=1;
}
else{
     $nonqty=0;
}

$item_wt=$_POST['item_wt']!=""?$_POST['item_wt']:0;

 $query1 = "SELECT * FROM mst_item WHERE name='$name' || code='$code' && branch_id='$branch'";
    $statement = $connect->prepare($query1);
    $statement->execute();
    $result = $statement->rowCount();
      if($result==0)

        {
$qry="update mst_category set LASTGENSN='$code' where id='$catid' and branch_id='$branch'"; 
$qry1 = $connect->prepare($qry);
$qry1->execute();
 $query_ec = "SELECT max(ecommerce_sort_order) as ecommerce_sort_order FROM mst_item";
    $statement_ec = $connect->prepare($query_ec);
    $statement_ec->execute();
    $sort_order_ec = $statement_ec->fetchAll();
 $ecommerce_sort_order=$sort_order_ec[0]['ecommerce_sort_order']+1;

$sql="INSERT INTO `mst_item` (`code`, `name`, `catid`, `cgstper`, `sgstper`, `staxincl`, `ptaxincl`, `mainunit`, `rack`, `prate`, `srate`, `mrp`, `active`, `igstper`, `rol`, `remarks`, `hsncode`,  `barcode`, `branch_id`, `finid`, `product_qty`, `taxtype`, `qoh`,ecommerce_sort_order,stkitm,locksrate,nonqty,item_wt) VALUES ('$code', '$name',' $catid', '$cgstper', '$sgstper','$staxincl','$ptaxincl', '$mainunit', '$rack', '$prate',' $srate',' $mrp', '',' $igstper',' $rol', '', '$hsn','$barcode', '$branch', '$finid', NULL, '$tax', '$qoh','$ecommerce_sort_order','$stockitem1','$locksrate1','$nonqty','$item_wt')";
$statement = $connect->prepare($sql);

$statement->execute();

 $dta= "New Item Saved Successfully";


}
else
{
$dta= "Item Already Exist";
 
}

echo json_encode($dta);
exit;


?>