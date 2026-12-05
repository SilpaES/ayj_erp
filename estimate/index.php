  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="custom-style.css">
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
  <form>
<!--firstheadertable-->
<div class="backcolor padding50">
   <div class="container-fluid">
      <div class="col-sm-12">
      <div style="overflow-x:auto;">
      <table>
	  <tbody style="font-size:13px;">
      <tr>
      </tr>
      <tr>
      <td>
      </td>
      <td>
        <button class="previous arrowbtn1"><a href="#" class="fa fa-arrow-left"></a></button>
        <button class="next btngap arrowbtn2"><a href="#" class="fa fa-arrow-right"></a></button>
      </td>
      
      <td>
      <label>Cr.Days</label>
      </td>
      <td>
      <input type="text" name="mop" class=" form-control txtborder" value="0">  
      </td>
      <td>
      <label>MOP</label>
      </td>
      <td>
      <select name="mop" class=" form-control txtborder" style="width:100px"><option value="Cash">Cash</option>
      <option value="Cash">Credit</option>
           <option value="Cash">Mixed</option>
      
      </select>
      </td>
	  
      <td>
      <label>Customer</label>
      </td>
	  <td>
	   <button class="button button2"><span class="glyphicon glyphicon-search"></span>
      </button>
	  </td>
	  
      <td  colspan="3">
      <input type="text" name="mop" style="width:75%;padding-top:12px;margin-left:-73px;">
      </td>
      
	  <td>
      <label  style="margin-left:-130px;">Address</label>
      </td>
      <td>
      <textarea  rows="3" cols="40" class="form-control txtborder" style="margin-left: -54px;"></textarea>
      </td>
      <td>
      <button class="button button2"><span class="glyphicon glyphicon-search"></span>&nbsp;Search</button>
      </td>
      </tr>
      
      <tr>
      <td>
      <label>InvoiceNo</label>
      </td>
      <td>
      <input type="text" name="mop" class=" form-control txtborder">
      </td>
      
      <td>
      <label>DueDate</label>
      </td>
      <td>
      <input type="date" class=" form-control txtborder">
      </td>
      
      <td>
      <label>Tax</label>
      </td>
      <td>
      <select  class=" form-control txtborder"><option value="Cash">GST</option>
      <option value="Cash">IGST</option>
      <option value="Cash">NonTax</option>
      </select>
      </td>
      
      <td>
      <label>Outstanding</label>
      </td>
      <td>
      <input type="text"  class=" form-control txtborder">
      </td>
	  
	  <td>
      <label >Contactno</label>
      </td>
      <td>
      <input type="text" name="mop" class=" form-control txtborder" >
      </td>
	  
      </tr>
    <tr>
      <td>
      <label>Date</label>
      </td>
      <td>
      <input type="date" name="mop" class=" form-control txtborder">
      </td>
      
      <td>
      <label>SaleType</label>
      </td>
      <td>
      <select  class=" form-control txtborder"><option value="Cash">B2CL</option></select>
      </td>
      
      <td>
      <label>PriceList</label>
      </td>
      <td>
      <select  class=" form-control txtborder">
      <option value="Cash">WholeSale</option>
      <option value="Cash">Retail</option>
      <option value="Cash">Special</option></select>
      </td>
      
      <td>
      <label>Location</label>
      </td>
      <td>
    <!--  <select  class=" form-control txtborder" style="width:100%;"><option value="Cash">HEADOFFICE</option></select> -->
      <select name="areaid" class="form-control" >
    <?php foreach($data as $area): ?>
        <option value="<?= $area['id']; ?>"><?= $area['name']; ?></option>
    <?php endforeach; ?>
</select>


      </td>
      
      <td>
      <label>&nbsp;&nbsp;SalesMan</label>
      </td>
      <td>
  <select name="employee" class="form-control" >
    <?php foreach($dataemp as $emp): ?>
        <option value="<?= $emp['Empid']; ?>"><?= $emp['Empfirstname']; ?></option>
    <?php endforeach; ?>
</select>


      </td>
      <td>
      <label>InvoiceSearch</label>
      </td>
      
    </tr>
   
      </tbody>
      </table>
      </div>
    </div>
  </div>
</div>
<div class="container" ng-app="invoice">

  <section class="row" ng-controller="InvoiceController">
    <div style="overflow-x:auto;">
   <table class="table table-hover" id = "pricetable" >
      <thead style="font-size:10px;">
        <tr>
	 <th>Sl.No</th>
	  <th>Barcode</th>
	  <th>Code</th>
          <th>Description</th>
          <th>Qty</th>
          <th>Price</th>
          <th>Total</th>
          <th>Delete</th>
	  </tr>
      </thead>
      <tbody>
        <tr ng-repeat="item in invoice.items">
		<td>{{$index + 1}}</td>
		
	
  <td>
  <input type="text" id="barcode{{$index}}" ng-model="order" onclick = "display(this.id);" class="form-control" /></td>
          <td><input type="text" name="name[]"  id="code{{$index}}"  ng-model="item.name" class="form-control" /></td>
          <td><input type="text" name="des[]" id="des{{$index}}" ng-model="item.description" class="form-control" /></td>
          <td><input type="number" name="qty[]" id="qty{{$index}}" ng-model="item.qty"  onkeyup="findtotalbyqty(this.value,this.id)"   class="form-control" /></td>
          <td><input type="number" ng-model="item.price" id="price{{$index}}"  onkeyup="findtotal(this.value,this.id)"    class="form-control" /></td>
          <td><input type="number" name="ptotal[]" ng-model="item.ptotal" id="ptotal{{$index}}" class="form-control" /> </td>
	   <td><button type="button" onmousedown="grandtotal()" class="btn btn-danger" ng-click="remove($index)">Delete</button></td>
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
	  <div>
            <button ng-click="submit()">Submit Data</button>   
            <button ng-click="removeRow()">Remove Row</button>
      </div>

  </section>
</div>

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

    </script>
        </div>
      </div>
      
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
  
  $scope.fruit = [{name:"Orange",price:80},
   					{name:"Pinaple",price:100},
                    {name:"Grapes",price:120},
                    {name:"Guava",price:80},
                    {name:"Mango",price:95},
                    {name:"Apple",price:180},
                    {name:"Banana",price:60}];
   
   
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
<!--tab-->
<div class="container-fluid">
  <div class="row" style="padding-bottom:20px;">
    <div class="col-sm-9">
    <ul class="nav nav-tabs navbar-expand-md" data-toggle="collapse" >
    <li class="active"><a data-toggle="tab" href="#General">Bill Details</a></li>
    <li><a data-toggle="tab" href="#Settings">Settings</a></li>
    <li><a data-toggle="tab" href="#Profit">Profit Details</a></li>
    <li><a data-toggle="tab" href="#Advanced">Advanced</a></li>
    <li><a data-toggle="tab" href="#Other">Other Details</a></li>
    </ul>
<div class="tab-content" style="padding-bottom:12px;padding-right: 2px;padding-left:2px;">
  <div id="General" class="tab-pane fade in active" style="padding-top: 10px;background-color:grey;">
    <div style="overflow-x:auto;">
      <table>
	  <tbody style="font-size:13px;font-weight:400;">
        <tr>
          <td>
          <label>GrossTotal</label>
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
          <label>SalesValue</label>
          </td>
          <td>
          <input type="text" name="mop" class=" form-control txtborder">
          </td>
          <td>
          <label>OtherExpense</label>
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
          <label>InvDiscount</label>
          </td>
          <td>
          <input type="text" name="mop" style="width:23%;padding-top: 9px;">
          <input type="text" name="mop" style="padding-top:9px;width: 72%;">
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
          <label>MRPValue</label>
          </td>
          <td>
          <input type="text" name="mop" class=" form-control txtborder">
          </td>
          <td>
          <label>Freight&cooli </label>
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
          <label>NetValue</label>
          </td>
          <td>
          <input type="text" name="mop" class=" form-control txtborder">
          </td>
          <td>
          <label>CessAmount</label>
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
          <label style="border:1px solid white;padding-top:14px;padding-bottom: 14px;padding-left: 7px;padding-right:5px;">ReceivedAmount</label>
          </td>
          <td>
          <input type="text"  class=" form-control txtborder" style="width: 203%;" value="0.00">
          </td>
        </tr>
		</tbody>
      </table>
    </div>
  </div>

<div id="Settings" class="tab-pane fade" style="padding-top:37px;background-color:deepskyblue;">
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
        </tr>
        <tr>
        
        <td style="padding-bottom:24px;">
        <select name="mop" style="width:65%;padding-top: 8px;padding-left:-14px;margin-left:149px;padding-bottom: 3px;"><option value="Retail">Retail</option></select>
        </td>
        <td>
        <button type="button" class="btn btn-default" style="margin-top:-18px;;padding-left:20px;padding-right: 25px;margin-left:89px;border-radius:0px;">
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
          <input type="text" class="form-control txtborder" style="margin-left:-92px;width:171%;">
          </td>
        </tr>
        <tr>
          <td style="padding-bottom: 24px;padding-top: 13px;">
          <input type="checkbox">&nbsp;&nbsp;Set Focus On NextRow
          </td>
        </tr>
        <tr>
          <td>
          <input type="checkbox">&nbsp;&nbsp;Set Focus On NextRow
          </td>
        </tr>
		</tbody>
        </table>
      </div>
    </div>
  </div>
  </div>
  </div>
    <div id="Profit" class="tab-pane fade" style="padding-top:37px;background-color:deepskyblue;">
    <div style="overflow-x:auto;">
      <table>
	   <tbody style="font-size:13px;font-weight:400;">
        <tr>
        <td></td>
        <td style="padding-top:9px;padding-bottom:28px;font-size: 25px;font-weight:500;">
        Invoice Profit
        </td>
        <td></td>
        <td style="padding-top:9px;padding-bottom:28px;font-size: 25px;font-weight:500;">
        Item Wise Profit
        </td>
        </tr>
        <tr>
        <td>
          <label style="padding-left:165px;">SaleValue</label>
        </td>
        <td>
          <input type="text" name="mop" class="form-control txtborder" value="0.00">
        </td>
        <td>
          <label style="margin-left:14px;">SaleValue</label>
        </td>
        <td>
          <input type="text" name="mop" class="form-control txtborder" value="0.00">
        </td>
        </tr>
        <tr>
        <td>
          <label style="padding-left:165px;">CostValue</label>
        </td>
        <td>
          <input type="text" name="mop" class=" form-control txtborder" value="0.00">
        </td>
        
        <td>
          <label style="margin-left:14px;">CostValue</label>
        </td>
        <td>
          <input type="text" name="mop" class=" form-control txtborder" value="0.00">
        </td>
        
        
        </tr>
        <tr>
        <td>
          <label style="padding-left:165px;">Profit</label>
        </td>
        <td style="padding-bottom:15px;">
          <input type="text" name="mop" class=" form-control txtborder" value="0.00">
        </td>
        <td>
          <label style="margin-left:14px;">Profit</label>
        </td>
        <td style="padding-bottom:15px;">
          <input type="text" name="mop" class=" form-control txtborder" value="0.00">
        </td>
        
        </tr>
		</tbody>
      </table>
    </div>
  </div>
  
  <div id="Advanced" class="tab-pane fade" style="padding-top:37px;padding-bottom: 44px;background-color:deepskyblue;">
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
        <td><label style="padding-top:5px;padding-bottom:17px;">Order Processing</label></td>
        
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
    <div id="Other" class="tab-pane fade" style="padding-top:37px;padding-bottom: 44px;background-color:gainsboro;">
      <table>
	   <tbody style="font-size:13px;font-weight:400;">
      <tr>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td></td>
      <td>
      <label>DespatchDetails</label>
      </td>
      <td>
      <input type="text"  class=" form-control txtborder">
      </td>
      <td>
      <label>OrderDtails</label>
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
  <div class="col-sm-3">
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
</div>
</div>
<!--end-->
<!--footer section-->
<div style="background-color:#ADD8E6;height:100px;">
<div class="container-fluid">
    <button type="button" class="btn btn-default" style="margin-top:44px;float:right;margin-right:12px;">
    <i class="fa fa-close"></i>&nbsp;Close
    </button> 

    <button type="button" class="btn btn-default" style="margin-top:44px;float:right;margin-right: 12px;">
    <span class="glyphicon glyphicon-print"></span>&nbsp;Print
    </button>

    <button type="button" class="btn btn-default" style="margin-top:44px;float:right;margin-right: 12px;">
    <i class="fa fa-refresh" aria-hidden="true"></i>&nbsp;Refresh
    </button>

    <button type="button" class="btn btn-default" style="margin-top:44px;float:right;margin-right: 12px;">
    <i class="fa fa-save"></i>&nbsp;Save
    </button> 
    
</div>
</div>
<!--end--->
</form>
</body>
</html>
<script>
function openCity(evt, cityName) {
    var i, tabcontent, tablinks;
    tabcontent = document.getElementsByClassName("tabcontent");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
    }
    tablinks = document.getElementsByClassName("tablinks");
    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" active", "");
    }
    document.getElementById(cityName).style.display = "block";
    evt.currentTarget.className += " active";
}

// Get the element with id="defaultOpen" and click on it
document.getElementById("defaultOpen").click();
</script>
