
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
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

<?php
 include('database_connection.php');
$vaiue = $_POST['userid'];
$idx = $_POST['idx'];
?>
  <table id="datatablevend" class="example">
      <br><br>
      <input type="hidden" value="<?php echo $idx ?>" id="idx">
    <thead><tr> <th > </th> <th>Code </th> <th>Name </th> <th>Contact No </th> <th>Address </th> <th>GSTNO </th> <th>Interest </th> <th>discount% </th></tr></thead> 
    <tbody id='myTable'>

<?php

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



$sql = "select lid, code,name , phoneno , address ,GSTno,intper,discper from accledger where accgroupid = '20' OR accgroupid = '21' OR lid = '18' ORDER BY lid DESC";
//echo $sql;

$statement = $connect->prepare($sql);

if($statement->execute())
{

// $response ='<input class="form-control" id="myInput" type="text" placeholder="Search..">';

// $response .= "<br><br>";
// $response .= "<table border='0'  id='datatablevend' class='table table-bordered' width='80%'>";
// $response .= "<thead><tr> <th > </th> <th>AcCode</th> <th>Name </th> <th>Contact No </th> <th>Address </th> <th>GSTNO </th> <th>Interest </th></tr></thead> <tbody id='myTable'>";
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
<td> <?php echo $id1; ?></td>
 <td style="text-align: left;"><?php echo $code; ?></td>
 <td style="text-align: left;"><?php echo $name; ?></td>
 <td style="text-align: left;"><?php echo $phone; ?></td>
 <td style="text-align: left"><?php echo $address; ?></td>
 <td style="text-align: left"><?php echo $gstno; ?></td>
  <td style="text-align: left"><?php echo $interest; ?></td>
    <td style="text-align: left"><?php echo $discper; ?></td>
</tr>

 <?php 
} 



}


?>

 </tbody>
  </table>
  </body>
  <!-- <script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jQuery/jquery-1.8.2.min.js"></script> -->
  <script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
  
  <script>
  $('#datatablevend').dataTable( {
    "order": false,
  "pageLength": 15
} );
</script>
<script type="text/javascript">
$(document).keydown(function(e) {
   if (e.keyCode == 27) {
var ok = confirm("Close the current tab ?");
    if(ok==true)
    {
    
      window.close ();
      }
    }
    });
  
  </script>
