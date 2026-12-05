<?php
include('../config/database_connection.php');
$id=$_POST['id'];
$query = "DELETE FROM remindr WHERE id='$id'";
$statement = $connect->prepare($query);
$statement->execute();
echo "1";
?>
