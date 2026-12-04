<?php
session_start();

include('../config/database_connection.php');
$branch=$_SESSION['branch'];
$role_id=$_SESSION['role_id'];
if( $role_id == 1)
  {
    $branch= $_SESSION['selbranch'] ;
  }
else
 {
    $branch=$_SESSION['branch'];
 }
 $company_id = $_SESSION['company'];

 //variable
$category = $_POST['category'];
$from_date = $_POST['from_date'];
$to_date = $_POST['to_date'];
$first = $_POST['first'];
$second = $_POST['second'];
$third = $_POST['third'];
$fourth = $_POST['fourth'];
$fifth = $_POST['fifth'];
$party = $_POST['party'];
$sign_address = $_POST['sign_address'];
$owner = $_POST['owner'];

$sql_company = "select * from company where id ='$company_id'";
$statement = $connect->prepare($sql_company);
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$comp_address = $row['address'];
$sql_ = "select glist from genopt where gid ='$category' AND gcap='agreement'";
$statement_ = $connect->prepare($sql_);
$statement_->execute();
$row_ = $statement_->fetch(PDO::FETCH_ASSOC);
?>
    <body> 
<table width="100%"><tr><td style="text-align: left"><img src="../uploads/<?php echo $row['logo'] ?>"></td>
<td style="text-align: right"><?php echo $row['name']; ?><br><?php echo str_replace(",","<br>",$row['address']); ?></td></tr></table>

      <br>  
<center><p>
    ANNUAL MAINTENCE CONTRACT FOR <?php echo strtoupper($row_['glist']); ?></p></center>
    <br>
 <p>This agreement shall remain in force for the period from <?php echo date("d-m-Y",strtotime($from_date)); ?> to <?php echo date("d-m-Y",strtotime($to_date)); ?> for inventory below. </p>   
 <p><?php echo str_replace(".","<br><br>",$first); ?> </p>  
 <?php
 if($second!="")
 {
  ?>
 <p>GENERAL TERMS AND CONDITIONS </p>
  <p><?php echo str_replace(".","<br><br>",$second); ?> </p>  
  <?php
  }
 if($third!="")
 {
  ?>
  <p><?php echo strtoupper($_SESSION['company_name']) ?> shall provide the following services : </p>   
  <p><?php echo str_replace(".","<br><br>",$third); ?> </p> 
  <?php
  }
 if($fourth!="")
 {
  ?>
  <p>TECHNICAL TERMS AND CONDITIONS </p>
  <p><?php echo str_replace(".","<br><br>",$fourth); ?> </p>  
  <?php
}
 if($fifth!="")
 {
  ?>
  <p>PAYMENT TERMS : </p>
  <p><?php echo str_replace(".","<br><br>",$fifth); ?> </p>   <br>
  <?php
}
  ?>
  <p align="left">Signed By</p><p align="right"> Signed By
<p align="left"><?php echo $party; ?> </p><p align="right"><?php echo $owner; ?> </p>
<p align="left"><?php echo $sign_address; ?> </p> <!-- <p align="right"><?php echo $row['address']; ?> </p> -->
</body>
<style type="text/css" media="print">
p
{
  font: 14px Times New Roman, sans-serif;
}
</style>
 

 
 



