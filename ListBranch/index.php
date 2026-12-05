 		<?php
    session_start();
    if(empty($_SESSION['username'])) {
   header('Location:../login.php');
    }
	
?>
<!DOCTYPE html>
<html>
	<head>
		<title>Branch List </title>
		<script src="jquery.min.js"></script>
		<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.3.15/angular.min.js"></script>
		<script src="jquery.dataTables.min.js"></script>
		<script src="angular-datatables.min.js"></script>
		<script src="bootstrap.min.js"></script>
		<link rel="stylesheet" href="bootstrap.min.css">
		<link rel="stylesheet" href="datatables.bootstrap.css">
		
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.22/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
   <script type="text/javascript">
        function Export() {
            window.print();
        }
    </script>
	<body ng-app="crudApp" ng-controller="crudController">
		
		<div class="container" ng-init="fetchData()">
			<br />
				<h3 align="center">Branch Details</h3>
			<br />
			<div class="alert alert-success alert-dismissible" ng-show="success" >
				<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
				{{successMessage}}
			</div>
		
 <!--<input type="button" id="btnExport" value="Generate PDF" onclick="Export()" />-->
			<div align="right">
				<a href="" onclick="additem('../branch')"> <button type="button" class="btn btn-primary btn-md">Add New Branch</button></a>
			</div>
			<br />
			<div class="table-responsive" style="overflow-x: unset;" >
			
				<table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped" id="content" >
					<thead>
					<tr>
							<th>Code</th>
							<th> Name</th>
							<th>  Address</th>
								<th>P.O.Box</th>
								<th> City</th>
								<th> Country</th>
								<th> Tel. No.</th>
								<th> Mobile No.</th>
								<th> Fax</th>
								<th> Email</th>
								<th> Website</th>
								<th> GST Tax No.</th>
							<th>Edit</th>
							<th>Delete</th>
						</tr>
					</thead>
					<tbody>
						<tr ng-repeat="name in namesData">
							<td>{{name.code}}</td>
							<td>{{name.name}}</td>
							<td>{{name.address}}</td>
							<td>{{name.pobox}}</td>
							<td>{{name.city}}</td>
							<td>{{name.country}}</td>
							<td>{{name.tel}}</td>
							<td>{{name.mobile}}</td>
							<td>{{name.fax}}</td>
							<td>{{name.email}}</td>
							<td>{{name.website}}</td>
							<td>{{name.gst_tax_no}}</td>
							<td><button type="button" ng-click="fetchSingleData(name.id)" class="btn btn-warning btn-xs">Edit</button></td>
							<td><button type="button" ng-click="deleteData(name.id)" class="btn btn-danger btn-xs">Delete</button></td>
						</tr>
					</tbody>
				</table>
			</div>

		</div>
	</body>
</html>

<div class="modal fade" tabindex="-1" role="dialog" id="crudmodal">
	<div class="modal-dialog" role="document">
    	<div class="modal-content">
    		<form method="post" ng-submit="submitForm()" action="" enctype="multipart/form-data">
	      		<div class="modal-header">
	        		<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	        		<h4 class="modal-title">{{modalTitle}}</h4>
	      		</div>
	      		<div class="modal-body">
	      			<div class="alert alert-danger alert-dismissible" ng-show="error" >
						<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
						{{errorMessage}}
					</div>
					<div class="row">
					<div class="col-sm-12">
					<div class="col-sm-6">
					<div class="form-group">
						<label> Code</label>
						<input type="text" name="code" ng-model="code" class="form-control" />
					</div>
					</div>
					<div class="col-sm-6">
					<div class="form-group">
						<label> Name</label>
					<input type="text" name="name" ng-model="name" class="form-control" />
					</div>
					</div>
					</div>
					</div>
					<div class="row">
					<div class="col-sm-12">
					<div class="col-sm-6">
					<div class="form-group">
						<label> Address </label>
					<input type="text" name="address" ng-model="address" class="form-control" />
					</div>
					</div>
					<div class="col-sm-6">
					<div class="form-group">
						<label> P.O Box </label>
					<input type="text" name="pobox" ng-model="pobox"  class="form-control" >
 </div>
					</div>
					</div>
					</div>

<div class="row">
					<div class="col-sm-12">
					<div class="col-sm-6">
					<div class="form-group">
						<label> City</label>
						<input type="text" ng-model="city"  class="form-control" >
					</div>
					</div>
<div class="col-sm-6">
					<div class="form-group">
						<label> Country</label>
					<input type="text" name="country" ng-model="country"  class="form-control"/>
				</div>
					</div>
					</div>
					</div>
<div class="row">
					<div class="col-sm-12">
					<div class="col-sm-6">
					<div class="form-group">
						<label> Tel. No</label>
					<input type="number" name="tel" ng-value="tel" class="form-control" />
					</div></div>
					<div class="col-sm-6">
					<div class="form-group">
						<label>Mobile No </label>
					<input type="number" name="mobile"  ng-value="mobile"  class="form-control" />
					</div></div></div></div>
					<div class="row">
					<div class="col-sm-12">
					<div class="col-sm-6">
					<div class="form-group">
						<label> Fax </label>
					<input type="number" name="fax" ng-value="fax" class="form-control" />
					</div></div>
					
					<div class="col-sm-6">
					<div class="form-group">
						<label> E-mail</label>
					<input type="number" name="email" ng-value="email" class="form-control" />
					</div></div></div></div>
					<div class="row">
					<div class="col-sm-12">
					<div class="col-sm-6">
					<div class="form-group">
					
						<label> Website </label>
					<input type="number" name="website" ng-value="website" class="form-control" />
					</div></div>
					<div class="col-sm-6">
					<div class="form-group">
						<label>GST Tax No </label>
					<input type="number" name="gst_tax_no" ng-value="gst_tax_no" class="form-control" />
					</div></div>
					<div class="row">
					<div class="col-sm-12">
					<div class="col-sm-6">
					<div class="form-group">
					
						<label>CST No </label>
					<input type="number" name="cst" ng-value="cst" class="form-control" />
					</div></div>
					</div></div>
					
					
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
</div>


<script>

var app = angular.module('crudApp', ['datatables']);
app.controller('crudController', function($scope, $http){

	$scope.success = false;

	$scope.error = false;

	$scope.fetchData = function(){
		$http.get('fetch_data.php').success(function(data){
			$scope.namesData = data;
		});
	};

	 $scope.names = ["Base Group1", "Base Group2", "Base Group3"];
	
	 $scope.testAccounts = [];

    $http({
            method: 'GET',
            url: '../category/select.php',
          
        }).success(function (result) {
        $scope.testAccounts = result;
    });
	$scope.testmanu = [];

    $http({
            method: 'GET',
            url: '../mst_manufacturer/select.php',
          
        }).success(function (result) {
        $scope.testmanu = result;
    });
	
	$scope.testunit = [];

    $http({
            method: 'GET',
            url: '../unit/select.php',
          
        }).success(function (result) {
        $scope.testunit = result;
    });
	$scope.testitemclass = [];

    $http({
            method: 'GET',
            url: '../Item/select.php',
          
        }).success(function (result) {
        $scope.testitemclass = result;
    });
	
	
	
	
	
	
	
	
	$scope.openModal = function(){
		var modal_popup = angular.element('#crudmodal');
		modal_popup.modal('show');
	};

	$scope.closeModal = function(){
		var modal_popup = angular.element('#crudmodal');
		modal_popup.modal('hide');
	};

	$scope.addData = function(){
		$scope.modalTitle = 'Add Data';
		$scope.submit_button = 'Insert';
		$scope.openModal();
	};

	$scope.submitForm = function(){
		$http({
			method:"POST",
			url:"insert.php",
			data:{'code':$scope.code, 
			'name':$scope.name, 
			'address':$scope.address, 
			'pobox':$scope.pobox, 
			'city':$scope.city, 
			'country':$scope.country, 
			'tel':$scope.tel, 
			'mobile':$scope.mobile, 
			'fax':$scope.fax, 
			'email':$scope.email,
			'website':$scope.website, 
			'gst_tax_no':$scope.gst_tax_no, 
			'cst':$scope.cst, 
		 
			'action':$scope.submit_button,
			'id':$scope.hidden_id}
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
				$scope.successMessage = data.message;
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
			$scope.code = data.code;
			$scope.name = data.name;
			$scope.address = data.address;
			$scope.pobox = data.pobox;
			$scope.manufid = data.city;
			$scope.country = data.country;
			$scope.tel = data.tel;
			$scope.mobile = data.mobile;
			$scope.fax = data.fax;
			$scope.email = data.email;
			$scope.website = data.website;
			$scope.gst_tax_no = data.gst_tax_no;
			$scope.cst = data.cst;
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
				$scope.successMessage = data.message;
				$scope.fetchData();
			});	
		}
	};

});
function additem(pageURL, title, w, h) {
    var left = (screen.width / 2)  - (w / 2);
    var top  = (screen.height / 2) - (h / 2);
    var targetWin = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, copyhistory=no, width=850, height=600, top=10, left=300');
}


</script>