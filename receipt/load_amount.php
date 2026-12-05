<?php
 include('../config/database_connection.php');
session_start();
$vaiue = $_POST['userid'];
$roleid = $_SESSION['role_id'];
if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}

$month =  date("m");
if($month<=3)
{
 $year = date("Y")-1;
}
else
{
 $year = date("Y");
}

$finance_year = $year."-04-01";
$id = $_POST['val'];



$testary = array();

// opening balance
if($id==18)
{
$sql = "select opbal,crdr from accledger WHERE lid=18 OR lid=185";	
}
else
{
$sql = "select opbal,crdr from accledger WHERE lid='$id'";	
}

$statement = $connect->prepare($sql);
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$opbal = $row['opbal'];
$opbal = $opbal!=""?$opbal:0;
$testary['opbal'] = $opbal;
$crdr = $row['crdr'];

// sales
if($id==18)
{
$sql = "select SUM(netamt) as samt from sal WHERE edate >='$finance_year' AND acid=18 OR edate >='$finance_year' AND acid=185";	
}
else
{
$sql = "select SUM(netamt) as samt from sal WHERE edate >='$finance_year' AND acid='$id'";	
}

$statement = $connect->prepare($sql);
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$samt = $row['samt'];
$samt = $samt!=""?$samt:0;
$testary['samt'] = $samt;
// purchase
if($id==18)
{
$sql = "select SUM(netamt) as pamt from pur WHERE edate >='$finance_year' AND acid=18 OR edate >='$finance_year' AND acid=185";	
}
else
{
$sql = "select SUM(netamt) as pamt from pur WHERE edate >='$finance_year' AND acid='$id'";	
}

$statement = $connect->prepare($sql);
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$pamt = $row['pamt'];
$pamt = $pamt!=""?$pamt:0;
$testary['pamt'] = $pamt;
// sales return
if($id==18)
{
$sql = "select SUM(netamt) as sramt from salret WHERE edate >='$finance_year' AND acid=18 OR edate >='$finance_year' AND acid=185";	
}
else
{
$sql = "select SUM(netamt) as sramt from salret WHERE edate >='$finance_year' AND acid='$id'";	
}

$statement = $connect->prepare($sql);
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$sramt = $row['sramt'];
$sramt = $sramt!=""?$sramt:0;
$testary['sramt'] = $sramt;
// purchase return
if($id==18)
{
$sql = "select SUM(netamt) as pramt from purret WHERE edate >='$finance_year' AND acid=18 OR edate >='$finance_year' AND acid=185";	
}
else
{
$sql = "select SUM(netamt) as pramt from purret WHERE edate >='$finance_year' AND acid='$id'";	
}

$statement = $connect->prepare($sql);
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$pramt = $row['pramt'];
$pramt = $pramt!=""?$pramt:0;
$testary['pramt'] = $pramt;
// receipt
if($id==18)
{
$sql = "select SUM(ramt) as ramt from rcppay WHERE edate >='$finance_year' AND laccid=18 OR edate >='$finance_year' AND laccid=185 AND docfrom=''";	
}
else
{
$sql = "select SUM(ramt) as ramt from rcppay WHERE edate >='$finance_year' AND laccid='$id' OR edate >='$finance_year' AND bankid='$id' AND docfrom=''";	
}

$statement = $connect->prepare($sql);
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$ramt = $row['ramt'];
$ramt = $ramt!=""?$ramt:0;
$testary['ramt'] = $ramt;
// payment
if($id==18)
{
$sql = "select SUM(pamt) as payamt from rcppay WHERE edate >='$finance_year' AND laccid=18 OR edate >='$finance_year' AND laccid=185 AND docfrom=''";	
}
else
{
$sql = "select SUM(pamt) as payamt from rcppay WHERE edate >='$finance_year' AND laccid='$id' OR edate >='$finance_year' AND bankid='$id' AND docfrom=''";	
}

$statement = $connect->prepare($sql);
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$payamt = $row['payamt'];
$payamt = $payamt!=""?$payamt:0;
$testary['payamt'] = $payamt;


if($opbal>0)
{
	$cr = $pamt+$sramt+$payamt;
	$dr = $samt+$pramt+$ramt;
	$tot1 = $opbal+$dr-$cr;
}
else if($opbal<0)
{
	$dr = $pamt+$sramt+$payamt;
	$cr = $samt+$pramt+$ramt;
	$tot1 = $opbal+$cr-$dr;
}
else
{
	$cr = $pamt+$sramt+$payamt;
	$dr = $samt+$pramt+$ramt;
	$tot1 = $dr - $cr;
}


if($tot1>0)
{
	$amount = $tot1." Cr";
}
else
{
	$amount = $tot1." Dr";
}
echo json_encode($amount);
exit;


