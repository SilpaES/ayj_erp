<?php
 session_start();

include('../config/database_connection.php');
$sql_ledger = "select name,opbal,crdr,accgroupid from accledger where lid='".$acid."'";
            $stmt_ledger = $connect->prepare($sql_ledger);
            $stmt_ledger->execute();
            $row_ledger = $stmt_ledger->fetch(PDO::FETCH_ASSOC);
//echo date("Y",strtotime($_POST['ddfrom'])); 