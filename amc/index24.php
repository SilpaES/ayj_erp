<?php
session_start();
$branch=$_SESSION['branch'] ;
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
  label {
  display: block;
  text-align: right;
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
div{
  background-color: #8d93b7;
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
</style>

  
<?php 
include('../config/database_connection.php');
include('../config/functions.php');

$maxvalue = getmaxvalue('inv_sal');
$date = date("Y/m/d");

$smt = $connect->prepare('select id , name from  mst_area ');
$smt->execute();
$date = $smt->fetchAll();
$smt = $connect->prepare('select emp_id ,ename from emp' );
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


$smt = $connect->prepare("select id , gval1 from  genopt where glist='InTaxper'");
$smt->execute();
$taxvalue = $smt->fetchAll();
$taxrate = $taxvalue[0]['gval1'];

$smt = $connect->prepare("SELECT sno from `branch` where id=$branch");
$smt->execute();
$invl = $smt->fetchAll();


$invno = $invl[0]['sno'];
$invno = $invno + 1;

?>
<!--<form>-->
<!--firstheadertable-->

</head>
<body style="font-size: 11px;background-color: #8d93b7">
  <form id="f1">
<div class="row">
      <div class="col-md-12">
            <div class="panel with-nav-tabs panel-default">
                <div class="panel-heading">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#tab1default" data-toggle="tab">New invoice</a></li>
                            <li><a href="#tab2default" data-toggle="tab">List Invoice</a></li>
                          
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
           <div class="col-md-1"><label class="div-txt">Tax :</label></div>
           <div class="col-md-1"><select id="taxtype"  name="taxtype" class="form-control txtborder">
                   <?php foreach($etype as $e): ?>
                    <option value=

                    <?= $e['id']; ?>>
                    <?= $e['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select>
           </div>

           <div class="col-md-1"><label class="div-txt">Invoice # :</label></div>
           <div class="col-md-1"><input type="text" name="invoiceno" id="invoiceno" value="<?php echo $invno ?>" align="right" class=" form-control txtborder"   style="margin-left: -18px;width:120%"></div>

           <div class="col-md-1"><label class="div-txt">Customer :</label></div>
           <div class="col-md-2">
            <div class="row">
                  <div class="col-md-9">
                <input type="text" name="custname" id="custname" onblur="dispcust(this.value)" style="padding-top:12px;width: 100%">
                  <input type="hidden" name="acid" id="acid"  >
                    
                  </div>
                  <div class="col-md-3" style="display: block;text-align: left;">
                    <div class="button button2"  onclick="venddisplay()" style="width: 100%;background-color: transparent;border: none;">
                  <i class="fa fa-search-plus" aria-hidden="true"></i>
                </div>
                  </div>
                </div>
                <div id="overLay"></div>
                <div class="popupBox" id="xPopup"></div>
           </div>

           <div class="col-md-1"><label class="div-txt">MOP : </label></div>
           <div class="col-md-1">
             <select name="payment"  id="mop" class="form-control txtborder">
                 <?php foreach($paymode as $p): ?>
                    <option value=

                    <?= $p['id']; ?>>
                    <?= $p['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select>
           </div>

           <div class="col-md-1"><label class="div-txt">Cr.Days :   </label></div>
           <div class="col-md-2"><input type="text" name="crdays" id="crdays" class="form-control txtborder" value="0"></div>
         </div>
         
         <div class="row" style="margin-left: -20px">
           <div class="col-md-1"><label class="div-txt">SaleType : </label></div>
           <div class="col-md-1">
             <select id="saletype" name="saletype"  class=" form-control txtborder">
                 <?php foreach($salemode as $s): ?>
                    <option value=

                    <?= $s['id']; ?>>
                    <?= $s['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select>
           </div>

           <div class="col-md-1"><label class="div-txt">Date  : </label></div>
           <div class="col-md-1">
             <?php 

              $month = date('m');
              $day = date('d');
              $year = date('Y');
              $today = $year . '-' . $month . '-' . $day;
              $due_date= date('Y-m-d', strtotime($today. ' + 30 days'));
              ?>
              <input type="date" value="<?php echo $today; ?>" class="form-control" id="date" name="currentdate"  style="margin-left: -18px;width:120%;">
           </div>

           <div class="col-md-1"><label class="div-txt">Address : </label></div>
           <div class="col-md-2"><textarea  rows="1" cols="40"  name="address" id="address" class="form-control txtborder" style="resize: none;"></textarea></div>

           <div class="col-md-1"><label class="div-txt">Tel No : </label></div>
           <div class="col-md-1"><input type="text" name="contactno"  id="contactno" class="form-control txtborder" ></div>


           <div class="col-md-1"><label class="div-txt">Due Date : </label></div>
           <div class="col-md-2"><input type="date" name="duedate" id="duedate" value="<?php echo $due_date; ?>" class="form-control txtborder" value="0"></div>
         </div>
                
              
       
      <hr>
      <!-- </div> -->
  <!-- </div> -->


  <div class="container-fluid">

  <section class="row"  ng-app="invoice" ng-controller="InvoiceController">
    <div style="overflow: scroll;height: 140px">
      
      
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
        <th width="5%" class="text-right">Disc</th>
        <th width="7%" class="text-right">DiscAmt</th>
        <th width="7%" class="text-right">Taxable</th>
      
        <th width="10%" class="text-right">Gr.Amt</th>
        <th width="9%" class="text-right">Total</th>
        <th width="2%">Delete</th>
                              
      </tr>
      </thead>
      <tbody>
        <tr ng-repeat="item in invoice.items">
      <td>{{$index + 1}}</td>
    
      <td>
        <div style="display: table;">
          <input type="text" class="form-control table-hight"
          placeholder="Search"  id="barcode{{$index}}" name="barcode[]" ng-model="order" onkeypress="displayrate(this.id)"  />
          <span class="input-group-addon table-hight">
            <i class="fa fa-search" id="search{{$index}}" onclick=display(this.id)></i>
          </span>
        </div>
      </td>
      <td><input type="hidden" name="code[]"  id="code{{$index}}"     ng-model="item.Code" /><input type="text" name="name[]" id="name{{$index}}" ng-model="item.name" onblur="dispitemname(this.id)"   class="form-control table-hight"  />
        <input type="hidden" name="bcode[]"  id="bcode{{$index}}"     ng-model="item.bCode" />
        <input type="hidden" name="sgst[]"  id="sgst{{$index}}"     ng-model="item.sgst" />
        <input type="hidden" name="cgst[]"  id="cgst{{$index}}"     ng-model="item.cgst" />
      </td>
      <td>
      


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
      <td><input type="number" ng-model="item.qty" id="qty{{$index}}"  name="qty[]" style="text-align: right;"  onblur="findtotal(this.value,this.id)" class="form-control table-hight"    /></td>
      <td><input type="number" ng-model="item.salerate" id="salerate{{$index}}" name="salerate[]" style="text-align: right;" readonly class="form-control table-hight"  /></td>

      <td><input type="number"  name="amount[]" readonly="readonly" id="amount{{$index}}"  class="form-control table-hight" readonly style="background: #cbcaca;text-align: right;"  /></td>
      <td><input type="number" ng-model="item.disc" id="disc{{$index}}" name="disc[]" onblur="finddiscount(this.value,this.id)" class="form-control table-hight" style="text-align: right;"    /></td>
      <td><input type="number" ng-model="item.discamt" id="discamt{{$index}}" name="discamt[]"  onblur="finddiscountpercent(this.value,this.id)"    class="form-control table-hight" style="text-align: right;"  /></td>
      <td><input type="number" ng-model="item.taxable" id="taxable{{$index}}" name="taxable[]"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  /></td>
      <td><input type="number" ng-model="item.grossamount" id="grossamount{{$index}}" name="grossamount[]" readonly style="background: #cbcaca;text-align: right;"  class="form-control table-hight"  /></td>
      <td><input type="number" name="ptotal[]" ng-model="item.ptotal" id="ptotal{{$index}}" readonly="readonly"  style="text-align: right;background: #cbcaca"  value="0.00" class="form-control table-hight" /> </td>
      <td><button type="button" class="btn btn-danger btn-xs table-hight" ng-click="remove($index)">X</button></td>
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


<div class="container-fluid">
  <div class="row" style="padding-bottom:20px;">
    <hr>
    <table width="90%"  style="font-size:11px;padding-right: 10px" align="right">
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
        
          <td>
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
          </table>
    <div class="col-sm-9">
    <ul class="nav nav-tabs navbar-expand-md" data-toggle="collapse" >
    <li class="active"><a data-toggle="tab" href="#General">Bill Details</a></li>
    <li><a data-toggle="tab" href="#Settings">Card Info</a></li>
    
    </ul>
<div class="tab-content" style="padding-bottom:12px;padding-right: 2px;padding-left:2px;">
  <div id="General" class="tab-pane fade in active" style="padding-top:10px;padding-right: 8px;">
    <div style="overflow-x:unset;">
      <table width="65%">
    <tbody style="font-size:11px;">
        <tr>
          <td>
          <label>GrossTotal : &nbsp;</label>
          </td>
          <td style="width:30%">
          <input type="text" name="grosstotal" id="grosstotal" value="0.00" readonly="readonly" style="text-align: right;width: 60%;background: #cbcaca" class=" form-control" readonly><br>
          </td>
          <td>
          <label>Other Add : &nbsp;</label>
          </td>
          <td style="text-align: left;display: table; width: 150%">
          <input type="number" name="oaamount" id="oaamount" value="0.00" onblur="addoaamount()" style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 40%">
          <input type="text" name="oadesc" id="oadesc" style="padding-top:9px;text-align: left;width: 60%;height: 34px;border-radius:4px;">
          </td>
          
          
        </tr>

        <tr>
         <td>
          <label>Total Discount : &nbsp;</label>
          </td>
          <td style="width:30%">
          <input type="number" name="tdamount" id="tdamount" value="0.00" style="text-align: right;width: 60%;background: #cbcaca" class="form-control txtborder" readonly><br>
          </td>
            <td>
          <label>Other Ded : &nbsp;</label>
          </td>
          <td  style="text-align: left;display: table; width: 150%">
          <input type="number" name="odamt" id="odamt" value="0.00" onblur="decreaseamt()"  style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 40%">
          <input type="text" name="oddesc" id="oddesc"  style="padding-top:9px;text-align: left;width: 60%;height: 34px;border-radius:4px;">
          </td>
          
        </tr>

        <tr>
         <td>
          <label>Total Taxable : &nbsp;</label>
          </td>
          <td style="width:30%">
          <input type="number" name="totaltaxable" id="totaltaxable" value="0.00" style="text-align: right;width: 60%;background: #cbcaca" class="form-control txtborder" readonly><br>
          </td>
           
          
        </tr>
        <tr>
           <td>
          <label>Discount : &nbsp;</label>
          </td>
          <td style="display: table;">
          <input type="number" name="discountper" id="discountper" onblur="findtotaldiscountamt()" style="width:20%;padding-top: 9px;text-align: right;height: 34px" value="0.00" placeholder="%">
          <input type="number" name="totaldiscountamt" id="totaldiscountamt" onblur="findtotaldiscountpercent()" style="padding-top:9px;width: 80%;text-align: right;height: 34px" value="0.00" placeholder="Value"><br>
          </td>
          <td>
          <label id="labelamt">Net Amount : &nbsp;</label>
          </td>
          <td style="width:30%">
          <input type="number" name="netamount" class=" form-control txtborder" id="netamount" value="0.00" style="text-align: right;width: 150%;height: 34px;border-radius:4px;background: #cbcaca" readonly><br>
          </td>
        </tr>
        <tr>
          
          <td>
          <label>Remarks : &nbsp;</label>
          </td>
          <td style="width:30%">
          <input type="text" name="remarks" id="remarks" class=" form-control" >
          </td>
          <td>
          <label>Sell Terms : &nbsp;</label>
          </td>
          <td style="width:30%">
          <input type="text" name="remarks" id="remarks" class=" form-control"  style="width: 150%">
          </td>
          
        </tr>
    </tbody>
      </table>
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
         <div class="col-md-6 col-sm-6"><input type="number" name="rcvamt" id="rcvamt" onblur="receivedamt()" value="0.00" style="text-align: right;width: 100%" class=" form-control txtborder"></div>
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
          <button type="button" class="btn btn-default" style="width: 100%" id="save">
             <i class="fa fa-save"></i>&nbsp;Save 
           </button> 
         </div>
         <div class="col-md-6 col-sm-6">
          <button type="button" class="btn btn-default" style="width: 100%" id="print">
            <span class="glyphicon glyphicon-print"></span>&nbsp;Print
          </button>
        </div>
      </div>
      <div class="row" style="padding-top: 5px">
        <div class="col-md-6 col-sm-6">
          <button type="button"  onclick="return cls()" class="btn btn-default" style="width: 100%" >
          <i class="fa fa-close"></i>&nbsp;Close
        </button>  
      </div>
      <div class="col-md-6 col-sm-6">
        <button type="button" class="btn btn-default" style="width: 100%"  onClick="history.go(0)" VALUE="Refresh">
        <i class="fa fa-refresh" aria-hidden="true"></i>&nbsp;Refresh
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
                            <div class="col-md-3 col-md-offset-2">From Date<input type="text"  class="form-control" id="dfrom" name="dfrom" value="<?php echo $today; ?>"></div>
                            <div class="col-md-3">To Date<input type="text" name="dto" class="form-control" id="dto" value="<?php echo $today; ?>"></div>
                           <!-- <div class="col-md-2">Invoice Number<input type="number" name="" class="form-control"></div>
                            <div class="col-md-2">Customer Name<input type="number" name="" class="form-control"></div>-->
                            <div class="col-md-2"><br><button type="button" class="btn btn-success" onclick="getsid()">Search...<i class="fa fa-search"></i></button></div>
                          </div>
                        </div>
     </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="result">
      
    </div>
   


  <!-- Modal -->
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog" style="width: 80%;max-height:  700px;overflow: scroll;">
    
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
 function cls() {
 
   window.close();
 }
function getsid()
 {
  //alert("hello");
   
   var ddfrom = document.test.dfrom.value;
   var ddto = document.test.dto.value;


   $.ajax({
    url: 'invoiceajax.php',
    type: 'post',
    data: {ddfrom: ddfrom , ddto: ddto},
    success: function(response){ 
//alert(response);
$('#result').html(response);
     
    }
  });
       
 }

function display(id)
 {
  // alert(id);
   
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
 

/*
function displayrate(id)
{

alert("mmm");

}

function myFunction(id) {
    alert("You pressed a key inside the input field");
}
*/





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

   $.ajax({
    url: 'sendajaxitemname.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
   // alert(response);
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

if(typeof(obj['barcode']) != 'undefined' )
 {
  document.getElementById("barcode"+obj['barid'] ).value =obj['barcode'] ;
}
document.getElementById("grossamount"+obj['barid'] ).value =obj['srate'] ;
 document.getElementById("ptotal"+ obj['barid'] ).value =obj['srate'] ;

grandtotalamt();


//alert(obj['code']);
console.log(obj);
console.log(obj['code']);

    }

  });



}








function displayrate(id)
{
//alert("ts");
 var value = $("#"+id).val();
//alert(value); 

   $.ajax({
    url: 'sendajaxfile.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
    // alert(response);
var obj = JSON.parse(response);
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



document.getElementById("bcode"+obj['barid'] ).value =obj['barcode'] ;
var  srate = obj['srate'];
if(obj['staxincl'] == 1)
{
var devide1 =  parseFloat(obj['taxrate']) + 100;
var srateamt = parseFloat(obj['srate']) * parseFloat(obj['taxrate']) / devide1 ;
var srate1 = parseFloat(srate) - parseFloat(srateamt);
var srate = srate1 ;
}




document.getElementById("amount"+obj['barid'] ).value = srate.toFixed(2) ;
document.getElementById("grossamount"+obj['barid'] ).value = srate.toFixed(2) ;
document.getElementById("ptotal"+obj['barid'] ).value =srate.toFixed(2) ; ;
document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;


document.getElementById("sgst"+obj['barid'] ).value =obj['sgstper'] ;
document.getElementById("cgst"+obj['barid'] ).value =obj['cgstper'] ;

var totper = parseFloat(obj['sgstper']) + parseFloat(obj['cgstper']) + 100 ;

//alert(totper);
var taxamt = parseFloat((obj['srate']) * 100 )/ totper ;




if(taxtype == 42)
{
document.getElementById("taxable"+obj['barid'] ).value =taxamt.toFixed(2) ;
}
if(taxtype == 43)
{
document.getElementById("taxable"+obj['barid'] ).value = 0.00 ;
}


grandtotalamt();





//alert(obj['code']);
console.log(obj);
console.log(obj['code']);

    }

  });



}




function venddisplay()
 {

   var value = $("#namevend").val();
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


function findtotal(value,id1) {
     var num = id1.match(/\d+/g);
      var idx = num[0];
var taxtype =  document.getElementById("taxtype").value;
if(taxtype == 42)
{
  var qty = parseFloat( document.getElementById("salerate"+idx).value);
var tot2 = parseFloat(qty) * parseFloat(value) ;

var tot3 = tot2.toFixed(2);
document.getElementById("amount"+idx).value = tot3;
var sgstamtper =parseFloat((document.getElementById("sgst"+idx).value )) ;
var cgstamtper = parseFloat((document.getElementById("cgst"+idx).value )) ;

var taxper = parseFloat(sgstamtper) + parseFloat(cgstamtper) + 100; 

var taxableamt = parseFloat(tot3)* 100 / taxper;

document.getElementById("taxable"+idx).value = taxableamt.toFixed(2);

 var value = document.getElementById("disc"+idx).value
var discountamt = (taxableamt * value) /100 ;

document.getElementById("discamt"+idx ).value =discountamt.toFixed(2) ;
var grossamt = parseFloat(taxableamt - discountamt);
document.getElementById("grossamount"+idx ).value = grossamt.toFixed(2);
var sgstamt =parseFloat((document.getElementById("sgst"+idx ).value ) * grossamt ) / 100;
var cgstamt = parseFloat((document.getElementById("cgst"+idx ).value ) * grossamt ) / 100;
var ptotalamt = parseFloat (grossamt ) + parseFloat (sgstamt ) + parseFloat (cgstamt );
document.getElementById("ptotal"+idx ).value =ptotalamt.toFixed(2);

}

 if(taxtype == 43)
{
    var qty = parseFloat( document.getElementById("salerate"+idx).value);
    var tot2 = parseFloat(qty) * parseFloat(value) ;

    var tot3 = tot2.toFixed(2);
    document.getElementById("amount"+idx).value = tot3;
   document.getElementById("taxable"+idx).value = 0.00;
document.getElementById("grossamount"+idx ).value = tot2.toFixed(2);
document.getElementById("ptotal"+idx ).value = tot2.toFixed(2);


var grossamt =  document.getElementById("amount"+idx ).value;

//document.getElementById("grossamount"+ idx ).value = grossamt.toFixed(2);


var value =document.getElementById("disc"+idx ).value  ;

document.getElementById("disc"+idx ).value = parseFloat(value);

var ptotalamt = parseFloat (grossamt * value)  / 100 ;
document.getElementById("discamt"+idx ).value = ptotalamt.toFixed(2);
document.getElementById("taxable"+idx).value = 0.00 ;
var lasttotal = parseFloat (grossamt) - parseFloat(ptotalamt);
document.getElementById("grossamount"+ idx ).value = lasttotal.toFixed(2);
document.getElementById("ptotal"+idx ).value =lasttotal.toFixed(2);







}
grandtotalamt();

 }















function finddiscount(value,id1)
{
 var num = id1.match(/\d+/g);
  var idx = num[0];
var taxtype =  document.getElementById("taxtype").value;

if(taxtype == 42)
{
    var taxableamt = parseFloat(document.getElementById("taxable"+idx).value);
    var discountamt = (taxableamt * value) /100 ;
    document.getElementById("discamt"+idx ).value =discountamt.toFixed(2) ;
    var grossamt = parseFloat(taxableamt - discountamt);
    document.getElementById("grossamount"+idx ).value = grossamt.toFixed(2);
   var sgstamt =parseFloat((document.getElementById("sgst"+idx ).value ) * grossamt ) / 100;
  var cgstamt = parseFloat((document.getElementById("cgst"+idx ).value ) * grossamt ) / 100;
   var ptotalamt = parseFloat (grossamt ) + parseFloat (sgstamt ) + parseFloat (cgstamt );
  document.getElementById("ptotal"+idx ).value =ptotalamt.toFixed(2);
}
if(taxtype == 43)
{
//alert(idx);


var grossamt =  document.getElementById("amount"+idx ).value;

//document.getElementById("grossamount"+ idx ).value = grossamt.toFixed(2);


var value =document.getElementById("disc"+idx ).value  ;

document.getElementById("disc"+idx ).value = parseFloat(value);

var ptotalamt = parseFloat (grossamt * value)  / 100 ;
document.getElementById("discamt"+idx ).value = ptotalamt.toFixed(2);
document.getElementById("taxable"+idx).value = 0.00 ;
var lasttotal = parseFloat (grossamt) - parseFloat(ptotalamt);
document.getElementById("grossamount"+ idx ).value = lasttotal.toFixed(2);
document.getElementById("ptotal"+idx ).value =lasttotal.toFixed(2);


}



grandtotalamt();

}

function finddiscountpercent(value,id1)
{
 var num = id1.match(/\d+/g);
  var idx = num[0];

var taxtype =  document.getElementById("taxtype").value;

if(taxtype == 42)
{
   var taxableamt = parseFloat(document.getElementById("taxable"+idx).value);
   var discountamt = (100 * value) /taxableamt ;
   document.getElementById("disc"+idx ).value =discountamt.toFixed(2) ;
   var discountamt = document.getElementById("discamt"+idx ).value  ;
   var grossamt = parseFloat(taxableamt - discountamt);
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
document.getElementById("ptotal"+idx ).value =percentvalue.toFixed(2) ;

}
grandtotalamt();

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
  for (var i = 0, iLen = names.length; i < iLen; i++) {
   // alert(names[i].value);
        gtot +=  parseFloat(names[i].value) ;
     
  }

var names = document.getElementsByName('amount[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
    //alert(names[i].value);
        atot +=  parseFloat(names[i].value) ;
     
  }

var names = document.getElementsByName('grossamount[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
    //alert(names[i].value);
        grtot +=  parseFloat(names[i].value) ;
     
  }


var names = document.getElementsByName('discamt[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
    //alert(names[i].value);
        discamt +=  parseFloat(names[i].value) ;
     
  }


var names = document.getElementsByName('taxable[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
    //alert(names[i].value);
        tottax +=  parseFloat(names[i].value) ;
     
  }



var names1 = document.getElementsByName('qty[]');
 for (var i = 0, iLen = names1.length; i < iLen; i++) {
    //alert(names[i].value);
        qtot +=  parseFloat(names1[i].value) ;
     
  }


document.getElementById("totaltaxable").value = tottax.toFixed(2);

document.getElementById("tdamount").value = discamt.toFixed(2);

document.getElementById("totalamt1").value =atot.toFixed(2);

document.getElementById("netamt1").value =gtot.toFixed(2);
document.getElementById("netamount").value =gtot.toFixed(2);
$('#label2').text(gtot.toFixed(2));
document.getElementById("grosstotal").value = grtot.toFixed(2);

document.getElementById("totqty").value =qtot.toFixed(3);
findtotaldiscountamt();
addoaamount();
decreaseamt();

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

var minusvalue = gtot - damt ;
document.getElementById("grosstotal").value =minusvalue;
document.getElementById("netamount").value =minusvalue;
document.getElementById("totalamt1").value =minusvalue;

var tqty = document.getElementById("totqty").value ;
var cqty = document.getElementById("qty"+idx).value ;

var minusqty = tqty - cqty ;
document.getElementById("totqty").value =minusqty;

}


function findtotaldiscountamt()
{

var netamt  =parseFloat(document.getElementById("netamt1").value) ;
var discoountamt = parseFloat(document.getElementById("discountper").value);

var discoountamt = parseFloat(netamt) * parseFloat(discoountamt) / 100 ;

document.getElementById("totaldiscountamt").value = discoountamt.toFixed(2);
var netamt2 = document.getElementById("netamount").value ;

var netamtfinal = parseFloat(netamt2) - parseFloat(discoountamt) ;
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

var netamtfinal = parseFloat(netamt2) - parseFloat(discountamt) ;
document.getElementById("netamount").value = netamtfinal.toFixed(2);

$('#label2').text(netamtfinal.toFixed(2))



}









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



document.getElementById("bcode"+obj['barid'] ).value =obj['barcode'] ;
var  srate = obj['srate'];
if(obj['staxincl'] == 1)
{
var devide1 =  parseFloat(obj['taxrate']) + 100;
var srateamt = parseFloat(obj['srate']) * parseFloat(obj['taxrate']) / devide1 ;
var srate1 = parseFloat(srate) - parseFloat(srateamt);
var srate = srate1 ;
}




document.getElementById("amount"+obj['barid'] ).value = srate.toFixed(2) ;
document.getElementById("grossamount"+obj['barid'] ).value = srate.toFixed(2) ;
document.getElementById("ptotal"+obj['barid'] ).value =srate.toFixed(2) ; ;
document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;


document.getElementById("sgst"+obj['barid'] ).value =obj['sgstper'] ;
document.getElementById("cgst"+obj['barid'] ).value =obj['cgstper'] ;

var totper = parseFloat(obj['sgstper']) + parseFloat(obj['cgstper']) + 100 ;

//alert(totper);
var taxamt = parseFloat((obj['srate']) * 100 )/ totper ;




if(taxtype == 42)
{
document.getElementById("taxable"+obj['barid'] ).value =taxamt.toFixed(2) ;
}
if(taxtype == 43)
{
document.getElementById("taxable"+obj['barid'] ).value = 0.00 ;
}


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





$(document).on('click', '#print', function(){ 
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
      alert(data);
   if(confirm("Are you sure you want to print it?"))
    {
      window.location='/testinvoice/print.php?id='+id;
    }
else{
window.location.reload();
}
    }
  });


 });




 $(document).on('click', '#save', function(){ 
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
      alert(data);
window.location.reload();
   
    }
  });


 });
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
  //alert(newItemNo);
  
 // $scope.choices.push({'id' : 'choice' + newItemNo, 'name' : 'choice' + newItemNo});
  
    $scope.invoice.items.push({
      name: '',
      description: '',
      qty: 1,
      price: 0,
      ptotal : 0.00
    });
  },
    $scope.remove = function(index){

    $scope.invoice.items.splice(index, 1);
//alert(index);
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
    minDate: new Date((currentYear - 1), 12, 1),
    dateFormat: 'yy/mm/dd',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
  $("#dto").datepicker({
    minDate: new Date((currentYear - 1), 12, 1),
    dateFormat: 'yy/mm/dd',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
});
</script>
