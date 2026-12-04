<?php  

//insert.php

session_start();
include('../config/database_connection.php');
if(isset($_POST['insert'])) 
{

	 
	
	if(empty($_SESSION['username'])) {
	header('Location:../login.php');
	}
	$branch=$_SESSION['branch'];
	$u=$_SESSION['username'];
	
$message = '';
 $cod  = $_POST['code'];
 $code=strtoupper($cod);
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
$activate  = $_POST['activate'];
$gs  = $_POST['gst'];
$gst=strtoupper($gs);
$cs  = $_POST['cst'];
$cst=strtoupper($cs);
  $pa  = $_POST['pan'];
$pan=strtoupper($pa);
  $img=$_FILES['img']['name'];
  move_uploaded_file($_FILES['img']['tmp_name'],"../config/".$img);




 $query="INSERT INTO `company` ( `code`, `name`, `address`, `pobox`,`tel`, `mobile`, `fax`, `email`, `website`, `compbankaccode`, `compdpaccode`, `panno`, `contactname`, `contactno`,branchid,logo,activate) VALUES ('$code', '$first_name', '$address', '$po','$tel', '$mobile', '$fax', '$email', '$website', '$gst', '$cst','$pan','$contname','$contmobile', '$branch','$img','$activate')";

mysqli_query($con,$query);
?>
	
<script>
alert("New Branch Added");
top.location.href="../company";
</script>
<?php
}
?>