 <?php
 session_start();
include('../config/database_connection.php');
$dt=date("Y-m-d");
if(isset($_POST['flag'])){
$stmt = $connect->prepare("SELECT Id FROM dusrsal WHERE usrid='".$_SESSION['userid']."' AND dt='".$dt."' AND op!=0.00");

$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if( ! $row)
{
	$output=0;
}
else{
	$output=1;
}
echo $output;
}
else{
$stmt = $connect->prepare("SELECT Id FROM dusrsal WHERE usrid='".$_SESSION['userid']."' AND dt='".$dt."' AND op!=0.00");
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if( ! $row)
{
	$output=0;
}
else{
	$output=1;
}
echo $output;
}
?>