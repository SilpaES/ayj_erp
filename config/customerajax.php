<?php
  
include('database_connection.php');
$vaiue = $_POST['userid'];
//$bardid = $_POST['barid'];

$sql = "select lid, code,name , phoneno , address from acc_tb_ledger where accgroupid = '1001' and  name LIKE '$vaiue%'";

$statement = $connect->prepare($sql);

if($statement->execute())
{
 $response ='<input type="text" id="ledgerid" name="ledgerid" value='. $vaiue .'>';
$response .= "<br><br>";
$response .= "<table border='0' id='datatablevend'  width='80%'>";
$response .= "<tr><th>AcCode</th> <th>Name </th> <th>Contact No </th> <th>Address </th> </tr> ";
while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {


  $id = $row['lid'];
 $code = $row['code'];
 $name = $row['name'];
 $phone = $row['phoneno'];
 $address = $row['address'];

 $response .= "<tr>";
 $response .= "<td>".$code."</td>";
 $response .= "<td>".$name."</td>";
 $response .= "<td>".$phone."</td>";
 $response .= "<td>".$address."</td>";
}
}

$response .= "</table>";
$response .= "</br>";

echo $response;
exit;


