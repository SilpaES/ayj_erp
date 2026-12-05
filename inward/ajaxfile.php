<?php
session_start();
 if($_SESSION['role_id']==1)
   {
       $branch=$_SESSION['selbranch'] ;
   }
   else
   {

$branch=$_SESSION['branch'] ;
}
?>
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

  <table id="example" class="example">
    <thead>
      <tr><th width="10%">Ref.No</th> <th>BarCode</th><th>Code</th> <th>Name </th> <th>Pur Rate </th> <th>Prod Cost  </th> <th>MRP </th><th>Q.O.H </th>  </tr> 
    </thead>
    <tbody>
<?php 
include('../config/database_connection.php');



$vaiue = $_POST['userid'];
$bardid = $_POST['barid'];

// $sql = "select id, barcode, mrp,srate from mst_item where id = ".$vaiue;
$sql = "select id, barcode,cgstper,sgstper, code,name, mrp,prate,srate,staxincl,qoh from mst_item where branch_id='$branch'";
$statement = $connect->prepare($sql);

if($statement->execute())
{

     while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {


 $id = $row['id'];
 $barcode = $row['barcode'];
 $code = $row['code'];
 $name = $row['name'];
   $prate = $row['prate'];
 $srate = $row['srate'];

 $mrp = $row['mrp'];
  $qoh = $row['qoh'];?>
<tr>
<td> <?php echo $id; ?><input type="hidden" id="barcode" name="barcode" value="<?php echo $bardid; ?>" ></td>
 <td style="text-align: left;"><?php echo $barcode; ?></td>
 <td style="text-align: left;"><?php echo $code; ?></td>
 <td style="text-align: left;"><?php echo $name; ?></td>
 <td style="text-align: right"><?php echo $prate; ?></td>
 <td style="text-align: right"><?php echo $srate; ?></td>
 
 <td style="text-align: right"><?php echo $mrp; ?></td>
  <td style="text-align: right"><?php echo $qoh; ?></td>
</tr>

 <?php 
} 



}

// $response .= "</table>";
// $response .= "</br>";
$response .='<input type="hidden" id="barcode" name="barcode" value='. $bardid .'>';
echo $response;
// exit;

?>
    </tbody>
  </table>
  <!-- <script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jQuery/jquery-1.8.2.min.js"></script> -->
  <script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
  <script>
  $('#example').dataTable( {
  "pageLength": 15
} );
  </script>
