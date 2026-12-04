<?php
   
include('../config/database_connection.php');



$vaiue = $_POST['userid'];
$bardid = $_POST['barid'];

$sql = "select * from tbl_price where id = ".$vaiue;
$sql = "select * from tbl_price";
$statement = $connect->prepare($sql);

if($statement->execute())
{
 
$response = "<table border='0' id='dataTable'  width='50%'>";
$response .= "<tr><th>Code</th> <th>Name </th> <th> Price </th> </tr> ";
while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {


  $id = $row['id'];
 $code = $row['code'];
 $name = $row['name'];
 $price = $row['price'];
 $response .= "<tr>";
 $response .= "<td>".$code."</td>";
 $response .= "<td>".$name."</td>";
 $response .= "<td>".$price."</td>";

}
}

$response .= "</table>";
$response .= "</br>";
$response .='<input type="hidden" id="barcode" name="barcode" value='. $bardid .'>';
echo $response;
exit;


