<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
  
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<style>
#datatablevend_length
{
  float:right;
}
#datatablevend_filter
{
  float: left;
}
</style>
     
<script>
$(document).ready(function(){
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>


  <table id="datatablevend" class="table table-hover">
    <thead>
      <tr> 
        <th>No </th> 
        <th>Code</th> 
        <th>Ledger </th> 
        <th>Contact&nbsp;No </th> 
        <th>Address </th> 
        <th>GSTNO </th> 
        <th>Interest </th> 
        <th>Discount% </th>
    </tr></thead> 
    <tbody id='myTable'>

<?php
 include('database_connection.php');
$vaiue = $_POST['userid'];
//$bardid = $_POST['barid'];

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

if($vaiue=="")
{
  $sql = "select lid, code,name , branch_id, phoneno , address ,GSTno,intper,discper from accledger where branch_id='".$branch."' ORDER BY name ASC";
}
else
{
$sql = "select lid, code,name , branch_id, phoneno , address ,GSTno,intper,discper from accledger where name like '$vaiue%' AND branch_id='".$branch."' ORDER BY name ASC";
}
//echo $sql;

$statement = $connect->prepare($sql);

if($statement->execute())
{


while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {


  $id1 = $row['lid'];
 $code = $row['code'];
 $name = $row['name'];
 $phone = $row['phoneno'];
 $address = $row['address'];
$gstno = $row['GSTno'];
$interest = $row['intper'];
$discper = $row['discper'];
?>
<tr>
<td style="width:10%"> <?php echo $id1; ?></td>
 <td style="text-align: left;width: 10%"><?php echo $code; ?></td>
 <td style="text-align: left;width: 20%"><?php echo $name; ?></td>
 <td style="text-align: left;width: 10%"><?php echo $phone; ?></td>
 <td style="text-align: justify;width: 20%"><?php echo $address; ?></td>
 <td style="text-align: left;width: 10%"><?php echo $gstno; ?></td>
  <td style="text-align: left;width: 10%"><?php echo $interest; ?></td>
    <td style="text-align: left;width: 10%"><?php echo $discper; ?></td>
</tr>

 <?php 
} 



}


?>

 </tbody>
  </table>
  </body>
  
  
  <script>
  $('#datatablevend').dataTable( {
    "order": false,
  "pageLength": 10
} );
$('#datatablevend_filter input').addClass('customer-search');
</script>
