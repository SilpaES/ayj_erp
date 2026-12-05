<?php
session_start();
date_default_timezone_set('Asia/Kolkata');
?>
<!DOCTYPE html>

<html>

	<head>

		<title>Scheme Promo List</title>
              <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
		<script src="../dist/datatable/jquery.min.js"></script>
		<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.3.15/angular.min.js"></script>
		<script src="../dist/datatable/jquery.dataTables.min.js"></script>
		<script src="../dist/datatable/angular-datatables.min.js"></script>
		<script src="../dist/datatable/bootstrap.min.js"></script>
		<link rel="stylesheet" href="../dist/datatable/bootstrap.min.css">
		<link rel="stylesheet" href="../dist/datatable/datatables.bootstrap.css">
		  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

		 
		<style type="text/css">
			@media (min-width: 768px)
			{
.modal-dialog {
    width: 50%;
    margin: 30px auto;
}
}
		</style>
		<style>
    input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    margin: 0; 
}
</style>
	<style>
    table tbody  td {
  font-size: 12px;
}
</style>
	</head>

	<body ng-app="crudApp" ng-controller="crudController">

		

		<div class="container" ng-init="fetchData()">

			<br />
<div class="row">
	<div class="col-md-9">
				<h3 align="center" style="padding-left: 20%;">Scheme Promo List</h3></div>
				<div class="col-md-3">

				<button type="button" name="add_button" ng-click="addData()" class="btn btn-success" style="display: none;">New</button>

				<?php 

				include("../header.php");

		?>


			</div>

		</div>

		

			<div class="alert alert-success alert-dismissible" ng-show="success" >

				<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>

				{{successMessage}}

			</div>
			<div class="col-md-1" style="margin-left: 89%; margin-bottom: 1%;"> 

				<button type="button" name="add_button" ng-click="addData()" class="btn btn-success">New</button> 

			</div>
		
			<div class="table-responsive" style="overflow-x: unset; margin-top: 3%;">

				<table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped">

					<thead>

						<tr>

							<th>Id</th>
	<th>Title</th>
							<th>Type</th>
							<th>From Date</th>
							<th>To Date</th>
							<th style="text-align: right">Billing</th>
							<!-- <th>Scheme Item</th> -->
<!-- <th style="text-align: right">Scheme Quantity</th> -->
<!-- <th style="text-align: right">Card Bonus Amount</th> -->
<!-- <th style="text-align: right">Disc. Amount</th> -->
<!-- <th style="text-align: right">Disc. Per(%)</th> -->
<!-- <th style="text-align: right">Loyalty Point</th> -->
<th>Promo For</th>
	<th>Action</th>

							

						</tr>

					</thead>

					<tbody>

						<tr ng-repeat="name in namesData">

							<td>{{name.Id}}</td>

							<td>{{name.hd1}}</td>
							<td>{{name.etype}}</td>
							<td>{{name.fdt}}</td>
							<td>{{name.tdt}}</td>
							<td style="text-align: right">{{name.Billing}}</td>	
							<!-- <td>{{name.schItemid}}</td>

							<td style="text-align: right">{{name.schqty}}  {{name.uom}}</td>
							<td style="text-align: right">{{name.cardbnsamt}}</td>
							<td style="text-align: right">{{name.dscamt}}</td>
                            <td style="text-align: right">{{name.dscper}}</td>
                            <td style="text-align: right">{{name.loypoint}}</td> -->
                              <td style="text-align: right">{{name.ctype}}</td>

							<td><button type="button" ng-click="fetchSingleData(name.Id)" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-pencil"></i></button>

							<button type="button" ng-click="deleteData(name.Id)" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i></button></td>

						</tr>

					</tbody>

				</table>

			</div>



		</div>
		<!-- ------- Actived User in chat box------------- -->
<?php include '../footer.php'; ?>
<!-- ------- End Actived User in chat box------------- -->

	</body>

</html>



<div class="modal fade" tabindex="-2" role="dialog" id="crudmodal" >

	<div class="modal-dialog" role="document">

    	<div class="modal-content">

    		<form method="post" ng-submit="submitForm()">

	      		<div class="modal-header">

	        		<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

	        	<div class="row">
	        		
                  <div class="col-lg-10">
                  
                  	<h4 class="modal-title">{{modalTitle}}</h4>  
                  	</div>
                  <!--	<div class="col-sm-2"><input type="checkbox"  ng-model="active"  name="active" />&nbsp;&nbsp;Active</div></div>-->

	      		</div>

	      		<div class="modal-body" >

	      			<div class="alert alert-danger alert-dismissible" ng-show="error" >

						<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>

						{{errorMessage}}

					</div>

					<div class="form-group">

					<form name="testform" ng-submit="insertData()">

           <br>
           
                  <div class="row">
                      	<div class="col-sm-1" style="text-align:right">Title</div>
                             <div class="col-sm-3"> <input type="text" class="form-control" placeholder="Title" ng-required="true"  ng-model="hd1" name="title" /></div>
                          
                  	<div class="col-sm-1" style="text-align:right">Type</div>
                                 <div class="col-sm-3"> 
                                   <select name="etype" ng-model="etype" ng-required="true"   
									   class="form-control" ng-selected="true">
								 
									<option  ng:repeat="facility in testetype" 
									value="{{facility.id}}"  
									ng-selected="{{facility.id == gcap.etype }}"    >
									{{facility.gcap}}</option>
									</select>
									</div>
										<div class="col-sm-1" style="text-align:right">Promo For</div>
                             
                  	<div class="col-sm-3">
                  	 <select name="product" ng-model="ctype" ng-required="true"   
									   class="form-control" ng-selected="true">
								<option  ng:repeat="facility in testpromo" 
									value="{{facility.id}}"  
									ng-selected="{{facility.id == gcap.ctype }}"    >
									{{facility.gcap}}</option>
									</select>
                                </div>
								</div>
                                 <br>
                            
                               <div class="row">
                               	 <div class="col-sm-1" style="text-align:right">From </div>
                              <div class="col-sm-5">
                                 <span><center>{{fdate}}</center></span>
                           <input type="datetime-local" class="form-control"   ng-model="fdt" name="fdt"/>
                           </div>

                  	<div class="col-sm-1" style="text-align:right">To</div>
                  	  <div class="col-sm-5">
                  	       <span><center>{{tdate}}</center></span>
                           <input type="datetime-local" class="form-control"  ng-model="tdt" name="tdt"  /></div>
                              	
                             </div>
                          <br>
                              <div class="row">
                                  	<div class="col-sm-6"></div>
                  	<div class="col-sm-2" style="text-align:right">Billing</div>
                            <div class="col-sm-4"> 
                             <input type="number" style="text-align:right" class="form-control" ng-required="true"  ng-model="Billing" name="billing" placeholder="Bill Amount" /></div>
                        </div>
                        <br>
                      <div class="row">
                             
                               	<div class="col-sm-2" style="text-align:right">Product</div>
                                 <div class="col-sm-4">                                
                                 <select name="product" ng-model="schItemid" ng-required="true"   
									   class="form-control" ng-selected="selected">
								<option  ng:repeat="facility in testpdt" 
									value="{{facility.id}}"  
									ng-selected="{{facility.id == name.schItemid }}"    >
									{{facility.name}}</option>
									</select>
									</div>
									  	<div class="col-sm-2" style="text-align:right">Quantity</div>
                                 <div class="col-sm-2">                                
                                  <input type="number" style="text-align:right" class="form-control" ng-required="true"  ng-model="schqty" name="quantity" placeholder="Quantity" ng-max="5"  prevent-typing-greater step="any" /></div>
                                 
                                   <div class="col-sm-2">  
                                   <select name="unit" ng-model="unit" ng-required="true"   
									   class="form-control" ng-selected="true">
								<option  ng:repeat="facility in testunit" 
									value="{{facility.id}}"  
									ng-selected="{{facility.id == name.uom }}"    >
									{{facility.name}}</option>
									</select>
                                  </div> </div>
                                  <br>
                                   <div class="row">
                  	<div class="col-sm-2" style="text-align:right">Card Bonus Amt</div>
                              <div class="col-sm-4">                                
                                  <input type="number" style="text-align:right" class="form-control" ng-required="true"  ng-model="cardbnsamt" name="bonus" ng-max="5000"  prevent-typing-greater step="any" placeholder="Card Bonus Amt" /></div>
                                  
                                 	<div class="col-sm-2" style="text-align:right">Loyalty point</div>
                              <div class="col-sm-4">                                
                                  <input type="number" style="text-align:right" class="form-control" ng-required="true"  ng-model="loypoint" name="loyalty" ng-max="100"  prevent-typing-greater step="any"  placeholder="Loyalty point"  /></div> 
                                  </div>
                                 <br>
                               <div class="row">
                 
                  	<div class="col-sm-2" style="text-align:right">Disc. Amt</div>
                             
                  	<div class="col-sm-4">
                  	    <input type="number" style="text-align:right" class="form-control" placeholder="Discount Amount"  ng-model="dscamt" name="discamt"  ng-max="5000"  prevent-typing-greater step="any" />
                                </div>
                                	<div class="col-sm-2" style="text-align:right"> 
                                 
                  Disc.%</div>
                   <div class="col-sm-4">  
<input type="number" style="text-align:right" class="form-control" placeholder="Discount(%)"  ng-model="dscper" name="discper"  ng-max="100"  prevent-typing-greater step="any" />
</div>
                                
                  </div><br>
   
                   </div>
                 
	      	<div class="modal-footer">

	      			<input type="hidden" name="hidden_id" value="{{hidden_id}}" />

	      			<input type="submit" name="submit" id="submit" class="btn btn-info" value="{{submit_button}}" />

	        		<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

	        	</div>

	        </form>

    	</div>

  	</div>

</div>



<script>
function isNumberKey(evt)
       {
          var charCode = (evt.which) ? evt.which : evt.keyCode;
          if ( charCode > 31 
            && (charCode < 48 || charCode > 57))
             return false;

          return true;
       }


var app = angular.module('crudApp', ['datatables']);

app.controller('crudController', function($scope, $http){



    


	$scope.success = false;



	$scope.error = false;



	$scope.fetchData = function(){

		$http.get('fetch_data.php').success(function(data){

			$scope.namesData = data;
		
		});

	};

		
	
	 $scope.testetype = [];

$http({
		method: 'GET',
		url: 'fetch_etype.php',
	  
	}).success(function (result) {
	$scope.testetype = result;
});
		 $scope.testpdt = [];

$http({
		method: 'GET',
		url: '../Item/fetch_data.php',
	  
	}).success(function (result) {
	$scope.testpdt = result;
});
	$scope.testunit = [];

$http({
		method: 'GET',
		url: '../unit/fetch_data.php',
	  
	}).success(function (result) {
	$scope.testunit = result;

});
	$scope.testpromo = [];

$http({
		method: 'GET',
		url: 'fetch_ctype.php',
	  
	}).success(function (result) {
	$scope.testpromo = result;

});




	$scope.openModal = function(){

		var modal_popup = angular.element('#crudmodal');

		modal_popup.modal('show');
		var specialKeys = new Array();
        specialKeys.push(8); //Backspace Character
        specialKeys.push(9); //Tab Character
        specialKeys.push(46); //Delete Character
        specialKeys.push(36); //Home Character
        specialKeys.push(35); //End Character
        specialKeys.push(37); //Left Character
        specialKeys.push(39); //Right Character
       
		  $scope.blur = function(value){

		  	
		  	var str = value;
			var matches = str.match(/\b(\w)/g); // ['J','S','O','N']
			var acronym = matches.join(''); // JSON
			

				if(acronym.length==1)
			{
				acronym=acronym+'00';
			}
			else if(acronym.length==2)
			{
				acronym=acronym+0;
			}
			else if(acronym.length==3)
			{
				acronym = acronym;
			}
			else if(acronym.length>3)
			{
			acronym=acronym.substring(0, 3);
			}
  			
  			
  			  $scope.code = (acronym+$scope.testcode).replace(/\s/g,'');



			}
			
			

  		
	};



	$scope.closeModal = function(){

		var modal_popup = angular.element('#crudmodal');

		modal_popup.modal('hide');
location.reload();

	};



	$scope.addData = function(){

		$scope.modalTitle = 'New Scheme';

		$scope.submit_button = 'Save';
$scope.hd1=''; 
 $scope.etype='';
				$scope.fdt='';				
			$scope.tdt='';
				$scope.fdate='';				
			$scope.tdate='';
				 $scope.Billing='';
				$scope.schItemid='';
				$scope.schqty='';
				$scope.unit='';
				$scope.cardbnsamt='';
			$scope.dscamt='';
                $scope.dscper='';
				$scope.loypoint='';
				$scope.ctype='';

		$scope.openModal();

	};



	$scope.submitForm = function(){

		$http({

			method:"POST",

			url:"insert.php",

			data:{
				'hd1':$scope.hd1, 
				'etype': $scope.etype,
				'fdt' : $scope.fdt,				
				'tdt': $scope.tdt,
				'Billing': $scope.Billing,
				'schItemid':$scope.schItemid,
				'schqty':$scope.schqty,
				'unit':$scope.unit,
				'cardbnsamt':$scope.cardbnsamt,
				'dscamt':$scope.dscamt,
                'dscper':$scope.dscper,
				'loypoint':$scope.loypoint,
				'ctype':$scope.ctype,
				'action':$scope.submit_button, 
			 'id':$scope.hidden_id}

		}).success(function(data){
//alert(data);
			if(data.error != '')

			{

				$scope.success = false;

				$scope.error = true;

				$scope.errorMessage = data.error;

			}

			else

			{

				$scope.success = true;

				$scope.error = false;

				alert(data.message);
location.reload();

				$scope.form_data = {};

				$scope.closeModal();

				$scope.fetchData();

			}

		});

	};



	$scope.fetchSingleData = function(id){
	  

		$http({
			
			method:"POST",

			url:"insert.php",

			data:{'id':id, 'action':'fetch_single_data'}

		}).success(function(data){
	

		 $scope.hd1 = data.hd1;
		 $scope.etype = data.etype;
		 
		 $scope.fdt = data.fdt;
	    $scope.fdate= $scope.fdt;
		$scope.tdt = data.tdt;
	    $scope.tdate= $scope.tdt;
		$scope.Billing= data.Billing;
		$scope.schItemid= data.schItemid;
		$scope.schqty = data.schqty;
			$scope.unit = data.unit;
		$scope.cardbnsamt = data.cardbnsamt;
		$scope.dscamt = data.dscamt;
		$scope.dscper = data.dscper;
        $scope.loypoint= data.loypoint;
		$scope.ctype = data.ctype;

		$scope.hidden_id = id;

			$scope.modalTitle = 'Edit Scheme';

			$scope.submit_button = 'Edit';

			$scope.openModal();

		});

	};
	



	$scope.deleteData = function(id){
	    	    

		if(confirm("Are you sure you want to remove it?"))

		{

			$http({

				method:"POST",

				url:"insert.php",

				data:{'id':id, 'action':'Delete'}

			}).success(function(data){
					//alert(data);
				$scope.success = true;

				$scope.error = false;

				alert(data.message);

				$scope.fetchData();

			});	

		}


	};



});
app.directive("preventTypingGreater", function() {
  return {
    link: function(scope, element, attributes) {
      var oldVal = null;
      element.on("keydown keyup", function(e) {
    if (Number(element.val()) > Number(attributes.max) &&
          e.keyCode != 46 // delete
          &&
          e.keyCode != 8 // backspace
        ) {
          e.preventDefault();
          element.val(oldVal);
        } else {
          oldVal = Number(element.val());
        }
      });
    }
  };
});



</script><script type="text/javascript">
	        var specialKeys = new Array();
	        specialKeys.push(8); //Backspace Character
	        specialKeys.push(9); //Tab Character
	        specialKeys.push(46); //Delete Character
	        specialKeys.push(36); //Home Character
	        specialKeys.push(35); //End Character
	        specialKeys.push(37); //Left Character
	        specialKeys.push(39); //Right Character
	        function IsAlphaNumeric(e) {
	            var keyCode = e.keyCode == 0 ? e.charCode : e.keyCode;
	            var ret = ((keyCode >= 48 && keyCode <= 57) || (keyCode >= 65 && keyCode <= 90) || (keyCode >= 97 && keyCode <= 122) || (specialKeys.indexOf(e.keyCode) != -1 && e.charCode != e.keyCode));
	            document.getElementById("error").style.display = ret ? "none" : "inline";
	            return ret;
	        }


    </script>
</script><script type="text/javascript">
	        var specialKeys = new Array();
	        specialKeys.push(8); //Backspace Character
	        specialKeys.push(9); //Tab Character
	        specialKeys.push(46); //Delete Character
	        specialKeys.push(36); //Home Character
	        specialKeys.push(35); //End Character
	        specialKeys.push(37); //Left Character
	        specialKeys.push(39); //Right Character
	        function isNumeric(e) {
	            var keyCode = e.keyCode == 0 ? e.charCode : e.keyCode;
	            var ret = ((keyCode >= 48 && keyCode <= 57) || (keyCode >= 65 && keyCode <= 90) || (keyCode >= 97 && keyCode <= 122) || (specialKeys.indexOf(e.keyCode) != -1 && e.charCode != e.keyCode));
	            document.getElementById("error").style.display = ret ? "none" : "inline";
	            return ret;
	        }


    </script>
<script type="text/javascript">
$(document).keydown(function(e) {
   if (e.keyCode == 27) {
var ok = confirm("Close the current tab ?");
    if(ok==true)
    {
		
			window.close ();
			}
		}
		});
	
</script>