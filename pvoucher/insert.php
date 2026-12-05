<?php
session_start();
include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
$roleid =$_SESSION['role_id'];
$finyr =$_SESSION['finyr'];
$userid =$_SESSION['userid'];

if( $roleid == 1)
{
	$branch= $_SESSION['selbranch'] ;
}
else
{
	$branch=$_SESSION['branch'];
}

	$recno =  $_REQUEST['recno'];
	$date =  date('Y-m-d',strtotime($_REQUEST['date']));
	if($_REQUEST['apaidto']=="")
	{
		$cpaidto = $_REQUEST['cpaidto'];
	}
	if($_REQUEST['cpaidto']=="")
	{
		$cpaidto = $_REQUEST['apaidto'];
	}
	$epaidto = $_REQUEST['epaidto'];
	$paidto = $_REQUEST['paidto'];
	$amt = $_REQUEST['amt'];
	$narration = $_REQUEST['narration'];
	$paymode = $_REQUEST['paymode'];
	if($cpaidto=="" && $epaidto=="")
	{
		?>
		<script type="text/javascript">
			alert("Select Any Customer");
			window.location.href="index.php";
	</script>
		<?php
		exit();
	}
	else if($amt==0)
	{?>
		<script type="text/javascript">
		alert("Fill Voucher Amount");
	    window.location.href="index.php";
       </script>
		<?php
		
		exit();
	}
	else
{
	$c_date = date('Y-m-d', strtotime($_REQUEST['c_date']));
	$c_clrdate = date("Y-m-d",strtotime($cheq_date . "+1 days"));
	$c_no = $_REQUEST['c_no'];
	$c_bank = $_REQUEST['c_bank'];
	if($c_bank==0)
	{
		$c_bank = $_REQUEST['banknameid'];
	}
	$c_acno = $_REQUEST['c_acno'];
	$c_branch =$_REQUEST['c_branch'];
	$c_ifsc = $_REQUEST['c_ifsc'];
	//Post Attachment 
	$tmp1=$_FILES['attachment1']['tmp_name'];
    $serverpath1="../uploads/".$_FILES['attachment1']['name'];
    $attachment1=$_FILES['attachment1']['name'];
    move_uploaded_file($tmp1,$serverpath1);
    //End
    //Post Attachment 
	$tmp2=$_FILES['attachment2']['tmp_name'];
    $serverpath2="../uploads/".$_FILES['attachment2']['name'];
    $attachment2=$_FILES['attachment2']['name'];
    move_uploaded_file($tmp2,$serverpath2);
    //End
    //Post Attachment 
	$tmp3=$_FILES['attachment3']['tmp_name'];
    $serverpath3="../uploads/".$_FILES['attachment3']['name'];
    $attachment3=$_FILES['attachment3']['name'];
    move_uploaded_file($tmp3,$serverpath3);
    //End
	if($paymode==59)
	{
		  $sql="insert into rcppay(entno,edate,etype,accid,narr,pamt,laccid,brid,yrid,adate,usrid,empid,paymode,lid, bankid, bankbr, bankbrIFSC, bankacno, chkdt, clrdt, chkamt, chkno, chqstatus,attachment1,attachment2,attachment3) values ('$recno','$date',2,'$cpaidto','$narration','$amt',14,'$branch','$finyr','$servertime','$userid','$epaidto',59,'$paidto','$c_bank','$c_branch','$c_ifsc','$c_acno','$c_date','$c_clrdate','$amt','$c_no',0,'$attachment1','$attachment2','$attachment3')";
	$connect->exec($sql);
	$sql1="update branch set payno='$recno' where id='$branch'";
	$connect->exec($sql1);
	$sql2="UPDATE  accledger SET bankid='$c_bank',bankbr='$c_branch',bankbrIFSC='$c_ifsc',bankacno='$c_acno' where lid='$cpaidto'";
    $connect->exec($sql2);
	}
else if($paymode==55)
{
 $sql="insert into rcppay(entno,edate,etype,accid,narr,pamt,laccid,brid,yrid,adate,usrid,empid,paymode,lid,attachment1,attachment2,attachment3) values ('$recno','$date',2,'$cpaidto','$narration','$amt',18,'$branch','$finyr','$servertime','$userid','$epaidto',55,'$paidto','$attachment1','$attachment2','$attachment3')";
	$connect->exec($sql);
	$sql1="update branch set payno='$recno' where id='$branch'";
	$connect->exec($sql1);
}
else
{
	$sql="insert into rcppay(entno,edate,etype,accid,narr,pamt,laccid,brid,yrid,adate,usrid,empid,paymode,lid, bankid, bankbr, bankbrIFSC, bankacno, chkdt, clrdt, chkamt, chkno, chqstatus,attachment1,attachment2,attachment3) values ('$recno','$date',2,'$cpaidto','$narration','$amt',14,'$branch','$finyr','$servertime','$userid','$epaidto','$paymode','$paidto','$c_bank','$c_branch','$c_ifsc','$c_acno','$c_date','$c_clrdate','$amt','$c_no',0,'$attachment1','$attachment2','$attachment3')";
	$connect->exec($sql);
	$sql1="update branch set payno='$recno' where id='$branch'";
	$connect->exec($sql1);
	$sql2="UPDATE  accledger SET bankid='$c_bank',bankbr='$c_branch',bankbrIFSC='$c_ifsc',bankacno='$c_acno' where lid='$cpaidto'";
    $connect->exec($sql2);
}

	?>
	<script type="text/javascript">
		alert("Payment Voucher "+<?php echo $recno; ?>+" Sucessfully Saved");
		window.location.href="index.php";
	</script>
	<?php
	exit;
}
?>