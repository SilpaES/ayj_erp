
<?php
  
include('database_connection.php');
session_start();
 $roleid =$_SESSION['role_id'];
 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}

$vaiue = $_POST['userid'];
$testary = array();
$sql = "select lid, code,name , phoneno , address , phoneno,discper from accledger where name like '$vaiue%' and branch_id = '$branch' ";
//echo $sql;
//$sql = "select code,name, mrp,srate from mst_item";
$statement = $connect->prepare($sql);
if($statement->execute())
{
while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {

 $testary['id'] = $row['lid'];
 $testary['code'] = $row['code'];
 $testary['name'] = $row['name'];
 $testary['phoneno'] = $row['phoneno'];
 $testary['address'] = $row['address'];
  $testary['discper'] = $row['discper'];

}
}
echo json_encode($testary);
exit;


