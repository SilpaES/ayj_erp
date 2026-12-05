<?php
   
include('../config/database_connection.php');
session_start();

$roleid=$_SESSION['role_id'];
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

$sql = "select id, code,name, mrp,srate from mst_item where code like '$vaiue' and branch_id = '$branch' and qoh > 0";
//$sql = "select code,name, mrp,srate from mst_item";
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
 $testary[id] = $row['id'];
 $testary[code] = $row['code'];
 $testary[name] = $row['name'];
 $testary[srate] = $row['srate'];
 $testary[mrp] = $row['mrp'];

}
}

echo json_encode($testary);
exit;