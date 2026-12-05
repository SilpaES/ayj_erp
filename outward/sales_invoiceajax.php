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

<!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">-->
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



$sql="SELECT a2.gcap,etype,tigst,edate,entno,l.name as customer ,s.id,docno,netamt,tqty,docdiscamt,tamt,tdamt,rcvamt,balamt,e.username as employee from sal s LEFT JOIN accledger l ON s.acid=l.lid LEFT JOIN mst_user e ON s.usrid=e.userid LEFT join (select gcap,glist,gid from genopt where glist='etype') a2 ON s.etype=a2.gid WHERE doctype!='1' and edate BETWEEN '$ddfrom' AND '$ddto' and s.brid = '$branch' ". $con."ORDER BY id DESC";
//echo $sql;
//die();
$statement = $connect->prepare($sql);

if($statement->execute())
{
 $count = $statement->rowCount();



?>   

<br><div class="table-responsive container" style="overflow-x: unset;" id="mytable" >
     
        <table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped" >
          <thead>
          <tr>
            <th></th>
              <th style="font-size: 11px">Sl.No</th>
               <th style="font-size: 11px;width:100px;text-align:center;">Date</th>
              <th style="font-size: 11px"> Type</th>
              <th style="font-size: 11px"> Invoice No.</th>
              <th style="font-size: 11px"> Customer </th>
              <th style="text-align:right;font-size: 11px"> Net Amount</th>
              <th style="text-align:right;font-size: 11px">Qty</th>
              <th   style="text-align:right;font-size: 11px">Tax</th>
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
  $num=0;
$i=0;
            while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {
    $i++;
    $sqlfqty="SELECT sum(qty) as tqty FROM saldet where pid='".$row['id']."' ORDER BY id DESC";
//echo $sqlfqty;
//die();

$smt_sno = $connect->prepare("SELECT sprfx FROM `branch` where id='$branch '" );
$smt_sno->execute();
$rowsno = $smt_sno->fetch(PDO::FETCH_ASSOC);
$sprfx=$rowsno['sprfx'];

$statementfqty = $connect->prepare($sqlfqty);

if($statementfqty->execute())
{
    $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
    $tqty=$rowfqty['tqty'];
}
if($rowfqty['tqty']==0){
    $tqty=0;
    
}
if($row['etype'] == 42)
    $etype = "Tax";
elseif ($row['etype'] == 43)
   $etype = "Non Tax";
elseif ($row['etype'] == 44)
    $etype = "Pro-forma";
elseif ($row['etype'] == 553)
    $etype = "Declaration";
  elseif ($row['etype'] == 556)
    $etype = "Tax with Cess";
    ?>
           <tr>
               <td><input type="checkbox" name="vehicle"  id="<?php echo 'check1'.+$num; ?>"> </td>
                <td><?php echo $i ?></td>
                <?php
                $dt=explode("-",$row['edate']);
                $dd=$dt[2].'-'.$dt[1].'-'.$dt[0];  
                ?>
              <td><?php echo $dd ?>
              <input type="hidden" name="date" id="<?php echo 'date'.+$num; ?>" value="<?php echo $row['id']; ?>">

                


              </td>
              <td><?php echo $etype ?>
                  <input type="hidden" name="type" id="<?php echo 'type'.+$num; ?>" value="<?php echo $row['entno']; ?>">
              </td>
              <td><?php echo $row['entno'];?>
                  <input type="hidden" name="spr" id="<?php echo 'spr'.+$num; ?>" value="<?php echo $row['entno']; ?>">
              </td>
              <td><?php echo $row['customer']?>
                <input type="hidden" name="cust" id="<?php echo 'cust'.+$num; ?>" value="<?php echo $row['customer']; ?>">
              </td>
              <td style="text-align:right;"><?php echo $row['netamt']?>
                
                  <input type="hidden" name="netamt" id="<?php echo 'netamt'.+$num; ?>" value="<?php echo $row['netamt']; ?>">
              </td>
              <td style="text-align:right;"><?php echo $tqty; ?>
                
                  <input type="hidden" name="tqty" id="<?php echo 'tqty'.+$num; ?>" value="<?php echo $tqty; ?>">
              </td>
                <td style="text-align:right;"><?php echo $row['tigst']?>
                  
                    <input type="hidden" name="tigst" id="<?php echo 'tigst'.+$num; ?>" value="<?php echo $row['tigst']; ?>">
                </td>
              <td style="text-align:right;"><?php echo $row['tdamt']?>
                
                  <input type="hidden" name="tdamt" id="<?php echo 'tdamt'.+$num; ?>" value="<?php echo $row['tdamt']; ?>">
              </td>
               
              <td style="text-align:right;"><?php echo $row['tamt']?>
                
                  <input type="hidden" name="tamt" id="<?php echo 'tamt'.+$num; ?>" value="<?php echo $row['tamt']; ?>">
              </td>
             <td style="text-align:right;"><?php echo $row['rcvamt']?>
               
                 <input type="hidden" name="rcvamt" id="<?php echo 'rcvamt'.+$num; ?>" value="<?php echo $row['rcvamt']; ?>">
             </td>
             <td style="text-align:right;"><?php echo $row['balamt']?>
               
                 <input type="hidden" name="balamt" id="<?php echo 'balamt'.+$num; ?>" value="<?php echo $row['balamt']; ?>">
             </td>
           
             <td><?php echo $row['employee']?>
               
                 <input type="hidden" name="employee" id="<?php echo 'employee'.+$num; ?>" value="<?php echo $row['employee']; ?>">
             </td>
	<?php
							if($role_id==1)
							{
						
							    ?>
               <td  style="text-align:center; width: 5%;"><!--<a title="Edit sales invoice?" href="index.php?id=<?php echo $row['id'];?>&f=2">
               <button type="button" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button></a>-->
                
               <button type="button" onclick="clickpop(<?php echo $row['id']; ?>);" class="btn btn-primary btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></button>
            
            	<?php
							}
							else
							{
							?>
							  <td  style="text-align:center; width: 10%;"><!--<a title="Can't Update">
        <button type="button" class="btn btn-warning btn-xs" disabled><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button></a>-->
                
               <!--<button title="Can't Print" type="button" disabled class="btn btn-primary btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></button>-->
               <button type="button" onclick="clickpop(<?php echo $row['id']; ?>);" class="btn btn-primary btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></button>
            <button title="Can't Delete" type="button" disabled class="btn btn-danger btn-xs table-hight" onclick="">x</a>
            <?php
							}?>
							
            </tr>
            <!--onclick="sprint(<?php //echo $row['id']?>);">-->
          </tbody>
          <!-- The Modal -->

          <?php
          $num++;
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


<div id="printModal" class="modal">

  <!-- Modal content -->
  <div class="modal-content">
    <span class="close">&times;</span>
    <h3>Print format
    </h3>
    <hr>

    	<div class="row">
    		<div class="col-md-10 col-md-offset-2"><input type="radio" value="1" name="optradio" onclick="myFunction()">Slip</div>
    		<div class="col-md-10 col-md-offset-2"><input type="radio" value="2" name="optradio" checked onclick="myFunction1()">A4</div>
    	</div>
    	<div style="display: none;" id="test1">
        <div class="col-md-5 col-md-offset-2"><input type="checkbox" checked id="sales" value="21">Sales Invoice</div>
    		<div class="col-md-5 col-md-offset-2"><input type="checkbox" id="deliv" value="22">Delivery Note</div>
    		<div class="col-md-5 col-md-offset-2"><input type="checkbox" id="decl" value="23" onclick="deFunction();">
            Declaration Form </div>
           </div>
            <div class="col-md-5" id="test2">
    				<div class="col-md-12"><input type="checkbox" id="indiv" value="221">&nbsp;With DTDC</div><input type="checkbox" id="multi" style="display:none;" checked value="222">
    			
            </div>

    	

    	
        
	<br><br><br>

    <input type="text"  style="display: none;" name="printid" id="printid" value="" /><br>
    <input type="submit" name="ok" onclick="sprint();" id="ok" class="btn btn-primary btn-sm">
  
  </div>
  </div>

</div>

<script>
function myFunction() {
	document.getElementById("test1").style.display = "none"; 
  document.getElementById("test2").style.display = "none";
}
</script>
<script>
function myFunction1() {
	document.getElementById("test1").style.display = "block"; 
  document.getElementById("test2").style.display = "none"; 
}
function deFunction(){
  var checkBox = document.getElementById("decl");
  if (checkBox.checked == true){
   document.getElementById("test2").style.display = "block"; 
  } else {
     document.getElementById("test2").style.display = "none"; 
  }
}
$("#test1").show();
$("#test2").hide();
</script>



<script>
  function clickpop(invid){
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
        printWindow = window.open('/print/print.php?id='+id, '_blank');
        printWindow.print(); 
        //printWindow.close();
    }
    if(radioValue==2){
      if(document.getElementById('sales').checked==true)
      {
        printWindow = window.open('/print/print_sale.php?id='+id, '_blank');
        printWindow.print(); 
        //printWindow.close();
      }
      if(document.getElementById('deliv').checked==true)
      {
        printWindow = window.open('/print/delivery_note.php?id='+id, '_blank');
        printWindow.print(); 
        //printWindow.close();
      }
      if(document.getElementById('indiv').checked==true)
      {
      	document.getElementById('indiv').checked==false;
        printWindow = window.open('/print/individualitem.php?id='+id, '_blank');
        printWindow.print(); 
        //printWindow.close();

      }
      if(document.getElementById('decl').checked==true&&document.getElementById('indiv').checked==false)
      {
        printWindow = window.open('/print/multipleitem.php?id='+id, '_blank');
        printWindow.print(); 
        //printWindow.close();
      }
    }
}
function removeinv(id,inv){
    var r = confirm("Are you sure want to delete this Inv.No."+inv+"?");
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
           // alert("Record Not Deleted!");
            
        }
}

function getsid()
 {
   var ddfrom = document.getElementById('dfrom').value;
   var ddto =  document.getElementById('dto').value;
   var searchby =  document.getElementById('searchby').value;
 var searchby_value= document.getElementById('searchby_value').value;


   $.ajax({
    url: 'invoiceajax.php',
    type: 'post',
    data: {ddfrom: ddfrom , ddto: ddto,searchby:searchby,searchby_value:searchby_value},
    success: function(response){ 
//alert(response);
$('#result').html(response);
     
    }
  });
   
 }
</script>