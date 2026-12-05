<?php
include('../config/database_connection.php');

$id=$_POST['saldetid'];
$sql = "SELECT pid,itemid FROM saldet WHERE id='$id'";
$stmt = $connect->prepare($sql);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$query = "UPDATE mst_item_serials SET salid=NULL, sdt=NULL WHERE salid='".$row['pid']."' AND 
	ItemID='".$row['itemid']."'";
	$statement = $connect->prepare($query);
	$statement->execute();
$query = "DELETE FROM saldet WHERE id='$id'";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$output=1;
	}
echo $output;