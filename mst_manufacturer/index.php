<?php
    session_start();
    $finyr=$_SESSION['finid'];
     include('../config/database_connection.php');
    if(empty($_SESSION['username'])) {
   header('Location:../login.php');
    }
    ?>
<!DOCTYPE html>
<html>
	<head>
		<title>Manufacturer </title>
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
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.1/css/all.css" integrity="sha384-gfdkjb5BdAXd+lj+gudLWI+BXq4IuLW5IT+brZEZsLFm++aCMlF1V92rMkPaX4PP" crossorigin="anonymous">
	<style>
    table tbody  td {
  font-size: 12px;
}
</style>	
	</head>
	<body ng-app="crudApp" ng-controller="crudController" >
		
		<div class="container" ng-init="fetchData()">
			<div class="row">
			<div class="col-md-12" style="margin-top: 2%;">
				<span style="padding-left: 40%; font-size: 23px; text-align: right; margin-top: -2%">Manufacturer List</span>
                            
                            <span style="padding-left:14%;">
                            <?php

                            include("../header.php");

                            ?></span>
				</div>
				<div class="col-md-1" style="padding-top: 1%; margin-left: 88%;"><button type="button" name="add_button" id="add" ng-click="addData()" class="btn btn-success">New</button></div>
			</div>
			
			<div class="alert alert-success alert-dismissible" ng-show="success" >
				<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
             {{successMessage}}
			</div>
			
				
			<br />
			<div class="table-responsive" style="overflow-x: unset;">
				<table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped">
					<thead>
						<tr>
							<th>Manufacturer</th>
							
							<th style="text-align:center" width="20%">Action</th>
							
						</tr>
					</thead>
					<tbody>
						<tr ng-repeat="name in namesData |  orderBy:'id'">
							<td>{{name.name}}</td>
							


							<td style="text-align:center"><button type="button" ng-click="fetchSingleData(name.id)" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button>&nbsp;<button type="button" ng-click="deleteData(name.id)" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button></td>
						</tr>
					</tbody>
				</table>
			</div>

		</div>
		<!--  Actived User in chat box- -->
<?php 
include('../footer.php');
?>
<!--  End Actived User in chat box- -->
	</body>
</html>

<div class="modal fade" tabindex="-1" role="dialog" id="crudmodal">
	<div class="modal-dialog" role="document">
    	<div class="modal-content">
    		<form method="post" id="Q_A" ng-submit="submitForm()" name="testform">
	      		<div class="modal-header">
	        		<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	        		<h4 class="modal-title">{{modalTitle}}</h4>
	      		</div>
	      		<div class="modal-body">
	      			<div class="alert alert-danger alert-dismissible" ng-show="error" >
						<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
						{{errorMessage}}
					</div>
					<div class="form-group">
						<label> Manufacturer </label>
						<input type="text" name="name"  id="name" ng-model="name" class="form-control" ng-required="true" />
					</div>
				
					
	      		</div>
	      		<div class="modal-footer">
	      			<input type="hidden" name="hidden_id" value="{{hidden_id}}" />
	      			<input type="submit" name="submit" id="submit" class="btn btn-info" value="Save" ng-disabled="testform.$invalid" />
	        		<button type="button" ID="mod_cls" class="btn btn-default" data-dismiss="modal">Close</button>
	        	</div>
	        </form>
    	</div>
  	</div>
</div>
   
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
<script>

var app = angular.module('crudApp', ['datatables']);
app.controller('crudController', function($scope, $http){

	$scope.success = false;

	$scope.error = false;

	$scope.fetchData = function(){
		$http.get('fetch_data.php').success(function(data){
			// alert(data);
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

	$scope.addData = function(){
		$scope.modalTitle = 'New';
		$scope.submit_button = 'Insert';
		$scope.openModal();
	};

	$scope.submitForm = function(){
		
		$http({
			method:"POST",
			url:"insert.php",
			data:{'name':$scope.name, 'action':$scope.submit_button, 'id':$scope.hidden_id}
		}).success(function(data){
			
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
				$scope.form_data = {};
				$scope.closeModal();
				$scope.fetchData();
				$scope.name='';
			}
		});
	};

	$scope.fetchSingleData = function(id){
		$http({
			method:"POST",
			url:"insert.php",
			data:{'id':id, 'action':'fetch_single_data'}
		}).success(function(data){
			$scope.name = data.name;
			$scope.saleamount = data.saleamount;
			$scope.Manufacturerpoint = data.Manufacturerpoint;
			$scope.targetpoint = data.targetpoint;
			$scope.hidden_id = id;
			$scope.modalTitle = 'Edit Data';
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
				$scope.success = true;
				$scope.error = false;
				alert(data.message);
				$scope.fetchData();
			});	
		}
	};

});



</script>