<?php
  
include('database_connection.php');
session_start();
 $roleid =$_SESSION['role_id'];
 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}
?>
<table  class="table table-hover" style="margin-top: 50px;">
    <thead><tr><th colspan="4" style="text-align: center; background-color: red;">Last Saled Details</th></tr>
      <tr> <th style="background-color: lightskyblue;">Date</th><th style="background-color: lightskyblue;">Inv.No</th><th style="background-color: lightskyblue;">Customer</th> <th style="background-color: lightskyblue;">Last Rate </th></tr> 
    </thead>
    <tbody>
<?php
$vaiue = $_POST['itemid'];
 
$testary = array();
$sql1 = "select *,accledger.name as accledger_name,saldet.irate as irate from sal LEFT JOIN saldet ON sal.id=saldet.pid LEFT JOIN mst_item ON saldet.itemid = mst_item.id LEFT JOIN accledger ON sal.acid=accledger.lid where mst_item.id ='$vaiue' ORDER BY sal.id DESC LIMIT 3";


$statement1 = $connect->prepare($sql1);
$statement1->execute();
  while($row1 = $statement1->fetch(PDO::FETCH_ASSOC))
  {
    ?>
    <tr>
<!--<td>  <?php echo $id; ?>></td>-->
 <td style="text-align: left;">  <?php echo $row1['edate']; ?> </td>
 <td style="text-align: left;"><?php echo $row1['entno']; ?></td>
 <td style="text-align: left;"><?php echo $row1['accledger_name']; ?></td>
 <td style="text-align: right"><?php echo $row1['irate']; ?></td>

</tr>
 <?php
}







