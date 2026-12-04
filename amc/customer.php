<?php
session_start();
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
$mobileno=$_REQUEST['newmobileno'];
$phoneno=$_REQUEST['newmobileno'];
$address=$_REQUEST['newaddress'];
$email=$_REQUEST['email'];
$remarks=$_REQUEST['remarks'];
$disc=$_REQUEST['disc'];
$creditdays=$_REQUEST['creditdays'];
$finyr=$finyr;
$interest=$_REQUEST['interest'];
$bank=$_REQUEST['bank'];
$branch=$_REQUEST['branch'];
$ifsc=$_REQUEST['ifsc'];
$panno=$_REQUEST['panno'];
$gstno=$_REQUEST['gstno'];
$regno=$_REQUEST['regno'];
$accnumber=$_REQUEST['accnumber'];
$hsncode=$_REQUEST['hsncode'];
$state=$_REQUEST['state'];
$country=$_REQUEST['country'];
$pincode=$_REQUEST['pincode'];



include('../config/database_connection.php');
$query = "SELECT * FROM accledger WHERE  name='".$_REQUEST['name']."' AND branch_id='".$branch."' AND finid='".$finyr."' AND accgroupid = '20' ORDER BY lid ASC";
$statement = $connect->prepare($query);
if($statement->execute())
{
$customer= $statement->fetchAll();
$customercount = count($customer); 
if($customercount<=0){
    
    // $query="INSERT INTO `accledger` (`lid`, `code`, `name`, `accgroupid`, `mobileno`, `phoneno`, `address`, `tinid`, `areaid`, 
    // `deactivate`, `plid`, `email`, `loyalityid`, `regionalname`, `remarks`, `discper`, `creditlimit`, `branch_id`, `finid`, 
    // `intper`, `bankid`, `bankbr`, `bankbrIFSC`, `panno`, `GSTno`, `lEntregno`,`bankacno`) VALUES 
    // (NULL, '$code', '$name', '$accgroup', '$mobileno', '$phoneno', '$address', NULL, NULL, NULL, NULL, '$email', NULL, NULL, 
    // '$remarks', '$disc', '$creditdays', '$branch1', '$finyr', '$interest', '$bank', '$branch', '$ifsc', '$panno', '$gstno', 
    // '$regno','$accnumber')";
             
    
          $query="INSERT INTO `accledger` (`lid`, `code`, `name`,`accgroupid`, `mobileno`, `address`,`email`,`phoneno`,`hsncode`,`lstate`,`creditlimit`,`intper`,`discper`,`bankid`,`bankbr`,`bankbrIFSC`,`GSTno`,`panno`,`lEntregno`,`remarks`,`bankacno`,`country`,`pincode`) VALUES (NULL, '$code', '$name','$accgroup','$mobileno','$address','$email',' $phoneno','$hsncode','$state',' $creditdays','$interest','$disc','$bank',' $branch','$ifsc','$gstno','$panno','$regno','$remarks','$accnumber','$country','$pincode')";

   //echo $query; 
   //exit;
    
    //$query = "INSERT into accledger (name, branch_id, finid, accgroupid)VALUES('".$_POST['name']."', '".$branch."', '".$finyr."', '20')";
    $statement = $connect->prepare($query);
    $statement->execute();
 $pid= $connect->lastInsertId();  
 $dta=[];
$dta['id']= $pid;
$dta['name']= $name;
$dta['phone']= $phoneno;
$dta['address']= $address;
//echo json_encode($dta);
echo $query;
exit;
}
/*if($customercount>0){
    if($customer['mobileno']=='0' || $customer['mobileno']==''){
        $query = "UPDATE accledger set mobileno = '".$_POST['contactno']."' WHERE  name='".$_POST['name']."' AND branch_id='".$branch."' AND finid='".$finyr."' AND accgroupid = '20'";
        $statement = $connect->prepare($query);
        $statement->execute();
    }
    if($customer['phoneno']=='0' || $customer['phoneno']==''){
        $query = "UPDATE accledger set phoneno = '".$_POST['contactno']."' WHERE  name='".$_POST['name']."' AND branch_id='".$branch."' AND finid='".$finyr."' AND accgroupid = '20'";
        $statement = $connect->prepare($query);
        $statement->execute();
    }
    if($customer['address']==''){
        $query = "UPDATE accledger set address = '".$_POST['address']."' WHERE  name='".$_POST['name']."' AND branch_id='".$branch."' AND finid='".$finyr."' AND accgroupid = '20'";
        $statement = $connect->prepare($query);
        $statement->execute();
    }
}*/

}

?>