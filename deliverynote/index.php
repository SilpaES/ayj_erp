<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="custom-style.css"> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<?php 
//include('../config/database_connection.php');
?> 
   <?php 
include('../config/database_connection.php');

$smt = $connect->prepare('select id , name from mst_area');
$smt->execute();
$data = $smt->fetchAll();

$smt = $connect->prepare('select Empid , Empfirstname from employee where user_type = 4');
$smt->execute();
$dataemp = $smt->fetchAll();


?>
<div class="backcolor" style="margin-bottom:-28px;">
<div class="container-fluid">
<div class="top">
<div style="overflow-x:auto;">
<table>
	<tbody style="font-size:13px;font-weight:400;">
    <tr>
	</tr>
	<tr>
	<td>
    </td>
    <td>
        <button class="previous arrowbtn1"><a href="#" class="fa fa-arrow-left"></a></button>
        <button class="next btngap  arrowbtn2"><a href="#" class="fa fa-arrow-right"></a></button>
	</td>
    <td>
		<label>MOP</label>
	</td>
      <td>

      <select name="mop" class=" form-control txtborder"><option value="Cash">Cash</option>
        <option value="Card">Card</option></select>
         
      </td>
	  <td>
      <label>Tax</label>
      </td>
      <td>
      <input type="text" name="mop" class=" form-control txtborder">
      </td>
	   <td>
      <label>Location</label>
      </td>
      <td>
    
<select name="areaid" class="form-control" >
    <?php foreach($data as $area): ?>
        <option value="<?= $area['id']; ?>"><?= $area['name']; ?></option>
    <?php endforeach; ?>
</select>

      </td>
	  
      <!--<td>
      <label>Vendor</label>
      </td>
      <td>
	  <button class="button button2"><span class="glyphicon glyphicon-search"></span>
      </button>
	  </td>
	  <td>
      <input type="text" name="mop" class=" form-control txtborder" style="margin-left:-103px;width:206%;">
      </td>
      <td>
      <label>Address</label>
      </td>
      <td>
      <textarea  class='address' id='address' rows="3" cols="20" class="form-control txtborder"  style="margin-left: -139px;">
      </textarea>
      </td>-->
      
	  
	  <td>
      <button class="button button2"><span class="glyphicon glyphicon-search"></span>&nbsp;Search
      </button>
      </td>
      </tr>
      <tr>
      <td>
      <label>Invoice</label>
      </td>
      <td>
      <input type="text" name="mop" class=" form-control txtborder">
      </td>
      
	  
	   <td>
      <label>Date</label>
      </td>
      <td>
      <input type="date" name="mop" class=" form-control txtborder">
      </td>
	  
	  <!--<td>
      <label>ContactNo</label>
      </td>
      <td>
      <input type="text" name="mobileno"    class='mobileno form-control txtborder' id='mobileno'> 
      </td>-->
	  
	  
	  <td>
      <label>SalesMan</label>
      </td>
      <td>
    <!--  <select name="mop" class=" form-control txtborder"><option value="Cash">Cash</option></select> -->
   <select name="employee" class="form-control" >
    <?php foreach($dataemp as $emp): ?>
        <option value="<?= $emp['Empid']; ?>"><?= $emp['Empfirstname']; ?></option>
    <?php endforeach; ?>
</select>


 
                    
      </td>
	  
	    <td>

      <label>Invoice</label>

      </td>
      </tr>
	<div>  
      <tr>
      <td>
      <label>Vendor</label>
      </td>
     
	  <!--<button class="button button2"><span class="glyphicon glyphicon-search"></span>
      </button>-->
	  <td>
      <input type="text" name="name"  id="namevend" class=" form-control txtborder" style="/*margin-left:-157px;width:393%;*/">
      </td>
	  <td>
	  <button class="button button2" onclick="venddisplay()"  ><span class="glyphicon glyphicon-search"></span>
      </button>
	  </td>
      <td>
      <label>Address</label>
      </td>
      <td>
      <textarea  class='address' id='address' name="address" rows="3" cols="20" class="form-control txtborder"  style="margin-left:-92px;">
      </textarea>
      </td>
	  <td>
      <label style="margin-left:39px;">ContactNo</label>
      </td>
      <td>
      <input type="text" name="mobileno" id="mobileno" class='mobileno form-control txtborder' id='mobileno' style="margin-left:-58px;width:172%;"> 
      </td>
	  </tr>
	</div>  
	</tbody>
    </table>

      </div>
   </div>
<br><br>
</div>
 </div>

<div class="container-fluid">
   <section class="row"  ng-app="invoice" ng-controller="InvoiceController">
      <div style="overflow-x:auto;">
		<table class="table table-hover" id = "pricetable" >
		<thead style="font-size:10px;">
			<tr>
			   <th style="width:1%">Sl.No</th>
			   <th>Barcode</th>
			   <th>Code</th>
			   <th>Name</th>
				<th>Unit</th>
				<th>Qty</th>
				<th>FreeQty</th>
				<th>Rate</th>
				<th>Cost</th>
				<th>Sale Rate</th>
			    <th>MRP</th>
				<th>GrossAmount</th>
				<th>Disc</th>
				<th>DiscAmt</th>
				<th>Taxable</th>
				<th>Cgst%</th>
				<th>Sgst%</th>
				<th>SgSt</th>
				<th>Total</th>
				<th>Delete</th>
			</tr>
      </thead>
      <tbody>
        <tr ng-repeat="item in invoice.items">
    <td>{{$index + 1}}</td>
    
  <td><input type="text" id="barcode{{$index}}" ng-model="order" onclick = "display(this.id);" class="form-control" /></td>
  <td><input type="text" name="code[]"  id="code{{$index}}"  ng-model="item.Code" class="form-control" /></td>
  <td><input type="text" name="name[]" id="name{{$index}}" ng-model="item.name" class="form-control" /></td>
  <td><input type="number" name="unit[]" id="unit{{$index}}" ng-model="item.unit"  onkeyup="findtotalbyqty(this.value,this.id)"   class="form-control" /></td>
  <td><input type="number" ng-model="item.qty" id="qty{{$index}}" name="qty[]"  onkeyup="findtotal(this.value,this.id)"    class="form-control" /></td>
  <td><input type="number" name="freeqty[]" id="freeqty{{$index}}" ng-model="item.freeqty"  onkeyup="findtotalbyqty(this.value,this.id)"   class="form-control" /></td>
  <td><input type="number" ng-model="item.rate" id="qty{{$index}}"  onkeyup="findtotal(this.value,this.id)"    class="form-control" /></td>
  <td><input type="number" ng-model="item.cost" id="cost{{$index}}"  onkeyup="findtotal(this.value,this.id)"    class="form-control" /></td>
  <td><input type="number" ng-model="item.salerate" id="salerate{{$index}}"  onkeyup="findtotal(this.value,this.id)"    class="form-control" /></td>
  <td><input type="number" ng-model="item.mrp" id="mrp{{$index}}"  onkeyup="findtotal(this.value,this.id)"    class="form-control" /></td>
  <td><input type="number" ng-model="item.grossamount" id="grossamount{{$index}}" name="grossamount[]" onkeyup="findtotal(this.value,this.id)"    class="form-control" /></td>
  <td><input type="number" ng-model="item.disc" id="disc{{$index}}" name="disc[]" onkeyup="findtotal(this.value,this.id)"    class="form-control" /></td>
  <td><input type="number" ng-model="item.discamt" id="discamt{{$index}}" name="discamt[]" onkeyup="findtotal(this.value,this.id)"    class="form-control" /></td>
  <td><input type="number" ng-model="item.taxable" id="taxable{{$index}}" name="taxable[]" onkeyup="findtotal(this.value,this.id)"    class="form-control" /></td>
  <td><input type="number" ng-model="item.cgstp" id="cgstp{{$index}}" name="cgstp[]" onkeyup="findtotal(this.value,this.id)"    class="form-control" /></td>
  <td><input type="number" ng-model="item.sgstp" id="sgstp{{$index}}" name="sgstp[]" onkeyup="findtotal(this.value,this.id)"    class="form-control" /></td>
  <td><input type="number" ng-model="item.sgst" id="sgst{{$index}}" name="sgst[]" onkeyup="findtotal(this.value,this.id)"    class="form-control" /></td>	
  <td><input type="number" name="ptotal[]" ng-model="item.ptotal" id="ptotal{{$index}}" class="form-control" /> </td>
  <td><button type="button" class="btn btn-danger" ng-click="remove($index)">X</button></td>
        </tr>
        <tr>
        <td><button type="button" class="btn btn-primary" ng-click="add()">Add item</button></td>
          <td></td>
          <td></td>
          <td>Total : </td>
          <td><input type="number" name="grandtotal" ng-model="grandtotal" id="grandtotal" class="form-control" /> </td>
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

  <!-- Modal -->
   <!-- Modal -->
 <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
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
 









function findtotal(value,id1) {

     var num = id1.match(/\d+/g);
      var idx = num[0];
  var qty =  document.getElementById("qty"+idx).value;
 document.getElementById("ptotal"+idx ).value = qty *  value ;
grandtotal();

 }


function findtotalbyqty(value,id1)
{
 var num = id1.match(/\d+/g);
 var idx = num[0];
 var qty =  document.getElementById("price"+idx).value;
 document.getElementById("ptotal"+idx ).value = qty *  value ;
grandtotal();
}


function grandtotal()
{
var gtot = 0;
//alert("testing");
var names = document.getElementsByName('ptotal[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
    //alert(names[i].value);
        gtot +=  parseFloat(names[i].value) ;
     
  }
document.getElementById("grandtotal").value =gtot;

}

   $(document).on('click', '#dataTable', function(){ 
         var barid = document.getElementById("barcode").value;
         var num = barid.match(/\d+/g);
         var idx = num[0];
         var qty  = 1 ;

          var tbl = document.getElementById("dataTable");
        //alert(barid);
   for (var i = 0; i < tbl.rows.length; i++) {

               // for (var j = 0; j < tbl.rows[i].cells.length; j++)

                    tbl.rows[i].onclick = function () { 
                         var person = this.innerHTML;
    var rex = /(<([^>]+)>)/ig;
     var rex1 = person.replace(rex , " ");
  
str = rex1.replace(/\s{2,}/g,' ');
string = str .split(" ");
 document.getElementById("code"+idx ).value = string[1] ;
 document.getElementById("qty"+idx ).value = qty ;
 document.getElementById("des"+idx ).value = string[2] ;
 document.getElementById("price"+idx ).value = string[3] ;
 document.getElementById("ptotal"+idx ).value = qty *  string[3] ;
grandtotal();
$('#myModal').modal('hide'); 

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
if(typeof(string[1]) != 'undefined' )
 {
 document.getElementById("namevend").value = string[1] ;
}
if(typeof(string[4]) != 'undefined' )
 {
 document.getElementById("address").value = string[4] ;
}
if(typeof(string[3]) != 'undefined' )
 {
  document.getElementById("mobileno").value = string[3] ;
}


$('#myModal').modal('hide'); 

};

   }
	 
});







 
    </script>
        </div>
      </div>
      
    </div>
  </div>
</div>
<br><br><br>

  <div class="container-fluid">

  <div class="row" style="padding-bottom:20px;margin-top: -56px;">

    <div class="col-md-9">

    <ul class="nav nav-tabs navbar-expand-md" data-toggle="collapse" >

    <li class="active"><a data-toggle="tab" href="#General">Bill Details</a></li>

    <li><a data-toggle="tab" href="#Settings">Settings</a></li>

    <li><a data-toggle="tab" href="#Advanced">Advanced</a></li>

    </ul>

<div class="tab-content" style="background-color:gainsboro;padding-bottom:12px;padding-right: 2px;padding-left:2px;">

  <div id="General" class="tab-pane fade in active" style="padding-top: 10px;">

    <div style="overflow-x:auto;">

      <table>
 <tbody style="font-size:13px;font-weight:400;">
        <tr>

          <td>

          <label>
          GrossTotal
          </label>

          </td>

        <td>

        <input type="text" name="mop" class=" form-control txtborder">

        </td>

        <td>

        <label>Taxable</label>

        </td>

          <td>

          <input type="text" name="mop" class=" form-control txtborder">

          </td>

          <td>

          <label>CGST</label>

          </td>

          <td>

          <input type="text" name="mop" class=" form-control txtborder">

          </td>

          <td>

          <label>PurchaseValue</label>

          </td>

          <td>

          <input type="text" name="mop" class=" form-control txtborder">

          </td>

          <td>

          <label>Freight&coolie </label>

          </td>

          <td>

          <input type="text" name="mop" class=" form-control txtborder">

          </td>

        </tr>

        <tr>

          <td>

          <label>InvDiscount</label>

          </td>

          <td>

          <input type="text" name="mop" style="width:18%;padding-top: 9px;">

          <input type="text" name="mop" style="padding-top:9px;width:79%;">

          </td>

          <td>

          <label>TotalTax</label>

          </td>

          <td>

          <input type="text" name="mop" class="form-control txtborder">

          </td>

          <td>

          <label>SGST</label>

          </td>

          <td>

          <input type="text" name="mop" class=" form-control txtborder">

          </td>

          <td>

          <label>NetValue</label>

          </td>

          <td>

          <input type="text" name="mop" class=" form-control txtborder">

          </td>

          <td>

          <label>Cess</label>

          </td>

          <td>

          <input type="text" name="mop" class=" form-control txtborder">

          </td>

        </tr>

        <tr>

          <td>

          <label>ItemDiscount</label>

          </td>

          <td>

          <input type="text" name="mop" class=" form-control txtborder">

          </td>

          <td>

          <label>Exempted</label>

          </td>

          <td>

          <input type="text" name="mop" class=" form-control txtborder">

          </td>

          <td>

          <label>IGST</label>

          </td>

          <td>

          <input type="text" name="mop" class=" form-control txtborder">

          </td>

          <td>

          <label>Other</label>

          </td>

          <td>

          <input type="text" name="mop" class=" form-control txtborder">

          </td>

          <td>

          <label>AddCess</label>

          </td>

          <td>

          <input type="text" name="mop" class=" form-control txtborder">

          </td>

        </tr>

        <tr>

          <td>

          <label>Remarks</label>

          </td>

          <td colspan="5">

          <input type="text" name="mop" class=" form-control txtborder">

          </td>

          <td></td>

          <td>

          <label>PaidAmount</label>

          </td>

          <td>
          <input type="text" name="mop" class=" form-control txtborder" style="width: 203%;">
          </td>

        </tr>
	</tbody>
      </table>

    </div>

  </div>

  <div id="Settings" class="tab-pane fade" style="padding-top:37px;background-color:gainsboro;">
  
  <div class="row">
  <div style="overflow-x:auto;">
    <div class="col-sm-7">  
      <table>
	   <tbody style="font-size:13px;font-weight:400;">
        <tr>
          <td style="padding-left: 65px;padding-bottom: 24px;">
          <input type="checkbox">&nbsp;&nbsp;Show Preview Before Print
          </td>
        </tr>
        <tr>
          <td style="padding-left: 65px;padding-bottom: 24px;">
          <input type="checkbox">&nbsp;&nbsp;Print Confirmation Before Print
          </td>
          <td>
          <button type="button" class="btn btn-default" style="margin-top:-11px;padding-left:20px;padding-right: 25px;margin-left:133px;border-radius:0px;">
          &nbsp;Save
          </button>
          </td>
        </tr>
        <tr>
          <td style="padding-left: 65px;padding-bottom:7px;">
          <input type="checkbox">&nbsp;&nbsp;Print On Save
          </td>
          <td>
          <button type="button" class="btn btn-default" style="margin-left: 132px;border-radius:0px;">
          &nbsp;Settings
          </button>
          </td>
        </tr>
		</tbody>
      </table>
    </div>
    <div class="col-sm-5">  
      <div style="overflow-x:auto;">
        <table>
		 <tbody style="font-size:13px;font-weight:400;">
        <tr>
          <td>
          <label>Auto No</label>
          </td>
          <td>
          <input type="text" class="form-control txtborder" value="6">
          </td>
        </tr>
        </tbody>
        </table>
      </div>
    </div>
  </div>
  </div>
  </div>

   <div id="Advanced" class="tab-pane fade" style="padding-top: 37px;background-color:gainsboro;">
  
    
<div style="overflow-x:auto;">
      <table>
	   <tbody style="font-size:13px;font-weight:400;">
          <div class="col-md-4">
          </div>
        <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td><label style="padding-top:5px;padding-bottom:17px;">
         Order Processing</label></td>
        
        </tr>
        
        <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td>
          <label>Sales Order</label>
        </td>
        <td>
          <input type="text" name="mop" class=" form-control txtborder" value="0.00">
        </td>
        </tr>
        <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td>
          <label>Estimate</label>
        </td>
        <td>
          <input type="text"  class=" form-control txtborder">
        </td>
        </tr>
         </tbody>
      </table>
</div>
  
  
  </div>

  </div>

  </div>

  <div class="col-md-3">

  <div style="overflow-x:auto;">

  <table>
 <tbody style="font-size:13px;font-weight:400;">
  <tr></tr>

  <tr></tr> 

  <tr></tr> 

  <tr></tr>

  <tr></tr> 

  <tr></tr> 

    <tr>

      <td></td><td></td>

      <td></td><td></td>

      <td></td><td></td>

      <td></td><td></td>

      <td></td><td></td>

      <td></td><td></td>

      <td style="padding-top: 51px;">

      <label>Discount</label>

      </td>

      <td style="padding-top: 51px;">

      <input type="text" name="mop" style="width:20%;padding-top:10px;">

      <input type="text" name="mop" style="width:65%;padding-top:10px;">

      </td>

    </tr>

    <tr>

      <td></td><td></td>

      <td></td><td></td>

      <td></td><td></td>

      <td></td><td></td>

      <td></td><td></td>

      <td></td><td></td>

      <td>

      <label>RoundOff</label>

      </td>

      <td>

      <input type="text" name="mop" style="width:20%;padding-top:10px;">

      <!--<input type="text" name="mop" style="width:65%;padding-top:10px;">-->

      <select name="mop" style="width:65%;padding-top:10px;"><option value="AUTO">AUTO</option></select>

      </td>

    </tr>

    <tr>

        <td></td><td></td>

      <td></td><td></td>

      <td></td><td></td>

      <td></td><td></td>

      <td></td><td></td>

      <td></td><td></td>

    <td>

    <input type="text" name="mop" style="width:266%;padding-top:10px;color:red;font-weight: 700;" value="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Bill Amount">

    </td>

    </tr>

    <tr>

      <td></td><td></td>

      <td></td><td></td>

      <td></td><td></td>

      <td></td><td></td>

      <td></td><td></td>

      <td></td><td></td>

    <td>

    <input type="text" name="mop" style="width:266%;padding-top:32px;color:red;">

    </td>

    </tr>
</tbody>
  </table>

  </div>

  </div>



 <script language="javascript">

 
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
 

function findtotal(value,id1) {

     var num = id1.match(/\d+/g);
      var idx = num[0];
  var qty =  document.getElementById("qty"+idx).value;
 document.getElementById("ptotal"+idx ).value = qty *  value ;

 }


function findtotalbyqty(value,id1)
{
 var num = id1.match(/\d+/g);
 var idx = num[0];
 var qty =  document.getElementById("price"+idx).value;
 document.getElementById("ptotal"+idx ).value = qty *  value ;
}

function grandtotal()
{
var gtot = 0;
//alert("testing");
var names = document.getElementsByName('ptotal[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
    //alert(names[i].value);
        gtot +=  parseFloat(names[i].value) ;
     
  }
document.getElementById("grandtotal").value =gtot;

}

   $(document).on('click', '#dataTable', function(){ 
         var barid = document.getElementById("barcode").value;
         var num = barid.match(/\d+/g);
         var idx = num[0];
         var qty  = 1 ;

          var tbl = document.getElementById("dataTable");
        //alert(barid);
   for (var i = 0; i < tbl.rows.length; i++) {

               // for (var j = 0; j < tbl.rows[i].cells.length; j++)

                    tbl.rows[i].onclick = function () { 
                         var person = this.innerHTML;
    var rex = /(<([^>]+)>)/ig;
     var rex1 = person.replace(rex , " ");
  
str = rex1.replace(/\s{2,}/g,' ');
string = str .split(" ");
 document.getElementById("code"+idx ).value = string[1] ;
 document.getElementById("qty"+idx ).value = qty ;
 document.getElementById("des"+idx ).value = string[2] ;
 document.getElementById("price"+idx ).value = string[3] ;
 document.getElementById("ptotal"+idx ).value = qty *  string[3] ;

grandtotal();



$('#myModal').modal('hide'); 

};

   }
});
    </script>
        </div>
      </div>
      
    </div>
  </div>
<div style="background-color:#ADD8E6;height:100px;">
<div class="container-fluid">
    <button type="button" class="btn btn-default" style="margin-top:25px;float:right;margin-right:12px;">
    <i class="fa fa-close"></i>&nbsp;Close
    </button> 

    <button type="button" class="btn btn-default" style="margin-top:25px;float:right;margin-right: 12px;">
    <span class="glyphicon glyphicon-print"></span>&nbsp;Print
    </button>

    <button type="button" class="btn btn-default" style="margin-top:25px;float:right;margin-right: 12px;">
    <i class="fa fa-refresh" aria-hidden="true"></i>&nbsp;Refresh
    </button>

    <button type="button" class="btn btn-default" style="margin-top:25px;float:right;margin-right: 12px;">
    <i class="fa fa-save"></i>&nbsp;Save
    </button> 
    
</div>
</div>


<script>
var invoice = angular.module('invoice', []);
invoice.controller('InvoiceController', function($scope){
  $scope.invoice = {
    items: [{
      name: 'item',
      description: 'item description',
      qty: 5,
      price: 5.5
    }]
  };
   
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
  
  
  
  $scope.add = function(){
  
   var newItemNo = $scope.invoice.items.length+1;
  //alert(newItemNo);
  
 // $scope.choices.push({'id' : 'choice' + newItemNo, 'name' : 'choice' + newItemNo});
  
    $scope.invoice.items.push({
      name: '',
      description: '',
      qty: 1,
      price: 0
    });
    
  },
    $scope.remove = function(index){
grandtotal();
    $scope.invoice.items.splice(index, 1);
  },
  
      // REMOVE SELECTED ROW(s) FROM TABLE.
   
    $scope.total = function(){
    var total = 0;
    angular.forEach($scope.invoice.items, function(item){
      total += item.qty * item.price;
    })
    return total;
  }
});


/*

$(document).ready(function(){
$('.form-control').click(function(){
   var id = this.id;
  var value = $("#"+id).val();
   alert(value);
  // var value = this.value;
  
  
   // AJAX request
   $.ajax({
    url: 'ajaxfile.php',
    type: 'post',
    data: {userid: value},
    success: function(response){ 
      // Add response in Modal body
      $('.modal-body').html(response);

      // Display Modal
      $('#myModal').modal('show'); 
    }
  });
 
});
});



*/
</script>