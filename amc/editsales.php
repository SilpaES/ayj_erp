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
  <title>Sales Invoice</title>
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
  label {
  display: block;
  text-align: right;
  font-weight: bold;
}
div{
   font-weight: bold;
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


$smt = $connect->prepare("SELECT sno from `branch` where id = $branch");

$smt->execute();
$invl = $smt->fetchAll();



?>
<!--<form>-->
<!--firstheadertable-->

</head>
<body style="font-size: 11px;font-weight: bold;">
  <form id="f1">
<div class="row">
      <div class="col-md-12">
            <div class="panel with-nav-tabs panel-default">
                <div class="panel-heading">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#tab1default" data-toggle="tab">New invoice</a></li>
                            <li><a href="#tab2default" data-toggle="tab">List Invoice</a></li>
                            <h3 style="    text-align: center;">Sales</h3>
                        </ul>
                </div>
                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane fade in active" id="tab1default">
                          <!-- <div class="container-fluid" style="background-color: #fff"> -->
       
      <!-- <div style="overflow-x:unset;background-color: #fff" class="header" id="myHeader"> -->
         <!-- <h3 style="text-align: center;">New invoice</h3> -->
         <!-- <hr> -->
      
         <div class="row" style="margin-left: -20px">
           <div class="col-md-2">
           	<div class="row">
           		<div class="col-md-5"><label class="div-txt">Tax :</label></div>
           		<div class="col-md-7"><select id="taxtype"  name="taxtype" class="form-control txtborder">
                   <?php foreach($etype as $e): ?>
                    <option value=

                    <?= $e['id']; ?>>
                    <?= $e['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select></div>
           	</div>
           	
           	
           </div>

           <div class="col-md-2">
           	<div class="row">
           		<div class="col-md-5"><label class="div-txt">Invoice # :</label></div>
           		<div class="col-md-7"><input type="text" name="invoiceno" id="invoiceno" value="<?php echo ++$invl[0]['sno'];?>" align="right" class=" form-control txtborder"   style="margin-left: -18px;width:120%;text-align: right;"></div>
           	</div>
           	
           	
           </div>

           <div class="col-md-1"><label class="div-txt">Customer :</label></div>
           <div class="col-md-2">
            
                <input type="text" name="custname" id="custname" value="CASH SALE" onblur="dispcust(this.value)" style="padding-top:12px;width: 80%;text-align: center;padding: 6px 12px;">
                  <input type="hidden" name="acid" id="acid" value="185">
                    
                
                    <div class="button button2" id="custpopkey" onclick="venddisplay()" style="width: 18%;background-color: transparent;border: none;">
                  <i class="fa fa-search-plus" aria-hidden="true"></i>
                </div>
                
                <div id="overLay"></div>
                <div class="popupBox" id="xPopup"></div>
           </div>

           <div class="col-md-1"><label class="div-txt">MOP : </label></div>
           <div class="col-md-2">
             <select name="payment"  id="mop" class="form-control txtborder">
                 <?php foreach($paymode as $p): ?>
                    <option value=

                    <?= $p['id']; ?>>
                    <?= $p['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select>
           </div>

           <div class="col-md-2">
             <div class="row">
              <div class="col-md-5"><label class="div-txt">Cr.Days :</label></div>
              <div class="col-md-7"><input type="text" name="crdays" id="crdays" class="form-control txtborder due-width" value="0"></div>

                </div>
           </div>
         </div>
         
         <div class="row" style="margin-left: -20px">
           <div class="col-md-2">
           	<div class="row">
           		<div class="col-md-5"><label class="div-txt">SaleType : </label></div>
           		<div class="col-md-7"><select id="saletype" name="saletype"  class=" form-control txtborder">
                 <?php foreach($salemode as $s): ?>
                    <option value=

                    <?= $s['id']; ?>>
                    <?= $s['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select></div>
           	</div>
           	
             
           </div>

           <div class="col-md-2">
           	<div class="row">
           		<div class="col-md-5"><label class="div-txt">Date  : </label></div>
           		<div class="col-md-7"><?php 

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

           <div class="col-md-1"><label class="div-txt">Address : </label></div>
           <div class="col-md-2"><textarea  rows="1" cols="40"  name="address" id="address" class="form-control txtborder" style="resize: none;"></textarea></div>

           <div class="col-md-1"><label class="div-txt">Tel No : </label></div>
           <div class="col-md-2"><input type="text" name="contactno"  id="contactno" class="form-control txtborder" ></div>


           <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Due Date :</label></div>
              <div class="col-md-7"><input type="date" name="duedate" id="duedate" value="<?php echo $due_date; ?>" class="form-control txtborder due-width" value="0" ></div>
            </div>
            
            </div>
         </div>
                
              
       
      <hr>
      <!-- </div> -->
  <!-- </div> -->


  <div class="container-fluid">

  <section class="row"  ng-app="invoice" ng-controller="InvoiceController">
    <div style="overflow: scroll;height: 240px">
      
      
    <table class="table table-hover" id = "pricetable" >
                 <thead style="font-size:10px;">
      <tr>
        <th width="1%">Sl. No</th>
        <th width="13%">Barcode</th>
        <th>Name</th>
        <th width="10%">Unit</th>
        <th width="6%" class="text-right">Qty</th>
        <th width="6%" class="text-right">Rate</th>
        <th width="9%" class="text-right">Amount</th>
        <th width="5%" class="text-right">Disc%</th>
        <th width="7%" class="text-right">Disc.Amt</th>
        <th width="7%" class="text-right">Taxable</th>
      
        <th width="10%" class="text-right">Gr.Amt</th>
        <th width="9%" class="text-right">Total</th>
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
      <td class="td-padding"><input type="number" ng-model="item.disc" id="disc{{$index}}" name="disc[]" onkeypress="finddiscount(this.value,this.id)" class="form-control table-hight" style="text-align: right;"    /></td>
      <td class="td-padding"><input type="number" ng-model="item.discamt" id="discamt{{$index}}" name="discamt[]" onblur="finddiscountpercent(this.value,this.id)"    class="form-control table-hight" style="text-align: right;"  /></td>
      <td class="td-padding"><input type="number" ng-model="item.taxable" id="taxable{{$index}}" name="taxable[]"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  /></td>
      <td class="td-padding"><input type="number" ng-model="item.grossamount" id="grossamount{{$index}}" name="grossamount[]" readonly style="background: #cbcaca;text-align: right;"  class="form-control table-hight"  /></td>
      <td class="td-padding"><input type="number"   name="ptotal[]" ng-model="item.ptotal" id="ptotal{{$index}}" readonly="readonly"  style="text-align: right;background: #cbcaca"  value="0.00" class="form-control table-hight" /> </td>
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

     <table class="table" >
      <tr>
        <td width="6%" style="vertical-align: middle;">Sales Man </td>
        <td width="12%"><select name="employee" class="form form-control table-hight" >
          <option selected="" disabled="">--Select One--</option>
                 <?php foreach($dataemp as $emp): ?>
                    <option value=

                    <?= $emp['emp_id']; ?>>
                    <?= $emp['ename']; ?>
                  </option>
                <?php endforeach; ?>
              </select></td>
              <td width="8%"></td>
        <td width="9%" style="vertical-align: middle;text-align: right;">Total Qty </td>
        <td width="6%" class="text-right td-padding"><input type="text" name="totqty" id="totqty" readonly value="0.00" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="7%" class="text-right" style="vertical-align: middle;">Total Amount </td>
        <td width="9%" class="text-right td-padding"><input type="text" name="totalamt1" id="totalamt1" readonly align="right" value="0.00" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="5%" class="text-right"></td>
        <td width="5%" class="text-right"></td>
        <td width="5%" class="text-right"></td>
      
        <td width="13%" class="text-right" style="vertical-align: middle;">Net Amount</td>
        <td width="10%" class="text-right td-padding"><input type="text" name="netamt1" id="netamt1" value="0.00" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="1%"></td>
                              
      </tr>
     
     

     
    </table>
  
  </section>
 
</div>


<div class="container-fluid">
  <div class="row" style="padding-bottom:20px;">
    
    <!-- <table width="90%"  style="font-size:11px;padding-right: 10px" align="right">
     <tr>
              <td>
                <label>Sales Man  : &nbsp;</label>
              </td>
              <td>
                <select name="employee" class="form-control txtborder" >
                 <?php foreach($dataemp as $emp): ?>
                    <option value=

                    <?= $emp['emp_id']; ?>>
                    <?= $emp['ename']; ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </td>
            <td>
          <label>Total Amount : &nbsp;</label>
          </td>
          <td style="width: 10%">
          <input type="text" name="totalamt1" id="totalamt1" readonly align="right" value="0.00" style="text-align: right;background: #cbcaca" class=" form-control txtborder" readonly>
          </td>
        
          <td>c
          <label>Total Qty : &nbsp;</label>
          </td>
          <td style="width: 10%">
          <input type="text" name="totqty" id="totqty" readonly value="0.00" style="text-align: right;background: #cbcaca" class=" form-control txtborder" readonly>
          </td>
           <td>
          <label>Net Amount : &nbsp;</label>
          </td>
          <td style="width: 15%">
          <input type="text" name="netamt1" id="netamt1" value="0.00" style="text-align: right;background: #cbcaca" class=" form-control txtborder" readonly>
          </td>
         

          </tr>
          </table> -->
    <div class="col-sm-9">
    <ul class="nav nav-tabs navbar-expand-md" data-toggle="collapse" >
    <li class="active"><a data-toggle="tab" href="#General">Bill Details</a></li>
    <li><a data-toggle="tab" href="#Settings">Card Info</a></li>
    
    </ul>
<div class="tab-content" style="padding-bottom:12px;padding-right: 2px;padding-left:2px;">
  <div id="General" class="tab-pane fade in active" style="padding-top:10px;padding-right: 8px;">
    <div style="overflow-x:unset;">
     

     <div class="row">
  <div class="col-md-2"><label>GrossTotal : </label></div>
  <div class="col-md-3"><input type="text" name="grosstotal" id="grosstotal" value="0.00" readonly="readonly" style="text-align: right;width: 60%;background: #cbcaca" class=" form-control" readonly></div>
  <div class="col-md-2"> <label>Other Add : </label></div>
  <div class="col-md-4"><input type="number" name="oaamount" id="oaamount" value="0.00" onblur="addoaamount()" style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 40%;padding: 6px 12px;">
          <input type="text" name="oadesc" id="oadesc" style="padding-top:9px;text-align: left;width: 58%;height: 34px;border-radius:4px;padding: 6px 12px;"></div>
</div>
          
         <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Total Discount : </label></div>
           <div class="col-md-3"><input type="number" name="tdamount" id="tdamount" value="0.00" style="text-align: right;width: 60%;background: #cbcaca" class="form-control txtborder" readonly></div>
           <div class="col-md-2"><label>Other Ded : </label></div>
           <div class="col-md-4"><input type="number" name="odamt" id="odamt" value="0.00" onblur="decreaseamt()"  style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 40%;padding: 6px 12px;">
          <input type="text" name="oddesc" id="oddesc"  style="padding-top:9px;text-align: left;width: 58%;height: 34px;border-radius:4px;padding: 6px 12px;">
          </div>
         </div>
          
                   <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Total Taxable : </label></div>
           <div class="col-md-3"><input type="number" name="totaltaxable" id="totaltaxable" value="0.00" style="text-align: right;width: 60%;background: #cbcaca" class="form-control txtborder" readonly></div>
           <div class="col-md-2"></div>
           <div class="col-md-3"></div>
         </div>

          <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Discount : </label></div>
           <div class="col-md-3">
           	<input type="number" name="discountper" id="discountper" onblur="findtotaldiscountamt()" style="width:20%;padding-top: 9px;text-align: right;height: 34px;padding: 6px 12px;" value="0.00" placeholder="%">
            <input type="number" name="totaldiscountamt" id="totaldiscountamt"  onblur="findtotaldiscountpercent()" style="padding-top:9px;width: 78%;text-align: right;height: 34px;padding: 6px 12px;" value="0.00" placeholder="Value">
           </div>
           <div class="col-md-2"><label id="labelamt">Net Amount : </label></div>
           <div class="col-md-4">
           	<input type="number" name="netamount" class=" form-control txtborder" id="netamount" value="0.00" style="text-align: right;height: 34px;border-radius:4px;background: #cbcaca" readonly>
           </div>
         </div>

                  <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Remarks : </label></div>
           <div class="col-md-3"><input type="text" name="remarks" id="remarks" class=" form-control" ></div>
           <div class="col-md-2"><label>Sell Terms : </label></div>
           <div class="col-md-4"><input type="text" name="sterms" id="sterms" class=" form-control" ></div>
         </div>

    </div>
  </div>

<div id="Settings" class="tab-pane fade" style="padding-top:37px;">
          <table>
    <tbody style="font-size:11px;font-weight:400;">
        <tr>
          <td>
          <label>Card Name : &nbsp;</label>
          </td>
          <td>
          <input type="text" name="cardname" id="cardname" class=" form-control txtborder">
          </td>
          <td>
          <label>Card No : &nbsp;</label>
          </td>
          <td>
          <input type="text" name="cardno" id="cardno" class=" form-control txtborder">
          </td>
          
          
        </tr>
      </tbody>
    </table>
  </div>
  
  
  </div>
  </div>
  <div class="col-sm-3"><br>
       <div class="row">
         <div class="col-md-6 col-sm-6"> <label class="div-txt">Cash Recieved :</label></div>
         <div class="col-md-6 col-sm-6"><input type="number" name="rcvamt" id="rcvamt" onblur="receivedamt()" onkeypress="receivedamt()" value="0.00" style="text-align: right;width: 100%" class=" form-control txtborder"></div>
       </div>
     
       <div class="row">
         <div class="col-md-6 col-sm-6 text-danger h4"><label  class="div-txt">Balance</label></div>
         <div class="col-md-6 col-sm-6 text-danger h4" >  <label id="label1"  class="div-txt" style="text-align: left;">0</label></div>
       </div>
       <div class="row">
        <div class="col-md-6 col-sm-6 text-danger h4"><label   class="div-txt">Net Amount</label></div>
         <div class="col-md-6 col-sm-6 text-danger h4" ><label  id="label2" class="div-txt" style="text-align: left;">0</label></div>
       </div>
       <div class="row">
         <div class="col-md-6 col-sm-6">
          <button type="button" class="btn btn-default" style="width: 100%" id="save" >
             <i class="fa fa-save"></i>&nbsp;Save [F2] 
           </button> 
         </div>
         <div class="col-md-6 col-sm-6">
          <button type="button" class="btn btn-default" style="width: 100%" id="print">
            <span class="glyphicon glyphicon-print"></span>&nbsp; Print [F4]
          </button>
        </div>
      </div>
      <div class="row" style="padding-top: 5px">
        <div class="col-md-6 col-sm-6">
          <button type="button"  onclick="return cls()" class="btn btn-default" style="width: 100%" >
          <i class="glyphicon glyphicon-remove"></i>&nbsp;Close
        </button>  
      </div>
      <div class="col-md-6 col-sm-6">
        <button type="button" class="btn btn-default" style="width: 100%"  onClick="history.go(0)" VALUE="Refresh">
        <i class="glyphicon glyphicon-refresh" aria-hidden="true"></i>&nbsp;Refresh
      </button>
    </div>
  </div>

  </div>
</div>
</div>

<div style="height:100px;">
<div class="container-fluid">
    

    

    

    
    </form>
</div>
</div>
                        </div>

                        <div class="tab-pane fade" id="tab2default"> 
                           <h3 style="text-align: center;">List invoice</h3>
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
window.onload = function(e){ 
    
}
/*window.onload = function(e){ 
$.ajax({
    url: 'checkosajax.php',
    type: 'post',
    success: function(response){ 
//alert(response);
if(response==0){

// Get the modal
var modal = document.getElementById('osModal');

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks the button, open the modal 

modal.style.display = "block";

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}

span.onclick = function() {
  modal.style.display = "none";
}

}
    }
  });

    
}
function insertos(){
  var openingbalance = document.getElementById('openingbalance').value;
  //alert(openingbalance);
  $.ajax({
    url: 'insertos.php',
    type: 'post',
    data:{'op':openingbalance, 'action':'insertos'},
    success: function(response){
      //alert(response);
    }
  });
}

 function cls() {
 
   window.close();
 }
*/
function sprint(id){
/*if(confirm("Is it Slip Format?"))
    {*/
        window.location.reload();
        printWindow = window.open('/salesinvoice/print.php?id='+id, '_blank');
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
 
/*
function dispitemname(id)
{
var value = $("#"+id).val();
  // alert(value);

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

taxtype =  document.getElementById("taxtype").value


//alert(obj['staxincl']);
//alert(obj['taxrate']);
//alert(taxtype);
//alert(obj['srate']);

//if(typeof(obj['mrp']) != 'undefined' )
// {
//  document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
//}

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








/*function displayrate(e,id)
{

 var value = $("#"+id).val();
//alert(value); 
if(value != '')
{
   $.ajax({
    url: 'sendajaxfile.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
      //  alert(response);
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
   document.getElementById("unitmode"+obj['barid'] ).value =0 ; 
    
}
taxtype =  document.getElementById("taxtype").value


//alert(obj['staxincl']);
//alert(obj['taxrate']);
//alert(taxtype);
//alert(obj['srate']);

//if(typeof(obj['mrp']) != 'undefined' )
// {
//  document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
//}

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

}
*/
 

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

taxtype =  document.getElementById("taxtype").value


//alert(obj['staxincl']);
//alert(obj['taxrate']);
//alert(taxtype);
//alert(obj['srate']);

//if(typeof(obj['mrp']) != 'undefined' )
// {
//  document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
//}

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
//alert(value); 
if(value != '')
{
   mystring = value.substring(0, 5);
   
   if(mystring != 99910)
   {
        $.ajax({
    url: 'sendajaxfile.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
      //  alert(response);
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
//alert(obj['mainunit']);
if(typeof(obj['mainunit']) != 'undefined' )
 {
 document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;
}
else
{
   document.getElementById("unitmode"+obj['barid'] ).value =0 ; 
    
}
taxtype =  document.getElementById("taxtype").value


//alert(obj['staxincl']);
//alert(obj['taxrate']);
//alert(taxtype);
//alert(obj['srate']);

//if(typeof(obj['mrp']) != 'undefined' )
// {
//  document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
//}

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
     
       mystring2 = value.substring(6, 10);
        var  mystring3 =  mystring2.slice(-2);
         var  mystring4 =  value.substring(5, 8);
         if(mystring4.charAt(0) ==  0)
         {
             
             mystring4 = value.substring(6, 8);
         }
         
         mystring1  = mystring4 + '.' + mystring3 ;
         
         
         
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
     
var taxtype =  document.getElementById("taxtype").value;
if(taxtype == 42)
{
  var qty = parseFloat( document.getElementById("salerate"+idx).value);
var value = parseFloat( document.getElementById("qty"+idx).value);
var tot2 = parseFloat(qty) * parseFloat(value) ;

var tot3 = tot2.toFixed(2);
document.getElementById("amount"+idx).value = tot3;
var amount = parseFloat(document.getElementById("amount"+idx ).value);


     var sgstamt =parseFloat((document.getElementById("sgst"+idx ).value )  ) ;
  var cgstamt = parseFloat((document.getElementById("cgst"+idx ).value )  ) ;
  var igst = sgstamt + cgstamt ;
var totper = parseFloat(igst) + 100 ;
var taxable =parseFloat( tot3) * igst / totper ;
var tamt =parseFloat( tot3) -parseFloat(taxable);
document.getElementById("taxable"+idx ).value = tamt.toFixed(2);
var discountper = parseFloat(document.getElementById("disc"+idx ).value);

if(isNaN(discountper) == true)
{
 document.getElementById("grossamount"+idx ).value =tamt.toFixed(2);
var sgstamt =parseFloat((document.getElementById("sgst"+idx ).value )) ;
var sgstvale = parseFloat(document.getElementById("grossamount"+idx ).value) * parseFloat(sgstamt)/100;
var cgstamt = parseFloat((document.getElementById("cgst"+idx ).value )) ;
var cgstvalue =  parseFloat(document.getElementById("grossamount"+idx ).value) * parseFloat(cgstamt)/100;


var  netamt = parseFloat(sgstvale) + parseFloat(cgstvalue) + parseFloat(document.getElementById("grossamount"+idx ).value);
 document.getElementById("ptotal"+idx ).value =netamt.toFixed(2);
}
else
{

var discountper = parseFloat(document.getElementById("disc"+idx ).value);
var taxamt = document.getElementById("taxable"+idx ).value ;
var discountamt = (taxamt * discountper) /100 ;
document.getElementById("discamt"+idx ).value =discountamt.toFixed(2);
var gamt1 = parseFloat(taxamt) - parseFloat(discountamt);
document.getElementById("grossamount"+idx ).value =gamt1.toFixed(2);
var sgstamt =parseFloat((document.getElementById("sgst"+idx ).value )) ;
var sgstvale = parseFloat(document.getElementById("grossamount"+idx ).value) * parseFloat(sgstamt) / 100;
var cgstamt = parseFloat((document.getElementById("cgst"+idx ).value )) ;
var cgstvalue =  parseFloat(document.getElementById("grossamount"+idx ).value) * parseFloat(cgstamt) / 100;
var  netamt = parseFloat(sgstvale) + parseFloat(cgstvalue) + parseFloat(document.getElementById("grossamount"+idx ).value);
 document.getElementById("ptotal"+idx ).value =netamt.toFixed(2);


}

 //var  netamt = parseFloat(tot3 ) + parseFloat(taxable);
 // document.getElementById("ptotal"+idx ).value =netamt.toFixed(2);


      
   /* var discountper = parseFloat(document.getElementById("disc"+idx ).value); 
      var discountamt = (amount * discountper) /100 ;

   document.getElementById("discamt"+idx ).value =discountamt.toFixed(2) ;

  var grossamt = parseFloat(amount) - parseFloat(discountamt) ;
 document.getElementById("grossamount"+idx ).value = grossamt.toFixed(2);

     var sgstamt =parseFloat((document.getElementById("sgst"+idx ).value )  ) ;
  var cgstamt = parseFloat((document.getElementById("cgst"+idx ).value )  ) ;
  var igst = sgstamt + cgstamt ;
    var taxable = grossamt * igst / 100 ;
  document.getElementById("taxable"+idx ).value = taxable.toFixed(2);
    var  netamt = parseFloat(grossamt ) + parseFloat(taxable);
  document.getElementById("ptotal"+idx ).value =netamt.toFixed(2);
*/

}

 if(taxtype == 43)
{
     var qty = parseFloat( document.getElementById("salerate"+idx).value);
var value = parseFloat( document.getElementById("qty"+idx).value);
var tot2 = parseFloat(qty) * parseFloat(value) ;

var tot3 = tot2.toFixed(2);
document.getElementById("amount"+idx).value = tot3;
var amount = parseFloat(document.getElementById("amount"+idx ).value);
      
    var discountper = parseFloat(document.getElementById("disc"+idx ).value); 
      var discountamt = (amount * discountper) /100 ;

   document.getElementById("discamt"+idx ).value =discountamt.toFixed(2) ;

  var grossamt = parseFloat(amount) - parseFloat(discountamt) ;
 document.getElementById("grossamount"+idx ).value = grossamt.toFixed(2);
document.getElementById("taxable"+idx ).value = 0.00;

document.getElementById("ptotal"+idx ).value =grossamt.toFixed(2);




}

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






function findtotalbyqty(value,id1)
{
 var num = id1.match(/\d+/g);
 var idx = num[0];
 var qty =  document.getElementById("mrp"+idx).value;

 document.getElementById("ptotal"+idx ).value = qty *  value ;
grandtotalamt();
}

function grandtotalamt()
{
var gtot = 0;
var qtot = 0;
var atot = 0;
var grtot = 0 ;
var discamt = 0;
var tottax = 0 ;
//alert("testing");
var names = document.getElementsByName('ptotal[]');
var grandtotal = document.getElementsByName('ptotal[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
   // alert(names[i].value);
   if(names[i].value != '')
       {
        gtot +=  parseFloat(names[i].value) ;
       }
     
  }

var names = document.getElementsByName('amount[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
    //alert(names[i].value);
       if(names[i].value != '')
       {
        atot +=  parseFloat(names[i].value) ;
       }
     
  }

var names = document.getElementsByName('grossamount[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
    //alert(names[i].value);
   if(names[i].value != '')
   {
        grtot +=  parseFloat(names[i].value) ;
   }    
     
  }


var names = document.getElementsByName('discamt[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
    //alert(names[i].value);
     if(names[i].value != '')
   {
        discamt +=  parseFloat(names[i].value) ;
   } 
  }


var names = document.getElementsByName('taxable[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
     if(names[i].value != '')
   {
        tottax +=  parseFloat(names[i].value) ;
   }
  }



var names1 = document.getElementsByName('qty[]');
 for (var i = 0, iLen = names1.length; i < iLen; i++) {
  if((grandtotal[i].value) != 0 )
 {
    
        qtot +=  parseFloat(names1[i].value) ;
     
  }
}

document.getElementById("totaltaxable").value = tottax.toFixed(2);

document.getElementById("tdamount").value = discamt.toFixed(2);

document.getElementById("totalamt1").value =atot.toFixed(2);
var roundnet1 = Math.round(gtot);
document.getElementById("netamt1").value =roundnet1.toFixed(2);
document.getElementById("netamount").value =gtot.toFixed(2);
$('#label2').text(gtot.toFixed(2));
document.getElementById("grosstotal").value = grtot.toFixed(2);

document.getElementById("totqty").value =qtot.toFixed(3);
findtotaldiscountamt();
addoaamount();
decreaseamt();

}




/*

$(document).keyup(function(e) {

  // Set self as the current item in focus
  var self = $(':focus'),
      // Set the form by the current item in focus
      form = self.parents('form:eq(0)'),
      focusable;

  // Array of Indexable/Tab-able items
  focusable = form.find('input,a,button,textarea,div[contenteditable=true]').filter(':visible');

  function enterKey(){
    if (e.which === 13 && !self.is('textarea,div[contenteditable=true]')) { // [Enter] key

      // If not a regular hyperlink/button/textarea
      if ($.inArray(self, focusable) && (!self.is('a,button'))){
        // Then prevent the default [Enter] key behaviour from submitting the form
        e.preventDefault();
      } // Otherwise follow the link/button as by design, or put new line in textarea

      // Focus on the next item (either previous or next depending on shift)
      focusable.eq(focusable.index(self) + (e.shiftKey ? -1 : 1)).focus();

      return false;
    }
  }
  
  // We need to capture the [Shift] key and check the [Enter] key either way.
  if (e.shiftKey) { enterKey() } else { enterKey() }
  
  
  
});

*/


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
 
  //if(e.keyCode==113){

  // display(1);
 // }

 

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
//alert(obj['mainunit']);
if(typeof(obj['mainunit']) != 'undefined' )
 {
 document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;
}

taxtype =  document.getElementById("taxtype").value




if(typeof(obj['barcode']) != 'undefined' )
 {
  document.getElementById("barcode"+obj['barid'] ).value =obj['barcode'] ;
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

document.getElementById("qty"+obj['barid'] ).focus() ;
grandtotalamt();

$('#myModal').modal('hide'); 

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


/*

if(typeof(string[4]) != 'undefined' )
 {
 document.getElementById("address").value = string[4] ;
}

if(typeof(string[1]) != 'undefined' )
 {
 document.getElementById("custname").value = string[1] ;
}

if(typeof(string[3]) != 'undefined' )
 {
  document.getElementById("contactno").value = string[3] ;
}

*/
 $.ajax({
    url: '../config/venddisplayfile.php',
    type: 'post',
    data: {userid: string[1] },
    success: function(response){ 
  //alert(response);
var obj = JSON.parse(response);
//alert("name"+ obj['name'] );


if(typeof(obj['name']) != 'undefined' )
 {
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
//alert();
net = document.getElementById("netamt1").value;
if(net!=0){

 saveinv();
 
}
else{
  alert("Item details must be specified!");
}

 });
$(document).on('click', '#save', function(){ 
//alert();
net = document.getElementById("netamt1").value;
if(net!=0){

 saveinvs();
 
}
else{
  alert("Item details must be specified!");
}

 });

function saveinv(){
//var name =($('[name="code[]"]').serialize());
//alert($("#f1").serialize());

//var custname =($('[name="name[]"]').serialize());
//alert(custname);
//var customername = $("#custname").val();
//alert(customername);

$('input[name="code[]"]').each(function(){
  //alert($(this).val());
//var name = $(this).val();
});
//alert(name);

var id=document.getElementById("invoiceno").value;

 $.ajax({
    url: 'insert.php',
    type: 'POST',
   // data: {email: name,custname:custname},
     data:$("#f1").serialize(),
    success: function(data){ 
     // alert(data);
    var obj = JSON.parse(data);
var pid=obj['id'];
if(pid != 0 )
{

var invoiceno=obj['invoiceno'];
alert("Invoice No: "+invoiceno+" Sucessfully Saved" );
   /*if(confirm("Is it Slip Format?"))
    {*/
        printWindow=window.open('/print/print.php?id='+pid, '_blank');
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
//var name =($('[name="code[]"]').serialize());
//alert($("#f1").serialize());


//var custname =($('[name="name[]"]').serialize());
//alert(custname);
//var customername = $("#custname").val();
//alert(customername);

$('input[name="code[]"]').each(function(){
  //alert($(this).val());
//var name = $(this).val();
});
//alert(name);
var id=document.getElementById("invoiceno").value;
 $.ajax({
    url: 'insert.php',
    type: 'POST',
    // data: {email: name,custname:custname},
    data:$("#f1").serialize(),
    success: function(data){ 
    //alert(data);
    var obj = JSON.parse(data);
    var invoiceno=obj['invoiceno'];
    alert("Invoice No: "+invoiceno+" Sucessfully Saved" );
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
<link href="../dist/css/msgbox.css" rel="stylesheet">
<div id="live-chat">       
        <header class="clearfix">           
            <a href="" class="chat-close">x</a>
            <h4 style="color: white"><?php echo $_SESSION['c_name']." - ".$_SESSION['u_name'] ?>   </h4>
            <span class="chat-message-counter">3</span>
        </header>
    </div>
<!-- ------- End Actived User in chat box------------- -->
</body>
</html>



<!--<script>
document.getElementById("x").onclick = function () {
var xpopup = document.getElementById("xPopup");
    xpopup.style.display = "block";
}
</script>-->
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
  `$('barcode0').focus();`
});

</script>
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
  <title>Sales Invoice</title>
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
  label {
  display: block;
  text-align: right;
  font-weight: bold;
}
div{
   font-weight: bold;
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


$smt = $connect->prepare("SELECT sno from `branch` where id = $branch");

$smt->execute();
$invl = $smt->fetchAll();



?>
<!--<form>-->
<!--firstheadertable-->

</head>
<body style="font-size: 11px;font-weight: bold;">
  <form id="f1">
<div class="row">
      <div class="col-md-12">
            <div class="panel with-nav-tabs panel-default">
                <div class="panel-heading">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#tab1default" data-toggle="tab">New invoice</a></li>
                            <li><a href="#tab2default" data-toggle="tab">List Invoice</a></li>
                            <h3 style="    text-align: center;">Sales</h3>
                        </ul>
                </div>
                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane fade in active" id="tab1default">
                          <!-- <div class="container-fluid" style="background-color: #fff"> -->
       
      <!-- <div style="overflow-x:unset;background-color: #fff" class="header" id="myHeader"> -->
         <!-- <h3 style="text-align: center;">New invoice</h3> -->
         <!-- <hr> -->
      
         <div class="row" style="margin-left: -20px">
           <div class="col-md-2">
           	<div class="row">
           		<div class="col-md-5"><label class="div-txt">Tax :</label></div>
           		<div class="col-md-7"><select id="taxtype"  name="taxtype" class="form-control txtborder">
                   <?php foreach($etype as $e): ?>
                    <option value=

                    <?= $e['id']; ?>>
                    <?= $e['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select></div>
           	</div>
           	
           	
           </div>

           <div class="col-md-2">
           	<div class="row">
           		<div class="col-md-5"><label class="div-txt">Invoice # :</label></div>
           		<div class="col-md-7"><input type="text" name="invoiceno" id="invoiceno" value="<?php echo ++$invl[0]['sno'];?>" align="right" class=" form-control txtborder"   style="margin-left: -18px;width:120%;text-align: right;"></div>
           	</div>
           	
           	
           </div>

           <div class="col-md-1"><label class="div-txt">Customer :</label></div>
           <div class="col-md-2">
            
                <input type="text" name="custname" id="custname" value="CASH SALE" onblur="dispcust(this.value)" style="padding-top:12px;width: 80%;text-align: center;padding: 6px 12px;">
                  <input type="hidden" name="acid" id="acid" value="185">
                    
                
                    <div class="button button2" id="custpopkey" onclick="venddisplay()" style="width: 18%;background-color: transparent;border: none;">
                  <i class="fa fa-search-plus" aria-hidden="true"></i>
                </div>
                
                <div id="overLay"></div>
                <div class="popupBox" id="xPopup"></div>
           </div>

           <div class="col-md-1"><label class="div-txt">MOP : </label></div>
           <div class="col-md-2">
             <select name="payment"  id="mop" class="form-control txtborder">
                 <?php foreach($paymode as $p): ?>
                    <option value=

                    <?= $p['id']; ?>>
                    <?= $p['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select>
           </div>

           <div class="col-md-2">
             <div class="row">
              <div class="col-md-5"><label class="div-txt">Cr.Days :</label></div>
              <div class="col-md-7"><input type="text" name="crdays" id="crdays" class="form-control txtborder due-width" value="0"></div>

                </div>
           </div>
         </div>
         
         <div class="row" style="margin-left: -20px">
           <div class="col-md-2">
           	<div class="row">
           		<div class="col-md-5"><label class="div-txt">SaleType : </label></div>
           		<div class="col-md-7"><select id="saletype" name="saletype"  class=" form-control txtborder">
                 <?php foreach($salemode as $s): ?>
                    <option value=

                    <?= $s['id']; ?>>
                    <?= $s['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select></div>
           	</div>
           	
             
           </div>

           <div class="col-md-2">
           	<div class="row">
           		<div class="col-md-5"><label class="div-txt">Date  : </label></div>
           		<div class="col-md-7"><?php 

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

           <div class="col-md-1"><label class="div-txt">Address : </label></div>
           <div class="col-md-2"><textarea  rows="1" cols="40"  name="address" id="address" class="form-control txtborder" style="resize: none;"></textarea></div>

           <div class="col-md-1"><label class="div-txt">Tel No : </label></div>
           <div class="col-md-2"><input type="text" name="contactno"  id="contactno" class="form-control txtborder" ></div>


           <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Due Date :</label></div>
              <div class="col-md-7"><input type="date" name="duedate" id="duedate" value="<?php echo $due_date; ?>" class="form-control txtborder due-width" value="0" ></div>
            </div>
            
            </div>
         </div>
                
              
       
      <hr>
      <!-- </div> -->
  <!-- </div> -->


  <div class="container-fluid">

  <section class="row"  ng-app="invoice" ng-controller="InvoiceController">
    <div style="overflow: scroll;height: 240px">
      
      
    <table class="table table-hover" id = "pricetable" >
                 <thead style="font-size:10px;">
      <tr>
        <th width="1%">Sl. No</th>
        <th width="13%">Barcode</th>
        <th>Name</th>
        <th width="10%">Unit</th>
        <th width="6%" class="text-right">Qty</th>
        <th width="6%" class="text-right">Rate</th>
        <th width="9%" class="text-right">Amount</th>
        <th width="5%" class="text-right">Disc%</th>
        <th width="7%" class="text-right">Disc.Amt</th>
        <th width="7%" class="text-right">Taxable</th>
      
        <th width="10%" class="text-right">Gr.Amt</th>
        <th width="9%" class="text-right">Total</th>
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
      <td class="td-padding"><input type="number" ng-model="item.disc" id="disc{{$index}}" name="disc[]" onkeypress="finddiscount(this.value,this.id)" class="form-control table-hight" style="text-align: right;"    /></td>
      <td class="td-padding"><input type="number" ng-model="item.discamt" id="discamt{{$index}}" name="discamt[]" onblur="finddiscountpercent(this.value,this.id)"    class="form-control table-hight" style="text-align: right;"  /></td>
      <td class="td-padding"><input type="number" ng-model="item.taxable" id="taxable{{$index}}" name="taxable[]"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  /></td>
      <td class="td-padding"><input type="number" ng-model="item.grossamount" id="grossamount{{$index}}" name="grossamount[]" readonly style="background: #cbcaca;text-align: right;"  class="form-control table-hight"  /></td>
      <td class="td-padding"><input type="number"   name="ptotal[]" ng-model="item.ptotal" id="ptotal{{$index}}" readonly="readonly"  style="text-align: right;background: #cbcaca"  value="0.00" class="form-control table-hight" /> </td>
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

     <table class="table" >
      <tr>
        <td width="6%" style="vertical-align: middle;">Sales Man </td>
        <td width="12%"><select name="employee" class="form form-control table-hight" >
          <option selected="" disabled="">--Select One--</option>
                 <?php foreach($dataemp as $emp): ?>
                    <option value=

                    <?= $emp['emp_id']; ?>>
                    <?= $emp['ename']; ?>
                  </option>
                <?php endforeach; ?>
              </select></td>
              <td width="8%"></td>
        <td width="9%" style="vertical-align: middle;text-align: right;">Total Qty </td>
        <td width="6%" class="text-right td-padding"><input type="text" name="totqty" id="totqty" readonly value="0.00" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="7%" class="text-right" style="vertical-align: middle;">Total Amount </td>
        <td width="9%" class="text-right td-padding"><input type="text" name="totalamt1" id="totalamt1" readonly align="right" value="0.00" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="5%" class="text-right"></td>
        <td width="5%" class="text-right"></td>
        <td width="5%" class="text-right"></td>
      
        <td width="13%" class="text-right" style="vertical-align: middle;">Net Amount</td>
        <td width="10%" class="text-right td-padding"><input type="text" name="netamt1" id="netamt1" value="0.00" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="1%"></td>
                              
      </tr>
     
     

     
    </table>
  
  </section>
 
</div>


<div class="container-fluid">
  <div class="row" style="padding-bottom:20px;">
    
    <!-- <table width="90%"  style="font-size:11px;padding-right: 10px" align="right">
     <tr>
              <td>
                <label>Sales Man  : &nbsp;</label>
              </td>
              <td>
                <select name="employee" class="form-control txtborder" >
                 <?php foreach($dataemp as $emp): ?>
                    <option value=

                    <?= $emp['emp_id']; ?>>
                    <?= $emp['ename']; ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </td>
            <td>
          <label>Total Amount : &nbsp;</label>
          </td>
          <td style="width: 10%">
          <input type="text" name="totalamt1" id="totalamt1" readonly align="right" value="0.00" style="text-align: right;background: #cbcaca" class=" form-control txtborder" readonly>
          </td>
        
          <td>c
          <label>Total Qty : &nbsp;</label>
          </td>
          <td style="width: 10%">
          <input type="text" name="totqty" id="totqty" readonly value="0.00" style="text-align: right;background: #cbcaca" class=" form-control txtborder" readonly>
          </td>
           <td>
          <label>Net Amount : &nbsp;</label>
          </td>
          <td style="width: 15%">
          <input type="text" name="netamt1" id="netamt1" value="0.00" style="text-align: right;background: #cbcaca" class=" form-control txtborder" readonly>
          </td>
         

          </tr>
          </table> -->
    <div class="col-sm-9">
    <ul class="nav nav-tabs navbar-expand-md" data-toggle="collapse" >
    <li class="active"><a data-toggle="tab" href="#General">Bill Details</a></li>
    <li><a data-toggle="tab" href="#Settings">Card Info</a></li>
    
    </ul>
<div class="tab-content" style="padding-bottom:12px;padding-right: 2px;padding-left:2px;">
  <div id="General" class="tab-pane fade in active" style="padding-top:10px;padding-right: 8px;">
    <div style="overflow-x:unset;">
     

     <div class="row">
  <div class="col-md-2"><label>GrossTotal : </label></div>
  <div class="col-md-3"><input type="text" name="grosstotal" id="grosstotal" value="0.00" readonly="readonly" style="text-align: right;width: 60%;background: #cbcaca" class=" form-control" readonly></div>
  <div class="col-md-2"> <label>Other Add : </label></div>
  <div class="col-md-4"><input type="number" name="oaamount" id="oaamount" value="0.00" onblur="addoaamount()" style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 40%;padding: 6px 12px;">
          <input type="text" name="oadesc" id="oadesc" style="padding-top:9px;text-align: left;width: 58%;height: 34px;border-radius:4px;padding: 6px 12px;"></div>
</div>
          
         <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Total Discount : </label></div>
           <div class="col-md-3"><input type="number" name="tdamount" id="tdamount" value="0.00" style="text-align: right;width: 60%;background: #cbcaca" class="form-control txtborder" readonly></div>
           <div class="col-md-2"><label>Other Ded : </label></div>
           <div class="col-md-4"><input type="number" name="odamt" id="odamt" value="0.00" onblur="decreaseamt()"  style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 40%;padding: 6px 12px;">
          <input type="text" name="oddesc" id="oddesc"  style="padding-top:9px;text-align: left;width: 58%;height: 34px;border-radius:4px;padding: 6px 12px;">
          </div>
         </div>
          
                   <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Total Taxable : </label></div>
           <div class="col-md-3"><input type="number" name="totaltaxable" id="totaltaxable" value="0.00" style="text-align: right;width: 60%;background: #cbcaca" class="form-control txtborder" readonly></div>
           <div class="col-md-2"></div>
           <div class="col-md-3"></div>
         </div>

          <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Discount : </label></div>
           <div class="col-md-3">
           	<input type="number" name="discountper" id="discountper" onblur="findtotaldiscountamt()" style="width:20%;padding-top: 9px;text-align: right;height: 34px;padding: 6px 12px;" value="0.00" placeholder="%">
            <input type="number" name="totaldiscountamt" id="totaldiscountamt"  onblur="findtotaldiscountpercent()" style="padding-top:9px;width: 78%;text-align: right;height: 34px;padding: 6px 12px;" value="0.00" placeholder="Value">
           </div>
           <div class="col-md-2"><label id="labelamt">Net Amount : </label></div>
           <div class="col-md-4">
           	<input type="number" name="netamount" class=" form-control txtborder" id="netamount" value="0.00" style="text-align: right;height: 34px;border-radius:4px;background: #cbcaca" readonly>
           </div>
         </div>

                  <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Remarks : </label></div>
           <div class="col-md-3"><input type="text" name="remarks" id="remarks" class=" form-control" ></div>
           <div class="col-md-2"><label>Sell Terms : </label></div>
           <div class="col-md-4"><input type="text" name="sterms" id="sterms" class=" form-control" ></div>
         </div>

    </div>
  </div>

<div id="Settings" class="tab-pane fade" style="padding-top:37px;">
          <table>
    <tbody style="font-size:11px;font-weight:400;">
        <tr>
          <td>
          <label>Card Name : &nbsp;</label>
          </td>
          <td>
          <input type="text" name="cardname" id="cardname" class=" form-control txtborder">
          </td>
          <td>
          <label>Card No : &nbsp;</label>
          </td>
          <td>
          <input type="text" name="cardno" id="cardno" class=" form-control txtborder">
          </td>
          
          
        </tr>
      </tbody>
    </table>
  </div>
  
  
  </div>
  </div>
  <div class="col-sm-3"><br>
       <div class="row">
         <div class="col-md-6 col-sm-6"> <label class="div-txt">Cash Recieved :</label></div>
         <div class="col-md-6 col-sm-6"><input type="number" name="rcvamt" id="rcvamt" onblur="receivedamt()" onkeypress="receivedamt()" value="0.00" style="text-align: right;width: 100%" class=" form-control txtborder"></div>
       </div>
     
       <div class="row">
         <div class="col-md-6 col-sm-6 text-danger h4"><label  class="div-txt">Balance</label></div>
         <div class="col-md-6 col-sm-6 text-danger h4" >  <label id="label1"  class="div-txt" style="text-align: left;">0</label></div>
       </div>
       <div class="row">
        <div class="col-md-6 col-sm-6 text-danger h4"><label   class="div-txt">Net Amount</label></div>
         <div class="col-md-6 col-sm-6 text-danger h4" ><label  id="label2" class="div-txt" style="text-align: left;">0</label></div>
       </div>
       <div class="row">
         <div class="col-md-6 col-sm-6">
          <button type="button" class="btn btn-default" style="width: 100%" id="save" >
             <i class="fa fa-save"></i>&nbsp;Save [F2] 
           </button> 
         </div>
         <div class="col-md-6 col-sm-6">
          <button type="button" class="btn btn-default" style="width: 100%" id="print">
            <span class="glyphicon glyphicon-print"></span>&nbsp; Print [F4]
          </button>
        </div>
      </div>
      <div class="row" style="padding-top: 5px">
        <div class="col-md-6 col-sm-6">
          <button type="button"  onclick="return cls()" class="btn btn-default" style="width: 100%" >
          <i class="glyphicon glyphicon-remove"></i>&nbsp;Close
        </button>  
      </div>
      <div class="col-md-6 col-sm-6">
        <button type="button" class="btn btn-default" style="width: 100%"  onClick="history.go(0)" VALUE="Refresh">
        <i class="glyphicon glyphicon-refresh" aria-hidden="true"></i>&nbsp;Refresh
      </button>
    </div>
  </div>

  </div>
</div>
</div>

<div style="height:100px;">
<div class="container-fluid">
    

    

    

    
    </form>
</div>
</div>
                        </div>

                        <div class="tab-pane fade" id="tab2default"> 
                           <h3 style="text-align: center;">List invoice</h3>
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
window.onload = function(e){ 
    
}
/*window.onload = function(e){ 
$.ajax({
    url: 'checkosajax.php',
    type: 'post',
    success: function(response){ 
//alert(response);
if(response==0){

// Get the modal
var modal = document.getElementById('osModal');

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks the button, open the modal 

modal.style.display = "block";

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}

span.onclick = function() {
  modal.style.display = "none";
}

}
    }
  });

    
}
function insertos(){
  var openingbalance = document.getElementById('openingbalance').value;
  //alert(openingbalance);
  $.ajax({
    url: 'insertos.php',
    type: 'post',
    data:{'op':openingbalance, 'action':'insertos'},
    success: function(response){
      //alert(response);
    }
  });
}

 function cls() {
 
   window.close();
 }
*/
function sprint(id){
/*if(confirm("Is it Slip Format?"))
    {*/
        window.location.reload();
        printWindow = window.open('/salesinvoice/print.php?id='+id, '_blank');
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
 
/*
function dispitemname(id)
{
var value = $("#"+id).val();
  // alert(value);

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

taxtype =  document.getElementById("taxtype").value


//alert(obj['staxincl']);
//alert(obj['taxrate']);
//alert(taxtype);
//alert(obj['srate']);

//if(typeof(obj['mrp']) != 'undefined' )
// {
//  document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
//}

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








/*function displayrate(e,id)
{

 var value = $("#"+id).val();
//alert(value); 
if(value != '')
{
   $.ajax({
    url: 'sendajaxfile.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
      //  alert(response);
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
   document.getElementById("unitmode"+obj['barid'] ).value =0 ; 
    
}
taxtype =  document.getElementById("taxtype").value


//alert(obj['staxincl']);
//alert(obj['taxrate']);
//alert(taxtype);
//alert(obj['srate']);

//if(typeof(obj['mrp']) != 'undefined' )
// {
//  document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
//}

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

}
*/
 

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

taxtype =  document.getElementById("taxtype").value


//alert(obj['staxincl']);
//alert(obj['taxrate']);
//alert(taxtype);
//alert(obj['srate']);

//if(typeof(obj['mrp']) != 'undefined' )
// {
//  document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
//}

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
//alert(value); 
if(value != '')
{
   mystring = value.substring(0, 5);
   
   if(mystring != 99910)
   {
        $.ajax({
    url: 'sendajaxfile.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
      //  alert(response);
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
//alert(obj['mainunit']);
if(typeof(obj['mainunit']) != 'undefined' )
 {
 document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;
}
else
{
   document.getElementById("unitmode"+obj['barid'] ).value =0 ; 
    
}
taxtype =  document.getElementById("taxtype").value


//alert(obj['staxincl']);
//alert(obj['taxrate']);
//alert(taxtype);
//alert(obj['srate']);

//if(typeof(obj['mrp']) != 'undefined' )
// {
//  document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
//}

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
     
       mystring2 = value.substring(6, 10);
        var  mystring3 =  mystring2.slice(-2);
         var  mystring4 =  value.substring(5, 8);
         if(mystring4.charAt(0) ==  0)
         {
             
             mystring4 = value.substring(6, 8);
         }
         
         mystring1  = mystring4 + '.' + mystring3 ;
         
         
         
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
     
var taxtype =  document.getElementById("taxtype").value;
if(taxtype == 42)
{
  var qty = parseFloat( document.getElementById("salerate"+idx).value);
var value = parseFloat( document.getElementById("qty"+idx).value);
var tot2 = parseFloat(qty) * parseFloat(value) ;

var tot3 = tot2.toFixed(2);
document.getElementById("amount"+idx).value = tot3;
var amount = parseFloat(document.getElementById("amount"+idx ).value);


     var sgstamt =parseFloat((document.getElementById("sgst"+idx ).value )  ) ;
  var cgstamt = parseFloat((document.getElementById("cgst"+idx ).value )  ) ;
  var igst = sgstamt + cgstamt ;
var totper = parseFloat(igst) + 100 ;
var taxable =parseFloat( tot3) * igst / totper ;
var tamt =parseFloat( tot3) -parseFloat(taxable);
document.getElementById("taxable"+idx ).value = tamt.toFixed(2);
var discountper = parseFloat(document.getElementById("disc"+idx ).value);

if(isNaN(discountper) == true)
{
 document.getElementById("grossamount"+idx ).value =tamt.toFixed(2);
var sgstamt =parseFloat((document.getElementById("sgst"+idx ).value )) ;
var sgstvale = parseFloat(document.getElementById("grossamount"+idx ).value) * parseFloat(sgstamt)/100;
var cgstamt = parseFloat((document.getElementById("cgst"+idx ).value )) ;
var cgstvalue =  parseFloat(document.getElementById("grossamount"+idx ).value) * parseFloat(cgstamt)/100;


var  netamt = parseFloat(sgstvale) + parseFloat(cgstvalue) + parseFloat(document.getElementById("grossamount"+idx ).value);
 document.getElementById("ptotal"+idx ).value =netamt.toFixed(2);
}
else
{

var discountper = parseFloat(document.getElementById("disc"+idx ).value);
var taxamt = document.getElementById("taxable"+idx ).value ;
var discountamt = (taxamt * discountper) /100 ;
document.getElementById("discamt"+idx ).value =discountamt.toFixed(2);
var gamt1 = parseFloat(taxamt) - parseFloat(discountamt);
document.getElementById("grossamount"+idx ).value =gamt1.toFixed(2);
var sgstamt =parseFloat((document.getElementById("sgst"+idx ).value )) ;
var sgstvale = parseFloat(document.getElementById("grossamount"+idx ).value) * parseFloat(sgstamt) / 100;
var cgstamt = parseFloat((document.getElementById("cgst"+idx ).value )) ;
var cgstvalue =  parseFloat(document.getElementById("grossamount"+idx ).value) * parseFloat(cgstamt) / 100;
var  netamt = parseFloat(sgstvale) + parseFloat(cgstvalue) + parseFloat(document.getElementById("grossamount"+idx ).value);
 document.getElementById("ptotal"+idx ).value =netamt.toFixed(2);


}

 //var  netamt = parseFloat(tot3 ) + parseFloat(taxable);
 // document.getElementById("ptotal"+idx ).value =netamt.toFixed(2);


      
   /* var discountper = parseFloat(document.getElementById("disc"+idx ).value); 
      var discountamt = (amount * discountper) /100 ;

   document.getElementById("discamt"+idx ).value =discountamt.toFixed(2) ;

  var grossamt = parseFloat(amount) - parseFloat(discountamt) ;
 document.getElementById("grossamount"+idx ).value = grossamt.toFixed(2);

     var sgstamt =parseFloat((document.getElementById("sgst"+idx ).value )  ) ;
  var cgstamt = parseFloat((document.getElementById("cgst"+idx ).value )  ) ;
  var igst = sgstamt + cgstamt ;
    var taxable = grossamt * igst / 100 ;
  document.getElementById("taxable"+idx ).value = taxable.toFixed(2);
    var  netamt = parseFloat(grossamt ) + parseFloat(taxable);
  document.getElementById("ptotal"+idx ).value =netamt.toFixed(2);
*/

}

 if(taxtype == 43)
{
     var qty = parseFloat( document.getElementById("salerate"+idx).value);
var value = parseFloat( document.getElementById("qty"+idx).value);
var tot2 = parseFloat(qty) * parseFloat(value) ;

var tot3 = tot2.toFixed(2);
document.getElementById("amount"+idx).value = tot3;
var amount = parseFloat(document.getElementById("amount"+idx ).value);
      
    var discountper = parseFloat(document.getElementById("disc"+idx ).value); 
      var discountamt = (amount * discountper) /100 ;

   document.getElementById("discamt"+idx ).value =discountamt.toFixed(2) ;

  var grossamt = parseFloat(amount) - parseFloat(discountamt) ;
 document.getElementById("grossamount"+idx ).value = grossamt.toFixed(2);
document.getElementById("taxable"+idx ).value = 0.00;

document.getElementById("ptotal"+idx ).value =grossamt.toFixed(2);




}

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






function findtotalbyqty(value,id1)
{
 var num = id1.match(/\d+/g);
 var idx = num[0];
 var qty =  document.getElementById("mrp"+idx).value;

 document.getElementById("ptotal"+idx ).value = qty *  value ;
grandtotalamt();
}

function grandtotalamt()
{
var gtot = 0;
var qtot = 0;
var atot = 0;
var grtot = 0 ;
var discamt = 0;
var tottax = 0 ;
//alert("testing");
var names = document.getElementsByName('ptotal[]');
var grandtotal = document.getElementsByName('ptotal[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
   // alert(names[i].value);
   if(names[i].value != '')
       {
        gtot +=  parseFloat(names[i].value) ;
       }
     
  }

var names = document.getElementsByName('amount[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
    //alert(names[i].value);
       if(names[i].value != '')
       {
        atot +=  parseFloat(names[i].value) ;
       }
     
  }

var names = document.getElementsByName('grossamount[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
    //alert(names[i].value);
   if(names[i].value != '')
   {
        grtot +=  parseFloat(names[i].value) ;
   }    
     
  }


var names = document.getElementsByName('discamt[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
    //alert(names[i].value);
     if(names[i].value != '')
   {
        discamt +=  parseFloat(names[i].value) ;
   } 
  }


var names = document.getElementsByName('taxable[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
     if(names[i].value != '')
   {
        tottax +=  parseFloat(names[i].value) ;
   }
  }



var names1 = document.getElementsByName('qty[]');
 for (var i = 0, iLen = names1.length; i < iLen; i++) {
  if((grandtotal[i].value) != 0 )
 {
    
        qtot +=  parseFloat(names1[i].value) ;
     
  }
}

document.getElementById("totaltaxable").value = tottax.toFixed(2);

document.getElementById("tdamount").value = discamt.toFixed(2);

document.getElementById("totalamt1").value =atot.toFixed(2);
var roundnet1 = Math.round(gtot);
document.getElementById("netamt1").value =roundnet1.toFixed(2);
document.getElementById("netamount").value =gtot.toFixed(2);
$('#label2').text(gtot.toFixed(2));
document.getElementById("grosstotal").value = grtot.toFixed(2);

document.getElementById("totqty").value =qtot.toFixed(3);
findtotaldiscountamt();
addoaamount();
decreaseamt();

}




/*

$(document).keyup(function(e) {

  // Set self as the current item in focus
  var self = $(':focus'),
      // Set the form by the current item in focus
      form = self.parents('form:eq(0)'),
      focusable;

  // Array of Indexable/Tab-able items
  focusable = form.find('input,a,button,textarea,div[contenteditable=true]').filter(':visible');

  function enterKey(){
    if (e.which === 13 && !self.is('textarea,div[contenteditable=true]')) { // [Enter] key

      // If not a regular hyperlink/button/textarea
      if ($.inArray(self, focusable) && (!self.is('a,button'))){
        // Then prevent the default [Enter] key behaviour from submitting the form
        e.preventDefault();
      } // Otherwise follow the link/button as by design, or put new line in textarea

      // Focus on the next item (either previous or next depending on shift)
      focusable.eq(focusable.index(self) + (e.shiftKey ? -1 : 1)).focus();

      return false;
    }
  }
  
  // We need to capture the [Shift] key and check the [Enter] key either way.
  if (e.shiftKey) { enterKey() } else { enterKey() }
  
  
  
});

*/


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
 
  //if(e.keyCode==113){

  // display(1);
 // }

 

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
//alert(obj['mainunit']);
if(typeof(obj['mainunit']) != 'undefined' )
 {
 document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;
}

taxtype =  document.getElementById("taxtype").value




if(typeof(obj['barcode']) != 'undefined' )
 {
  document.getElementById("barcode"+obj['barid'] ).value =obj['barcode'] ;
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

document.getElementById("qty"+obj['barid'] ).focus() ;
grandtotalamt();

$('#myModal').modal('hide'); 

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


/*

if(typeof(string[4]) != 'undefined' )
 {
 document.getElementById("address").value = string[4] ;
}

if(typeof(string[1]) != 'undefined' )
 {
 document.getElementById("custname").value = string[1] ;
}

if(typeof(string[3]) != 'undefined' )
 {
  document.getElementById("contactno").value = string[3] ;
}

*/
 $.ajax({
    url: '../config/venddisplayfile.php',
    type: 'post',
    data: {userid: string[1] },
    success: function(response){ 
  //alert(response);
var obj = JSON.parse(response);
//alert("name"+ obj['name'] );


if(typeof(obj['name']) != 'undefined' )
 {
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
//alert();
net = document.getElementById("netamt1").value;
if(net!=0){

 saveinv();
 
}
else{
  alert("Item details must be specified!");
}

 });
$(document).on('click', '#save', function(){ 
//alert();
net = document.getElementById("netamt1").value;
if(net!=0){

 saveinvs();
 
}
else{
  alert("Item details must be specified!");
}

 });

function saveinv(){
//var name =($('[name="code[]"]').serialize());
//alert($("#f1").serialize());

//var custname =($('[name="name[]"]').serialize());
//alert(custname);
//var customername = $("#custname").val();
//alert(customername);

$('input[name="code[]"]').each(function(){
  //alert($(this).val());
//var name = $(this).val();
});
//alert(name);

var id=document.getElementById("invoiceno").value;

 $.ajax({
    url: 'insert.php',
    type: 'POST',
   // data: {email: name,custname:custname},
     data:$("#f1").serialize(),
    success: function(data){ 
     // alert(data);
    var obj = JSON.parse(data);
var pid=obj['id'];
if(pid != 0 )
{

var invoiceno=obj['invoiceno'];
alert("Invoice No: "+invoiceno+" Sucessfully Saved" );
   /*if(confirm("Is it Slip Format?"))
    {*/
        printWindow=window.open('/print/print.php?id='+pid, '_blank');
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
//var name =($('[name="code[]"]').serialize());
//alert($("#f1").serialize());


//var custname =($('[name="name[]"]').serialize());
//alert(custname);
//var customername = $("#custname").val();
//alert(customername);

$('input[name="code[]"]').each(function(){
  //alert($(this).val());
//var name = $(this).val();
});
//alert(name);
var id=document.getElementById("invoiceno").value;
 $.ajax({
    url: 'insert.php',
    type: 'POST',
    // data: {email: name,custname:custname},
    data:$("#f1").serialize(),
    success: function(data){ 
    //alert(data);
    var obj = JSON.parse(data);
    var invoiceno=obj['invoiceno'];
    alert("Invoice No: "+invoiceno+" Sucessfully Saved" );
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
<link href="../dist/css/msgbox.css" rel="stylesheet">
<div id="live-chat">       
        <header class="clearfix">           
            <a href="" class="chat-close">x</a>
            <h4 style="color: white"><?php echo $_SESSION['c_name']." - ".$_SESSION['u_name'] ?>   </h4>
            <span class="chat-message-counter">3</span>
        </header>
    </div>
<!-- ------- End Actived User in chat box------------- -->
</body>
</html>



<!--<script>
document.getElementById("x").onclick = function () {
var xpopup = document.getElementById("xPopup");
    xpopup.style.display = "block";
}
</script>-->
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
  `$('barcode0').focus();`
});

</script>
