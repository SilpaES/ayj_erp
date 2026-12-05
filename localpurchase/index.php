  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <?php 
include('../config/database_connection.php');
?>
  
<div class="container" ng-app="invoice">

  <section class="row" ng-controller="InvoiceController">
    <table class="table table-hover" id = "pricetable" >
      <thead>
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
		
	
  <td><input type="text" id="barcode{{$index}}" ng-model="order" onclick = "display(this.id);" class="form-control" /></td>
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