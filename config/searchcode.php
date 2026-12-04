<?php
   
include('../config/database_connection.php');



$vaiue = $_POST['userid'];
$bardid = $_POST['barid'];
$testary = array();

$sql = "select id,barcode , code,name, mrp,srate ,prate, mainunit,cgstper,sgstper ,ptaxincl,staxincl,taxtype from mst_item where id = '$vaiue'";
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
 $purate = $row['prate'];
 $barcode = $row['barcode'];
 $mainunit = $row['mainunit'];
$cgstper = $row['cgstper'];
$sgstper = $row['sgstper'];
$staxincl = $row['staxincl'];
$ptaxincl = $row['ptaxincl'];
$taxtype = $row['taxtype'];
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

$smt = $connect->prepare("select id , gval1 from  genopt where glist='taxtype' && id='$taxtype'");
$smt->execute();
$taxvalue = $smt->fetchAll();
$taxrate = $taxvalue[0]['gval1'];


 $testary['id'] = $row['id'];
 $testary['code'] = $row['code'];
  $testary['barcode'] = $row['barcode'];
 $testary['name'] = $row['name'];
 $testary['srate'] = $row['srate'];
 $testary['mrp'] = $row['mrp'];
  $testary['prate'] = $row['prate'];
 $testary['unit'] = $unit;
 $testary['mainunit'] = $mainunit;
 $testary['barcode'] = $row['barcode'];
$testary['cgstper'] = $row['cgstper'];
$testary['sgstper'] = $row['sgstper'];
$testary['staxincl'] = $row['staxincl'];
$testary['ptaxincl'] = $row['ptaxincl'];
$testary['taxrate'] = $taxrate;
$testary['taxtype'] = $row['taxtype'];



}
}
//echo "wek";
echo json_encode($testary);
exit;


