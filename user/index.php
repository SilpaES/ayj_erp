 <?php
 		session_start();
 		 $selbranch=$_SESSION['selbranch'];
 		 $finyr=$_SESSION['finid'];
 		if(empty($_SESSION['username'])) {
 			header('Location:../../login.php');
 		}
 	
      include('../config/database_connection.php');

 		if(isset($_POST['submit']))
 		{
 		     
 		    $id = $_POST['hidden_id'];
 		   
            if($id=='')
                                {
            $sql="SELECT * FROM mst_user ORDER BY userid DESC LIMIT 1";
 			$exe=mysqli_query($con,$sql);
 			$fetch=mysqli_fetch_array($exe);
 			$id=$fetch['userid'];


 		$photo=$_FILES['image']['name'];     
 			
 			if(!empty($photo))
 			{	
 	$file_path=move_uploaded_file($_FILES['image']['tmp_name'],"../uploads/".$photo);	
 	
 				
 				$insert_sql = "update mst_user set photo='$photo' where userid=$id"; 
 				?>
 				<script>
 				alert(<?php echo $photo ?>);
 				</script>
 				<?php
 				mysqli_query($con, $insert_sql) or die("database error: ". mysqli_error($con));

 			}
}
                           else
                               {
 		
 			

 			$photo=$_FILES['image']['name'];    
 			
 			if(!empty($photo))
 			{	
 				$file_path=move_uploaded_file($_FILES['image']['tmp_name'],"../uploads/".$photo);	
 				$insert_sql = "update mst_user set photo='$photo' where userid='$id'"; 
 				mysqli_query($con, $insert_sql) or die("database error: ". mysqli_error($con));

 			}
}
}
?>
<!DOCTYPE html>
<html>
	<head>
		<title>User </title>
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
		     input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
  -webkit-appearance: none; 
  margin: 0; 
}
		 </style>
	</head>
	<body ng-app="crudApp" ng-controller="crudController">
		 <div class="col-md-2" style="float: right;">
          
        <?php
        include("../header.php");
        ?>
      </div>
		
		<div class="container" ng-init="fetchData()">
			<br><br>
			<div class="row">
			    <div class="col-md-4">
<select name="branch1" ng-model="branch1" id="branch1"  class="form-control" style="width:250px;" ng-change="fetchData(this.value)"   >
<option value="">-----Choose Branch-----</option>
<option   ng-repeat="loc in testac" value="{{loc.id}}"  >{{loc.name}}</option>
</select>
</div>
  <div class="col-md-4">
<h3 align="center" style="color: green">User</h3></div>
  <div class="col-md-4">
<div align="right">
			       
		<button type="button" ng-click="AddData()" class="btn btn-success btn-md">New</button>
			</div>
			</div>
	<div class="alert alert-success alert-dismissible" ng-show="success" >
				<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
				{{successMessage}}
	</div>
			<br /><br /><br />
			<div class="table-responsive" style="overflow-x: unset;">
				<table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped">
					<thead>
						<tr>
							
							<th>Username</th>
							
							<th>Email</th>
							<th>branch</th>
							<th>Actions</th>
							
						</tr>
					</thead>
					<tbody>
						<tr ng-repeat="names in namesData">
							
							<td>{{names.username}}</td>
							
							<td>{{names.mailid}}</td>
	<td>{{names.name}}</td>
							
						<td><button type="button" ng-click="fetchSingleData(names.userid)" class="btn btn-warning btn-xs"><span class="glyphicon glyphicon-pencil"></span></button>
						<button type="button" ng-click="deleteData(names.userid)" class="btn btn-danger btn-xs"><span class="glyphicon glyphicon-trash"></span></button></td>
						</tr>
					</tbody>
				</table>
			</div>

		</div>
	<div class="modal fade" tabindex="-1" role="dialog" id="crudmodal">
	<div class="modal-dialog" role="document">
    	<div class="modal-content">
    		<form method="post" action=""  enctype="multipart/form-data">

	      		<div class="modal-header">
	        		<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	        		<h4 class="modal-title">{{modalTitle}}</h4>
	      		</div>
	      		<div class="modal-body">
	      			<div class="alert alert-danger alert-dismissible" ng-show="error" >
						<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
						{{errorMessage}}
					</div>
		 <br>
		 <div class="row">
    <div class="col-md-3">
        <div style="height: 100px; right: 0;border: solid 1px;  margin-top: -35px;" >
            
         <img id="blah" src="../uploads/{{image}}" alt="Your image" height="100px" width="125px"/>
         
    </div>
    </div>
   <div style="margin-top: 70px; margin-left: 10px;">
       
<input name="image" type="file" class="input-sm" accept="image/*" id="imgInp" onchange="readURL(this)" >

    </div></div>
   

				<div class="form-group">
						<label>	<span style="color:red">*</span> Branch </label>
					
						<select  ng-model="branchid" name="branch"  class="form-control" ng-required="true" >
						<option value="">-----Choose Branch-----</option>
    <option   ng:repeat="loc in testac" value="{{loc.id}}" ng-selected="{{loc.branchid == name.id}}" >{{loc.name}}</option>
</select> 

						
	</div>


					<div class="form-group">
						<label><span style="color:red">*</span> Role Type</label>
				<select  ng-model="role" name="role"  class="form-control" ng-selected="true" ng-required="true" >
					<option value="">-----Choose Type-----</option> 
    <option   ng:repeat="loc in testrole" value="{{loc.id}}" ng-selected="{{loc.roleid == name.id }}" >{{loc.name}}</option>
</select> 
					
		 </div>
		 	<div class="form-group">
					<input type="checkbox" ng-model="employee1" id="employee1" ng-change="loademployee()">	<label>Payroll Staff ?</label>
		</div>
	
		 	<div class="form-group" id="employee2" ng-show="Isvisible">
						<label>Employee</label>
				<select ng-model="emp" name="emp"  class="form-control" ng-selected="selected" >
			<option  value="">select</option>		
    <option ng-repeat="loc in empy" value="{{loc.emp_id}}" ng-selected="{{loc.emp_id == ename.empid}}">{{loc.ename}}</option>
</select>
	 </div>
	 <div class="form-group">
						<label><span style="color:red">*</span> Username</label>	
					<span id="checkuname" style="color:red;display:none;">Username Already Exists !</span>
						<input type="text" name="username" id="username" ng-model="username" maxlength="20" class="form-control" ng-required="true" ng-keyup="checkuname()"  />
					</div>
					<div class="form-group">
						<label> <span style="color:red">*</span> Password</label>
					<input type="password" name="password" ng-model="password" maxlength="18" class="form-control" ng-required="true" autocomplete="off"  />
					</div>
					<div class="form-group">
						<label> <span style="color:red">*</span>Email</label>
					<input type="email" name="mailid" ng-model="mailid" class="form-control" ng-required="true"  />
					</div>
						<div class="form-group">
						<label> <span style="color:red">*</span> Mobile No</label>
					<input type="number" name="phno" ng-model="phno" class="form-control" ng-required="true"  />
					</div>
					</div>

	      		<div class="modal-footer">
	      			<input type="text" name="hidden_id" id="" value="{{hidden_id}}" style="display:none"/>
	      			<input type="submit" name="submit" id="submit" class="btn btn-info" value="{{submit_button}}" ng-click="submitForm()" />
	        		<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
	        	</div>






	        </form>
    	</div>
  	</div>
</div>	
		
		
		
		<!-- ------- Actived User in chat box------------- -->
<?php 
include('../footer.php');
?>
<!-- ------- End Actived User in chat box------------- -->
	</body>
</html>


<script>
var index = 1;
    function insertRow(){
                var table=document.getElementById("myTable");
                var row=table.insertRow(table.rows.length);
                var cell1=row.insertCell(0);
                var t1=document.createElement("select");
                    t1.id = "txtName"+index;
                    cell1.appendChild(t1);
                var cell2=row.insertCell(1);
                var t2=document.createElement("input");
                    t2.id = "txtAge"+index;
                    cell2.appendChild(t2);
                var cell3=row.insertCell(2);
                var t3=document.createElement("input");
                    t3.id = "txtGender"+index;
                    cell3.appendChild(t3);
                var cell4=row.insertCell(3);
                var t4=document.createElement("input");
                    t4.id = "txtOccupation"+index;
                    cell4.appendChild(t4);
          index++;

    }

</script>

<script>
var app = angular.module('crudApp', ['datatables']);
app.controller('crudController', function($scope,$http){
$scope.Isvisible = false;
 
$scope.loademployee = function()
{
   $scope.Isvisible = $scope.employee1;   
  
  
}

	$scope.success = false;

	$scope.error = false;

	$scope.fetchData = function(){
	     var branch1=document.getElementById('branch1').value;
	    
	     if(branch1=="")
	     {
	       
	         $http.get('fetch_data.php').success(function(data){
			$scope.namesData = data;
	         });
	     }
	     else
	     {
	$http({
			method:"POST",
			url:"fetch_data.php",
			data:{'branch1':branch1}
		}).success(function(data){
			$scope.namesData = data;
		});
	     }
	};
		

	 //$scope.names = ["Base Group1", "Base Group2", "Base Group3"];
	
	$scope.testac = [];

    $http({
            method: 'GET',
            url: '../ListBranch/fetch_data.php',
          
        }).success(function (data) {
        $scope.testac = data;
    });
	$scope.testrole = [];
    $http({
            method: 'GET',
            url: '../userrole/select.php',
          
        }).success(function (data) {
        $scope.testrole = data;
    });
		$scope.empy = [];
    $http({
            method: 'GET',
            url: 'empfetch.php',
          
        }).success(function (data) {
            //alert(data);
        $scope.empy = data;
    });
     $scope.checkuname = function(){
        
         var username=document.getElementById("username").value;
         
          $http({
            method: 'get',
            url: 'checkuname.php?username='+username,
            data:{'username':username}
          
        }).success(function (data) {
        
            if(data==1)
            {
       document.getElementById("checkuname").style.display="block";
        document.getElementById("username").focus();
            }
            else
            {
                 document.getElementById("checkuname").style.display="none";
            }
            
        
    });
    

     }
	
	
	$scope.openModal = function(){
		var modal_popup = angular.element('#crudmodal');
		modal_popup.modal('show');
	};

	$scope.closeModal = function(){
		var modal_popup = angular.element('#crudmodal');
		modal_popup.modal('hide');
	};

	$scope.AddData = function(){
		$scope.modalTitle = 'Add Data';
		$scope.submit_button = 'Save';
	
		$scope.role='';
		$scope.username='';
		$scope.password='';
		$scope.mailid='';
	    $scope.branchid='';
		$scope.phno='';
		$scope.openModal();
	};

	$scope.submitForm = function(){
	 //alert($scope.submit_button);
		$http({
			method:"POST",
			url:"insert.php",
			data:{'role':$scope.role,'emp':$scope.emp,'username':$scope.username, 'password':$scope.password, 'mailid':$scope.mailid, 'branchid':$scope.branchid,'phno':$scope.phno, 'action':$scope.submit_button, 'userid':$scope.hidden_id}
		}).success(function(data){
			console.log(data);
			alert(data);
			$scope.success = false;
			$scope.error = true;
			$scope.role='';
			$scope.username='';
			$scope.emp='';
			$scope.password='';
			$scope.mailid='';
			$scope.branchid='';
			$scope.phno='';
			location.reload();
			$scope.errorMessage = data.error;
		    
		
		});
	};


	$scope.fetchSingleData = function(userid){
		$http({
			method:"POST",
			url:"insert.php",
			data:{'userid':userid, 'action':'fetch_single_data'}
		}).success(function(data){
		   
		   
			$scope.role = data.role;
			$scope.username = data.username;
			$scope.password = '';
			$scope.mailid = data.mailid;
			$scope.branchid = data.branchid;
			$scope.phno = parseInt(data.phno);
			$scope.image = data.image;
			$scope.hidden_id = userid;
			$scope.modalTitle = 'Edit Data';
			$scope.submit_button = 'Update';
			$scope.openModal();
		});
	};

	$scope.deleteData = function(userid){
		if(confirm("Are you sure you want to remove it?"))
		{
			$http({
				method:"POST",
				url:"insert.php",
				data:{'userid':userid, 'action':'Delete'}
			}).success(function(data){
				$scope.success = true;
				$scope.error = false;
				$scope.successMessage = data.message;
				$scope.fetchData();
			});	
		}
	};

});
function popupCenter(pageURL, title, w, h) {
   // var left = (screen.width / 2)  - (w / 2);
   // var top  = (screen.height / 2) - (h / 2);
    var targetWin = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=yes, copyhistory=no, width=900, height=500, top=90, left=200');
}
</script>


<script type="text/javascript">

function popup(url) 
{
window.open(url);
}

</script><script type="text/javascript">

function popup(url) 
{
window.open(url);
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
<script type="text/javascript">
	
function readURL(input) {
    

  if (input.files && input.files[0]) {
    var reader = new FileReader();

    reader.onload = function(e) {
      $('#blah').attr('src', e.target.result);
    }

    reader.readAsDataURL(input.files[0]);
  }
}

$("#imgInp").change(function() {
  readURL(this);
});

</script>