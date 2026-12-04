<?php
session_start();
?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">

  <table id="example" class="example">
    <thead>
      <tr><th width="10%">Ref.No</th> <th>BarCode</th><th>Code</th> <th>Name </th> <th>Srate </th> <th>Mrp </th>  </tr> 
    </thead>
    <tbody>
<?php 
include('../config/database_connection.php');

$sql = "select id, barcode,cgstper,sgstper, code,name, mrp,srate,staxincl from mst_item";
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
 $prate = $row['mrp']; ?>
<tr onclick="fetchitem(<?php echo $id; ?>)">
<td> <?php echo $id; ?><input type="hidden" id="barcode" name="barcode" value="<?php echo $bardid; ?>" ></td>
 <td style="text-align: left;"><?php echo $barcode; ?></td>
 <td style="text-align: left;"><?php echo $code; ?></td>
 <td style="text-align: left;"><?php echo $name; ?></td>
 <td style="text-align: left"><?php echo $srate; ?></td>
 <td style="text-align: left"><?php echo $prate; ?></td>
</tr>

 <?php 
} 



}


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

<script language="javascript">
function fetchitem(id)
{
//alert(id);
 $.ajax({
    url: 'fetchone.php',
    type: 'post',
    data: {id:id},
    success: function(response){ 
    //alert(response);

$('#resultfetch').html(response);
$('#myModal').modal('hide');


     
    }
  });
   

}
</script>
