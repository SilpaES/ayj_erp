<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">

  <table id="example" class="example">
    <thead>
      <tr><th width="10%">Ref.No</th> <th>BarCode</th><th>Code</th> <th>Name </th> <th class="text-right">Product Rate </th> <th class="text-right">MRP </th> <th class="text-right">Q.O.H </th> </tr> 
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
$salesinvoice_id = $_POST['salesinvoice_id'];

  $query_sales_pid = "select * from saldet where pid = '$salesinvoice_id' AND brid = '$branch' ";
    $statement_sales_pid = $connect->prepare($query_sales_pid);
    $statement_sales_pid->execute();
    while($fetch_sales_pid = $statement_sales_pid->fetch(PDO::FETCH_ASSOC))
    {
      $saldet_barcode = $fetch_sales_pid['ibarcode'];
      $saldet_qty = $fetch_sales_pid['qty'];
      //Query to retrieve salretdet table quantity from salretdet table id
      $salret_qty = "select sum(qty) as qty from salretdet where ibarcode='$saldet_barcode' AND salid = '$salesinvoice_id' AND brid = '$branch'";
      $statement_salret_qty = $connect->prepare($salret_qty);
      $statement_salret_qty->execute();
      $fetch_salret_qty= $statement_salret_qty->fetch(PDO::FETCH_ASSOC);
      $saldet_qty = $fetch_sales_pid['qty']- $fetch_salret_qty['qty'];

      $sql = "select id, barcode,cgstper,sgstper,code,name, mrp,srate,staxincl,qoh from mst_item where barcode='".$fetch_sales_pid['ibarcode']."' AND branch_id = '$branch' ";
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
         

         ?>
         <tr>
          <td><?php echo $id; ?><input type="hidden" id="barcode" name="barcode" value="<?php echo $bardid; ?>" ></td>
          <td style="text-align: left;"><?php echo $barcode; ?></td>
          <td style="text-align: left;"><?php echo $code; ?></td>
          <td style="text-align: left;"><?php echo $name; ?></td>
          <td style="text-align: right;"><?php echo $saldet_qty; ?></td>
          <td style="text-align: right"><?php echo $srate; ?></td>
         
        </tr>

        <?php 
      } 

    }

  }
  $response ='<input type="hidden" id="barcode" name="barcode" value='. $bardid .'>';
  echo $response;
  ?>
</tbody>
</table>
<script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
<script>
  $('#example').dataTable( {
    "pageLength": 15
  } );
</script>