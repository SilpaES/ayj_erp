<?php 
include('../config/database_connection.php');
$val = $_POST['val'];
$sql = "SELECT * from accgroup WHERE groupname='$val'";

$statement = $connect->prepare($sql);

if($statement->execute())

{
	$row = $statement->fetch(PDO::FETCH_ASSOC);

		if(empty($row)) {
$query = "insert into accgroup (groupname) VALUES ('$val')";

$statement = $connect->prepare($query);

if($statement->execute())

{
	echo "A/C Group Saved";
}
}
else
{
	echo "A/C Group Already Exist";
}

}

