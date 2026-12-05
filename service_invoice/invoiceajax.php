<?php
session_start();
if(empty($_SESSION['username'])&&(empty($_SESSION['branch']))) {
    ?><script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
   //header('Location:../login.php');
   exit;
}
?>
 
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
 
  <?php
  session_start();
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
include('../config/database_connection.php');
$ddfrom = $_POST['ddfrom'];

$ddto = $_POST['ddto'];

$searchby_value=$_POST['searchby_value'];

$search='accledger.name'; //Customer Name


if(!empty($searchby_value))
{
$con=" AND($search LIKE '%$searchby_value%')";
}
else if(empty($searchby_value))
{
$con=" ";
}

$td= date("m/d/Y");

?>
                             
                             <script>


$(document).ready(function() {
    $('#dataTable').DataTable();
} );

</script>
<?php



$sql="SELECT serv.*,accledger.name as ledger, mst_item.name as item, mst_user.username as ename FROM `serv` LEFT JOIN accledger ON serv.acid=accledger.lid LEFT JOIN mst_item ON serv.itemid=mst_item.id LEFT JOIN mst_user ON serv.usrid=mst_user.userid  WHERE edate BETWEEN '$ddfrom' AND '$ddto' and serv.brid = '$branch' ". $con." ORDER BY id DESC";

$statement = $connect->prepare($sql);

if($statement->execute())
{
 $count = $statement->rowCount();



?>   

<br><div class="table-responsive container" style="overflow-x: unset;" >
     
        <table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped" >
          <thead>
          <tr>
              <th style="font-size: 11px">Sl.No</th>
               <th style="font-size: 11px;width:100px;text-align:center;">Date</th>
              <th style="font-size: 11px"> Job No.</th>
              <th style="font-size: 11px"> Customer </th>
              <th style="text-align:right;font-size: 11px">Qty</th>
              <th style="text-align:right;font-size: 11px"> Net Amount</th>
                <th style="font-size: 11px" >Enter By</th>
             <th style="font-size: 11px">Action</th>

            </tr>
          </thead>
          <tbody>

            <?php 
if($count>0){
$i=0;
            while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {
    $i++;
?>

    <tr>
                <td><?php echo $i ?></td>
                <?php
                $dt=explode("-",$row['edate']);
                
              $dd=$dt[2].'-'.$dt[1].'-'.$dt[0];  
                
                ?>
                <td><?php echo $dd ?></td>
              <td><?php echo $row['entno'];?></td>
              <td><?php echo $row['ledger']?></td> 
              <td style="text-align:right;"><?php echo $row['tqty']; ?></td>
              <td style="text-align:right;"><?php echo $row['netamt']?></td>
             
              <td><?php echo $row['ename']?></td>
<td>
<a href="index.php?id=<?php echo $row['id']; ?>"><button type="button" class="btn btn-warning btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button></a>

  <button type="button" onclick="clickpop(<?php echo $row['id']; ?>);" class="btn btn-primary btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></button>
<button type="button" onclick="removeinv(<?php echo $row['id']; ?>);" class="btn btn-danger btn-xs" > <i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button></td>
							
            </tr>
          </tbody>
          <!-- The Modal -->

          <?php
        }
      }}
if($count==0) 
{
echo '<tr><td colspan="14" style="text-align:center">No Data Found..</td></tr>';
}
      ?>
          </tbody>
        </table>
      </div>


       <style>

/* The Modal (background) */
.modal {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: 100px; /* Location of the box */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content */
.modal-content {
  background-color: #fefefe;
  margin: auto;
  /*padding: 20px;*/
  border: 1px solid #888;
  width: 30%;
  font-size: 14px;
  float: center;
}

.printclass{
  padding-left: 50px;
}

/* The Close Button */
.close {
  color: #aaaaaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
  padding: 10px;
}

.close:hover,
.close:focus {
  color: #000;
  text-decoration: none;
  cursor: pointer;
}
h3{
  text-align: center;
}
#ok{

  float:center;
  margin-bottom:20px;
  margin-left:75%;
}
</style>
<script>

function getsid()
 {
 
   var ddfrom = document.getElementById('dfrom').value;
   var ddto =  document.getElementById('dto').value;
 var searchby_value= document.getElementById('searchby_value').value;


   $.ajax({
    url: 'invoiceajax.php',
    type: 'post',
    data: {ddfrom: ddfrom , ddto: ddto,searchby_value:searchby_value},
    success: function(response){ 
$('#result').html(response);
 }


</script>
<script type="text/javascript">
  function clickpop(invid){
  printWindow = window.open('print.php?id='+invid, '_blank');
        printWindow.print();  
}

function removeinv(id){
    var r = confirm("Are you sure want to delete ?");
    if (r == true) {
     $.ajax({
    url: 'removeinv.php',
    type: 'post',
    data: {id: id},
    success: function(response){ 
        if(response==1){
            alert("Record Deleted Successfully");
            getsid();
        }
   
        
}
});
}
else{
          alert("Record Not Deleted!");
            
        }
}

</script>