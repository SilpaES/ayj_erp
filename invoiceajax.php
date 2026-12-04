<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
 <script type="text/javascript" src='https://cdn.jsdelivr.net/sweetalert2/6.3.8/sweetalert2.min.js'></script>
    <link media="screen" rel="stylesheet" href='https://cdn.jsdelivr.net/sweetalert2/6.3.8/sweetalert2.min.css' />
 
  <?php
  session_start();
  $role_id=$_SESSION['role_id'];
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



$sql="SELECT a2.gcap,etype,docno,docdt,tigst,edate,entno,l.name as customer ,id,netamt,tqty,docdiscamt,tamt,tdamt,balamt,e.ename as employee,rcppayid from pur s LEFT JOIN accledger l ON s.acid=l.lid LEFT JOIN emp e ON s.empid=e.emp_id LEFT join (select gcap,glist,gid from genopt where glist='etype') a2 ON s.etype=a2.gid WHERE  (edate BETWEEN '$ddfrom' AND '$ddto' ". $con." ) ORDER BY id DESC";
//echo $sql;
//exit;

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
              <th style="font-size: 11px"> Entry No.</th>
              <th style="font-size: 11px"> Customer </th>
              <th style="text-align:right;font-size: 11px"> Doc No</th>
              <th style="text-align:right;font-size: 11px">Doc Dt</th>
           <th style="text-align:right;font-size: 11px">Qty</th>
              <th   style="text-align:right;font-size: 11px">Tax</th>
              <th  style="text-align:right;font-size: 11px">Discount</th>
            
              <th style="text-align:right;font-size: 11px">Net Amount</th>
            <th style="text-align:right;font-size: 11px">Trans No</th>

               <th style="font-size: 11px" >Action</th>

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
              <td><?php echo $row['docno']?></td>
              <td><?php echo $row['docdt']?></td>
               <td style="text-align:right;"><?php echo $row['tqty']?></td>
               <td style="text-align:right;"><?php echo $row['tigst']?></td>
                <td style="text-align:right;"><?php echo $row['tdamt']?></td>
              <td style="text-align:right;"><?php echo $row['netamt']?></td>
             
        <td><?php echo $row['transno']?></td>
             <!--  <td style="text-align:right;"><?php echo $row['rcvamt']?></td>
            <td style="text-align:right;"><?php echo $row['balamt']?></td>
           
            <td><?php echo $row['employee']?></td>-->
               	<?php
        if($role_id==1)
        {
      
            ?>
               <td  style="text-align:center; width: 15%;">
                <?php if($row['rcppayid']==0 AND $row['netamt']>0){?>
               <button type="button" onclick="receipt_voucher(<?php echo $row['id']; ?>);" class="btn btn-warning btn-sm" id="printBtn_<?php echo $i; ?>" title="Payment Voucher"> <i class="fa fa-inr" aria-hidden="true"></i></button>
               <a title="Edit sales invoice?" href="index.php?id=<?php echo $row['id'];?>">
               <button type="button" class="btn btn-info btn-sm" ><i class="fa fa-pencil" aria-hidden="true"></i></button></a>
              <?php }  else
                {
    
if($row['docclr']==0 AND $row['netamt']>0)
{
                ?>
                <button type="button" onclick="receipt_voucher_update(<?php echo $row['id']; ?>);" class="btn btn-success btn-sm" id="printBtn_<?php echo $i; ?>" title="Update Voucher"> <i class="fa fa-inr" aria-hidden="true"></i></button>
                <?php
            }
            else if($row['netamt']==0)
              {
                ?>
                <button type="button" class="btn btn-default btn-sm" id="printBtn_<?php echo $i; ?>" style="display: none;" title="Disabled" disabled > <i class="fa fa-inr" aria-hidden="true"></i></button>
                <?php
              }
                else
                {
                	?>
                	<button type="button" class="btn btn-default btn-sm" id="printBtn_<?php echo $i; ?>" title="Disabled" disabled> <i class="fa fa-inr" aria-hidden="true"></i></button>
                	<?php
                }
                ?>

                 <a title="Unable to Update"><button type="button" class="btn btn-info btn-sm" disabled="disabled"><i class="fa fa-pencil" aria-hidden="true"></i></button></a>
              <?php }?>
               
                
               <button type="button" onclick="clickpop(<?php echo $row['id']; ?>);" class="btn btn-primary btn-sm" id="printBtn_<?php echo $i; ?>" title="Print Invoice"> <i class="fa fa-print" aria-hidden="true" ></i></button>
             <button type="button" onclick="removeinv(<?php echo $row['id'] ?>,<?php echo $row['entno']?>);" class="btn btn-danger btn-sm" title="Delete Invoice?" > <i class="fa fa-trash" aria-hidden="true"></i></button>
              <?php
              }
              else
              {
                
              ?>
            	<td  style="text-align:center; width: 10%;"><a title="Edit sales invoice?" href="index.php?id=<?php echo $row['id'];?>">
               <button type="button" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button></a>
                
               <button type="button" onclick="clickpop(<?php echo $row['id']; ?>);" class="btn btn-primary btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></button>
               <button type="button" onclick="removeinv(<?php echo $row['id'] ?>,<?php echo $row['entno']?>);" class="btn btn-danger btn-xs" title="Delete Invoice?"  disabled> <i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button>
                <?php
              }?>
              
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
.modal-contents
{
min-height: 92%;
}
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
        <div class="col-md-10 col-md-offset-2"><input type="radio" value="1" name="optradio" checked onclick="myFunction()">Slip</div>
        <div class="col-md-10 col-md-offset-2"><input type="radio" value="2" name="optradio" onclick="myFunction1()">A4</div>
      </div>
      <div class="row" style="display: none;" id="test1">
        <div class="col-md-9 col-md-offset-3"><input type="checkbox" id="sales" value="21">Sales Invoice</div>
        <div class="col-md-9 col-md-offset-3"><input type="checkbox" id="deliv" value="22">Delivery Note</div>
        <div class="col-md-9 col-md-offset-3"><input type="checkbox" id="decl" value="23" onclick="deFunction();">
            Declaration Form </div>
           </div>
            <div class="col-md-9 col-md-offset-3" id="test2">
              <div class="row" >
            <div class="col-md-8 col-md-offset-1"><input type="checkbox" id="indiv" value="221">Individual</div>
            <div class="col-md-8 col-md-offset-1"><input type="checkbox" id="multi" value="222">Multiple</div>
          </div>
            </div>

        <div class="col-md-10 col-md-offset-2"><input type="checkbox" value="1">Preview</div>

      

      
        
  <br><br>

    <input type="hidden" name="printid" id="printid" value="" />
    <input type="submit" name="ok" onclick="sprint();" id="ok" class="btn btn-primary btn-sm">
  
  </div>
  </div>

</div>
<div id="osModal" class="modals">
  <!-- Modal content -->
  <div class="modal-contents" style="max-width: 45%; margin-top: -70px;">
     <span class="close" name="close" onclick="closecust();">&times;</span>
   <label style="text-align: left">Payment To :
    <span id="customer" style="color: red"></span></label>

<label style="text-align: right; display: none; font-size: 9px; color: green; margin-bottom:-10px;" id="recent_voucher">
  Last voucher No:
<span id="last_voucher_no"></span><br>
Amt Received
<span id="received_amt"></span></span>
</label>
      <input type="hidden" name="acid" id="accid">
      <div class="form-group col-md-12">
            <div class="col-md-2">
     Entry#:</div>
      <div class="col-md-4">
     <input type="text" name="entryno" id="entryno" class="form-control" readonly />
   </div>
   <div class="col-md-2">
     Date :
 </div>
   <div class="col-md-4">
     <input type="text" name="today" id="today" class="form-control" value="<?php echo date("d-m-Y"); ?>" />
   </div>
 </div>
   <div class="form-group col-md-12">
            <div class="col-md-6">
              <input type="hidden" name="acid" id="accid">
              Inv. No:
     <input type="text" name="invno" id="invno" class="form-control" readonly />
   </div>
   <div class="col-md-6">
     Amount :
     <input type="text" name="amount1" id="amount1" class="form-control" style="text-align: right" readonly />
   </div>
 </div>
 <div class="form-group col-md-12">
            <div class="col-md-6">
             Paymode :
    <br>
   <input type="radio"  id="cash" value="cash" name="paymode" onclick="receipt_voucher_bycash()"/>&nbsp;&nbsp; Cash&ensp; &ensp; &ensp; 
  <input type="radio" id="cheque" name="paymode" value="cheque" onclick="load_BankDetails()"/>&nbsp; Cheque<br>
   </div>
   <div class="col-md-4">
      Amount Received
     <input type="text" name="amount2" id="amount2" class="form-control" style="text-align: right" onkeyup="Max_Amount()" /></div>
        <div class="col-md-2">
      Balance<input type="text" name="bal"  class="form-control" id="bal" style="text-align: right" readonly></span>
   </div>
 </div>
 <div>
  <br>
  <div class="row">
    <div class="form-group col-md-12">
       <div class="col-md-3">
  <label style="text-align: left">Bank Details </label>
  </div>
  <div class="col-md-4">
  
</div>
   <div class="col-md-5">
    <input type="checkbox"  id="clramt" value="clramt" name="clramt"/>&nbsp;Clear Amount
</div>
 
</div>
</div>
  <div style="background-color: lightblue; width: 100%; height: 230px;">
     <div class="form-group col-md-12" style="background-color: lightblue;">
            <div class="col-md-6" style="background-color: lightblue;">
             Cheque Date :
    <br>
   <input type="text"  id="cheq_date" name="cheq_date" class="form-control" />
   </div>
   <div class="col-md-6" style="background-color: lightblue;">
     Cheque No :
     <input type="text" name="cheq_no" id="cheq_no" placeholder="Cheque No."  class="form-control" style="text-transform: uppercase;" />
   </div>
 </div>
 <div class="form-group col-md-12" style="background-color: lightblue;">
            <div class="col-md-5" style="background-color: lightblue;" id="demo">
             Bank :
    <br>
     <input type="hidden" name="banknameid" id="banknameid" placeholder="New Bank"  class="form-control" style="text-decoration: capitalize;"/>
   <input type="text" name="bankname" id="bankname" placeholder="New Bank"  class="form-control" style="text-decoration: capitalize;" />
  <select name="bank" id="bank"  
                     class="form-control" onclick="getBank()" selected="selected">
                    <option value="0">---Choose Your Bank--- </option>
                    <?php
                     $query = "SELECT * FROM `accledger` where accgroupid=5 ORDER BY name Asc";

$statement = $connect->prepare($query);

if($statement->execute())

{

  while($row = $statement->fetch(PDO::FETCH_ASSOC))

  {?>

    <option value="<?php echo $row['lid']; ?>"><?php echo $row['name']; ?></option>

<?php }

}
?>
                
                  </select> </div>
   <div class="col-md-1" style="background-color: lightblue;">
    <br>
    <button type="button" name="new_bank" id="new_bank" class="btn btn-success btn-sm" onclick="insertnewbank()">
      <i class="glyphicon glyphicon-ok"></i></button>
   <input type="button" name="plus" id="plus" class="btn btn-primary btn-sm" value="+" onclick="bankinsert()" ></div>

   <div class="col-md-6" style="background-color: lightblue;">
     A/c No. :
    <br>
  <input type="text" class="form-control" placeholder="Account Number"  id="accnumber" name="accnumber" style="text-transform: uppercase;"  />
  
   </div>
 </div>
 <div class="form-group col-md-12" style="background-color: lightblue;">
            <div class="col-md-6" style="background-color: lightblue;">
         Bank Branch :
   <input type="text" class="form-control" placeholder="Bank Branch" id="branch" name="branch"  />
   </div>
   <div class="col-md-6" style="background-color: lightblue;">
   IFSC Code
    <input   class="form-control text1" placeholder="IFSC Code" id="ifsc" name="ifsc" style="text-transform: uppercase;"  type="text"  onkeypress="return IsAlphaNumeric(event);" ondrop="return false;" onpaste="return false;" style="text-transform: uppercase;"  />
   </div>
 </div>
</div>
<input type="hidden" name="invid" id="invid" class="form-control" style="width: 83%" />  
<br>
<div class="row">
 <div class="form-group col-md-12">
            <div class="col-md-8">
            </div>
             <div class="col-md-1">
           <button style="float: right; margin-top: -5px;" type="button" class="btn btn-danger btn-sm" id="voucher_print" name="voucher_print"  onclick="voucher_showprint()">
    Print </button>
   </div><div class="col-md-1"></div>
     <div class="col-md-1">
            <button style="float: right; margin-top: -5px;"  type="button" class="btn btn-info btn-sm" id="insert_voucher" name="insert_voucher"  onclick="voucher_save()">
     Save</button></div>
   </div>
 </div>
</div>
<!--End Of payment voucher popup-->
<script>
  function myFunction() {
  document.getElementById("test1").style.display = "none"; 
  document.getElementById("test2").style.display = "none";
}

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
$("#test2").hide();

$(function() {
  var currentYear = (new Date).getFullYear();
  var currentMonth = (new Date).getMonth();
  var currentDay = (new Date).getDate();

  $("#cheq_date").datepicker({
    dateFormat: 'dd-mm-yy',
    minDate: new Date(currentYear, currentMonth, currentDay)
  });
 
  });
function Max_Amount()
{
  var value=document.getElementById("invid").value;
   $.ajax({
  url: 'fetch_totamt.php',
  type: 'post',
  data: {invid: value},
  success: function(response){ 
   if(response!=0)
   {
    var recamt = document.getElementById('amount1').value;
    var amount1=recamt-response;
   }
   else
   {
var amount1 = document.getElementById('amount1').value;
   }
var amount2 = document.getElementById('amount2').value;
if(parseInt(amount2)>parseInt(amount1))
{
document.getElementById('amount2').value= amount1;
}
var amount2 = document.getElementById('amount2').value;
var amount = (parseFloat(amount1-amount2)).toFixed(2);
$('#bal').val(parseFloat(amount).toFixed(2));
  }
     }); 
   
}

  function receipt_voucher(value)
  {

    var modal = document.getElementById('osModal');
    modal.style.display = "block";
    document.getElementById('new_bank').style.display="none";
    document.getElementById('bankname').style.display="none";
     document.getElementById('bank').style.display="block";
    document.getElementById('plus').style.display="block";
    document.getElementById('voucher_print').style.display="none";
    $.ajax({
  url: 'receipt_voucher.php',
  type: 'post',
  data: {invid: value},
  success: function(response){
    var obj = JSON.parse(response);
  console.log(obj);
document.getElementById('cash').checked=true; 
document.getElementById('entryno').value = obj['entryno'];
var str = obj['edate'];
var res = str.split("-");
str=res[2]+"-"+res[1]+"-"+res[0];
$("#today").datepicker({
    dateFormat: 'dd-mm-yy',
    minDate: str
  });
document.getElementById('invid').value = obj['invid'];     
document.getElementById('invno').value = obj['entno'];
document.getElementById('accid').value = obj['acid'];
document.getElementById('amount1').value = obj['netamt'];
document.getElementById('amount2').value = obj['netamt'];
var amount1 = document.getElementById('amount1').value;
var amount2 = document.getElementById('amount2').value;
var amount = (parseFloat(amount1-amount2)).toFixed(2);
$('#bal').val(parseFloat(amount).toFixed(2));
$('#customer').html(obj['customer']);
 if(document.getElementById('cash').checked==true)
    {
      var paymode = "cash";
    }
     if(document.getElementById('cheque').checked==true)
    {
      var paymode = "cheque";
    }
  
if(paymode=="cash")
{
  document.getElementById("cheq_date").readOnly = true;
  document.getElementById("cheq_no").readOnly = true;
  document.getElementById("bank").disabled = true;
   document.getElementById("plus").disabled = true;
  document.getElementById("accnumber").readOnly = true;
  document.getElementById("branch").readOnly = true;
  document.getElementById("ifsc").readOnly = true;
}
else
{
  load_BankDetails();
}
}
});  
  }
  function receipt_voucher_update(value)
  {
    var modal = document.getElementById('osModal');
    modal.style.display = "block";
    document.getElementById('new_bank').style.display="none";
    document.getElementById('bankname').style.display="none";
    document.getElementById('bank').style.display="block";
    document.getElementById('plus').style.display="block";
    document.getElementById('voucher_print').style.display="block";
    $.ajax({
  url: 'receipt_voucher_update.php',
  type: 'post',
  data: {invid: value},
  success: function(response){ 
   // alert(response);
    var obj = JSON.parse(response);
document.getElementById('invid').value = obj['invid']; 
document.getElementById('entryno').value = obj['entryno'];
var str = obj['edate'];
var res = str.split("-");
str=res[2]+"-"+res[1]+"-"+res[0];
$("#today").datepicker({
    dateFormat: 'dd-mm-yy',
    minDate: str
  });
document.getElementById('today').value = str;
document.getElementById("recent_voucher").style.display="block";   
$('#last_voucher_no').html(obj['entryno1']);
$('#received_amt').html(obj['ramt1']);  
document.getElementById('invno').value = obj['entno'];
document.getElementById('accid').value = obj['acid'];
document.getElementById('amount1').value = obj['netamt'];
document.getElementById('amount2').value = obj['ramt']; 
var str = obj['chkdt'];
var res = str.split("-");
str=res[2]+"-"+res[1]+"-"+res[0];
$("#cheq_date").datepicker({
    dateFormat: 'dd-mm-yy',
    minDate: str
  });
document.getElementById('cheq_date').value = str;
document.getElementById('cheq_no').value = obj['chkno'];
document.getElementById('accnumber').value = obj['bankacno'];
document.getElementById('branch').value = obj['bankbr'];
document.getElementById('ifsc').value = obj['bankbrIFSC'];
var value=document.getElementById("invid").value;
 $.ajax({
  url: 'fetch_totamt.php',
  type: 'post',
  data: {invid: value},
  success: function(response){ 
   if(response!=0)
   {
var amount1 = document.getElementById('amount1').value;
document.getElementById('amount2').value = response;

var amount2 = document.getElementById('amount2').value;
var amount = (amount1)-(amount2);

document.getElementById('amount2').value=obj['ramt'];
$('#bal').val(parseFloat(amount).toFixed(2));

   }
   else
   {
var amount1 = document.getElementById('amount1').value;
var amount2 = document.getElementById('amount2').value;
var amount = (amount1)-(amount2);
$('#bal').val(parseFloat(amount).toFixed(2));
   }
 }
});

$('#customer').html(obj['customer']);
if(obj['paymode']=="59")
    {
     
document.getElementById('cheque').checked=true;
     document.getElementById("bank").style.display="none";
          document.getElementById("bankname").style.display="block";
          document.getElementById("bankname").value = obj['bankid'];
          document.getElementById("bankname").readOnly = true;
    }  
 if(obj['paymode']=="55")
    {
     document.getElementById('cash').checked=true;
     document.getElementById("cheq_date").value = "";
     document.getElementById("cheq_date").readOnly = true;
  document.getElementById("cheq_no").readOnly = true;
  document.getElementById("bank").disabled = true;
   document.getElementById("plus").disabled = true;
  document.getElementById("accnumber").readOnly = true;
  document.getElementById("branch").readOnly = true;
  document.getElementById("ifsc").readOnly = true;
    }

}
});  
  }
  function receipt_voucher_bycash(value)
  {
  
    document.getElementById("cheq_date").value = "";
  document.getElementById("cheq_no").value = "";
  document.getElementById("bank").value = "";
  document.getElementById("bankname").value = "";
  document.getElementById("accnumber").value = "";
  document.getElementById("branch").value = "";
  document.getElementById("ifsc").value = "";

  document.getElementById("cheq_date").readOnly = true;
  document.getElementById("cheq_no").readOnly = true;
  document.getElementById("bank").disabled = true;
    document.getElementById("bankname").disabled = true;
  document.getElementById("plus").disabled = true;
  document.getElementById("accnumber").readOnly = true;
  document.getElementById("branch").readOnly = true;
  document.getElementById("ifsc").readOnly = true;
}
 
 
  function load_BankDetails()
  {
    document.getElementById("cheq_date").readOnly = false;
  document.getElementById("cheq_no").readOnly = false;
  document.getElementById("bank").disabled = false;
  document.getElementById("plus").disabled = false;
  document.getElementById("accnumber").readOnly = false;
  document.getElementById("branch").readOnly = false;
  document.getElementById("ifsc").readOnly = false;
  var accid = document.getElementById("accid").value;
   $.ajax({
  url: 'load_Bank.php',
  type: 'post',
  data: {accid: accid},
  success: function(response){ 
    var obj = JSON.parse(response);
    var bankfetch=obj['bankid'];

    var str = document.getElementById("today").value;
$("#cheq_date").datepicker({
    dateFormat: 'dd-mm-yy',
    minDate: str
  });
document.getElementById('cheq_date').value = str;
      document.getElementById("branch").value = obj['bankbr'];
       document.getElementById("ifsc").value = obj['bankbrIFSC'];
        document.getElementById("accnumber").value = obj['bankacno'];
        if(bankfetch==null)
        {
          document.getElementById("bank").style.display="block";
}
else
{
          document.getElementById("bank").style.display="none";
          document.getElementById("bankname").style.display="block";
          document.getElementById("bankname").value = obj['bankid'];
          document.getElementById("bankname").readOnly = true;
    }
     }
});
  }
  function bankinsert(){
    swal({
                title: 'Want To Add New Bank ?',
                showCancelButton: true,
                showConfirmButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                confirmButtonClass: 'btn btn-success',
                cancelButtonClass: 'btn btn-danger',
                type: 'warning',
                buttonsStyling: false
            }).then(function (yes) {
                // Called if you click Yes.
                if (yes) {

                  document.getElementById('bank').style.display="none";
          document.getElementById('plus').style.display="none";
          document.getElementById('new_bank').style.display="block";
          document.getElementById('bankname').style.display="block";
                }
            },
            function (no) {
                // Called if you click No.
                if (no == 'cancel') {
                    swal('Cancelled', '', 'error');
                }
            });
    
    
}
 function insertnewbank(){
  var bankname = document.getElementById('bankname').value;
  var amount2 = document.getElementById('amount2').value;
  var cheq_no = document.getElementById('cheq_no').value;
$.ajax({
    url: 'insert_newbank.php',
    type: 'post',
    data:{'bankname':bankname},
    success: function(response){
    document.getElementById('banknameid').value=response;
      swal('Success', '', 'success');
 document.getElementById('new_bank').setAttribute("disabled","disabled");
 document.getElementById('bankname').readOnly = true;
    }
  });

}

function voucher_save(){
  var entryno = document.getElementById('entryno').value;
  var today = document.getElementById('today').value;
  var invid = document.getElementById('invid').value;
  var invno = document.getElementById('invno').value;
  var acid = document.getElementById('accid').value;
  var amount2 = document.getElementById('amount2').value;
  var amount1 = document.getElementById('amount1').value;
  var bal = document.getElementById('bal').value;
  var bank = document.getElementById('bank').value;
  if(bank==0)
  {
    var bank = document.getElementById('banknameid').value;
    var bankname = document.getElementById('bankname').value;
  }
  var branch = document.getElementById('branch').value;
  var ifsc = document.getElementById('ifsc').value;
  var accnumber = document.getElementById('accnumber').value;
  var cheq_date = document.getElementById('cheq_date').value;
  var cheq_no = document.getElementById('cheq_no').value;
    if(document.getElementById('cash').checked==true)
    {
      var paymode = "cash";
    }
     if(document.getElementById('cheque').checked==true)
    {
      var paymode = "cheque";
    }
    if(document.getElementById('clramt').checked==true)
    {
      var clramt = 1;
    }
    else
    {
      var clramt=0;
    }
$.ajax({
    url: 'voucher_save.php',
    type: 'post',
     data:{'entryno':entryno,'today':today,'invid':invid,'acid':acid,'amount2':amount2,'amount1':amount1,'bank':bank,'branch':branch,'ifsc':ifsc,'accnumber':accnumber,'cheq_date':cheq_date,'cheq_no':cheq_no,'paymode':paymode,'clramt':clramt,'invno':invno,'bankname':bankname,'bal':bal},
    success: function(response){
      swal('Success', response, 'success');
 var modal = document.getElementById('osModal');
      modal.style.display = "none";
      getsid();
      var r = confirm("Want to print ?");
      if(r==true)
      {
        window.open("print_voucher.php?id="+invid,"_blank");
      
      }
    }
  });
}
function voucher_showprint()
{
  var invid = document.getElementById('invid').value;
  window.open("print_voucher.php?id="+invid,"_blank");
}
  function closecust()
  {
       var modal = document.getElementById('osModal');
    modal.style.display = "none";
    getsid();
  }

function clickpop(invid){
  printWindow = window.open('http://erp.ayjsoft.com/print/print_purchase.php?id='+invid, '_blank');
        printWindow.print();  
}

//   function clickpop(invid){
//     //alert(invid);
//    document.getElementById('printModal').id = 'printModal_'+invid;
  
// // Get the modal
// var modal = document.getElementById('printModal_'+invid);
// modal.style.display = "block";
// // Get the button that opens the modal
// //var btn = document.getElementById("printBtn_"+invid);
// document.getElementById('printid').value= invid;
// document.getElementById('printModal_'+invid).id = 'printModal';
// }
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
// $(document).on('keyup',function(e){
  
//   if(e.keyCode==115){

//    sprint();
//   }

// });
// function sprint(){
//   var id=document.getElementById('printid').value;
//   //alert(id);
//   var radioValue = $("input[name='optradio']:checked").val();
  
//   //alert(radioValue);
//     if(radioValue==1)
//     {
//         printWindow = window.open('/print/print.php?id='+id, '_blank');
//         printWindow.print(); 
//         //printWindow.close();
//     }
//     if(radioValue==2){
//       if(document.getElementById('sales').checked==true)
//       {
//         printWindow = window.open('/print/print_sale.php?id='+id, '_blank');
//         printWindow.print(); 
//         //printWindow.close();
//       }
//       if(document.getElementById('deliv').checked==true)
//       {
//         printWindow = window.open('/print/delivery_note.php?id='+id, '_blank');
//         printWindow.print(); 
//         //printWindow.close();
//       }
//     }
// }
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