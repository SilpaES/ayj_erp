<?php
    session_start();
    //if(empty($_SESSION['username'])) {
   //header('Location:../login.php');
   // }
    ?>
<!DOCTYPE html>
<html>
	<head>
		<title>Category </title>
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
	<script>
	function Generate(SelectedValue){
		if(SelectedValue=='PDF'){
			printDiv('printMe');
		}
	if(SelectedValue=='Excel/CSV'){
		//alert(SelectedValue);
		window.open('excel.php');
	
}}
	window.onload = function() {
  document.getElementById('printMe').style.display = 'none';
};
		function printDiv(divName){
			var printContents = document.getElementById(divName).innerHTML;
			var originalContents = document.body.innerHTML;
			document.body.innerHTML = printContents;
			window.print();
			document.body.innerHTML = originalContents;
		}
</script>	
	</head>
	<body ng-app="crudApp" ng-controller="crudController" >
		
		<div class="container" ng-init="fetchData()">
			<br />
				<h3 align="center">Category</h3><hr>
			<br />
			<div class="alert alert-success alert-dismissible" ng-show="success" >
				<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
             {{successMessage}}
			</div>
			<div class="row">
<div class="col-md-1">	
<label>Export</label></div>	

<div class="col-md-4">		
<select name="generateFormat" class="form-control" onchange="Generate(this.value)">
	<option>---- Select Format ---</option>
	<option>PDF</option>
	<option>Excel/CSV</option>
</select></div></div>
			<div align="right">
				<button type="button" name="add_button" id="add" ng-click="addData()" class="btn btn-success">New</button>
			</div>
			<br />
			<div class="table-responsive" style="overflow-x: unset;">
				<table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped">
					<thead>
						<tr>
							<th> Category</th>
							
							<th>Action</th>
							
						</tr>
					</thead>
					<tbody>
						<tr ng-repeat="name in namesData">
							<td>{{name.name}}</td>
							


							<td><button type="button" ng-click="fetchSingleData(name.id)" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button>&nbsp
							<button type="button" ng-click="deleteData(name.id)" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button></td>
						</tr>
					</tbody>
				</table>
			</div>

		</div>


<!--print-->

<div class="table-responsive" style="overflow-x: unset;" id="printMe">
	<table dt-options="vm.dtOptions" id="testTable" class="table table-bordered table-striped">
		<thead>
			<tr>
				<th> Category</th>
			</tr>
		</thead>
		<tbody>

			<tr ng-repeat="name in namesData">
				<td>{{name.name}}</td>
			</tr>
		</tbody>
	</table>
</div>
<!--end print -->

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
						<label> Category </label>
						<input type="text" name="name"  id="name" ng-model="name" ng-required="required" class="form-control" />
                                               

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





<!--print-->

<script>
  var xport = {
  _fallbacktoCSV: true,  
  toXLS: function(tableId, filename) {   
    this._filename = (typeof filename == 'undefined') ? tableId : filename;
    
    //var ieVersion = this._getMsieVersion();
    //Fallback to CSV for IE & Edge
    if ((this._getMsieVersion() || this._isFirefox()) && this._fallbacktoCSV) {
      return this.toCSV(tableId);
    } else if (this._getMsieVersion() || this._isFirefox()) {
      alert("Not supported browser");
    }

    //Other Browser can download xls
    var htmltable = document.getElementById(tableId);
    var html = htmltable.outerHTML;

    this._downloadAnchor("data:application/vnd.ms-excel" + encodeURIComponent(html), 'xls'); 
  },
  toCSV: function(tableId, filename) {
    this._filename = (typeof filename === 'undefined') ? tableId : filename;
    // Generate our CSV string from out HTML Table
    var csv = this._tableToCSV(document.getElementById(tableId));
    // Create a CSV Blob
    var blob = new Blob([csv], { type: "text/csv" });

    // Determine which approach to take for the download
    if (navigator.msSaveOrOpenBlob) {
      // Works for Internet Explorer and Microsoft Edge
      navigator.msSaveOrOpenBlob(blob, this._filename + ".csv");
    } else {      
      this._downloadAnchor(URL.createObjectURL(blob), 'csv');      
    }
  },
  _getMsieVersion: function() {
    var ua = window.navigator.userAgent;

    var msie = ua.indexOf("MSIE ");
    if (msie > 0) {
      // IE 10 or older => return version number
      return parseInt(ua.substring(msie + 5, ua.indexOf(".", msie)), 10);
    }

    var trident = ua.indexOf("Trident/");
    if (trident > 0) {
      // IE 11 => return version number
      var rv = ua.indexOf("rv:");
      return parseInt(ua.substring(rv + 3, ua.indexOf(".", rv)), 10);
    }

    var edge = ua.indexOf("Edge/");
    if (edge > 0) {
      // Edge (IE 12+) => return version number
      return parseInt(ua.substring(edge + 5, ua.indexOf(".", edge)), 10);
    }

    // other browser
    return false;
  },
  _isFirefox: function(){
    if (navigator.userAgent.indexOf("Firefox") > 0) {
      return 1;
    }
    
    return 0;
  },
  _downloadAnchor: function(content, ext) {
      var anchor = document.createElement("a");
      anchor.style = "display:none !important";
      anchor.id = "downloadanchor";
      document.body.appendChild(anchor);

      // If the [download] attribute is supported, try to use it
      
      if ("download" in anchor) {
        anchor.download = this._filename + "." + ext;
      }
      anchor.href = content;
      anchor.click();
      anchor.remove();
  },
  _tableToCSV: function(table) {
    // We'll be co-opting `slice` to create arrays
    var slice = Array.prototype.slice;
 $slice->getActiveSheet()
        ->getStyle('A1')
        ->getFill()
        ->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
        ->getStartColor()
        ->setRGB('FF0000')
    return slice
      .call(table.rows)
      .map(function(row) {
        return slice
          .call(row.cells)
          cellColor('B5', 'F28A8C');
          .map(function(cell) {
            return '"t"'.replace("t", cell.textContent);
          })
          .join(",");
      })
      .join("\r\n");
  }
};
</script>

<!-- end print js-->


<script type="text/javascript">
$(document).keydown(function(e) {
   if (e.keyCode == 27) {
var ok = confirm("Are you sure want to close ?");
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
			$scope.name = data.name;
			$scope.saleamount = data.saleamount;
			$scope.Categorypoint = data.Categorypoint;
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
				$scope.successMessage = data.message;
				$scope.fetchData();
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
 


</script>