<?php
include('../config/database_connection.php');

$id=$_POST['id'];
$q="DELETE FROM tempdet where id='$id'";
$stmt=$connect->prepare($q);
if($stmt->execute())
{
$out['msg']="Item Deleted";
}
echo json_encode($out);


?>