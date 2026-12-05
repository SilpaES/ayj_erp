<?php
include('../config/database_connection.php');
$cdate = $_POST['cdate'];
$qq="SELECT * from istock where sdt=$cdate";
$smtx = $connect->prepare($qq);
$smtx->execute();
$items= $smtx->fetchAll();
$itemscount = count($items1);
echo $cdate;
exit;


