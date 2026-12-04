<?php
    session_start();
    $finyr=$_SESSION['finid'];
    if(empty($_SESSION['username'])) {
   header('Location:../login.php');
    }
    ?>
<!DOCTYPE html>
<html>
	<head>
		<title>Category </title>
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
<script>
	function Generate(SelectedValue){
		if(SelectedValue=='PDF'){
			printDiv('printMe');
		}
	if(SelectedValue=='Excel/CSV'){
		xport.toCSV('testTable');
	//alert(SelectedValue);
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
<style>
    table tbody  td {
  font-size: 12px;
}
</style>
	</head>
	<body ng-app="crudApp" ng-controller="crudController" >
		
		<div class="container" ng-init="fetchData()">
			<div class="row">
			<div class="col-md-12" style="padding-top: 2%;">
				<span style="padding-left: 40%; font-size: 23px; text-align: right;">Product Category</span>
                            
                            <span style="padding-left:14%;">
                            <?php

                            include("../header.php");

                            ?></span>
				</div>
				
		
			</div>
<div class="row">
	

<div class="col-md-2" style=" margin-bottom: 2%;">		
<select name="generateFormat" class="form-control" onchange="Generate(this.value)" style="display: none;">
	<option>---- Select Format ---</option>
	<option>PDF</option>
	<option>Excel/CSV</option>
</select></div>

			<div class="col-md-4" style=" margin-left: 88%;">

					<!-- <button type="button" name="add_button" id="add" ng-click="addData()" class="btn btn-success">New</button>   -->

			</div> 

		</div>
			<div class="alert alert-success alert-dismissible" ng-show="success" >
				<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
             {{successMessage}}
			</div>
			<div align="right">
					</div>
			<br />
			<div class="table-responsive" style="overflow-x: unset;">
				<table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped">
					<thead>
						<tr>
							<th> Category</th>

  <th> Price Type</th>
                                                 <th> Percentage</th>
  <th> Last Gen.Code </th>
							
							<th style="text-align:center">Action</th>
							
						</tr>
					</thead>
					<tbody>
						<tr ng-repeat="name in namesData">
							<td>{{name.name}}</td>
<td>{{name.pricetype}}</td>
<td>{{name.fsrateper}} %</td>
<td style="text-align:right">{{name.LASTGENSN}}</td>
							


							<td style="text-align:center"><button type="button" ng-click="fetchSingleData(name.id)" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button>&nbsp
							<button type="button" ng-click="deleteData(name.id)" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button></td>
						</tr>
					</tbody>
				</table>
			</div>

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

					<div class="row">
					    	<div class="col-md-1"></div>
<div class="col-md-7">
    <label> Category </label></div> <div class="col-md-4"><label>Last Gen.Code</label></div>
    </div>

<div class="row">
<div class="col-md-6" style="margin-left:40px">

						<input type="text" name="name"  id="name" ng-model="name" ng-required="true" class="form-control"  /></div>
				<div class="col-md-1"></div>		

 <div class="col-md-3">
   		<input type="text" name="lastgencode"  id="lastgencode" ng-model="lastgencode" ng-required="true" class="form-control" style="text-align:right" readonly="" />
   </div>
   </div>
       <br>                          <div class="row">
<div class="col-md-1"></div>
<div class="col-md-7">
<label> Price </label></div><div class="col-md-4"><label>Percentage</label></div>
<div>
<br>								
<div class="row">
<div class="col-md-1"></div>
<div class="col-md-6">
<select ng-model="price" name="price" id="price" class="form-control" ng-change="change(this.value)" ng-selected="selected">
									  <option value="">--Select Price Type--</option>
									<option  ng-repeat="facility in pricelist" value="{{facility.id}}" >
									{{facility.name}} {{facility.srateper}} %</option>
									</select> </div>
				
						
					<div class="col-md-1"></div>
<div class="col-md-3">	<input type="text" name="per"  id="per" ng-model="per" class="form-control" placeholder="%" step="any" min="1" max="100" prevent-typing-greater readonly /></div>
<div class="col-md-1"></div>
<div>              

					</div>
				
					
	      		</div>
	      		<br>
	      		<div class="modal-footer">
	      			<input type="hidden" name="hidden_id" id="hidden_id" value="{{hidden_id}}" />
	      		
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

    return slice
      .call(table.rows)
      .map(function(row) {
        return slice
          .call(row.cells)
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
$scope.pricelist= [];

    $http({
            method: 'GET',
            url: '../price_list/fetch_data.php',
          
        }).success(function (result) {
        $scope.pricelist= result;
    });


	$scope.fetchData = function(){
		$http.get('fetch_data.php').success(function(data){
			// alert(data);
			$scope.namesData = data;
		});
	};

	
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
		$scope.name = '';
			$scope.price= '';
			$scope.per= '';
			$scope.lastgencode= '';
		$scope.catgencode= [];
     $http({
            method: 'GET',
            url: 'catgencode.php',

          
        }).success(function (result) {

        $scope.lastgencode= result;
    });
		$scope.openModal();
		
	};
$scope.change = function() {
        var price=document.getElementById('price').value;
      //alert(price);
        $http({
            method: 'get',
            url: 'fetch_per.php?id='+price,
            data:{'id':price}
          
        }).success(function (data) {
        $scope.per=data;


    });

      };

	$scope.submitForm = function(){
		$http({
			method:"POST",
			url:"insert.php",
			data:{'price':$scope.price,'per':$scope.per,'name':$scope.name,'lastgencode':$scope.lastgencode, 'action':$scope.submit_button, 'id':$scope.hidden_id}
		}).success(function(data){

			$scope.name= data;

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
				$scope.name='';
$scope.price='';
$scope.per='';
				//$scope.successMessage = data.message;
				alert(data.message);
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
			// alert(data);
			$scope.name = data.name;
			$scope.price= data.price;
			$scope.per= data.per;
			$scope.lastgencode= data.LASTGENSN;
			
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
				$scope.success = true;
				$scope.error = false;
				//$scope.successMessage = data.message;
				alert(data.message);
				$scope.fetchData();
			});	
		}
	};

});
</script>