    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>
<link rel="stylesheet" href="bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="custom-style.css"> 
<!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">-->
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
<script src="../dist/datatable/jquery.dataTables.min.js"></script>
    <script src="../dist/datatable/angular-datatables.min.js"></script>
    <script src="../dist/datatable/bootstrap.min.js"></script>
    <link rel="stylesheet" href="../dist/datatable/bootstrap.min.css">
    <link rel="stylesheet" href="../dist/datatable/datatables.bootstrap.css">
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
     <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
 
  <?php
  session_start();
  
include('../config/database_connection.php');
$ddfrom1 = $_POST['ddfrom'];
$ddfrom2=explode("-",$ddfrom1);
$ddfrom=$ddfrom2[2].'-'.$ddfrom2[1].'-'.$ddfrom2[0];
$ddto1 = $_POST['ddto'];
$ddto2=explode("-",$ddto1 );
$ddto=$ddto2[2].'-'.$ddto2[1].'-'.$ddto2[0];
$searchby=$_POST['searchby'];
$searchby_value=$_POST['searchby_value'];
if($searchby=='1')
{
$search='gcap'; //bill type
}
if($searchby=='2')
{
$search='entno'; //Invoice Number
}if($searchby=='3')
{
$search='l.name'; //Customer Name
}
if($searchby=='4')
{
$search='e.ename'; //Employee Name
}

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



$sql="SELECT a2.gcap,etype,edate,entno,l.name as customer ,id,netamt,tqty,docdiscamt,tamt,tdamt,rcvamt,balamt,e.ename as employee from sal s LEFT JOIN accledger l ON s.acid=l.lid LEFT JOIN emp e ON s.empid=e.emp_id LEFT join (select gcap,glist,gid from genopt where glist='etype') a2 ON s.etype=a2.gid WHERE doctype!='1' and edate BETWEEN '$ddfrom' AND '$ddto' ". $con."ORDER BY id DESC";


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
              <th style="font-size: 11px"> Type</th>
              <th style="font-size: 11px"> Invoice No.</th>
              <th style="font-size: 11px"> Customer </th>
              <th style="text-align:right;font-size: 11px"> Net Amount</th>
              <th style="text-align:right;font-size: 11px">Qty</th>
              <th   style="text-align:right;font-size: 11px">Taxable</th>
              <th  style="text-align:right;font-size: 11px">Discount</th>
            
              <th style="text-align:right;font-size: 11px">Total Amount</th>
                <th style="text-align:right;font-size: 11px">Cash Received</th>
              
              <th style="text-align:right;font-size: 11px">Balance</th>
                <th style="font-size: 11px" >Employee</th>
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
if($row['etype'] == 42)
    $etype = "Tax";
elseif ($row['etype'] == 43)
   $etype = "Non Tax";
elseif ($row['etype'] == 44)
    $etype = "Pro-forma";

    ?>
           <tr>
                <td><?php echo $i ?></td>
                <?php
                $dt=explode("-",$row['edate']);
                
              $dd=$dt[2].'-'.$dt[1].'-'.$dt[0];  
                
                ?>
                <td><?php echo $dd ?></td>
              <td><?php echo $etype ?></td>
              <td><?php echo $row['entno']?></td>
              <td><?php echo $row['customer']?></td>
              <td style="text-align:right;"><?php echo $row['netamt']?></td>
              <td style="text-align:right;"><?php echo $row['tqty']?></td>
                <td style="text-align:right;"><?php echo $row['tigst']?></td>
              <td style="text-align:right;"><?php echo $row['tdamt']?></td>
               
              <td style="text-align:right;"><?php echo $row['tamt']?></td>
             <td style="text-align:right;"><?php echo $row['rcvamt']?></td>
             <td style="text-align:right;"><?php echo $row['balamt']?></td>
           
             <td><?php echo $row['employee']?></td>
<td  style="text-align:center"><a title="Delete sales invoice?" href="deletesalesinvoice.php?id=<?php echo $row['id']?>" id="del" onclick="return confirm('Are you sure you want to delete this item?');" ><button type="button" id="del" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button></a>
               <a title="Edit sales invoice?" href="editsalesinvoice.php?id=<?php echo $row['id']?>"><button type="button" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button></a>

               <button type="button" onclick="clickpop(<?php echo $row['id']; ?>);" class="btn btn-primary btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></button>
            </tr>
            <!--onclick="sprint(<?php //echo $row['id']?>);">-->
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
  margin-left:55%;
}
</style>


<div id="printModal" class="modal">

  <!-- Modal content -->
  <div class="modal-content">
    <span class="close">&times;</span>
    <h3>Print format
    </h3>
    <hr>
    <div class="printclass">
    <label class="radio-inline"><input type="radio" value="1" name="optradio" checked>Slip</label>
<label class="radio-inline"><input type="radio" value="2" name="optradio">A4</label><br><br>
    <label class="checkbox-inline"><input type="checkbox" checked="true" value="1">Preview</label><br><br>
    <input type="hidden" name="printid" id="printid" value="" />
    <input type="submit" name="ok" onclick="sprint();" id="ok" class="btn btn-primary btn-sm">
  </div>
  </div>

</div>



<script>
  function clickpop(invid){
    //alert(invid);
   document.getElementById('printModal').id = 'printModal_'+invid;
  
// Get the modal
var modal = document.getElementById('printModal_'+invid);
modal.style.display = "block";
// Get the button that opens the modal
//var btn = document.getElementById("printBtn_"+invid);
document.getElementById('printid').value= invid;
document.getElementById('printModal_'+invid).id = 'printModal';
}
// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks the button, open the modal 

// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}
var modal = document.getElementById('printModal');
// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
$(document).on('keyup',function(e){
  
  if(e.keyCode==115){

   sprint();
  }

});
function sprint(){
  var id=document.getElementById('printid').value;
  //alert(id);
  var radioValue = $("input[name='optradio']:checked").val();
  //alert(radioValue);
if(radioValue==1)
    {
      window.open('/testinvoice/print.php?id='+id, '_blank');
    }
if(radioValue==2){
window.open('/testinvoice/print_sale.php?id='+id, '_blank');
}
}

$(document).ready(function(){
  $("#del").click(function(){
      alert("test");
    if (!confirm("Do you want to delete")){
      return false;
    }
  });
});


</script>