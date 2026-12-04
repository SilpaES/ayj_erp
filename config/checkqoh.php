<?php
include('database_connection.php');
session_start();
$vaiue = $_POST['itemid'];
$qty= $_POST['qty'];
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


$sql = "select id ,qoh from mst_item where id = '$vaiue' and qoh >= $qty";

$statement = $connect->prepare($sql);
$id1 = 0;
if($statement->execute())
{
    while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {


  $id1 = $row['id'];
  $qoh = $row['qoh'];
  }

}

if($id1 == 0)
{
  $sql = "select qoh from mst_item where id = '$vaiue' ";

$statement = $connect->prepare($sql);
$id1 = 0;
if($statement->execute())
{
    while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {

  $qoh = $row['qoh'];
  }

}  
    
}


$testary = array();
$testary[idx] = $bardid;
$testary[no] = $id1;
$testary[qoh] = $qoh;
echo json_encode($testary);


exit;




