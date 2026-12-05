<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">

  <table id="example" class="example">
    <thead>
     <tr><th>Bill Type</th><th>Invoice No</th><th>Customer</th> <th>Net Amount </th> <th>Qty </th> <th>Taxable </th>  <th>Discount</th><th>total</th><th>Cash Received</th> <th>Balance</th><th>Employee</th></tr>
    </thead>
    <tbody>
<?php 
include('../config/database_connection.php');



$f_date = $_POST['f_date'];
$t_date = $_POST['t_date'];

// $sql = "select id, barcode, mrp,srate from mst_item where id = ".$vaiue;
$sql = "SELECT * FROM sal WHERE edate='2018-12-19'";
// $sql="SELECT sal.entno, saldet.irate, saldet.qty FROM sal INNER JOIN saldet ON sal.entno=sal.id;"
$statement = $connect->prepare($sql);

if($statement->execute())
{

     while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {


 $entno = $row['entno'];
 // $irate = $row['irate'];
 // $code = $row['code'];
 // $name = $row['name'];
 // $srate = $row['srate'];
 // $qty = $row['qty']; ?>
<tr>
<td> <?php echo $id; ?><input type="hidden" id="barcode" name="barcode" value="<?php echo $bardid; ?>" ></td>
 <td style="text-align: left;"><?php echo $entno; ?></td>
 <!-- <td style="text-align: left;"><?php echo $irate; ?></td> -->
 <!-- <td style="text-align: left;"><?php echo $qty; ?></td> -->
 <!-- <td style="text-align: left"><?php echo $srate; ?></td> -->
 <!-- <td style="text-align: left"><?php echo $prate; ?></td> -->
</tr>

 <?php 
} 



}

// $response .= "</table>";
// $response .= "</br>";
// $response .='<input type="hidden" id="barcode" name="barcode" value='. $bardid .'>';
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
