<?php
include('../config/database_connection.php');
session_start();

$roleid = $_SESSION['role_id'];
if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}


$vaiue = $_POST['userid'];
$bardid = $_POST['barid'];
$testary = array();



$sql2 = "SELECT COUNT(*) FROM mst_item WHERE  barcode  = '$vaiue' and  branch_id = '$branch'";
if ($res = $connect->query($sql2)) {

    /* Check the number of rows that match the SELECT statement */
    if ($res->fetchColumn() > 0) {
    $sql1 = "SELECT stkitm FROM mst_item WHERE  barcode  = '$vaiue' OR code= '$vaiue'";
   $statement1 = $connect->prepare($sql1);
if($statement1->execute())
{
while($row1 = $statement1->fetch(PDO::FETCH_ASSOC))
  {
  	 $stkitm = $row1['stkitm'];
  	}
  
  }
  	
if($stkitm=="1")
{


$sql = "select id,barcode , code,name, mrp,srate , mainunit,cgstper,sgstper,staxincl,slastrate,locksrate,taxtype from mst_item where (barcode  = '$vaiue'
 OR name = '$vaiue' OR code  = '$vaiue') and branch_id = '$branch' and qoh > 0 and active > 0 ";

}
else
{
	$sql = "select id,barcode , code,name, mrp,srate , mainunit,cgstper,sgstper,staxincl,slastrate,locksrate,taxtype from mst_item where (barcode  = '$vaiue'
 OR name = '$vaiue' OR code  = '$vaiue') and branch_id = '$branch' and active > 0 ";
}
}


}
$statement = $connect->prepare($sql);


preg_match('/\d+/', $bardid, $m);
$testary[barid] = $m[0];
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
$slastrate = $row['slastrate'];
$locksrate = $row['locksrate']; 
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

 $testary[id] = $row['id'];
 $testary[code] = $row['code'];
 $testary[name] = $row['name'];
 $testary[srate] = $row['srate'];
 $testary[mrp] = $row['mrp'];
 $testary[unit] = $unit;
 $testary[mainunit] = $mainunit;
 $testary[barcode] = $row['barcode'];
$testary[cgstper] = $row['cgstper'];
$testary[sgstper] = $row['sgstper'];
$testary[staxincl] = $row['staxincl'];
$testary[slastrate] = $row['slastrate'];
$testary[taxrate] = $taxrate;
$testary[locksrate] = $locksrate; 
}


}

echo json_encode($testary);
//echo $sql;
exit;


