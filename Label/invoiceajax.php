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

$party = $_POST['party'];
$address = "<pre style='font-size:30px; font-family:Times New Roman; border:none; margin-left:-10px; line-height:35px;'>".$_POST['address']."</pre>";
$caption = $_POST['caption'];
$layout = $_POST['layout'];


$sql_company = "select * from company where id ='$company_id'";
$statement = $connect->prepare($sql_company);
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$comp_address = $row['address'];
if($layout=="Landscape" || $layout=="Landscape-Large")
{
?>
<style type="text/css" media="print">
/* @page {size:landscape}  */   
body {
     
    -webkit-transform: rotate(-90deg) scale(.68,.68); 
    /*-moz-transform:rotate(-90deg) scale(.88,.88);*/
      margin-top: 300px;
      margin-left: 150px;
    }

</style>
    <?php
  }
    ?>
    <body>
    <!-- Landscape Large modal printing -->
    <?php
    if($layout=="Landscape-Large")
    {
       
    ?>

    <table class="my_table" width="1200px">
    <tr>
    <td colspan="2">&nbsp;</td>

  </tr>

<tr>
  <td width="400px" style="font-style: bold; font-size:30px; font-family:Times New Roman;">
  FROM,
  </td>
  <td width="100px">
 &ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
  </td>
  <th width="400px" style="font-style: bold; font-size:48px; font-family:Times New Roman;">
  TO,
  </th>
</tr>
  <tr>
    <td colspan="2">&nbsp;</td>

  </tr>
 <td width="450px" style="font-style: bold; font-size:30px; font-family:Times New Roman;">
   <?php 
        echo $row['name']."<br>";
        echo str_replace(",","<br>",$comp_address)."<br>";
        echo "TEL:".$row['tel']."<br>";
        echo "Mob:".$row['mobile']."<br>";
        ?>
  </td>
   <td width="100px">
&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
  </td>
  <td width="400px" style="font-style: bold !important; font-size:38px; font-family:Times New Roman;">
  <?php
  echo $party."<br>";
  echo "<pre style='font-size:38px; font-family:Times New Roman; border:none; margin-left:-10px; line-height:45px;font-style: bold;'>".$_POST['address']."</pre>";
  ?>
  </td>
  <td>&nbsp;&nbsp;</td>
</tr>
<tr>
    <td colspan="2">&nbsp;</td>

  </tr>
  <tr>
    <td colspan="2">&nbsp;</td>

  </tr>
<tr>
    <td colspan="2">&nbsp;</td>

  </tr>
<tr>
  <td width="800px" colspan="6" style="text-align: center; font-size: 60px; text-transform: uppercase; font-family:Times New Roman;">
      <?php echo $caption; ?>
  </td>
</tr>
</table>
<?php 
}
else if($layout=="Landscape")
     {
       
     ?>
<table class="my_table" width="1200px"  >
<tr>
  <td width="300px" style="font-style: bold; font-size:30px; font-family:Times New Roman;">
  FROM,
  </td>
  <td width="70px">
 &ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
  </td>
  <th width="450px" style="font-style: bold; font-size:38px; font-family:Times New Roman;">
  TO,
  </th>
</tr>
  <tr>
    <td colspan="2">&nbsp;</td>

  </tr>
  

  <td width="300px" style="font-style: bold; font-size:30px; font-family:Times New Roman;">
   <?php 
        echo $row['name']."<br>";
        echo $comp_address."<br>";
        echo "TEL:".$row['tel']."<br>";
        echo "Mob:".$row['mobile']."<br>";
        ?>
  </td>
   <td width="70px">
&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
  </td>
  <td width="450px" style="font-style: bold; font-size:32px; font-family:Times New Roman;">
  <?php
  echo $party."<br>";
  echo $address."<br>";
  ?>
  </td>
</tr>
<tr>
    <td colspan="2">&nbsp;</td>

  </tr>
  <tr>
    <td colspan="2">&nbsp;</td>

  </tr>
<tr>
    <td colspan="2">&nbsp;</td>

  </tr>
<tr>
  <td width="800px" colspan="6" style="text-align: center; font-size: 60px; text-transform: uppercase; font-family:Times New Roman;">
      <?php echo $caption; ?>
  </td>
</tr>

      <tr>
    <td colspan="2">&nbsp;</td>

  </tr>

<tr>
  <td width="300px" style="font-style: bold; font-size:30px; font-family:Times New Roman;">
  FROM,
  </td>
  <td width="70px">
 &ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
  </td>
  <th width="450px" style="font-style: bold; font-size:38px; font-family:Times New Roman;">
  TO,
  </th>
</tr>
  <tr>
    <td colspan="2">&nbsp;</td>

  </tr>
  

  <td width="300px" style="font-style: bold; font-size:30px; font-family:Times New Roman;">
   <?php 
        echo $row['name']."<br>";
        echo $comp_address."<br>";
        echo "TEL:".$row['tel']."<br>";
        echo "Mob:".$row['mobile']."<br>";
        ?>
  </td>
   <td width="70px">
&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
  </td>
  <td width="450px" style="font-style: bold; font-size:32px; font-family:Times New Roman;">
  <?php
  echo $party."<br>";
  echo $address."<br>";
  ?>
  </td>
</tr>
<tr>
    <td colspan="2">&nbsp;</td>

  </tr>
  <tr>
    <td colspan="2">&nbsp;</td>

  </tr>
<tr>
    <td colspan="2">&nbsp;</td>

  </tr>
<tr>
  <td width="800px" colspan="6" style="text-align: center; font-size: 60px; text-transform: uppercase; font-family:Times New Roman;">
      <?php echo $caption; ?>
  </td>
</tr>
</table>
<?php 
}
else
{
?>
   <table class="my_table" width="100%">
  <tr>
    <td>&nbsp;</td>

  </tr>

  <tr>
    <td>&nbsp;</td>

  </tr>
    <tr>
    <td>&nbsp;</td>

  </tr>

<tr>
  <td width="40%" style="font-style: bold; font-size:30px; font-family:Times New Roman;">
  FROM,
  </td>
  <td>
 &nbsp;
  </td>
  <td>&nbsp;</td>
  <th width="40%" style="font-style: bold; font-size:30px; font-family:Times New Roman;">
  TO,
  </th>
</tr>

  <tr>
    <td>&nbsp;</td>
 
  </tr>
  <tr>

  <td width="45%" colspan="2" style="font-style: bold; font-size:24px; font-family:Times New Roman;">
   <?php 
        echo $row['name']."<br>";
        echo $comp_address."<br>";
        echo "TEL:".$row['tel']."<br>";
        echo "Mob:".$row['mobile']."<br>";
        ?>
  </td>
   <td>
 &nbsp;&nbsp;
  </td>
  <td width="40%" style="font-style: bold; font-size:30px; font-family:Times New Roman;">
  <?php
  echo $party."<br>";
  echo "<pre style='font-size:25px; font-family:Times New Roman; border:none; margin-left:-10px; line-height:27px;font-style: bold;'>".$_POST['address']."</pre>"
  ?>
  </td>
</tr>
<tr>
    <td colspan="2">&nbsp;</td>

  </tr>
  <tr>
    <td colspan="2">&nbsp;</td>

  </tr>
<tr>
    <td colspan="2">&nbsp;</td>

  </tr>
<tr>
  <td width="80%" colspan="6" style="text-align: center; font-size: 60px; text-transform: uppercase; font-family:Times New Roman;">
      <?php echo $caption; ?>
  </td>
</tr>
</table>
    <table class="my_table" width="100%">
  <tr>
    <td>&nbsp;</td>

  </tr>

  <tr>
    <td>&nbsp;</td>

  </tr>
    <tr>
    <td>&nbsp;</td>

  </tr>

<tr>
  <td width="40%" style="font-style: bold; font-size:30px; font-family:Times New Roman;">
  FROM,
  </td>
  <td>
 &nbsp;
  </td>
  <td>&nbsp;</td>
  <th width="40%" style="font-style: bold; font-size:30px; font-family:Times New Roman;">
  TO,
  </th>
</tr>

  <tr>
    <td>&nbsp;</td>
 
  </tr>
  <tr>

  <td width="45%" colspan="2" style="font-style: bold; font-size:24px; font-family:Times New Roman;">
   <?php 
        echo $row['name']."<br>";
        echo $comp_address."<br>";
        echo "TEL:".$row['tel']."<br>";
        echo "Mob:".$row['mobile']."<br>";
        ?>
  </td>
   <td>
 &nbsp;&nbsp;
  </td>
  <td width="40%" style="font-style: bold; font-size:30px; font-family:Times New Roman;">
  <?php
  echo $party."<br>";
  echo "<pre style='font-size:25px; font-family:Times New Roman; border:none; margin-left:-10px; line-height:27px;font-style: bold;'>".$_POST['address']."</pre>"
  ?>
  </td>
</tr>
<tr>
    <td colspan="2">&nbsp;</td>

  </tr>
  <tr>
    <td colspan="2">&nbsp;</td>

  </tr>
<tr>
    <td colspan="2">&nbsp;</td>

  </tr>
<tr>
  <td width="80%" colspan="6" style="text-align: center; font-size: 60px; text-transform: uppercase; font-family:Times New Roman;">
      <?php echo $caption; ?>
  </td>
</tr>
</table>
<?php
}
?>
 

 
 



