
<?php
include('config/database_connection.php');
$user = $_POST['email'];
$qey="SELECT mailid, branchid, username, phno FROM mst_user WHERE (mailid='$user' AND roleid!=1) OR (username='$user' AND roleid!=1)  OR (phno='$user' AND roleid!=1)";

$query = $connect->prepare($qey);
$query->execute();
$row = $query->fetch(PDO::FETCH_ASSOC);

if($query->rowCount() > 0) 
{
	$data="1,".$row['branchid'];
	
}
else 
{
	$data= "0,0";
}
echo $data;
?>