<?php
session_start();
    if(empty($_SESSION['username'])) {
   header('Location:../login.php');
    }
    ?>
    <?php
$roleid=$_SESSION['role_id'];
 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}
?>
<head>
  <title>Item Consumption</title>
 <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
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
      <script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
  <script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
<style type="text/css">
  .table-hight{
    height: 25px;
  }
   .td-padding{
    padding-left: 0 !important;
    padding-right: 1 !important;
  }
  <?php
    $page_id="Item Consumption";
    include '../theme/set-theme.php'; ?>
  label {
  display: block;
  text-align: right;
  font-weight: bold;
  color: <?php echo $theme_text_colour; ?>
}
div{
   font-weight: bold;
   background-color: <?php echo $theme_colour; ?>
}
table tr td{
  font-weight:bold !important; 
}

    input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    margin: 0; 
}
.form-control{
  font-size: 11px
}
.div-txt{
  padding-top: 10px
}
input[type=date]::-webkit-inner-spin-button, 
input[type=date]::-webkit-outer-spin-button { 
  -webkit-appearance: none; 
  margin: 0; 
}
input[type="date"]::-webkit-clear-button {
    display: none;
}

.modal-open .modal{
  background:transparent;
}
.modal-dialog{
  background-color: #fff;
}
.modal-header{
  background-color: #fff;
}
.modal-body{
  background-color: #fff;
}

table thead tr th{
    font-size: 11px
  }
  table tr td{
    font-size: 11px
  }
  @media (max-width: 2500px) 
{
    .due-width{
  	width: 100%
  }
}
@media (max-width: 1600px) 
{
    .due-width{
  	width: 112%
  }
}
</style>
<style>

/* The Modal (background) */
.modals {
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
.modal-contents {
  background-color: #fefefe;
  margin: auto;
  padding: 20px;
  border: 1px solid #888;
  max-width: 40%;
  font-size: 14px;
  float: center;
  background-color: #fff;
  min-height: 30%;
}
  

/* The Close Button */
.close {
  color: #aaaaaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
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
  
<?php 
include('../config/database_connection.php');
include('../config/functions.php');


$maxvalue = getmaxvalue('inv_sal');
$date = date("Y/m/d");

$smt = $connect->prepare('select id , name from  mst_area ');
$smt->execute();
$date = $smt->fetchAll();
$smt = $connect->prepare("select emp_id ,ename from emp where brid = '$branch'" );
$smt->execute();
$dataemp = $smt->fetchAll();

$smt = $connect->prepare("select id , gcap from  genopt where glist='Etype'");
$smt->execute();
$etype = $smt->fetchAll();

$smt = $connect->prepare("select id , gcap from  genopt where glist='PAYMODE'");
$smt->execute();
$paymode = $smt->fetchAll();

$smt = $connect->prepare("select id , gcap from  genopt where glist='salemode'");
$smt->execute();
$salemode = $smt->fetchAll();



$smt = $connect->prepare("select id , name from  mst_unit ");
$smt->execute();
$unitmode = $smt->fetchAll();


$smt = $connect->prepare("select gid , gval1 from  genopt where glist='InTaxper'");
$smt->execute();
$taxvalue = $smt->fetchAll();
$taxrate = $taxvalue[0]['gval1'];
 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}


$smt = $connect->prepare("SELECT itcno from `branch` where id = $branch");

$smt->execute();
$invl = $smt->fetchAll();
$invno1 = $invl[0]['itcno'];
$invno1 = $invno1 + 1;



?>
<!--<form>-->
<!--firstheadertable-->

</head>
<body style="font-size: 11px;font-weight: bold;">
  <form id="f1">
<div class="row">
      <div class="col-md-12">
            <div class="panel with-nav-tabs panel-default" >
                <div class="panel-heading" style="background-color: #fff">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#tab1default" data-toggle="tab">New  </a></li>
                            <li><a href="#tab2default" data-toggle="tab">List </a></li>
                          
                        </ul>
               
                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane fade in active" id="tab1default">
                           <h3><center>Item Consumption</center></h3>
                           <br>

      
         <div class="row" style="margin-left: -20px">
           
          <div class="col-md-2  col-md-offset-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt"> Entry&nbsp;No&nbsp;:</label></div>
              <div class="col-md-7"><input type="text" name="invoiceno" id="invoiceno" readonly  class=" form-control txtborder" value="<?php echo $invno1 ; ?>"  style="margin-left: -18px;width:120%;text-align: right;"></div>
            </div>
            
            
           </div>
           <div class="col-md-2">
            <div class="row">
              <div class="col-md-4"><label class="div-txt">Date&nbsp;:</label></div>
              <div class="col-md-8"><?php 

              $month = date('m');
              $day = date('d');
              $year = date('Y');
              $today = $day . '-' . $month . '-' . $year;
              $due_date= date('Y-m-d', strtotime($today. ' + 30 days'));
              ?>
          <input type="text"  class="form-control" id="currentdate" name="currentdate" value="<?php echo $today; ?>" style="margin-left: -18px;width:120%;text-align: center;" >
           </div>
            </div>
           </div>

            

           <div class="col-md-2">
            <div class="row">
              <div class="col-md-4"><label class="div-txt">Batch&nbsp;No&nbsp;:</label></div>
              <div class="col-md-8"><input type="text" name="batchno" id="batchno"  align="right" class=" form-control txtborder"   style="margin-left: -18px;width:120%;text-align: right;">
              </div>
            </div>
            
            
           </div>

           

         </div><br>
          <div class="row" style="margin-left: -20px">
            <div class="col-md-2 col-md-offset-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Item&nbsp;:</label></div>
              <div class="col-md-7"><input type="text" name="itemname" id="itemname"  class=" form-control txtborder"   style="margin-left: -18px;width:120%;text-align: right;"></div>
            </div>
           </div>
           <div class="col-md-2 ">
           	<div class="row">
           		<div class="col-md-4"><label class="div-txt">P,Qty&nbsp;:</label></div>
           		<div class="col-md-8"><input type="number" name="pqty" id="pqty"  class=" form-control txtborder"   style="margin-left: -18px;width:120%;text-align: right;"></div>
           	</div>
           	
           	
           </div>
           <div class="col-md-2">
            <div class="row">
              <div class="col-md-4"><label class="div-txt">Unit&nbsp;:</label></div>
              <div class="col-md-8"><select name="measurement" id="measurement"  class=" form-control txtborder"   style="margin-left: -18px;width:120%;text-align: right;">
                <option selected disabled>--Select option--</option>
                         <?php foreach($unitmode  as $e): ?>
                    <option value=

                    <?= $e['id']; ?>>
                    <?= $e['name']; ?>
                  </option>
                <?php endforeach; ?>
                  </option>
              </select>
              </div>
            </div>
            
            
           </div>

           <div class="col-md-3">
           	<div class="row" style="margin-top: -35px">
           		<div class="col-md-4"><label class="div-txt">Remarks&nbsp;:</label></div>
           		<div class="col-md-8" style="margin-top: -15px"><textarea name="remarks" id="remarks"  class=" form-control txtborder"   style="margin-left: -18px;width:120%;text-align: right;height: 82px"></textarea></div>
           	</div>
           	
           	
           </div>
             

           
           
          

          

             </div>
            
    
       
      <hr>
 

  <div class="container-fluid">

  <section class="row"  ng-app="invoice" ng-controller="InvoiceController">
    <div style="overflow-y: scroll;height: 240px; ">
      
      
    <table class="table table-hover" id = "pricetable" width="80%">
          <thead style="font-size:10px;">
      <tr>
        <th width="1%">Sl. No</th>
        <th width="13%">Barcode</th>
        <th width="10%">Name</th>
        <th width="10%">Unit</th>
        <th width="6%" class="text-right">Qty</th>
        <th width="6%" class="text-right">Rate</th>
        <th width="9%" class="text-right">Amount</th>
        <th width="2%">Delete</th>
                              
      </tr>
      </thead>
      <tbody>
        <tr ng-repeat="item in invoice.items">
      <td>{{$index + 1}}</td>
    
      <td class="td-padding">
        <div style="display: table;">
          <input type="text" class="form-control table-hight"
          placeholder="Search"  id="barcode{{$index}}"  onkeyup="itemkey(this.id);" autofocus="autofocus"  ng-model="item.barcode" name="barcode[]" maxlength="16" ng-model="order" onblur="displayrate(event,this.id)"     />
          <span class="input-group-addon table-hight">
            <i class="fa fa-search" id="search{{$index}}" onclick=display(this.id)></i>
          </span>
        </div>
      </td class="td-padding">
      <td class="td-padding"><input type="hidden" name="code[]"  id="code{{$index}}"     ng-model="item.Code" /><input type="text" name="name[]" id="name{{$index}}" ng-model="item.name" ng-focus="add()"   onfocusout="dispitemname(this.id)"    class="form-control table-hight"  />
        <input type="hidden" name="itemid[]"  id="itemid{{$index}}"     ng-model="item.id" />
        <input type="hidden" name="bcode[]"  id="bcode{{$index}}"     ng-model="item.bCode" />
        <input type="hidden" name="sgst[]"  id="sgst{{$index}}"     ng-model="item.sgst" />
        <input type="hidden" name="cgst[]"  id="cgst{{$index}}"     ng-model="item.cgst" />
      </td>
      <td class="td-padding">
      


<select id="unitmode{{$index}}"  name="unitmode" class="form-control txtborder table-hight" s>
                   <?php foreach($unitmode  as $e): ?>
                    <option value=

                    <?= $e['id']; ?>>
                    <?= $e['name']; ?>
                  </option>
                <?php endforeach; ?>
                </select>






        <!-- <input type="text" name="unit[]" id="unit{{$index}}" ng-model="item.unit"    class="form-control table-hight"   /> -->
        <input type="hidden" name="mainunit[]"  id="mainunit{{$index}}"     ng-model="item.mainunit" />
      </td>
      <td class="td-padding"><input type="number" ng-model="item.qty"   id="qty{{$index}}"  name="qty[]" style="text-align: right;"  onblur="findtotal(this.value,this.id)"  onkeypress="return runScript(event,this.id)"  class="form-control table-hight"    /></td>
      <td class="td-padding"><input type="number" ng-model="item.salerate" id="salerate{{$index}}" name="salerate[]" style="text-align: right;" readonly class="form-control table-hight"  /></td>

      <td class="td-padding"><input type="number"  name="amount[]" readonly="readonly" id="amount{{$index}}"  class="form-control table-hight" readonly style="background: #cbcaca;text-align: right;"  /></td>
      <td class="td-padding"><button type="button" class="btn btn-danger btn-xs table-hight" ng-click="remove($index)">X</button></td>
      <!--<td><button type="button" class="btn btn-primary" ng-click="add()">+</button></td>-->
    </tr>
    <tr>
     <td><button type="button" class="btn btn-primary btn-xs" ng-click="add()">+ New</button></td>
     <td></td>
     <td></td>
     <td style="display: none;">Total : </td>
     <td style="display: none;"><input type="text" name="grandtotal" ng-model="grandtotal" id="grandtotal" class="form-control" /> </td>
   </tr>
 </tbody>
    </table>
  </div>
    <!--<div>
       <button ng-click="submit()">Submit Data</button>   
       <button ng-click="removeRow()">Remove Row</button>
    </div>-->

    
  </section>
 
</div>

<div class="row">
  <div class="col-md-1 col-sm-1 col-md-offset-7 text-right">
  <label class="div-txt">Total&nbsp;Qty&nbsp;:</label>
</div>
<div class="col-md-1 col-sm-1">
  <input type="text" name="tqty" id="tqty"  class=" form-control txtborder"  style="margin-left: -18px;width:120%;text-align: right;" >
</div>
<div class="col-md-1 col-sm-1 text-right">
  <label class="div-txt">Total&nbsp;Amount&nbsp;:</label>
</div>
<div class="col-md-1 col-sm-1">
  <input type="text" name="tamt" id="tamt"  class=" form-control txtborder" style="margin-left: -18px;width:120%;text-align: right;"  >
</div>
</div>
<br>

<div class="row">
  <div class="col-md-2 col-sm-2 col-md-offset-7">
  <button type="button" class="btn btn-default" style="width: 100%" id="save" >
   <i class="fa fa-save"></i>&nbsp;Save [F2] 
 </button> 
</div>
<div class="col-md-2 col-sm-2">
  <button type="button" class="btn btn-default" style="width: 100%" id="print">
    <span class="glyphicon glyphicon-print"></span>&nbsp; Print [F4]
  </button>
</div>
</div>
      

<div style="height:100px;">
<div class="container-fluid">
    

    

    

    
    </form>
</div>
</div>
                        </div>

                        <div class="tab-pane fade" id="tab2default"> 
                           <h3 style="text-align: center;">List Item Consumption</h3>
                          <hr>
<form name="test">
                          <div class="row">
                            <div class="col-md-2 col-md-offset-1">From Date<input type="text"  class="form-control" id="dfrom" name="dfrom" value="<?php echo $today; ?>"></div>
                            <div class="col-md-2">To Date<input type="text" name="dto" class="form-control" id="dto" value="<?php echo $today; ?>"></div>
                          <div class="col-md-2">Search By<select id="searchby"  name="searchby" class="form-control">
                  <option value="1">Bill Type</option>
                  <option value="2">Invoice No</option>
                  <option value="3">Customer Name</option>
                  <option value="4">Employee Name</option>
                </select></div>

                            <div class="col-md-2">Value<input type="text" name="searchby_value"  id="searchby_value" class="form-control"></div>
                            <div class="col-md-2"><br><button type="button" class="btn btn-success" onclick="getsid()">Search...<i class="fa fa-search"></i></button></div>
                          </div>
<div id="result">
      
    </div>
                        </div>

     </form>

                    </div>
                </div>
            </div>

        </div>

    </div>
    
<!-- The Modal -->
<div id="osModal" class="modals">

  <!-- Modal content -->
  <div class="modal-contents">
    <span class="close">&times;</span>
    <br>
    <label style="text-align: left">Opening Balance</label>
    <input type="number" name="openingbalance" id="openingbalance" class="form-control" />
    <button style="float: right; margin-top: 20px; margin-top: 20px;" type="button" class="btn btn-info btn-sm" id="osinsertbtn" name="osinsertbtn"  onclick="insertos();">
     Save</button>
  </div>

</div>     


  <!-- Modal -->
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog" style="width: 80%; max-height: 700px; overflow: scroll;">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"></h4>
      
        </div>
        <div class="modal-body">
 
      </div>

    <br />

<script language="javascript">

function sprint(id){
/*if(confirm("Is it Slip Format?"))
    {*/
        window.location.reload();
        printWindow = window.open('/Item Consumption/print.php?id='+id, '_blank');
        printWindow.print(); 
        //printWindow.close();
   /* }
else{
window.open('/testinvoice/print_sale.php?id='+id, '_blank');
}*/
}


function getsid()
 {
   var ddfrom = document.getElementById('dfrom').value;
   var ddto =  document.getElementById('dto').value;
//   var searchby =  document.getElementById('searchby').value;
 var searchby_value= document.getElementById('searchby_value').value;
//alert("testing");

   $.ajax({
    url: 'invoiceajax.php',
    type: 'post',
    data: {ddfrom: ddfrom , ddto: ddto,searchby_value:searchby_value},
    success: function(response){ 
//alert(response);
$('#result').html(response);
     
    }
  });
   
 }








function display(id)
 {
//alert(id);
   
   var value = $("#"+id).val();
  // alert(value);
  // var value = this.value;
  
   $.ajax({
    url: 'ajaxfile.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
      // Add response in Modal body
      $('.modal-body').html(response);

      // Display Modal
      $('#myModal').modal('show'); 
      $('input').removeAttr('onFocus');
      $('input[type="search"]').attr('id','searchdb');
      $('#searchdb').focus();
    }
  });
       
 }
 
 
 






function dispcode(id)
{
var value = $("#"+id).val();
  // alert(value);

   $.ajax({
    url: 'sendajaxcode.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
   //  alert(response);
var obj = JSON.parse(response);
//alert("code"+ obj['code'] );
if(typeof(obj['code']) != 'undefined' )
 {
 document.getElementById("code"+obj['barid'] ).value =obj['code'] ;
}
if(typeof(obj['name']) != 'undefined' )
 {
 document.getElementById("name"+obj['barid'] ).value =obj['name'] ;
}
if(typeof(obj['srate']) != 'undefined' )
 {
 document.getElementById("salerate"+obj['barid'] ).value =obj['srate'] ;
}
if(typeof(obj['mrp']) != 'undefined' )
 {
  document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
}
document.getElementById("grossamount"+obj['barid'] ).value =obj['srate'] ;
document.getElementById("ptotal"+obj['barid'] ).value =obj['srate'] ;

grandtotalamt();

//alert(obj['code']);
console.log(obj);
console.log(obj['code']);

    }

  });
    
 }
 

 

function dispitemname(id)
{
    
var value = $("#"+id).val();
  // alert(value);
 if(value != 'Vegitables & Fruits')
 {
   $.ajax({
    url: 'sendajaxitemname.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
  
var obj = JSON.parse(response);
var obj = JSON.parse(response);
//alert("code"+ obj['code'] );
if(typeof(obj['code']) != 'undefined' )
{
 document.getElementById("code"+obj['barid'] ).value =obj['code'] ;
}
else
{
     document.getElementById("code"+obj['barid'] ).value ="" ;
}

if(typeof(obj['name']) != 'undefined' )
 {
 document.getElementById("name"+obj['barid'] ).value =obj['name'] ;
}
else
{
    document.getElementById("name"+obj['barid'] ).value ="" ;
}
if(typeof(obj['srate']) != 'undefined' )
 {
 document.getElementById("salerate"+obj['barid'] ).value =obj['srate'] ;
}
else
{
 document.getElementById("salerate"+obj['barid'] ).value ="" ;   
}
//alert(obj['mainunit']);
if(typeof(obj['mainunit']) != 'undefined' )
 {
 document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;
}
else
{
document.getElementById("unitmode"+obj['barid'] ).value ="" ;   
}


if(typeof(obj['id']) != 'undefined' )
 {
 document.getElementById("itemid"+obj['barid'] ).value =obj['id'] ;
 }

taxtype =  document.getElementById("taxtype").value




if(typeof(obj['barcode']) != 'undefined' )
 {
  document.getElementById("barcode"+obj['barid'] ).value =obj['barcode'] ;
}
else
{
document.getElementById("barcode"+obj['barid'] ).value = "" ;   
}

document.getElementById("bcode"+obj['barid'] ).value =obj['barcode'] ;
var  srate = obj['srate'];


if(obj['staxincl'] == 0)
{
var devide1 =  parseFloat(obj['taxrate']) + 100;
//alert(devide1);
var srateamt = parseFloat(obj['srate']) * parseFloat(obj['taxrate']) / devide1 ;
var srate1 = parseFloat(srate) - parseFloat(srateamt);
var srate = srate1 ;
document.getElementById("salerate"+obj['barid'] ).value =srate.toFixed(2);

document.getElementById("amount"+obj['barid'] ).value = srate.toFixed(2); 

}
else
{

document.getElementById("amount"+obj['barid'] ).value = obj['srate']; 
document.getElementById("grossamount"+obj['barid'] ).value = obj['srate'];
document.getElementById("ptotal"+obj['barid'] ).value =obj['srate']; ; 
document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;

}






if(taxtype == 42)
{

document.getElementById("sgst"+obj['barid'] ).value =obj['sgstper'] ;
document.getElementById("cgst"+obj['barid'] ).value =obj['cgstper'] ;

var igstrate = parseFloat(obj['sgstper']) + parseFloat(obj['cgstper']);

var totper = parseFloat(obj['sgstper']) + parseFloat(obj['cgstper']) + 100 ;
var srate = document.getElementById("amount"+obj['barid'] ).value;

var taxamt = parseFloat((srate) * igstrate ) / totper ;

var  taxableamt = parseFloat(srate) -  parseFloat(taxamt);

document.getElementById("taxable"+obj['barid'] ).value = taxableamt.toFixed(2) ;
document.getElementById("grossamount"+obj['barid'] ).value = taxableamt.toFixed(2);
var sgstamt = parseFloat( document.getElementById("grossamount"+obj['barid'] ).value) * parseFloat(obj['sgstper']) /100 ;
var cgstamt = parseFloat( document.getElementById("grossamount"+obj['barid'] ).value) * parseFloat(obj['cgstper']) /100 ;

var netamt = parseFloat(sgstamt) + parseFloat(cgstamt)  + parseFloat(document.getElementById("grossamount"+obj['barid'] ).value );



document.getElementById("ptotal"+obj['barid'] ).value =netamt.toFixed(2) ;
}
if(taxtype == 43)
{
document.getElementById("taxable"+obj['barid'] ).value = 0.00 ;
}
var ids = parseFloat(obj['barid']) + 1; 
  
document.getElementById("barcode"+ids).focus() ;
grandtotalamt();


//alert(obj['code']);
console.log(obj);
console.log(obj['code']);

    }

  });
}

else
{
    
    var num = id.match(/\d+/g);
         var idx = num[0];
  var ids = parseFloat(idx) + 1; 

document.getElementById("barcode"+ids).focus() ;  
    
}



}



function displayrate(e,id)
{

 var value = $("#"+id).val();

if(value != '')
{
   mystring = value.substring(0, 4);
   
   if(mystring != 9991)
   {
        $.ajax({
    url: 'sendajaxfile.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
      
 var obj = JSON.parse(response);
if(typeof(obj['code']) != 'undefined' )
{
 document.getElementById("code"+obj['barid'] ).value =obj['code'] ;
}
else
{
    document.getElementById("code"+obj['barid'] ).value ="" ; 
    
}
if(typeof(obj['name']) != 'undefined' )
 {
 document.getElementById("name"+obj['barid'] ).value =obj['name'] ;
}

else
{
   document.getElementById("name"+obj['barid'] ).value ="";  
    
}
document.getElementById("qty"+obj['barid'] ).value = 1;  


if(typeof(obj['srate']) != 'undefined' )
 {
 document.getElementById("salerate"+obj['barid'] ).value =obj['srate'] ;
}

else
{
    
    document.getElementById("salerate"+obj['barid'] ).value ="" ; 
    
}
   if(typeof(obj['id']) != 'undefined' )
   {
     document.getElementById("itemid"+obj['barid'] ).value =obj['id'] ;
   }




//alert(obj['mainunit']);
if(typeof(obj['mainunit']) != 'undefined' )
 {
 document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;
}
else
{
   document.getElementById("unitmode"+obj['barid'] ).value =0 ; 
    
}





if(typeof(obj['barcode']) != 'undefined' )
 {
  document.getElementById("barcode"+obj['barid'] ).value =obj['barcode'] ;
}
else
{
    document.getElementById("barcode"+obj['barid'] ).value ="";
    
}


document.getElementById("bcode"+obj['barid'] ).value =obj['barcode'] ;
var  srate = obj['srate'];


if(obj['staxincl'] == 0)
{
var devide1 =  parseFloat(obj['taxrate']) + 100;
var srateamt = parseFloat(obj['srate']) * parseFloat(obj['taxrate']) / devide1 ;
var srate1 = parseFloat(srate) - parseFloat(srateamt);
var srate = srate1 ;
document.getElementById("salerate"+obj['barid'] ).value =srate.toFixed(2);

document.getElementById("amount"+obj['barid'] ).value = srate.toFixed(2); 
//document.getElementById("ptotal"+obj['barid'] ).value =obj['srate']; ; 
}
else
{

document.getElementById("amount"+obj['barid'] ).value = obj['srate']; 

//document.getElementById("ptotal"+obj['barid'] ).value =obj['srate']; ; 
document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;

}

grandtotalamt();














var ids = parseFloat(obj['barid']) + 1; 
  
document.getElementById("barcode"+ids).focus() ;





//alert(obj['code']);
console.log(obj);
console.log(obj['code']);

    }


  });
       
       
   }
   
else
{
   

   
     var num = id.match(/\d+/g);
         var idx = num[0];
         
          $.ajax({
    url: 'sendajaxfile.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){
         
         
         
     
     document.getElementById("barcode"+idx ).value =value ;
     document.getElementById("qty"+idx ).value = 1 ;
      document.getElementById("code"+idx ).value =100 ;
     document.getElementById("name"+idx ).value ="Vegitables & Fruits";  
     document.getElementById("name"+idx ).focus();
     
       mystring2 = value.substring(4, 10);
    //  alert(mystring2);
        var  mystring3 =  mystring2.slice(-2);
         var  mystring4 =  value.substring(4, 8);
         // alert(mystring4);
         if(mystring4.charAt(0) ==  0)
         {
             
             mystring4 = value.substring(5, 8);
         }
         var trimmed = mystring4.replace(/\b0+/g, "");
         mystring1  =trimmed + '.' + mystring3 ;
         
         
         
         document.getElementById("bcode"+idx ).value =value ;
       document.getElementById("salerate"+idx ).value = mystring1;  
       document.getElementById("unitmode"+idx ).value =16 ;
      document.getElementById("amount"+idx ).value =mystring1; ; 
      document.getElementById("grossamount"+idx ).value = mystring1; ;
     document.getElementById("ptotal"+idx ).value =mystring1; 
     document.getElementById("taxable"+idx ).value = 0.00 ;
     
     
     
     
     
     
    grandtotalamt();
    
    
var ids = parseFloat(idx) + 1; 
  
document.getElementById("barcode"+ids).focus() ;
}
  
          });
 
  
  

}

}

}



function runScript(e,id1) {
    //See notes about 'which' and 'key'
   
       var num = id1.match(/\d+/g);
      var idx = num[0];
    if (e.keyCode == 13) {
        var idx = parseFloat(idx) + 1;
       $("#barcode"+idx).focus();
        return false;
    }
}


function runScript1(e,id) {
    var value = $("#"+id).val();
   if(e.keyCode == 32)
  // var value = this.value;
  {
   $.ajax({
    url: 'ajaxfile.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
      // Add response in Modal body
      $('.modal-body').html(response);

      // Display Modal
      $('#myModal').modal('show'); 
      $('input').removeAttr('onFocus');
      $('input[type="search"]').attr('id','searchdb');
      $('#searchdb').focus();
    }
  });
  } 
}

$( "#custname" ).on( "keydown", function( event ) {
    //alert(event.which);
    if(event.which==119){
        venddisplay();
        //$('div.dataTables_filter input').focus();
    }
});

function itemkey(searchid){
     //alert();
       // alert(event.which);
        if(event.which==119){
            display('search'+searchid);
            //$('div.dataTables_filter input').focus();
        }
    
}

function venddisplay()
 {

   var value = $("#custname").val();
   $.ajax({
    url: '../config/vendajaxfile.php',
    type: 'post',
    data: {userid: value },
    success: function(response){ 
      // Add response in Modal body
      $('.modal-body').html(response);

      // Display Modal
      $('#myModal').modal('show'); 
      $('input').removeAttr('onFocus');
      $('input[type="search"]').attr('id','searchdb');
      $('#searchdb').focus();
    }
  });

     
 }
 

function dispcust(custname)
{
    if(custname!=''){

   $.ajax({
    url: '../config/venddetails.php',
    type: 'post',
    data: {userid: custname },
    success: function(response){ 
    
if ( response.length == 0 ) {
alert("No Data Found")
}
else
{
var obj = JSON.parse(response);

if(typeof(obj['name']) != 'undefined' )
 {
 document.getElementById("custname").value = obj['name'] ;
}
else
{
alert("No data Found");
}

if(typeof((obj['address'])) != 'undefined' )
 {
 document.getElementById("address").value = obj['address'] ;
}

if(typeof(obj['phoneno']) != 'undefined' )
 {
 document.getElementById("contactno").value = obj['phoneno'] ;
}
document.getElementById("acid").value = obj['id'] ;


}

    }
  });
  
}

}


function findtotal(value,id1) {
 
 var num = id1.match(/\d+/g);
 var idx = num[0];
    
  var qty = parseFloat( document.getElementById("salerate"+idx).value);
var value = parseFloat( document.getElementById("qty"+idx).value);
var tot2 = parseFloat(qty) * parseFloat(value) ;
 var tot3 = tot2.toFixed(2);
document.getElementById("amount"+idx).value = tot3;    
   
grandtotalamt();
var idx = parseFloat(idx) + 1; 

$('#barcode'+idx).focus();

 }























function finddiscount(value,id1)
{
 var num = id1.match(/\d+/g);
  var idx = num[0];
var taxtype =  document.getElementById("taxtype").value;

if(taxtype == 42)
{

   // var discountamt = (taxableamt * value) /100 ;
var taxable = document.getElementById("taxable"+idx ).value ;
    var amount = parseFloat(document.getElementById("taxable"+idx ).value);
      
    var discountper = parseFloat(document.getElementById("disc"+idx ).value); 
      var discountamt = (amount * discountper) /100 ;

   document.getElementById("discamt"+idx ).value =discountamt.toFixed(2) ;



  var grossamt = parseFloat(taxable) - parseFloat(discountamt) ;


 document.getElementById("grossamount"+idx ).value = grossamt.toFixed(2);

  var sgstamt =parseFloat((document.getElementById("sgst"+idx ).value ) * grossamt ) / 100;
  var cgstamt = parseFloat((document.getElementById("cgst"+idx ).value ) * grossamt ) / 100;

   var ptotalamt = parseFloat (grossamt ) + parseFloat (sgstamt ) + parseFloat (cgstamt );
document.getElementById("ptotal"+idx ).value =ptotalamt.toFixed(2);



}

if(taxtype == 43)
{
//alert(idx);

 var amount = parseFloat(document.getElementById("amount"+idx ).value);
      
    var discountper = parseFloat(document.getElementById("disc"+idx ).value); 
      var discountamt = (amount * discountper) /100 ;

   document.getElementById("discamt"+idx ).value =discountamt.toFixed(2) ;

  var grossamt = parseFloat(amount) - parseFloat(discountamt) ;
 document.getElementById("grossamount"+idx ).value = grossamt.toFixed(2);

  var sgstamt =parseFloat((document.getElementById("sgst"+idx ).value ) * grossamt ) / 100;
  var cgstamt = parseFloat((document.getElementById("cgst"+idx ).value ) * grossamt ) / 100;

   var ptotalamt = parseFloat (grossamt ) + parseFloat (sgstamt ) + parseFloat (cgstamt );
document.getElementById("ptotal"+idx ).value =ptotalamt.toFixed(2);
}



grandtotalamt();

}



function finddiscountpercent(value,id1)
{
 var num = id1.match(/\d+/g);
  var idx = num[0];

var taxtype =  document.getElementById("taxtype").value;

var discountper = parseFloat(document.getElementById("discamt"+idx ).value);

if(isNaN(discountper) == false)
{


if(taxtype == 42)
{
   var amount = parseFloat(document.getElementById("taxable"+idx ).value);
   var discountamt = parseFloat( document.getElementById("discamt"+idx ).value) ;
   var discountpercent = discountamt * 100  /amount ;
   document.getElementById("disc"+idx ).value = discountpercent.toFixed(2); 
   document.getElementById("discamt"+idx ).value =discountamt.toFixed(2) ;



  var grossamt = parseFloat(amount) - parseFloat(discountamt) ;
 document.getElementById("grossamount"+idx ).value = grossamt.toFixed(2);

var taxable = document.getElementById("taxable"+idx ).value ;

  var grossamt = parseFloat(taxable) - parseFloat(discountamt) ;
 document.getElementById("grossamount"+idx ).value = grossamt.toFixed(2);

  var sgstamt =parseFloat((document.getElementById("sgst"+idx ).value ) * grossamt ) / 100;
  var cgstamt = parseFloat((document.getElementById("cgst"+idx ).value ) * grossamt ) / 100;

   var ptotalamt = parseFloat (grossamt ) + parseFloat (sgstamt ) + parseFloat (cgstamt );
document.getElementById("ptotal"+idx ).value =ptotalamt.toFixed(2);



   
}

if(taxtype == 43)
{

var discountamt = document.getElementById("discamt"+idx ).value ;
var amount = document.getElementById("amount"+idx ).value ;
var percentage = parseFloat(100 * discountamt) / amount;

document.getElementById("disc"+idx ).value = percentage.toFixed(2) ;

var percentvalue = parseFloat(amount - discountamt );
document.getElementById("grossamount"+idx ).value =percentvalue.toFixed(2) ;
document.getElementById("taxable"+idx ).value = 0.00;
document.getElementById("ptotal"+idx ).value =percentvalue.toFixed(2) ;

}

grandtotalamt();

}

}


function grandtotalamt()
{
var gtot = 0;
var qtot = 0;
var atot = 0;
var grtot = 0 ;
var discamt = 0;
var tottax = 0 ;



var names = document.getElementsByName('amount[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
    //alert(names[i].value);
       if(names[i].value != '')
       {
        atot +=  parseFloat(names[i].value) ;
       }
     
  }

document.getElementById("tamt").value = atot.toFixed(2);
var names1 = document.getElementsByName('qty[]');
 for (var i = 0, iLen = names1.length; i < iLen; i++) {
   if(names[i].value != '')
 {
    
        qtot +=  parseFloat(names1[i].value) ;
     
  }
}


document.getElementById("tqty").value =qtot.toFixed(3);

}



function findtotalbyqty(value,id1)
{
 var num = id1.match(/\d+/g);
 var idx = num[0];
 var qty =  document.getElementById("mrp"+idx).value;

 document.getElementById("ptotal"+idx ).value = qty *  value ;
grandtotalamt();
}





function addoaamount()
{
//findtotaldiscountamt();
var addamt =parseFloat( document.getElementById("oaamount").value) ;
var totamt = parseFloat(document.getElementById("netamount").value);

var additionamt = parseFloat(addamt) + parseFloat(totamt) ;

document.getElementById("netamount").value = additionamt.toFixed(2);
$('#label2').text(additionamt.toFixed(2));

}

function receivedamt()
{

var netamount = parseFloat( document.getElementById("netamount").value) ;
//alert(netamount);
var recamt = parseFloat( document.getElementById("rcvamt").value) ;
//alert(recamt);
var balamt = parseFloat(netamount) - parseFloat(recamt) ;
//alert(balamt);
$('#label1').text(balamt.toFixed(2));
//document.getElementById("balamt").value =balamt.toFixed(2);

}




function decreaseamt()
{
//findtotaldiscountamt();
//addoaamount();
 var decreaseamt = parseFloat( document.getElementById("odamt").value) ;
var totamt = parseFloat(document.getElementById("netamount").value);
var decreaseamt = parseFloat(totamt) - parseFloat(decreaseamt);

document.getElementById("netamount").value = decreaseamt.toFixed(2);
$('#label2').text(decreaseamt.toFixed(2));

}




function granddecreaseamt(idx)
{
   
var gtot = document.getElementById("grosstotal").value ;
var damt = document.getElementById("ptotal"+idx).value ;
if(damt > 0)
{
var grossamountval = document.getElementById("grossamount"+idx).value ;
var gtotalval = document.getElementById("grosstotal").value ;
var minusgtotalval = parseFloat(gtotalval) - parseFloat(grossamountval);

document.getElementById("grosstotal").value =minusgtotalval.toFixed(2);

var amountval = document.getElementById("amount"+idx).value ;
var totamte =document.getElementById("totalamt1").value ;

var totamt1 = totamte - amountval;
document.getElementById("totalamt1").value = totamt1.toFixed(2);

var minusvalue = gtot - damt ;
var tottax = document.getElementById("totaltaxable").value;
var curtax = document.getElementById("taxable"+idx).value;
var ptax = parseFloat(tottax) - parseFloat(curtax);

document.getElementById("totaltaxable").value = ptax.toFixed(2); 
document.getElementById("netamount").value =minusvalue;
document.getElementById("totalamt1").value =minusvalue;

var roundnet1 = Math.round(minusvalue);
document.getElementById("netamt1").value =  roundnet1.toFixed(2);


var tqty = document.getElementById("totqty").value ;
var cqty = document.getElementById("qty"+idx).value ;

var minusqty = tqty - cqty ;
document.getElementById("totqty").value =minusqty;
}


}


function findtotaldiscountamt()
{

var netamt  =parseFloat(document.getElementById("netamt1").value) ;
var discoountamt = parseFloat(document.getElementById("discountper").value);

var discoountamt = parseFloat(netamt) * parseFloat(discoountamt) / 100 ;

document.getElementById("totaldiscountamt").value = discoountamt.toFixed(2);
var netamt2 = document.getElementById("netamount").value ;

var netamtfinal = parseFloat(netamt) - parseFloat(discoountamt) ;
document.getElementById("netamount").value = netamtfinal.toFixed(2);

$('#label2').text(netamtfinal.toFixed(2));

//addoaamount();
}


function findtotaldiscountpercent()
{
var netamt  = parseFloat(document.getElementById("netamt1").value) ;
var discountamt = parseFloat(document.getElementById("totaldiscountamt").value) ;
var pamount = parseFloat(discountamt) * 100 / netamt ;
document.getElementById("discountper").value = pamount.toFixed(2);

var netamt2 = document.getElementById("netamount").value ;

var netamtfinal = parseFloat(netamt) - parseFloat(discountamt) ;
document.getElementById("netamount").value = netamtfinal.toFixed(2);

$('#label2').text(netamtfinal.toFixed(2))



}


$(document).on('keyup', 'input', function(e) {
 if(e.keyCode == 13 && e.target.type        !== 'submit') {
   var inputs =   $(e.target).parents("form").eq(0).find(":input:visible"),
   idx = inputs.index(e.target);
       if (idx == inputs.length - 1) {
          inputs[0].select()
       } else {
          inputs[idx + 1].focus();
         inputs[idx + 1].select();
       }
 }
 
 

});






      $(document).on('click', '#example', function(){ 

         var barid = document.getElementById("barcode").value;
//alert(barid);

         var num = barid.match(/\d+/g);
         var idx = num[0];
         var qty  = 1 ;

          var tbl = document.getElementById("example");
       //alert(tbl);
   for (var i = 0; i < tbl.rows.length; i++) {
    
               // for (var j = 0; j < tbl.rows[i].cells.length; j++)

                    tbl.rows[i].onclick = function () { 
//alert("welcome");
                         var person = this.innerHTML;
//alert(this.innerHTML);
    var rex = /(<([^>]+)>)/ig;
     var rex1 = person.replace(rex , " ");
  
str = rex1.replace(/\s{2,}/g,' ');
string = str .split(" ");
//alert(string[1]);
  //alert(idx);
//alert("Testing");
// document.getElementById("code"+idx ).value = string[1] ;
  $.ajax({
    url: 'searchcode.php',
    type: 'post',
    data: {userid: string[1] , barid: idx},
    success: function(response){ 
//alert(response);
var obj = JSON.parse(response);
//alert("code"+ obj['code'] );
 var obj = JSON.parse(response);
if(typeof(obj['code']) != 'undefined' )
{
 document.getElementById("code"+obj['barid'] ).value =obj['code'] ;
}
else
{
    document.getElementById("code"+obj['barid'] ).value ="" ; 
    
}
if(typeof(obj['name']) != 'undefined' )
 {
 document.getElementById("name"+obj['barid'] ).value =obj['name'] ;
}

else
{
   document.getElementById("name"+obj['barid'] ).value ="";  
    
}
document.getElementById("qty"+obj['barid'] ).value = 1;  


if(typeof(obj['srate']) != 'undefined' )
 {
 document.getElementById("salerate"+obj['barid'] ).value =obj['srate'] ;
}

else
{
    
    document.getElementById("salerate"+obj['barid'] ).value ="" ; 
    
}
   if(typeof(obj['id']) != 'undefined' )
   {
     document.getElementById("itemid"+obj['barid'] ).value =obj['id'] ;
   }




//alert(obj['mainunit']);
if(typeof(obj['mainunit']) != 'undefined' )
 {
 document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;
}
else
{
   document.getElementById("unitmode"+obj['barid'] ).value =0 ; 
    
}





if(typeof(obj['barcode']) != 'undefined' )
 {
  document.getElementById("barcode"+obj['barid'] ).value =obj['barcode'] ;
}
else
{
    document.getElementById("barcode"+obj['barid'] ).value ="";
    
}


document.getElementById("bcode"+obj['barid'] ).value =obj['barcode'] ;
var  srate = obj['srate'];


if(obj['staxincl'] == 0)
{
var devide1 =  parseFloat(obj['taxrate']) + 100;
var srateamt = parseFloat(obj['srate']) * parseFloat(obj['taxrate']) / devide1 ;
var srate1 = parseFloat(srate) - parseFloat(srateamt);
var srate = srate1 ;
document.getElementById("salerate"+obj['barid'] ).value =srate.toFixed(2);

document.getElementById("amount"+obj['barid'] ).value = srate.toFixed(2); 
//document.getElementById("ptotal"+obj['barid'] ).value =obj['srate']; ; 
}
else
{

document.getElementById("amount"+obj['barid'] ).value = obj['srate']; 

//document.getElementById("ptotal"+obj['barid'] ).value =obj['srate']; ; 
document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;

}

grandtotalamt();



$('#myModal').modal('hide'); 










var ids = parseFloat(obj['barid']) + 1; 
  
document.getElementById("barcode"+ids).focus() ;







//alert(obj['code']);
console.log(obj);
console.log(obj['code']);

    }


  });


//grandtotal();

};

   }
   
});








 $(document).on('click', '#datatablevend', function(){ 
         
         var tbl = document.getElementById("datatablevend");
     
   for (var i = 0; i < tbl.rows.length; i++) {
         tbl.rows[i].onclick = function () { 
          
     var person = this.innerHTML;
    var rex = /(<([^>]+)>)/ig;
     var rex1 = person.replace(rex , " ");

str = rex1.replace(/\s{2,}/g,' ');
string = str .split(" ");
//alert(string[1]);


 $.ajax({
    url: '../config/venddisplayfile.php',
    type: 'post',
    data: {userid: string[1] },
    success: function(response){ 
// alert(response);
var obj = JSON.parse(response);
//alert("name"+ obj['name'] );
//alert(obj['name']);

if(typeof(obj['name']) != 'undefined' )
 {
     if(obj['name'] == "Trasnfer A/c")
     {
       
         document.getElementById('bid').style.display ='block';
     }
     else
     {
         document.getElementById('bid').style.display ='none'; 
     }
     
 document.getElementById("acid").value = obj['id'] ;  
 document.getElementById("custname").value = obj['name'] ;
}

if(typeof(obj['address']) != 'undefined' )
 {
 document.getElementById("address").value = obj['address'] ;
}

if(typeof(obj['phoneno']) != 'undefined' )
 {
 document.getElementById("contactno").value = obj['phoneno'] ;
}






$('#myModal').modal('hide'); 

//alert(obj['code']);
console.log(obj);
console.log(obj['code']);
    }
  });


$('#myModal').modal('hide'); 

};
   }
});










$(document).ready( function() {
    var now = new Date();
    var today = now.getDate()  + '/' + (now.getMonth() + 1) + '/' + now.getFullYear();
   // alert(today);
document.getElementById("datePicker").value =today;
    $('#datePicker').val(today);
})

function custpopdis()
{
   //alert(e.keyCode);
   venddisplay();
  // alert();
}
$(document).on('keyup', function(e) {
    //alert( e.keyCode) ;
    if(e.keyCode==115){
       
        var id=document.getElementById("invoiceno").value;
        net = document.getElementById("netamt1").value;
        if(net!=0){
            saveinv();
        }
        else{
            alert("Item details must be specified!");
        }
    }
    if(e.keyCode==113){
        var id=document.getElementById("invoiceno").value;
        net = document.getElementById("netamt1").value;
        if(net!=0){
         saveinvs();
        }
        else{
          alert("Item details must be specified!");
        }
    }
});
$(document).on('click', '#print', function(){ 
net = document.getElementById("batchno").value;
;
if(net!=''){



 saveinv();
 
}
else{
  alert("Item details must be specified!");
}

 });
$(document).on('click', '#save', function(){ 

net = document.getElementById("batchno").value;

if(net!=''){

 saveinvs();
 
}
else{
  alert("Item details must be specified!");
}

 });

function saveinv(){



 $.ajax({
    url: 'insert.php',
    type: 'POST',
   // data: {email: name,custname:custname},
     data:$("#f1").serialize(),
    success: function(data){ 
     alert(data);
    var obj = JSON.parse(data);
var pid=obj['id'];
if(pid != 0 )
{

var invoiceno=obj['invoiceno'];
alert("Invoice No: "+invoiceno+" Sucessfully Saved" );
   /*if(confirm("Is it Slip Format?"))
    {*/
        printWindow=window.open('/item-consumption/print.php?id='+pid, '_blank');
        printWindow.print(); 
        window.location.reload();
        //printWindow.close();
   /* }
else{
window.open('/testinvoice/print_sale.php?id='+pid, '_blank');
}*/
    }

}

  });



}


function saveinvs(){ 

//var id=document.getElementById("invoiceno").value;
 $.ajax({
    url: 'insert.php',
    type: 'POST',
    // data: {email: name,custname:custname},
    data:$("#f1").serialize(),
    success: function(data){ 
    alert("Sucessfully Updated");
  
   // var obj = JSON.parse(data);
    //var invoiceno=obj['invoiceno'];
  //  alert("Invoice No: "+invoiceno+" Sucessfully Saved" );
    //alert("Sucessfully Updated");
    window.location.reload();
   
    }

  });

 }
</script>
        </div>
      </div>
      
    </div>

</div>

</div>

<script>
var invoice = angular.module('invoice', []);
invoice.controller('InvoiceController', function($scope){
 
    $scope.invoice = {
    items: [{
      barcode:'' ,   
      name: '',
      description: '',
      qty: 1,
      price: 5.5,
      ptotal: 0.00
    }]
  };

  // <!--edited by me--> 
   $scope.update = function() {
  // $scope.invoice.items.splice($index, 1);
    window.alert("Selected Value: "  );
}
      $scope.loadEditForm = function () {
    alert("Welcome") ;
       // $scope.checkItem = "yes";
        $modal.open({
            templateUrl: 'modal.html',
            controller: 'modalController',
            scope: $scope
        })
        .result.then(function() {
            alert('closed');
        }, function() {
            alert('canceled');
        });
    };
// <!--end-->
   

  
  
  $scope.add = function(){
  
   var newItemNo = $scope.invoice.items.length+1;
 
  
 // $scope.choices.push({'id' : 'choice' + newItemNo, 'name' : 'choice' + newItemNo});
  
    $scope.invoice.items.push({
        barcode:'',
      name: '',
      description: '',
      qty: 1,
      price: 0,
      ptotal : 0.00
    });
  },
  
  $scope.onEnterKeyPress = function (event) {
        if (event.charCode == 13) //if enter is hot then call ValidateInputvalue().
        alert("text");
            $scope.add();
}
  
  
  
  
  
    $scope.remove = function(index){

    $scope.invoice.items.splice(index, 1);

granddecreaseamt(index);
  },
  
      // REMOVE SELECTED ROW(s) FROM TABLE.
   
    $scope.total = function(){
    var total = 0;
    angular.forEach($scope.invoice.items, function(item){
      total += item.qty * item.mrp;
    })
    return total;
  }
});
</script>



<!--tab-->

<!--end-->
<!--footer section-->

<!--end--->
<!---->
<!-- <input type="submit" name="test"> -->
<!--</form>-->


<!-- ------- Actived User in chat box------------- -->
<?php include '../footer.php'; ?>
<!-- ------- End Actived User in chat box------------- -->
</body>
</html>




<script>
$(function() {
  var currentYear = (new Date).getFullYear();
  var currentMonth = (new Date).getMonth();
  var currentDay = (new Date).getDate();

  $("#dfrom").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
  $("#dto").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });

  $("#currentdate").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
   $("#docdate").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });


});

function removeinv(id,inv){
    var r = confirm("Are you sure want to delete this Inv.No."+inv);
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

$(document).ready(function () {
    $('input').removeAttr('onFocus');
  $('#barcode0').focus();
});

</script>
