<?php



//fetch_data.php

session_start();
$branch=$_SESSION['selbranch'];
$finyr=$_SESSION['finyr'];

 include('../config/database_connection.php');



 $query = "SELECT *,g.glist,g.gcap as gcap,g.gid as gid,acg.groupname FROM `accledger` LEFT JOIN genopt as g ON accledger.lstate=g.gid LEFT JOIN accgroup AS acg ON accledger.accgroupid=acg.id WHERE g.glist='state' AND accgroupid!=20 AND accgroupid!=21 OR accgroupid=0 ORDER BY name ASC";

$statement = $connect->prepare($query);

if($statement->execute())

{

	while($row = $statement->fetch(PDO::FETCH_ASSOC))

	{

		$data[] = $row;

	}

	echo json_encode($data);

}



?>