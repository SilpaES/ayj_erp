<?php  

//insert.php


	session_start();
	if(empty($_SESSION['username'])) {
		header('Location:../login.php');
	}
	$u=$_SESSION['username'];
 $branch=$_SESSION['branch'];
	
	$company=$_SESSION['company'];

if(isset($_POST['sub'])) 
{
include('../config/database_connection.php');
	 
	
	if(empty($_SESSION['username'])) {
	header('Location:../login.php');
	}
	$branch=$_SESSION['branch'];
	$u=$_SESSION['username'];
	
$message = '';
 $code  = $_POST['code'];
 $first_name  = $_POST['first_name'];
 $contname  = $_POST['contname'];
  $contmobile  = $_POST['contmobile'];
 $address  = $_POST['address'];
 $po  = $_POST['po'];
 $tel  = $_POST['tel'];
 $mobile  = $_POST['mobile'];
 $fax  = $_POST['fax'];
 $email  = $_POST['email'];
 $website  = $_POST['website'];
$gst  = $_POST['gst'];
$cst  = $_POST['cst'];
  $pan  = $_POST['pan'];
  


  $query="INSERT INTO `branch` ( company_id,`code`, `name`, `address`, `pobox`,`tel`, `mobile`, `fax`, `email`, `website`, `compbankaccode`, `compdpaccode`, `panno`, `contactname`, `contactno`) VALUES ('$company','$code', '$first_name', '$address', '$po','$tel', '$mobile', '$fax', '$email', '$website', '$gst', '$cst','$pan','$contname','$contmobile')";

mysqli_query($con,$query);
	
 $message = 'Successfully Data Inserted';
}

$output = array(
 'message' => $message
 
);

echo json_encode($output);
?>
<script>
alert("Branch Details Successfulyl Inserted");
window.location.href="index.php/#branch";
</script>
