<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<style>
#example_length
{
  float:right;
}
#example_filter
{
  float: left;
}
</style>
  <table id="example" class="table table-hover">
    <thead>
      <tr> <th>Barcode</th><th>Code</th> <th>Item </th> <th style="text-align: right">Prod.Cost </th> <th style="text-align: right">MRP </th> <th style="text-align: right">Q.O.H </th> </tr> 
    </thead>
    <tbody>
<?php 
include('../config/database_connection.php');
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
$vaiue = $_POST['userid'];
$bardid = $_POST['barid'];

// $sql = "select id, barcode, mrp,srate from mst_item where id = ".$vaiue;
$sql = "select id, barcode,cgstper,sgstper, code,name, mrp,srate,staxincl,qoh from mst_item where name like '%$vaiue%' AND branch_id = '$branch' ORDER BY name ASC ";
//echo $sql ;
$statement = $connect->prepare($sql);

if($statement->execute())
{

     while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {


 $id = $row['id'];
 $barcode = $row['barcode'];
 $code = $row['code'];
 $name = $row['name'];
 $srate = $row['srate'];
 $prate = $row['mrp']; 
 $stock = $row['qoh']; 
 
 ?>
<tr>
<!--<td>  <?php echo $id; ?>></td>-->
 <td style="text-align: left;">  
<input type="hidden" id="barcode" name="barcode" value="<?php echo $bardid; ?>"  ><?php echo $barcode; ?> 
</td>
 <td style="text-align: left;"><?php echo $code; ?></td>
 <td style="text-align: left;"><?php echo $name; ?></td>
 <td style="text-align: right"><?php echo $srate; ?></td>
 <td style="text-align: right"><?php echo $prate; ?></td>
 <td style="text-align: right"><?php echo $stock; ?></td>
</tr>

 <?php 
} 



}


?>
    </tbody>
  </table>
  <input type="hidden" id="barcode" name="barcode" value='<?php echo $bardid ?>'>
  <!-- <script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jQuery/jquery-1.8.2.min.js"></script> -->
  <script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
  <script>
  $('#example').dataTable( {
  "pageLength": 10
} );
   $('#example_filter input').addClass('product-search');
 
  </script>
