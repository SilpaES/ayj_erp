<?php
session_start();
include('../config/database_connection.php');
$roleid=$_SESSION['role_id'];
 if($roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}
$invid=$_POST['invid'];
$query_rcppay = "SELECT sum(ramt) as totamt FROM rcppay WHERE salid='$invid' AND (chqstatus=0 OR chqstatus=1) AND docfrom ='proforma'";
	   $statement_rcppay = $connect->prepare($query_rcppay);
	   $statement_rcppay->execute();
	   $row_rcppay = $statement_rcppay->fetch(PDO::FETCH_ASSOC);
	   echo $row_rcppay['totamt'];