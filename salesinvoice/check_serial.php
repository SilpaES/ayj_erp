<?php
session_start();
include('../config/database_connection.php');
$val=$_POST['val'];
$tab_itemid=$_POST['tab_itemid'];
$query_rcppay = "SELECT * FROM mst_item_serials WHERE serial_no='$val' AND ItemID = '$tab_itemid'";
	   $statement_rcppay = $connect->prepare($query_rcppay);
	   $statement_rcppay->execute();
	   $row_rcppay = $statement_rcppay->fetchAll();
	  $count = count($row_rcppay);
	  if($count<=0)
	  {
	  	$data = 0;
	  }
	  else
	  {
	  	$data = 1;
	  }
	  echo $data;