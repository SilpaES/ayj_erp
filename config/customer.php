<?php
session_start();
include('../config/database_connection.php');
$finyr=$_SESSION['finyr'];
 $roleid =$_SESSION['role_id'];
 if( $roleid == 1)
 {
 $branch1= $_SESSION['selbranch'] ;
 }
 else
 {
$branch1=$_SESSION['branch'];
}

$code=$_REQUEST['newcode'];

$name=$_REQUEST['newcustname'];
$accgroup=$_REQUEST['accgroup'];

$mobileno=$_REQUEST['premobileno']."-".$_REQUEST['newmobileno'];
$phoneno=$_REQUEST['phoneno'];
$address=$_REQUEST['newaddress'];
$email=$_REQUEST['email'];
$remarks=$_REQUEST['remarks'];
$disc=$_REQUEST['disc']!=""?$_REQUEST['disc']:0;

if($_REQUEST['state'])
{
    $state=$_REQUEST['state'];
}
else
{
     $state=99;

}
$hsncode=$_REQUEST['hsncode'];
$creditdays=$_REQUEST['creditdays']!=""?$_REQUEST['creditdays']:0;
$finyr=$finyr;
$interest=$_REQUEST['interest']!=""?$_REQUEST['interest']:0;
$bank=$_REQUEST['bank'];
$branch=$_REQUEST['branch'];
$ifsc=$_REQUEST['ifsc'];
$panno=$_REQUEST['panno']!=""?$_REQUEST['panno']:0;
$gstno=$_REQUEST['gstno'];
$regno=$_REQUEST['regno'];
$accnumber=$_REQUEST['accnumber'];
$country=$_REQUEST['country'];
$pincode=$_REQUEST['pincode']!=""?$_REQUEST['pincode']:0;



$query = "SELECT * FROM accledger WHERE  name='".$_REQUEST['newcustname']."' AND branch_id='".$branch1."'  AND accgroupid = '21' ORDER BY lid ASC";

$statement = $connect->prepare($query);
$statement->execute();

$customer= $statement->fetchAll();
$customercount = count($customer); 

if($customercount==0){
    
    $query="INSERT INTO `accledger` (`lid`, `code`, `name`, `accgroupid`, `mobileno`, `phoneno`, `address`, `email`, `regionalname`, `remarks`, `discper`, `creditlimit`, `branch_id`, 
    `intper`, `bankid`, `bankbr`, `bankbrIFSC`, `panno`, `GSTno`, `lEntregno`,`bankacno`,`hsncode`,`lstate`,`country`,`pincode`) VALUES 
    (NULL, '$code', '$name', '$accgroup', '$mobileno', '$phoneno', '$address', '$email', NULL, 
    '$remarks', '$disc', '$creditdays', '$branch1', '$interest', '$bank', '$branch', '$ifsc', '$panno', '$gstno', 
    '$regno','$accnumber','$hsncode','$state','$country','$pincode')"; 
$statement = $connect->prepare($query);
 $statement->execute();
 $pid= $connect->lastInsertId();  
 $dta=[];
$dta['id']= $pid;
$dta['name']= $name;
$dta['phone']= $phoneno;
$dta['address']= $address;
$dta['gstno']= $gstno;
$dta['state']= $state;
echo json_encode($dta);
exit;
}




?>