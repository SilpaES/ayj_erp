<script src="../assets/libs/jquery/dist/jquery.min.js"></script>
<?php
include('config/database_connection.php');
session_start();


$username=$_SESSION['username'];
date_default_timezone_set('Asia/Kolkata');
$current_date=date("Y-m-d H:i:s");  

$dt=date("Y-m-d");
$usrid=$_SESSION['userid'];
$brid=$_SESSION['branch'];

/*$sltosal= $connect->prepare("SELECT id,netamt FROM sal WHERE usrid='".$usrid."' AND edate='".$dt."'");

$sltosal->execute();
$rowsal = $sltosal->fetch(PDO::FETCH_ASSOC);
$resultsal = $sltosal->rowCount();
echo $resultsal;
if($resultsal>0){
	$netamt=0;
	while($rowsal = $sltosal->fetch(PDO::FETCH_ASSOC)){
		$netamt=$netamt+$rowsal['netamt'];
	}
	echo $netamt;
	$stmtos = $connect->prepare("SELECT Id,op,cl FROM dusrsal WHERE usrid='".$_SESSION['userid']."' AND dt='".$dt."' AND op!=0.00");
//echo "SELECT Id,op,cls FROM dusrsal WHERE usrid='".$_SESSION['userid']."' AND dt='".$dt."' AND op!=0.00";
	$stmtos->execute();
	$rowos = $stmtos->fetch(PDO::FETCH_ASSOC);
	$cls=$_GET['cls'];
	$op=$rowos['op'];
	$actualcls=$op+$netamt;
	$clsdiff=$actualcls-$cls;
	echo 'clos:'.$cls;
	echo 'op:'.$op;
	echo 'actualcls:'.$actualcls;
	echo 'clsdiff:'.$clsdiff;
	
	
//	exit;
	if($clsdiff!=0){
	
		$to = "sophiapaul01@gmail.com";
		$subject = "Closing Balance";
		$message = "
		<html>
		<head>
		<title>Closing Balance</title>
		</head>
		<body>
		<p>Closing Balance Test mail</p>
		<table>
		<tr>
		<th>Firstname</th>
		<th>Lastname</th>
		</tr>
		<tr>
		<td>Sophia</td>
		<td>Jojo</td>
		</tr>
		</table>
		</body>
		</html>
		";

		// Always set content-type when sending HTML email
		//$headers = "MIME-Version: 1.0" . "\r\n";
		//$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

		// More headers
		$headers .= 'From: <hr@ayjsoft.com>' . "\r\n";
		$headers .= 'Cc: sophiapaul01@gmail.com' . "\r\n";

		mail($to,$subject,$message,$headers);
			echo "send mail";
	}
}
else{
}*/
//exit;



$stmts = $connect->prepare("UPDATE mst_user SET last_logout_date='$current_date',login_status=0");
$stmts->execute();
session_unset();

header('location: login.php');

?>