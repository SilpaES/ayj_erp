 
<?php
session_start();
include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 

$roleid =$_SESSION['role_id'];
if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {
    ?><script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
   //header('Location:../login.php');
   exit;
}



 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}
$idno = $_REQUEST['idno'];
$job_no = $_REQUEST['job_no'];
$custid =  $_REQUEST['customer'];
$Material =  $_REQUEST['Material'];
$Card_Size =  $_REQUEST['Card_Size'];
$Card_Thickness =  $_REQUEST['Card_Thickness'];
$Printing_Process = $_REQUEST['Printing_Process']; 
$Card_Quantity =  $_REQUEST['Card_Quantity'];
$Chip =  $_REQUEST['Chip'];
$Serial_Number = $_REQUEST['Serial_Number'];
$Magnetic_Strip = $_REQUEST['Magnetic_Strip'];
$Hologram = $_REQUEST['Hologram'];
$Smart_Card_Chip =  $_REQUEST['Smart_Card_Chip'];
$Signature_Panel = $_REQUEST['Signature_Panel'];  
$Spot_UV =  $_REQUEST['Spot_UV'];
$Die_Cut =  $_REQUEST['Die_Cut'];
$Metallic_Effect =  $_REQUEST['Metallic_Effect'];
$Hot_Stamping = $_REQUEST['Hot_Stamping'];
$Scratch_Panel =  $_REQUEST['Scratch_Panel'];
$UV_Printing =  $_REQUEST['UV_Printing'];
$Transparent_Card =  $_REQUEST['Transparent_Card'];
$Other_Requirements = $_REQUEST['Other_Requirements']; 
$Contact_IC =  $_REQUEST['Contact_IC'];
$Serial_No =  $_REQUEST['Serial_No'];
$Photo_Printing =  $_REQUEST['Photo_Printing'];
$Barcode =  $_REQUEST['Barcode'];
$Magnetic_Encoding = $_REQUEST['Magnetic_Encoding']; 
$Encoding =  $_REQUEST['Encoding'];
$QR_Code =  $_REQUEST['QR_Code'];
$Contact_IC_text =  $_REQUEST['Contact_IC_text'];
$Serial_No_text =  $_REQUEST['Serial_No_text'];
$Photo_Printing_text =  $_REQUEST['Photo_Printing_text'];
$Barcode_text =  $_REQUEST['Barcode_text'];
$Magnetic_Encoding_text =  $_REQUEST['Magnetic_Encoding_text'];
$Encoding_text =  $_REQUEST['Encoding_text'];
$QR_Code_text =  $_REQUEST['QR_Code_text'];
$front_image =  $_FILES['front_image']['name'];
$back_image =  $_FILES['back_image']['name'];

$tempname = $_FILES["front_image"]["tmp_name"];
   echo  $folder = "card_pics/" . $front_image;
    move_uploaded_file($tempname, $folder);
    
    $tempname1 = $_FILES["back_image"]["tmp_name"];
    $folder1 = "card_pics/" . $back_image;
    move_uploaded_file($tempname1, $folder1);
$checkbox1 =  $_REQUEST['checkbox1'];
$checkbox2 = $_REQUEST['checkbox2'];

if($idno == 0)
{
 $sql= "INSERT INTO job_card(job_no ,  custid , date,  Material ,  Card_Size ,  Card_Thickness ,  Printing_Process ,  Card_Quantity ,  Chip ,  Serial_Number , 
Magnetic_Strip ,  Hologram ,  Smart_Card_Chip ,  Signature_Panel ,  Spot_UV ,  Die_Cut ,  Metallic_Effect ,  Hot_Stamping ,  Scratch_Panel ,  UV_Printing ,  
Transparent_Card ,  Other_Requirements ,  Contact_IC ,  Serial_No ,  Photo_Printing ,  Barcode ,  Magnetic_Encoding ,  Encoding ,  QR_Code ,  Contact_IC_text ,  
Serial_No_text ,  Photo_Printing_text ,  Barcode_text ,  Magnetic_Encoding_text ,  Encoding_text ,  QR_Code_text ,  front_image ,  back_image ,  checkbox1 ,  
checkbox2) VALUES ('$job_no' , '$custid' , '".date('d/m/Y')."', '$Material' , '$Card_Size' , '$Card_Thickness' , '$Printing_Process' , '$Card_Quantity' , '$Chip' ,
'$Serial_Number' , '$Magnetic_Strip' , '$Hologram' , '$Smart_Card_Chip' , '$Signature_Panel' , '$Spot_UV' , '$Die_Cut' , '$Metallic_Effect' ,
'$Hot_Stamping' , '$Scratch Panel' , '$UV_Printing' , 
'$Transparent_Card' , '$Other_Requirements' , '$Contact_IC' , '$Serial_No' , '$Photo_Printing' , '$Barcode' , '$Magnetic_Encoding' ,
'$Encoding' , '$QR_Code' , '$Contact IC_text' , '$Serial_No_text' , '$Photo_Printing_text' , '$Barcode_text' , '$Magnetic_Encoding_text' ,
'$Encoding_text' , '$QR_Code_text ' ,
'$front_image' , '$back_image' , '$checkbox1' , '$checkbox2')";
$connect->exec($sql);
$sql1="update branchfinsrno set job_no = job_no+1 where brid= '$branch' AND finid='".$_SESSION['finid']."'";
$connect->exec($sql1);
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://common.olemiss.edu/_js/sweet-alert/sweet-alert.css">
<script type="text/javascript">
alert("Data saved successfully");
window.location.href="list.php";

</script>
<?php
}
else
{
     $sql= "UPDATE job_card SET custid ='$custid',  Material='$Material' ,  Card_Size ='$Card_Size',  Card_Thickness ='$Card_Thickness', 
     Printing_Process ='$Printing_Process' ,  Card_Quantity ='$Card_Quantity',  Chip ='$Chip',  Serial_Number ='$Serial_Number', 
Magnetic_Strip ='$Magnetic_Strip',  Hologram ='$Hologram',  Smart_Card_Chip ='$Smart_Card_Chip',  Signature_Panel ='$Signature_Panel',  
Spot_UV ='$Spot_UV',  Die_Cut ='$Die_Cut',  Metallic_Effect ='$Metallic_Effect', 
Hot_Stamping ='$Hot_Stamping',  Scratch_Panel ='$Scratch Panel',  UV_Printing ='$UV_Printing', Transparent_Card ='$Transparent_Card', 
Other_Requirements ='$Other_Requirements',  Contact_IC ='$Contact_IC',  Serial_No ='$Serial_No',  Photo_Printing ='$Photo_Printing',
Barcode ='$Barcode',  Magnetic_Encoding ='$Magnetic_Encoding',  Encoding ='$Encoding',  QR_Code ='$QR_Code',  Contact_IC_text='$Contact_IC_text' ,
Serial_No_text ='$Serial_No_text',  Photo_Printing_text ='$Photo_Printing_text', 
Barcode_text ='$Barcode_text',  Magnetic_Encoding_text ='$Magnetic_Encoding_text',  Encoding_text ='$Encoding_text',  QR_Code_text ='$QR_Code_text', 
checkbox1 ='$checkbox1',  checkbox2='$checkbox2' WHERE job_no='$idno'";
$connect->exec($sql);
if(!empty($_FILES['front_image']['name']))
{
    $sql= "UPDATE job_card SET front_image ='$front_image' WHERE job_no='$idno'";
    $connect->exec($sql);
}
if(!empty($_FILES['back_image']['name']))
{
    $sql= "UPDATE job_card SET back_image ='$back_image' WHERE job_no='$idno'";
    $connect->exec($sql);
}
?>
<!-- <script type="text/javascript">
alert("Data Updated successfully");
window.location.href="list.php";

</script> -->
<?php
}
    ?>


