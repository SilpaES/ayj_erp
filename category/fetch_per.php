<?php
include('../config/database_connection.php');
	
	
		$sql = "SELECT srateper from mst_pricelist where id='".$_GET['id']."'";
		//echo $sql;

	$xquery = $connect->query($sql);
	$xquery->execute();
	$xrow=$xquery->fetch(PDO::FETCH_ASSOC);
	
		$srateper= $xrow['srateper'];
	
	echo $srateper;
	


?>	