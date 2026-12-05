<?php
session_start();
include('../config/database_connection.php');
if(isset($_POST['type'])){
	$value = $_POST['value'];
	$prevalue = $_POST['prevalue'];
	$query = "SELECT gval1 FROM genopt WHERE glist='taxtype' and id='".$_POST['id']."'";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		$row = $statement->fetch(PDO::FETCH_ASSOC);
		$p1 = $value+(($row['gval1']/100)*$value);
		echo $p1;
	}
}
else{
	$value = $_POST['value'];
	$id = $_POST['itid'];
	$queryit = "SELECT taxtype, srate, staxincl FROM mst_item WHERE id='".$id."'";
	$statementit = $connect->prepare($queryit);
	if($statementit->execute())
	{
		$rowit = $statementit->fetch(PDO::FETCH_ASSOC);
		$query = "SELECT gval1 FROM genopt WHERE glist='taxtype' and id='".$rowit['taxtype']."'";
		$statement = $connect->prepare($query);
		if($statement->execute())
		{
			if($rowit['staxincl'] == 0){
				$row = $statement->fetch(PDO::FETCH_ASSOC);
				$p1 = ($value * $row['gval1'])/(($row['gval1']+100));
				$p1=$value-$p1;
				echo round($p1,2);
			}
			if($rowit['staxincl'] == 1){
				$row = $statement->fetch(PDO::FETCH_ASSOC);
				$p1 = $value;
				echo $p1;
			}
		}
		if($_POST['update'] == 1){
			$querymrp = "UPDATE mst_item SET srate='".$value."', slastrate='".$rowit['srate']."' WHERE id='".$id."'";
			$statementmrp = $connect->prepare($querymrp);
			$statementmrp->execute();
		}
	}
}
?>