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



$proid = $_POST['prodid'];
$idx = $_POST['idx'];



$testary = array();

$sql = "select id,itemname , pqty ,uid,tamt  from itc where id = '$proid' ";
//$sql = "select code,name, mrp,srate from mst_item";
$statement = $connect->prepare($sql);
preg_match('/\d+/', $idx, $m);
$testary[barid] = $m[0];
if($statement->execute())
{
while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {

$name = $row['itemname'];
$pqty = $row['pqty'];
$uid = $row['uid'];
$tamt = $row['tamt'];
}
}

$testary[name] = $name;
$testary[pqty] = $pqty ;
$testary[uid] = $uid ;
$testary[tamt]  = $tamt;



echo json_encode($testary);
exit;


