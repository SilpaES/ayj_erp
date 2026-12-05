<?php
include('../config/database_connection.php');



$vaiue = $_POST['userid'];
$bardid = $_POST['barid'];
$testary = array();



$sql2 = "SELECT COUNT(*) FROM accledger WHERE  code  = '$vaiue'";
if ($res = $connect->query($sql2)) {

    /* Check the number of rows that match the SELECT statement */
    if ($res->fetchColumn() > 0) {
$sql = "select lid,code ,name,hsncode from accledger where code  = '$vaiue'";

}
else
{
$sql = "select lid,code ,name,hsncode from accledger where code  = '$vaiue'";
}

}

$statement = $connect->prepare($sql);


preg_match('/\d+/', $bardid, $m);
$testary[barid] = $m[0];
if($statement->execute())
{
while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {
   $id = $row['lid'];
 $code = $row['code'];
 $name = $row['name'];
$hsncode = $row['hsncode'];
 
 $testary[id] = $row['lid'];
 $testary[code] = $row['code'];
 $testary[name] = $row['name'];
 $testary[hsncode] = $row['hsncode'];
 
}


}

echo json_encode($testary);

exit;


