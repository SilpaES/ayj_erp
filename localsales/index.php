<?php
session_start();
$branch=$_SESSION['branch'] ;
$finid=$_SESSION['finyrid'];
//echo 'fin yr:'.$finid;

?><head>
 <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
  <title>Local Sales </title>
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
div{
  background-color: #bcbcbc;
}
label{
  padding-top: 10px
}
td
{
font-size:12px;
}
th
{
font-size:12px;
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
$smt = $connect->prepare("select gid , gcap from genopt where glist='salemode' && gid='1'");
$smt->execute();
$salemode = $smt->fetchAll();
$smt = $connect->prepare("SELECT lsno from `branch` where id=".$branch);

$smt->execute();
$billnocode= $smt->fetchAll();

//print_r($billnocode);

?>
<!--<form>-->
<!--firstheadertable-->

</head>
<body style="font-size: 11px; background-color: #bcbcbc;">
  <form action="index.php" id="f1">
<div class="row">
      <div class="col-md-12">
            <div class="panel with-nav-tabs panel-default">
                <div class="panel-heading">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#tab1default" data-toggle="tab">New  Sale</a></li>
                            <li><a href="#tab2default" data-toggle="tab">Sales List</a></li>
                            <!-- <li><a href="#tab3default" data-toggle="tab">Default 3</a></li> -->
                            
                                    <!-- <li><a href="#tab4default" data-toggle="tab">Default 4</a></li> -->
                                    <!-- <li><a href="#tab5default" data-toggle="tab">Default 5</a></li> -->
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
         <!--  <div class="col-md-1"><label>Tax :</label></div>-->
         <!--  <div class="col-md-1"><select id="taxtype"  name="taxtype" class="form-control txtborder">
                  <option value="1">GST</option>
                  <option value="2">IGST</option>
                  <option value="3">NonTax</option>
                </select>
           </div>-->

           <div class="col-md-1 col-md-offset-1"><label>Bill No # :</label></div>
           <div class="col-md-2"><input type="text" name="billno" id="billno" value="<?php echo ++$billnocode[0]['lsno'];?>" align="right" class=" form-control txtborder"></div>

        

           <div class="col-md-1"><label>Type : </label></div>
           <div class="col-md-2">
              
 <select name="saletype" id="saletype"   class="form-control txtborder">
                  
                    <?php foreach($salemode as $p): ?>
                    <option value=

                    <?= $p['gid']; ?>>
                    <?= $p['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select>




                </select>
           </div>
 <div class="col-md-1"><label>Date  : </label></div>
           <div class="col-md-2">
             <?php 

              $month = date('m');
              $day = date('d');
              $year = date('Y');
              $today = $year . '-' . $month . '-' . $day;
              $due_date= date('Y-m-d', strtotime($today. ' + 30 days'));
              ?>
              <input type="date" value="<?php echo $today; ?>" class="form-control" id="date" name="currentdate">
           </div>

          
         </div>
         <br>
         <div class="row" style="margin-left: -20px">
        <div class="col-md-1 col-md-offset-1"><label>Customer :</label></div>
           <div class="col-md-3">
            <div class="row">
                  <div class="col-md-8">
                <input type="text" name="custname" id="custname" onblur="dispcust(this.value)" style="padding-top:12px;width: 100%">
                  <input type="hidden" name="acid" id="acid"  >
                    
                  </div>
                  <div class="col-md-1" style="display: block;text-align: left;">
                    <div class="button button2"  onclick="venddisplay()" style="width:90%;background-color: transparent;border: none;margin-left:-15px">
                  <i class="fa fa-search-plus" aria-hidden="true"></i>
                </div>
                  </div>
                </div>
                <div id="overLay"></div>
                <div class="popupBox" id="xPopup"></div>
           </div>
    
          

          


           <div class="col-md-1"><label> </label></div>
           <div class="col-md-1"></div>
 <div class="col-md-1"><label>Net Amount : </label></div>
           <div class="col-md-2"><input type="number" name="net" id="net" class="form-control txtborder" placeholder="0.00" style="text-align:right"></div>
         </div>
                
              
       
      <hr>
      <!-- </div> -->
  <!-- </div> -->


  <div class="container-fluid">

  <section class="row"  ng-app="invoice" ng-controller="InvoiceController">
    <div style="overflow: scroll;height: 170px">
      
      
		<table class="table table-hover" id = "pricetable" >
		             <thead style="font-size:10px;">
			<tr>
 			  <th width="10%">Sl. No</th>
			  <th width="20%">Barcode</th>
				
				<th width="26%">Name</th>
				<th width="10%">Unit</th>
				<th width="7%" style="text-align:right">Qty</th>
				
				<th width="10%" style="text-align:right">Rate</th>
			
				<th width="15%" style="text-align:right">Total</th>
				<th   width="3%" style="text-align:center">Delete</th>
                              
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
  <!-- <td><input type="text" name="code[]"  id="code{{$index}}"     ng-model="item.Code"  onblur="dispcode(this.id)" class="form-control table-hight"   /></td> -->
  <td><input type="hidden" name="code[]"  id="code{{$index}}"     ng-model="item.Code" /><input type="text" name="name[]" id="name{{$index}}" ng-model="item.name" onblur="dispitemname(this.id)"   class="form-control table-hight"  />
<input type="hidden" name="bcode[]"  id="bcode{{$index}}"     ng-model="item.bCode" />

</td>
  <td><input type="text" name="unit[]" id="unit{{$index}}" ng-model="item.unit" class="form-control table-hight"   />
<input type="hidden" name="mainunit[]"  id="mainunit{{$index}}"     ng-model="item.mainunit" />
</td>
  <td><input type="number" ng-model="item.qty" id="qty{{$index}}"  name="qty[]" style="text-align: right;"  onblur="findtotalbyqty(this.value,this.id)"  (this.value,this.id)" class="form-control table-hight"   /></td>

  <td><input type="number" ng-model="item.salerate" id="salerate{{$index}}" name="salerate[]" style="text-align: right;" readonly onkeyup="findtotal(this.value,this.id)" class="form-control table-hight"  /></td>

 
 <td><input type="number" name="ptotal[]" ng-model="item.ptotal" id="ptotal{{$index}}" readonly="readonly"  style="text-align: right;"  value="0.00" class="form-control table-hight"  /> </td>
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
   
    <div class="col-sm-12">
   
<div class="tab-content" style="padding-bottom:12px;padding-right: 2px;padding-left:2px;">
  <div id="General" class="tab-pane fade in active" style="padding-top:10px;padding-right: 8px;">
    <div style="overflow-x:unset;">
      <div class="row">
        <div class="col-md-1 text-right"><lable class="div-txt" >Pay Mode :</lable></div>
        <div class="col-md-2">
          <select name="pay"  id="pay" class="form-control txtborder">
                  
                    <?php foreach($paymode as $p): ?>
                    <option value=

                    <?= $p['id']; ?>>
                    <?= $p['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select>




                
        </div>
        <div class="col-md-1  text-right"><lable class="div-txt" >Discount :</lable></div>
        <div class="col-md-2 dis-table">
          <input type="number" name="discper" style="width:28%;padding-top: 9px;" class="text-right" placeholder="%">
          <input type="number" name="discount" style="padding-top:9px;width: 70%;" class="text-right" placeholder="Value">
        </div>
        
        <div class="col-md-1 text-right"><lable class="div-txt" >Total Qty  :</lable></div>
        <div class="col-md-2">
<input type="number"  class=" form-control txtborder text-right" id="tot_qty" name="tot_qty" placeholder="0.00" readonly>
         

        </div>
 <div class="col-md-3">

       <span style="color:red;text-align:center"> <b>GRAND TOTAL</b></span>
       <input type="number" name="tot" id="tot" value="0.00" style="text-align: right;width: 60%" style="color:red" class="form-control txtborder">
 

        </div>
      </div>



<br>

      <div class="row">
        <div class="col-md-1  text-right"><lable class="div-txt" >Sales Man :</lable></div>
        <div class="col-md-2"><select name="employee" class="form-control txtborder" >
                 <?php foreach($dataemp as $emp): ?>
                    <option value=

                    <?= $emp['emp_id']; ?>>
                    <?= $emp['ename']; ?>
                  </option>
                <?php endforeach; ?>
              </select>
        </div>
        <div class="col-md-1  text-right"><lable class="div-txt" >Total Taxable :</lable></div>
        <div class="col-md-2"> <input type="number" name="tot_taxable" placeholder="0.00"  class="form-control txtborder text-right"></div>


        <div class="col-md-1  text-right"><lable class="div-txt" >Net Amount :</lable></div>
        <div class="col-md-2"><input type="number"  class=" form-control txtborder text-right" id="netamount2" 
placeholder="0.00" readonly></div>
        
      </div><br>
      <div class="row">
        <div class="col-md-1   text-right"><lable class="div-txt" >Remarks :</lable></div>
        <div class="col-md-2"><input type="text"  class=" form-control txtborder " name="remarks" ></div>
         <div class="col-md-1  text-right"><lable class="div-txt" >Cash Received :</lable></div>
        <div class="col-md-2"><input type="number"  class=" form-control txtborder text-right" name="cash_received" id="cash_received" placeholder="0.00" onblur="balanceamt()"></div>

         <div class="col-md-1 text-right"><lable class="div-txt" >Balance :</lable></div>
        <div class="col-md-2"><input type="number"  class=" form-control txtborder text-right"  name="balance" id="balance" placeholder="0.00" readonly></div>

      </div>

    </div>
  </div>


  
  
  </div>
  </div>
 
 
</div>
</div>

<div class="container-fluid" style="display:none">
  <div class="row" style="padding-bottom:20px;">
  	<hr>
  	<table width="95%"  style="font-size:11px;">
     <tr>
              <td>
                <label>Sales Man  : &nbsp;</label>
              </td>
              <td>
                <select name="ls_emp" class="form-control txtborder" >
                  <?php foreach($dataemp as $emp): ?>
                    <option value="

                    <?= $emp['Empid']; ?>">
                    <?= $emp['Empfirstname']; ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </td>
            <td>
          <label>Total Amount : &nbsp;</label>
          </td>
          <td style="width: 10%">
          <input type="text" name="lstotalamt1" id="lstotalamt1" readonly="readonly" align="right" value="0.00" style="text-align: right;" class=" form-control txtborder">
          </td>
        
          <td>
          <label>Total Qty : &nbsp;</label>
          </td>
          <td style="width: 10%">
          <input type="text" name="lstotqty" id="lstotqty" readonly="readonly" value="0.00" style="text-align: right;" class=" form-control txtborder">
          </td>
           <td>
          <label>Net Amount : &nbsp;</label>
          </td>
          <td style="width: 15%">
          <input type="text" name="lsnet_amount" value="0.00" style="text-align: right;" class=" form-control txtborder">
          </td>
             
              
         
          </tr>
          </table>
    <hr>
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
          <input type="text" name="lsgrosstotal" id="grosstotal" value="0.00" readonly="readonly" style="text-align: right;width: 60%" class=" form-control txtborder">
          </td>
          <td>
          <label>Other Add : &nbsp;</label>
          </td>
          <td style="text-align: left;display: table; width: 150%">
          <input type="number" name="lsoaamount" id="lsoaamount" style="width:40%;padding-top: 9px;text-align: right;width: 40%">
          <input type="text" name="oadesc" id="oadesc" style="padding-top:9px;text-align: left;width: 60%">
          </td>
          
          
        </tr>

        <tr>
         <td>
          <label>Total Discount : &nbsp;</label>
          </td>
          <td style="width:30%">
          <input type="number" name="lstdamount" id="lstdamount" value="0.00" style="text-align: right;width: 60%" class="form-control txtborder">
          </td>
            <td>
          <label>Other Ded : &nbsp;</label>
          </td>
          <td  style="text-align: left;display: table; width: 150%">
          <input type="number" name="lsodamt" id="lsodamt" style="width:40%;padding-top: 9px;text-align: right;width: 40%">
          <input type="text" name="oddesc" id="oddesc"  style="padding-top:9px;text-align: left;width: 60%">
          </td>
          
        </tr>

        <tr>
         <td>
          <label>Total Taxable : &nbsp;</label>
          </td>
          <td style="width:30%">
          <input type="number" name="mop" value="0.00" style="text-align: right;width: 60%" class="form-control txtborder">
          </td>
           
          
        </tr>
        <tr>
           <td>
          <label>Discount : &nbsp;</label>
          </td>
          <td style="display: table;">
          <input type="number" name="mop" style="width:20%;padding-top: 9px;text-align: right;" value="0.00" placeholder="%">
          <input type="number" name="mop" style="padding-top:9px;width: 79%;text-align: right;" value="0.00" placeholder="Value">
          </td>
          <td>
          <label>Net Amount : &nbsp;</label>
          </td>
          <td style="width:30%">
          <input type="number" name="netamountls" class=" form-control txtborder" id="netamountuu" value="0.00" style="text-align: right;width: 150%">
          </td>
        </tr>
        <tr>
          
          <td>
          <label>Remarks : &nbsp;</label>
          </td>
          <td style="width:30%">
          <input type="text" name="remarks" id="remarks" class=" form-control txtborder" >
          </td>
          <td></td>
          
        </tr>
		</tbody>
      </table>
    </div>
  </div>

<div id="Settings" class="tab-pane fade" style="padding-top:37px;background-color:#fff">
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
  <div class="col-sm-3">
       <div class="row">
         <div class="col-md-6 col-sm-6"> <label>Cash Recieved :</label></div>
         <div class="col-md-6 col-sm-6"><input type="number" name="rcvamt" id="rcvamt" value="0.00" style="text-align: right;width: 100%" class=" form-control txtborder"></div>
       </div>
       <div class="row">
         <div class="col-md-6 col-sm-6"><label>Bal Amount :</label></div>
         <div class="col-md-6 col-sm-6"><input type="number" name="balamt" id="balamt" value="0.00" style="text-align: right;width: 100%" class=" form-control txtborder"></div>
       </div>

  </div>
</div>
</div>

<div style="height:100px;">
<div class="container-fluid">
    <button type="button"  onclick="return cls()" class="btn btn-default" style="margin-top:15px;float:right;margin-right:12px;">
    <i class="fa fa-close"></i>&nbsp;Close
    </button> 

    <button type="button" class="btn btn-default" id="print" style="margin-top:15px;float:right;margin-right: 12px;">
    <span class="glyphicon glyphicon-print"></span>&nbsp;Print
    </button>

    <button type="button" class="btn btn-default" style="margin-top:15px;float:right;margin-right: 12px;" onClick="history.go(0)" VALUE="Refresh">
    <i class="fa fa-refresh" aria-hidden="true"></i>&nbsp;Refresh
    </button>

    <button type="button" class="btn btn-default" id="save" style="margin-top:15px;float:right;margin-right: 12px;">
    <i class="fa fa-save" ></i>&nbsp;Save 
    </button> 
    
</div>
</div>
                        </div>

                          <div class="tab-pane fade" id="tab2default"> 
                          <!-- <h3 style="text-align: center;">List invoice</h3>-->
                          <hr>
<form name="test">
                          <div class="row">
                            <div class="col-md-2 col-md-offset-1">From Date<input type="text"  class="form-control" id="dfrom" name="dfrom" value="<?php echo $today; ?>"></div>
                            <div class="col-md-2">To Date<input type="text" name="dto" class="form-control" id="dto" value="<?php echo $today; ?>"></div>
                           <div class="col-md-2">Search By<select id="searchby"  name="searchby" class="form-control txtborder">
                  <option value="1">Bill Type</option>
                  <option value="2">Invoice No</option>
                  <option value="3">Customer Name</option>
                  <option value="4">Employee Name</option>
                </select></div>

                            <div class="col-md-2">Value<input type="text" name="searchby_value"  id="searchby_value" class="form-control"></div>
                            <div class="col-md-1"><br><button type="button" class="btn btn-success" onclick="getsid()">Search...<i class="fa fa-search"></i></button></div>
                          </div>
 <div id="result">
      
    </div>
                        </div>





                        
                    </div>
                </div>
            </div>
        </div>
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
alert("ts");
 var value = $("#"+id).val();
//alert(value);	

	 $.ajax({
    url: 'sendajaxfile.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
     alert(response);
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
  document.getElementById("ptotal"+obj['barid'] ).value =  obj['srate'] ;

 document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;
document.getElementById("bcode"+obj['barid'] ).value =obj['barcode'] ;
if(typeof(obj['unit']) != 'undefined' )
 {
 document.getElementById("unit"+obj['barid'] ).value =obj['unit'] ;
}



grandtotalamt();

//alert(obj['code']);
console.log(obj);
console.log(obj['code']);

    }

  });



}




function getsid()
 {
   var ddfrom = document.getElementById('dfrom').value;
   var ddto =  document.getElementById('dto').value;
   var searchby =  document.getElementById('searchby').value;
 var searchby_value=  document.getElementById('searchby_value').value;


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
document.getElementById("acid").value = obj['id'] ;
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




function balanceamt() {

     
  var net=  document.getElementById("netamount2").value;
var rec=document.getElementById("cash_received").value;

var tot3 = net-rec;
 document.getElementById("balance" ).value = tot3 ;


 }


function findtotal(value,id1) {

     var num = id1.match(/\d+/g);
      var idx = num[0];
  var qty =  document.getElementById("salerate"+idx).value;
var tot2 = qty * value ;
//alert(tot2);
var tot3 = tot2.toFixed(2);
 document.getElementById("ptotal"+idx ).value = tot3 ;
document.getElementById("grossamount"+idx ).value =tot3 ;
grandtotalamt();

 }


function findtotalbyqty(value,id1)
{
//alert(value);
   var num = id1.match(/\d+/g);
      var idx = num[0];

var qty =  document.getElementById("salerate"+idx).value;
//alert(qty *  value);

 document.getElementById("ptotal"+idx ).value = qty *  value ;
grandtotalamt();
}

function grandtotalamt()
{
var gtot = 0;
var qtot = 0;
//alert("testing");
var names = document.getElementsByName('ptotal[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
    //alert(names[i].value);
        gtot +=  parseFloat(names[i].value) ;
     
  }

var names1 = document.getElementsByName('qty[]');
 for (var i = 0, iLen = names1.length; i < iLen; i++) {
    //alert(names[i].value);
        qtot +=  parseFloat(names1[i].value) ;
     
  }


document.getElementById("netamount2").value =gtot;
document.getElementById("net").value =gtot;
document.getElementById("tot").value =gtot;
document.getElementById("tot_qty").value =qtot;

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

if(typeof(obj['unit']) != 'undefined' )
 {
 document.getElementById("unit"+obj['barid'] ).value =obj['unit'] ;
}




//if(typeof(obj['mrp']) != 'undefined' )
// {
//  document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
//}

if(typeof(obj['barcode']) != 'undefined' )
 {
  document.getElementById("barcode"+obj['barid'] ).value =obj['barcode'] ;
}
document.getElementById("bcode"+obj['barid'] ).value =obj['barcode'] ;////
//document.getElementById("grossamount"+obj['barid'] ).value =obj['srate'] ;
 document.getElementById("ptotal"+obj['barid'] ).value =obj['srate'] ;
 document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;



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
var id=document.getElementById("billno").value;

$('input[name="code[]"]').each(function(){
  
});


 $.ajax({
    url: 'insert.php',
    type: 'POST',
     data:$("#f1").serialize(),
    success: function(data){ 
      alert(data);

       if(confirm("Is Slip Format?"))
    {
     	window.location='/localsales/print.php?id='+id;
    }
else{
	window.location='/localsales/print_sale.php?id='+id;
	//window.location.reload();
	}
   
    }
  });


 });



 $(document).on('click', '#save', function(){ 
var id=document.getElementById("billno").value;

$('input[name="code[]"]').each(function(){
  
});


 $.ajax({
    url: 'insert.php',
    type: 'POST',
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
<!--</form>-->
<!-- <input type="submit" name="test"> -->
<!--</form>-->


<!-- ------- Actived User in chat box------------- -->
<link href="../dist/css/msgbox.css" rel="stylesheet">
<div id="live-chat">       
        <header class="clearfix">           
            <a href="" class="chat-close">x</a>
            <h4 style="color: white"><?php echo $_SESSION['c_name'] ?></h4>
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
function refreshPage(){
    window.location.reload();
} 
</script>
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
