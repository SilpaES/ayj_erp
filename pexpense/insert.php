<?php
include('../config/database_connection.php');
session_start();
 
 if($_SESSION['role_id']==1)
   {
        $branch=$_SESSION['selbranch'] ;
   }
   else
   {

  $branch=$_SESSION['branch'] ;
}


$finyr=$_SESSION['finid'];
$role_id=$_SESSION['role_id'];
$userid=$_SESSION['userid'];
$id = $_REQUEST['id'];
$taxtype = $_REQUEST['taxtype'];

$invoiceno = trim($_REQUEST['invoiceno']);

$custname = $_REQUEST['custname'];
$smt = $connect->prepare("SELECT lid FROM `accledger` where name='$custname'");
$smt->execute();
$custid= $smt->fetchAll();
$custid=$custid[0][lid];





$employee= $_REQUEST['employee'];
$docno = $_REQUEST['docno'];
$docdate = $_REQUEST['docdate'];
if($docdate=="")
{
  $docdate=$currentdate;
}
$docdate  = date('Y-m-d', strtotime($docdate));
$duedate1 = $_REQUEST['duedate'];
$duedate1 = explode("-",$duedate1);
$duedate =$duedate1[2]."-". $duedate1[1] . "-" . $duedate1[0];
$duedate = date('Y-m-d', strtotime($duedate));
  date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 

$currentdate =  $_REQUEST['currentdate'];

if(empty($currentdate))
{
$currentdate = date("Y-m-d");
}
else
{
$currentdate = date('Y-m-d', strtotime($currentdate));
}
$mop =  $_REQUEST['payment'];
$crdays = $_REQUEST['crdays'];
$remarks = $_REQUEST['remarks'];
$grosstotal =  $_REQUEST['grosstotal'];
$totalamt1 = $_REQUEST['totalamt1'];
$tdamount = $_REQUEST['tdamount'];
$odamt = $_REQUEST['odamt'];
$oaamount = $_REQUEST['oaamount'];
$netamt = $_REQUEST['netamount'];
$rcvamt = $_REQUEST['rcvamt'];
//$balamt = $_REQUEST['balamt'];
$oadesc = $_REQUEST['oadesc'];
$oddesc = $_REQUEST['oddesc'];
$cardno = $_REQUEST['cardno'];
$crcard = $_REQUEST['cardname'];
$crdays = $_REQUEST['crdays'];
//$duedate = $_REQUEST['duedate'];
$transno = strtoupper($_REQUEST['transno']);
$totqty = $_REQUEST['totqty'];
$sterms = $_REQUEST['sterms'];
$totaltaxable= $_REQUEST['totaltaxable'];
$itemid =  $_REQUEST['itemid'];

$balamt = $netamt - $rcvamt ;
$totaldiscountamt =  $_REQUEST['totaldiscountamt'];
$discoverer =  $_REQUEST['discountper'];
$acid1=$_REQUEST['acid'];
if($acid1=="")
{
    $acid=18;
}
else
{
 $cust = $connect->prepare("SELECT lid,name from accledger WHERE name='$acid1'");

$cust->execute();
$cust1 = $cust->fetchAll();
	$result = $cust->rowCount();
	if($result>0)

		{
	$acid=	$cust1[0][lid];
		}
		else
		{

		
	$query="INSERT INTO `accledger`(`name`, `accgroupid`, `branch_id`, `finid`) VALUES ('$acid1', 21 , '$branch', '$finyr')";
			 

			$statement = $connect->prepare($query);

			$statement->execute();
		$acid= $connect->lastInsertId();
        }
}


//echo $acid ;
//echo $taxtype ;
//echo "<br>";
//echo $invoiceno ;
//echo $currentdate;
       $invidno = 0;
    $smt5 = $connect->prepare("SELECT entno FROM `purexp` where entno='$invoiceno' and netamt= '$netamt'");
     $smt5->execute();
     $invid= $smt5->fetchAll();
     $invidno=$invid[0][entno];
    $smt_sno = $connect->prepare("SELECT purexpno FROM `branch` where id='$branch '" );
    //echo "SELECT sno FROM ` branch` where id='$branch '" ;
    //die();
    $smt_sno->execute();
    $rowsno = $smt_sno->fetch(PDO::FETCH_ASSOC);
    $pno=$rowsno['purexpno'];
    $sinv=$pno+1;
    if($sinv!=$invoiceno){
        $invoiceno=$sinv;
    }
    
     

   if($invidno == 0 ) 
  {
    $smt_sno = $connect->prepare("SELECT purexpno FROM `branch` where id='$branch'" );
    //echo "SELECT sno FROM ` branch` where id='$branch '" ;
    //die();
    $smt_sno->execute();
    $rowsno = $smt_sno->fetch(PDO::FETCH_ASSOC);
    $pno=$rowsno['pno'];
    $sinv=$pno+1;
    if($sinv!=$invoiceno)
    {
        $invoiceno=$sinv;
    }
   
   
 $sqlexp= "INSERT INTO purexp (etype,entno,edate, acid, docno, docdt ,lnotes,tgamt,tamt,tdamt,odamt,
 oaamt, netamt,paidamt,balamt,empid,oadesc,oddesc,transno,usrid,purid,brid,yrid,tqty,docdiscamt,
 docdiscper,pterm,adate)
  VALUES ('$taxtype','$invoiceno','$currentdate', '$acid', '$docno' ,'$docdate'  ,'$remarks', '$grosstotal', '$totalamt1','$tdamount','$odamt','$oaamount' ,'$netamt','$rcvamt','$balamt','$employee','$oadesc','$oddesc','$transno','$userid','$crdays','$branch','$finyr','$totqty','$totaldiscountamt',
  '$discoverer','$sterms','$servertime')";
  //echo $sqlexp;
  //die();
    // use exec() because no results are returned
 $connect->exec($sqlexp);
    
 
$pid= $connect->lastInsertId();

$barcode = $_REQUEST['barcode'];

$code = $_REQUEST['code'];
$qty = $_REQUEST['qty'];
$purrate = $_REQUEST['purrate'];
$salerate = $_REQUEST['salerate'];
$amount = $_REQUEST['amount'];
$grossamount = $_REQUEST['grossamount'];
$disc = $_REQUEST['disc'];
$discamt = $_REQUEST['discamt'];
$tytax = $_REQUEST['tytax'];
$ptotal = $_REQUEST['ptotal'];
$mainunit = $_REQUEST['mainunit'];
$bcode = $_REQUEST['bcode'];
$SGST = $_REQUEST['sgst'];
$cgst = $_REQUEST['cgst'];
$netamt1 = $_REQUEST['ptotal'];
$taxable = $_REQUEST['taxable'];

//echo "<pre>" ;print_r($barcode); echo "<pre>" ;

$sgstamt1 = 0;
$cgstamt1 = 0;
$igstamt1 = 0;

$netamtsal = 0;
$tqtysal=0;
$totsal=0;
  date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s");
for($i=0;$i<count($qty) ; $i++)
{
$sgstamt2 = 0;
$cgstamt2 = 0;
$igstamt2 = 0 ;
$bcode[$i] = trim($bcode[$i]);
$sgstamt2 = $grossamount[$i] * $SGST[$i] /100 ;
$sgstamt1 = $sgstamt1 + $sgstamt2 ;

$cgstamt2 = $grossamount[$i] * $cgst[$i] /100 ;
$cgstamt1 = $cgstamt1 + $cgstamt2 ;


$igstamt2 =  $sgstamt2 + $cgstamt2 ;
$igstamt1 = $igstamt1 + $sgstamt2 + $cgstamt2 ;
  
      
 
$sql2 = "INSERT INTO purexpdet(pid,accid,qty,uomid ,irate,hsncode,amt,discper,discamt, taxtype,tamt,netamt,brid,yrid,usrid,tottax,adate) VALUES ('$pid','$itemid[$i]','$qty[$i]','$mainunit[$i]','$purrate[$i]','$salerate[$i]','$amount[$i]','$disc[$i]','$discamt[$i]','$tytax','$grossamount[$i]','$netamt1[$i]','$branch','$finyr','$userid','$taxable[$i]','$servertime')" ;
 //echo $sql2;
 //exit();
$connect->exec($sql2);
$netamtsal = $netamtsal + $netamt1[$i]; 
$totsal = $totsal + $amount[$i]; 
$tqtysal = $tqtysal + $qty[$i];






}
 $mobileno=$_REQUEST['contactno'];
  $address=$_REQUEST['address'];
 
$sql="UPDATE `branch` SET `purexpno` = '$invoiceno' WHERE `branch`.`id` = $branch;";
$connect->exec($sql);
$sqll="UPDATE `branchfinsrno` SET `purexpno`  = '$invoiceno' WHERE `brid` = '$branch' AND finid = '".$_SESSION['finid']."'";
$connect->exec($sqll);

$sql="UPDATE `purexp` SET `tigst` = '$igstamt1' , tcgst = '$cgstamt1', tsgst = '$sgstamt1' WHERE `purexp`.`id` = $pid";
$connect->exec($sql);

$sql="UPDATE `accledger` SET `phoneno` = '$mobileno' , address = '$address' WHERE `accledger`.`lid` = $custid";
$connect->exec($sql);
if($netamtsal!=$netamt)
{
  $sql="UPDATE `purexpno` SET `netamt` = '$netamtsal' WHERE `purexp`.`id` = $pid;";
  $connect->exec($sql);
}
if($tqtysal!=$totqty)
{
  $sql="UPDATE `purexpno` SET `tqty` = '$tqtysal' WHERE `purexp`.`id` = $pid;";
  $connect->exec($sql);
}
if($totsal!=$totalamt1)
{
  $sql="UPDATE `purexpno` SET `tamt` = '$totsal' WHERE `purexp`.`id` = $pid;";
  $connect->exec($sql);
}
$dta=[];
$dta['id']=$pid;
$dta['invoiceno']=$invoiceno;

//echo "Invoice No: ".$invoiceno." Sucessfully Saved" ;
   // echo "<pre>";
    //print_r($dta);
   // echo "</pre>";
echo json_encode($dta);
    exit;
}
else
{
$dta=[];
$dta['id']= 0;
$dta['invoiceno']= $invoiceno;
echo json_encode($dta);
    exit;
}



?>