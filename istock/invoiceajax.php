<?php
session_start();
include('../config/database_connection.php');
if(empty($_SESSION['username'])&&(empty($_SESSION['branch']))) {
    ?><script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
   exit;
}
?>

<?php
$ddfrom = date("Y-m-d",strtotime($_POST['ddfrom']));

$ddto = date("Y-m-d",strtotime($_POST['ddto']));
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
?>
<script>
$(document).ready(function() {
    $('#dataTable').DataTable();
} );

</script>
<?php
$sql="SELECT istock.* , mst_item.name as itemname  FROM istock LEFT JOIN mst_item on istock.itemid=mst_item.id WHERE sdt BETWEEN '$ddfrom' AND '$ddto' 
 AND istock.brid='".$branch."' ORDER BY istock.id DESC";

$statement = $connect->prepare($sql);

if($statement->execute())
{
 $count = $statement->rowCount();

?>
<br><div class="table-responsive container" style="overflow-x: unset;" >
     
        <table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped" >
          <thead style="background-color: black; color: white">
          <tr>
                <th style="font-size: 11px">Date</th>
                <th style="font-size: 11px">Item Name</th>
                <th style="font-size: 11px;text-align: right;">QOH</th>
                <th style="font-size: 11px;text-align: right;">Mrp</th>
                <th style="font-size: 11px;text-align: right;">Pur.Rate</th>
                <th style="font-size: 11px;text-align: right;"> Sal.Rate</th>         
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
                <td><?php echo date('d-m-Y', strtotime($row['sdt'])); ?></td>
                <td><?php echo $row['itemname'] ?></td>
                <td style="text-align: right;"><?php echo $row['opqty'] ?></td>
                <td style="text-align: right;"><?php echo $row['mrp'] ?></td>
                <td style="text-align: right;"><?php echo $row['prate']?></td>
                <td style="text-align: right;"><?php echo $row['srate']?></td>
            <?php } ?>
            </tr>
             </tbody>
        
          <?php
        }
       
        if($count==0) 
{
echo '<tr><td colspan="14" style="text-align:center">No Data Found..</td></tr>';
}
}

 ?>
          </tbody>
        </table>
      </div>
<script>
  
function getsid()
 {

   var ddfrom = document.getElementById('dfrom').value;
   var ddto =  document.getElementById('dto').value;

   $.ajax({
    url: 'invoiceajax.php',
    type: 'post',
    data: {ddfrom: ddfrom , ddto: ddto},
    success: function(response){ 
    //alert(response);
    $('#result').html(response);
    alert(data);   
    }
    });

  }
</script>

                             
