<?php
session_start();
include('../config/database_connection.php');
$roleid=$_SESSION['role_id'];
$userid = $_SESSION['userid'];
 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}

$today = $_POST['today'];
if(empty($today))
{
$today = date("Y-m-d");
}
else
{
$today = date('Y-m-d', strtotime($today));
}
$invno = $_POST['invno'];
$invid = $_POST['invid'];
$acid = $_POST['acid'];
$amount2 = $_POST['amount2'];
$amount1 = $_POST['amount1'];
$balamt=$_POST['bal'];
$bank = $_POST['bank'];
if($bank==0)
{
$smt_bank = $connect->prepare("SELECT lid FROM accledger WHERE name='".$_POST['bankname']."'");
$smt_bank->execute(); 
$bank = $smt_bank->fetch(PDO::FETCH_ASSOC);
$bank=$bank['lid'];
}
$bank = $bank==""?0:$bank;
$bankbranch = $_POST['branch'];
$ifsc = $_POST['ifsc'];
$accnumber = $_POST['accnumber'];
$cheq_date = $_POST['cheq_date'];
$clramt=$_POST['clramt'];
if(empty($cheq_date))
{
$cheq_date = date('Y-m-d');
$clrdate = date('Y-m-d');
}
else
{
$cheq_date = date('Y-m-d', strtotime($cheq_date));
$clrdate = date("Y-m-d",strtotime($cheq_date . "+1 days"));
}
$cheq_no = $_POST['cheq_no'];
$paymode = $_POST['paymode'];

$smt1 = $connect->prepare("SELECT id FROM genopt WHERE glist='PAYMODE' AND gcap LIKE '%$paymode%'");
$smt1->execute(); 
$paymodeid = $smt1->fetch(PDO::FETCH_ASSOC);
$paymodeid=$paymodeid['id'];


if($paymode=="cash")
{
$smt = $connect->prepare("SELECT lid FROM accledger WHERE name='Cash A/c'");
$smt->execute(); 
$laccid = $smt->fetch(PDO::FETCH_ASSOC);
$laccid= $laccid['lid'];
} 
else
{
$smt = $connect->prepare("SELECT lid FROM accledger WHERE name='Bank Accounts'");
$smt->execute(); 
$laccid = $smt->fetch(PDO::FETCH_ASSOC);
$laccid= $laccid['lid'];
}
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 

$smt = $connect->prepare("SELECT edate,paymode FROM rcppay WHERE salid='$invid' ORDER BY Id DESC");
$smt->execute(); 
$check_mode= $smt->fetch(PDO::FETCH_ASSOC);
if($check_mode['paymode']!=$paymodeid || $check_mode['edate']!=$today)
{
	$smt1 = $connect->prepare("SELECT rcpno from `branch` where id ='$branch'");
$smt1->execute(); 
$invl1 = $smt1->fetchAll();

 $rcpno = $invl1[0]['rcpno'];
 $rcpno = $rcpno+1;

$sql="INSERT INTO rcppay(edate, entno, etype, accid,narr,ramt, pamt, laccid, brid, usrid, salid, purid, docamt, bankid, bankbr, bankbrIFSC, bankacno, chkdt, clrdt, chkamt, docfrom, paymode, chkno, chqstatus,adate,balamt,clramt,lid) VALUES
('$today','$rcpno', '1', '$acid','".$paymode." received against Doc.No:".$invno."','$amount2', 0, '$laccid', '$branch', '$userid', '$invid', 0,'$amount1','$bank','$bankbranch','$ifsc','$accnumber','$cheq_date','$clrdate','$amount2','sal','$paymodeid','$cheq_no',0,'$servertime','$balamt','$clramt','$bank')";
  $connect->exec($sql);
  $rcppayid= $connect->lastInsertId();
  if($bank!='')
{
$sql1="UPDATE  accledger SET bankid='$bank',bankbr='$bankbranch',bankbrIFSC='$ifsc',bankacno='$accnumber' where lid='$acid'";
$connect->exec($sql1);
}
$sql2="UPDATE  branch SET rcpno='$rcpno' where id ='$branch'";
$connect->exec($sql2);
$sql3="UPDATE  sal SET rcppayid='$rcppayid',rcvamt='$amount2',balamt='$balamt' where brid ='$branch' && entno='$invid'";
$connect->exec($sql3);
$message="New Vocher No: ".$rcpno." Inserted";
echo json_encode($message);
}
else
{
  $entryno = $_POST['entryno'];
 $sql="UPDATE rcppay SET edate='$today',accid='$acid',ramt='$amount2',bankid='$bank', bankbr='$bankbranch', bankbrIFSC='$ifsc', bankacno='$accnumber', chkdt='$cheq_date',chkamt='$amount2', chkno='$cheq_no',adate='$servertime', balamt='$balamt', clramt='$clramt',lid='$bank' WHERE salid ='$invid' AND paymode='$paymodeid'";
  $connect->exec($sql);
  if($bank!='')
{
  $sql1="UPDATE  accledger SET bankid='$bank',bankbr='$bankbranch',bankbrIFSC='$ifsc',bankacno='$accnumber' where lid='$acid'";
$connect->exec($sql1);
}
$sql3="UPDATE  sal SET rcvamt='$amount2',balamt='$balamt' where brid ='$branch' && entno='$invid'";
$connect->exec($sql3);
$message="Vocher No: ".$entryno." Updated";
echo json_encode($message);
}
if($clramt==1 OR $balamt==0)
{
	$sql_clr="update rcppay SET clramt=1,adjamt='$balamt' WHERE salid ='$invid' AND paymode='$paymodeid'";
	$connect->exec($sql_clr);
    $sql_clr1="update sal SET docclr=1 where brid ='$branch' && entno='$invid'";
  $connect->exec($sql_clr1);
} 
                               
?>