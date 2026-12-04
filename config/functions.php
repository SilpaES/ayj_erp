<?php

function getmaxvalue($tablename)
{
include('database_connection.php');
$smt = $connect->prepare("select id  from  " .$tablename);
$smt->execute();
$id = $smt->fetchColumn();
$id = $id + 1;
return $id;
}

?>