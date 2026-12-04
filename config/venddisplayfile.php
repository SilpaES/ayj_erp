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
$sql = "select lid, code,name , phoneno , mobileno,address , discper,lstate,GSTno from accledger where lid = ".$vaiue;


$statement = $connect->prepare($sql);
if($statement->execute())
{
while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {

 $testary['id'] = $row['lid'];
 $testary['code'] = $row['code'];
 $testary['name'] = $row['name'];
 $testary['mobileno'] = $row['mobileno'];
 $testary['address'] = $row['address'];
 $testary['discper'] = $row['discper'];
 $testary['lstate'] = $row['lstate'];
 $testary['gst_no'] = $row['GSTno'];
 $testary['lid'] = $row['lid'];
 $testary['tgamt'] = $row['tgamt'];
 
}
}


echo json_encode($testary);
exit;


