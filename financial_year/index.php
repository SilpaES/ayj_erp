<?php
    session_start();
    if(empty($_SESSION['username'])) {
   header('Location:../login.php');
    }
    ?>
<html>
	<head>
	<title>Financial Year Settings  </title>
	<link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
	<script src="../dist/datatable/jquery.min.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.3.15/angular.min.js"></script>
	<script src="../dist/datatable/jquery.dataTables.min.js"></script>
	<script src="../dist/datatable/angular-datatables.min.js"></script>
	<script src="../dist/datatable/bootstrap.min.js"></script>
	<link rel="stylesheet" href="../dist/datatable/bootstrap.min.css">
	<link rel="stylesheet" href="../dist/datatable/datatables.bootstrap.css">
		  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
		<style>
			th{
				font-size:14px
			}
			td{
			font-size:14px;}
			.error{
				font-size: 12px;
				color: #ff0000;
			}
			.btn-group-xs>.btn, .btn-xs {
    				padding: 4px 6px 6px 6px;
    			}
		</style>	
	
	</head>
	<body ng-app="crudApp" ng-controller="crudController">
		
		<div class="container" ng-init="fetchData()">
			
			<div class="error" ng-show="success" >
            * {{successMessage}}
			</div>
			<div class="row">
				<div class="col-sm-4 col-md-4" align="left">
			</div>
			 <div class="col-md-2" style="float: right;">
          
        <?php
        include("../header.php");
        ?>
      </div>
			<div class="col-sm-3 col-md-3" align="center">
			<h3 align="center">Financial Year</h3>
			</div>
			
				<div class="col-sm-4 col-md-4" align="right">
					
						<button type="button" name="add_button" id="add" ng-click="addData()" class="btn btn-success">New</button>
				</div>
			</div><br>
			<div class="table-responsive" style="overflow-x: unset;">
				<table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped" >
					<thead>
						<tr>

							<th col width="100"> Sr.No.</th>
								
							<th  col width="100">From</th>
							<th col width="100">To </th>
							<th class="text-center">Title</th>
							<th class="text-center">Comments </th>
							
							<th class="text-center">Actions</th>
							<th class="text-center">Active</th>
						</tr>
					</thead>
					<tbody>
						<tr ng-repeat="name in namesData">
							<td>   {{$index+1}} </td>
					
							<td>{{ name.from_date}}</td>
							<td>  {{ name.to_date }}</td>
							<td class="text-center"> [{{ name.from_date }}] to [{{name.to_date}}]</td>
							<td align="center">  {{name.comments}}</td>

							<td align="center">
								<?php
								if($_SESSION['role_id']==1)
								{
								?>
								<button type="button" ng-click="fetchSingleData(name.id)" class="btn btn-warning btn-xs"><span class="glyphicon glyphicon-pencil"></span></button>&nbsp;<button type="button" ng-click="deleteData(name.id)" class="btn btn-danger btn-xs"> <span class="glyphicon glyphicon-trash"></span></button>
								<?php
								}
								else
								{
									?>
								<button type="button" ng-click="fetchSingleData(name.id)" class="btn btn-warning btn-xs" disabled=""><span class="glyphicon glyphicon-pencil"></span></button>&nbsp;<button type="button" ng-click="deleteData(name.id)" class="btn btn-danger btn-xs" disabled=" "> <span class="glyphicon glyphicon-trash"></span></button>
								<?php
								}
								?>
							</td>
							<style type="text/css">
							 #active{
								-webkit-appearance: none;
								-moz-appearance: none;
								appearance: none;

								/* Styling checkbox */
								width: 20px;
								height: 20px;
								background-color: red;
								border-radius: 50%;
								border-style: solid;
								 border-width: thin;
								border-color: black;
							}

							#active:checked {
								background-color: green;
							}
						</style>
                   <td align="center">  

                   	 <div ng-if="name.id == <?php echo $_SESSION['finid'] ?>">
                   	 	<input type="checkbox" ng-model="active" id="active" value="1" ng-true-value="'1'" ng-false-value="'0'"  ng-checked="true" title="Actived" disabled="true" />
                   	 	</div>
                   	 <div ng-if="name.id != <?php echo $_SESSION['finid'] ?>">
                   	 	<input type="checkbox" ng-model="active" id="active" value="1" ng-true-value="'1'" ng-false-value="'0'" ng-click="update_fin_status(name.id)" checked="false" title="Not Active" /> 
                   	 </div>


                   	 	 </td>
						</tr>
					</tbody>
				</table>
			</div>
	<!-- <div style="width: 16px; height: 16px; background-color: green; color: green"></div> Actived Financial Year	
	<div style="width: 16px; height: 16px; background-color: red"></div>Click And Active Current Financial Year -->
		</div>

		<!-- ------- Actived User in chat box------------- -->
<?php 
include('../footer.php');
?>
<!-- ------- End Actived User in chat box------------- -->
	</body>
</html>

<div class="modal fade" tabindex="-1" role="dialog" id="crudmodal">
	<div class="modal-dialog" role="document">
    	<div class="modal-content">
    		<form method="post" id="Q_A" ng-submit="submitForm()">
	      		<div class="modal-header">
	        		<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	        		<h4 class="modal-title">{{modalTitle}}</h4>
	      		</div>
	      		<div class="modal-body">
	      			<div class="error" ng-show="error" >
						{{errorMessage}}
					</div>
					<div class="form-group col-md-12">
						<div class="col-md-6">
						From :
					<input type="text" id="from_date" required ng-model="from_date" ng-value="from_date" 
					ng-change="dateAfterYear()" class="form-control"  
					onfocus="this.select(); this.setAttribute('type','date');" />
					</div>
						To :
					<div class="col-md-6">
						<input type="text" ng-readonly="true" id="to_date" required  ng-model="to_date" ng-value="to_date" class="form-control"  
						/>
						
					</div>

						 <div class="form-group col-md-12">
						<label>About Year Comments</label>
								
						<textarea ng-model="comments" class="form-control" >
							

						</textarea>
					</div>
					
					
	      		</div>
	      		<div class="modal-footer">
	      			<input type="hidden" name="hidden_id" value="{{hidden_id}}" />
	      			<input type="submit" ng-disabled="dButton" name="submit" id="submit" class="btn btn-info" value="{{submit_button}}" onmouseover="this.select(); this.setAttribute('value','Save');" />
	        		<button type="button" ID="mod_cls" class="btn btn-default" ng-click="reload()" data-dismiss="modal">Close</button>
	        	</div>
	        </form>
    	</div>
  	</div>
</div>



<script>


var app = angular.module('crudApp', ['datatables']);
app.controller('crudController', function($scope, $http, $filter){

	$scope.success = false;

	$scope.error = false;

	$scope.fetchData = function(){
		$http.get('fetch_data.php').success(function(data){
			
			$scope.namesData = data;
		});
	};

            
	// $scope.names = ["Base Group1", "Base Group2", "Base Group3"];
	
	// $scope.testAccounts = [];

   /* $http({
            method: 'GET',
            url: '../accgroup/fetch_data.php',
          
        }).success(function (result) {
        $scope.testAccounts = result;
    });*/
	
	$scope.openModal = function(){
		var modal_popup = angular.element('#crudmodal');
		modal_popup.modal('show');
		
	};

	$scope.closeModal = function(){
		var modal_popup = angular.element('#crudmodal');
		modal_popup.modal('hide');

	};
	$scope.reload = function()
{
   location.reload(); 
}
	$scope.addData = function(){
		$scope.modalTitle = 'New Year';
		$scope.submit_button = 'Save';
		$scope.dButton=false;
		var myDate = new Date();
		var d = new Date();
		var FromDate=d.setDate(d.getDate());
		var ToDate=myDate.setDate(myDate.getDate() + 364);
		$scope.from_date = $filter('date')(FromDate, "dd-MMM-yyyy"); 
		$scope.to_date = $filter('date')(ToDate, "dd-MMM-yyyy");  
		$scope.openModal();
	};
	$scope.dateAfterYear = function() {

		$http({

			method:"POST",
			url:"insert.php",
			data:{'from_date':$scope.from_date, 'to_date':$scope.to_date, 'comments':$scope.comments, 'action':'Check', 'id':$scope.hidden_id}
		}).success(function(data){
			//alert(data);
			//alert(data.error);
			if(data== "one")
			{
				$scope.dButton=true;
				$scope.success = false;
				$scope.error = true;
				$scope.errorMessage = "*Date already defined !"; //data.error; 
			}
			else{
				$scope.dButton=false;
				$scope.errorMessage = "";
				var myDate = $scope.from_date;
				var day = new Date(myDate);
				var from = $filter('date')(day,'dd/MMM/yyyy');
				
				var d = new Date(myDate);
				var myDate=d.setDate(d.getDate() - 1);
				news=d.toLocaleString() ; 
				var nextMonth = new Date(myDate);
				nextYear=d.getFullYear()+1;
				var nextmonth=d.getMonth();//alert(nextmonth);
				nextmonth = $filter('date')(d,'MMM');
				var nextdate=d.getDate();
				nextdate = $filter('date')(d,'dd');
				$scope.to_date = nextdate+'/'+nextmonth+'/'+nextYear;
				document.getElementById("to_date").readOnly = true;
			}
				
			
		});
    };
	$scope.submitForm = function(){
		$http({

			method:"POST",
			url:"insert.php",
			data:{'from_date':$scope.from_date, 'to_date':$scope.to_date, 'comments':$scope.comments, 'action':'Check', 'id':$scope.hidden_id}
		}).success(function(data){
			//alert(data);
			//alert(data.error);
			if(data== "one")
			{
				$scope.dButton=true;
				$scope.success = false;
				$scope.error = true;
				$scope.errorMessage = "*Date already defined !"; //data.error; 
			}
			else{
				$http({

					method:"POST",
					url:"insert.php",
					data:{'from_date':$scope.from_date, 'to_date':$scope.to_date, 'comments':$scope.comments, 'action':$scope.submit_button, 'id':$scope.hidden_id}
				}).success(function(data){
					//alert(data);
					if(data.error != '')
					{
						$scope.dButton=true;
						$scope.success = false;
						$scope.error = true;
						$scope.errorMessage = data.error;
					}
					else{

						//$scope.success = true
						$scope.error = false;
						//$scope.successMessage = data.message;
						$scope.form_data = {};
						
						$scope.closeModal();
						alert(data.message);
						 // console.log(data.message);
						$scope.fetchData();
						
					}
						
					
				});
			}
		});
	};

	$scope.fetchSingleData = function(id){

		$http({
			method:"POST",
			url:"insert.php",
			data:{'id':id, 'action':'fetch_single_data'}

		}).success(function(data){
			
			$scope.label = data.label;
			$scope.from_date = data.from_date;
			$scope.to_date = data.to_date;
			$scope.comments = data.comments;
			$scope.hidden_id = id;
			$scope.modalTitle = 'Edit';
			$scope.submit_button = 'Edit';
			$scope.openModal();
		});
		
	};

	$scope.deleteData = function(id){
		if(confirm("Are you sure want to delete ?"))
		{
			$http({
				method:"POST",
				url:"insert.php",
				data:{'id':id, 'action':'Delete'}
			}).success(function(data){
				//$scope.success = true;
				$scope.error = false;
				//$scope.successMessage = data.message;
				alert(data.message);
				$scope.fetchData();
			});	
		}
	};
	$scope.update_fin_status = function(id){
	if(confirm("Are you sure to change Active Financial Year ?"))
		{
			$http({
				method:"POST",
				url:"insert.php",
				data:{'id':id, 'action':'updt'}
			}).success(function(data){
				$scope.error = false;
				alert(data.message);
				// console.log(data.message);
				$scope.fetchData();
				location.reload();
			});	
		}
	};
});
$(document).ready(function()
     {
  $('#add').on('click', function () {
  $('#Q_A').trigger("reset");
    console.log($('#Q_A'));
 })
  });


    $('#submit').on('click', function () {
  $('#Q_A').trigger("reset");
    console.log($('#Q_A'));
 })
 
/*function dateAfterYear(){ 
	var from = new Date(document.getElementById("from_date").value);
	var year = from.getFullYear();
	var month = from.getMonth();
	var day = from.getDate();
	var year=year+1;
	var nextDate= month+'/'+day+'/'+year;alert(nextDate);
	document.getElementById("to_date").value=nextDate;
	$scope.to_date=nextDate;
	//alert(nextDate);
	//alert($scope.to_date);
}*/

</script>
<script type="text/javascript">
	// To Update The status of Financial Year Active Or not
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
