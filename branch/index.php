 
<?php
	session_start();
	if(empty($_SESSION['username'])) {
		header('Location:../login.php');
	}
	$u=$_SESSION['username'];
 $branch=$_SESSION['branch'];
 $company=$_SESSION['company'];
	include('../config/database_connection.php');
	 $sql="select * from company where id='$company'";
	$exe=mysqli_query($con,$sql);
	$fetch=mysqli_fetch_array($exe);


if(isset($_POST['sub'])) 
{
include('../config/database_connection.php');
	 
	
	if(empty($_SESSION['username'])) {
	header('Location:../login.php');
	}
	$branch=$_SESSION['branch'];
	$u=$_SESSION['username'];
	
$message = '';
 $code  = $_POST['code'];
 $first_name  = $_POST['first_name'];
 $contname  = $_POST['contname'];
  $contmobile  = $_POST['contmobile'];
 $address  = $_POST['address'];
 $po  = $_POST['po'];
 $tel  = $_POST['tel'];
 $mobile  = $_POST['mobile'];
 $fax  = $_POST['fax'];
 $email  = $_POST['email'];
 $website  = $_POST['website'];
$gst  = $_POST['gst'];
$cst  = $_POST['cst'];
  $pan  = $_POST['pan'];
  


  $query="INSERT INTO `branch` ( company_id,`code`, `name`, `address`, `pobox`,`tel`, `mobile`, `fax`, `email`, `website`, `GSTNO`, `TINno`, `panno`, `contactname`, `contactno`) VALUES ('$company','$code', '$first_name', '$address', '$po','$tel', '$mobile', '$fax', '$email', '$website', '$gst', '$cst','$pan','$contname','$contmobile')";

mysqli_query($con,$query);

?>
<script>
alert("Branch Detail Successfully Inserted");
top.location.href="../branch";
</script>
<?php
}
?>
<link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />  
<style>
    input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    margin: 0; 
}
</style>
	
    <style type="text/css">
    [type=file] {
    position: absolute;
    filter: alpha(opacity=0);
    opacity: 0;
}
input,
[type=file] + label {
 
  text-align: left;
  padding: 10px;
  width: 150px;
  margin: 0;
  left: 0;
  position: relative;
  display: block;
    width: 100%;
    height: 34px;
    padding: 6px 12px;
    font-size: 14px;
    line-height: 1.42857143;
    color: #555;
    background-color: #fff;
    background-image: none;
    border: 1px solid #ccc;
    border-radius: 4px;
    -webkit-box-shadow: inset 0 1px 1px rgba(0,0,0,.075);
    box-shadow: inset 0 1px 1px rgba(0,0,0,.075);
    -webkit-transition: border-color ease-in-out .15s,-webkit-box-shadow ease-in-out .15s;
    -o-transition: border-color ease-in-out .15s,box-shadow ease-in-out .15s;
    transition: border-color ease-in-out .15s,box-shadow ease-in-out .15s;
}
    </style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

       <script src="http://ajax.googleapis.com/ajax/libs/angularjs/1.5.7/angular.min.js"></script>  
        <script src="../angularjs/angular.js"></script>
        <script>
        function cls()
        {
        window.close();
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
<title>New Branch</title>
<body>
		<div ng-app="liveApp" ng-controller="liveController" class="container-fluid">

<div class="container" style="max-width: 1100px;
	background: #FAFAFA;
	padding: 30px;
	margin: 10px auto;
	box-shadow: 1px 1px 25px rgba(0, 0, 0, 0.35);
	border-radius: 10px;
	border: 6px solid #72305a;">
	<div class="" ng-app="liveApp" ng-controller="liveController" ng-init="fetchData()">
                <div class="alert alert-success alert-dismissible" ng-show="success"  style="display:none">
                    <a href="#" class="close" data-dismiss="alert" ng-click="closeMsg()" aria-label="close">&times;</a>
                    {{successMessage}}
                </div>
              
									  <form name="testform" method="post" enctype="multipart/form-data" action="">
										
											<h2 style="color: #347d06"><center>New Branch Details</center></h2>
											<h4 style="color: #347d06"><center>for Company : <?php echo $fetch['name'] ?></center></h4>
											<hr>
											<span ng-show="((testform.contmobile.$error.maxlength) && 
												testform.contmobile.$dirty)"  style="display: none;">
												<p style="color:red"><b>* Invalid Contact number</b></p>
											</span>
									<span ng-show="((testform.mobile.$error.maxlength) && 
												testform.mobile.$dirty)" style="display: none;">
										<p style="color:red"><b>* Invalid Phone number</b></p>
											</span>
									
									<span ng-show="testform.email.$dirty && testform.email.$invalid" style="display: none;">
														<span ng-show="testform.email.$error.email"><p style="color:Red"><b>* Invalid email address</b></p></span>
													</span>
			<span ng-show="((testform.po.$error.maxlength) && testform.po.$dirty)" style="display: none;">
														<p style="color:Red"><b> * Zip-Code must be 6 Digits</b></p>
														</span>
											
											<div class="row">
												<div class="col-md-3 col-sm-3">
													<br>
													<input type="text" name="code" class="form-control" placeholder="Branch Code" ng-required="true" style="text-transform:uppercase" />
												</div>
											
												<!-- <div class="col-md-3 col-sm-3">
													<img src="http://shop.ayjsoft.com/assets/images/icons/nisarga-logo.png" alt="IMG-LOGO">
												</div> -->
											
												<div class="col-md-3  col-sm-3">
													<br> 
													<input type="text" name="first_name" class="form-control" placeholder="Branch Name" ng-required="true"  style="text-transform:capitalize" />
												</div>
												<div class="col-md-3  col-sm-3">
											<br>  
											<input type="text" name="contname" class="form-control" placeholder="Contact Person Name" ng-required="true"  style="text-transform:capitalize"/>
										</div>
										<div class="col-md-3  col-sm-3">
											<br>   
											<input type="number" name="contmobile" class="form-control" placeholder=" Contact Person Mobile No" ng-required="true" ng-maxlength="12" ng-model="contmobile" />
										</div>	
										<!-- <div class="col-md-3  col-sm-3">
													  <br>
													<input id="f02" type="file" placeholder="Add profile picture" class="form-control" />
  													<label for="f02">Add Logo</label>
												</div> -->
												<div class="col-md-3  col-sm-3">
													 <br>
													<textarea name="address" class="form-control" placeholder="Address"  style="height: 34px" ></textarea>
												</div>
												<div class="col-md-3  col-sm-3">
													
													<br> 
													<input type="number" name="po" class="form-control" placeholder="P.O Box" ng-minlength="6" ng-maxlength="6" ng-model="po" />
												</div>
												<div class="col-md-3  col-sm-3">
													
													<br>
													<input type="number" name="tel" class="form-control" placeholder="Tel. No" ng-model="tel" />
												</div>
												<div class="col-md-3  col-sm-3">
													<br> 
													<input type="number" ng-minlength="10" ng-maxlength="12" name="mobile" class="form-control" placeholder="Mobile No." ng-model="mobile" />
													
												</div>
												
												<div class="col-md-3  col-sm-3">

													<br>  
													<input type="text" name="fax" class="form-control" placeholder="Fax" />
												</div>
												<div class="col-md-3  col-sm-3">		
													<br>
													<input type="email" name="email" class="form-control" placeholder="Email" ng-required="true" />
													<span style="color:red" ng-show="testform.email.$dirty && testform.email.$invalid">
														<span ng-show="testform.email.$error.required">Email is required.</span>
														<span ng-show="testform.email.$error.email">Invalid email address.</span>
													</span>
												</div>
												<div class="col-md-6  col-sm-6">	
													<br> 
													<input type="text" name="website" class="form-control" placeholder="Website" style="width: 47%" />
												</div> 
												
												<div class="col-md-3  col-sm-3">	        
													<br>
													<input type="text" name="gst" class="form-control" placeholder="GST No." style=" text-transform:uppercase" />
												</div>
												<div class="col-md-3  col-sm-3">	
													<br>
													<input type="text" name="cst" class="form-control" placeholder="CST TIN No"  style=" text-transform:uppercase" />
													
												
										</div>




										<div class="col-md-3  col-sm-3">
											<br>  
											<input type="text" name="pan" class="form-control" placeholder="PAN No."  style=" text-transform:uppercase" />
										</div>
								
										<div class="col-md-12" style="height: 150px; text-align: center;"><br>
											<input type="submit" class="btn btn-success btn-md" value="SAVE" name="sub" style="width: 150px">
											&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;

											<button type="submit" class="btn btn-danger btn-md" onclick="return cls()" style="width: 150px">CLOSE</button>
										</div>
									</div>
									</form>
  </div>  
  </div>
</div>
</body>
<script>
var app = angular.module('liveApp', []);

app.controller('liveController', function($scope, $http){

    $scope.formData = {};
    $scope.addData = {};
    $scope.success = false;

    $scope.getTemplate = function(data){
        if (data.id === $scope.formData.id)
        {
            return 'edit';
        }
        else
        {
            return 'display';
        }
    };

    $scope.fetchData = function(){
        $http.get('select.php').success(function(data){
            $scope.namesData = data;
        });
    };

    $scope.insertData = function(){
        $http({
            method:"POST",
            url:"insert.php",
            data:$scope.addData,
        }).success(function(data){
            $scope.success = true;
            $scope.successMessage = data.message;
            $scope.fetchData();
            $scope.addData = {};
        });
    };

    $scope.showEdit = function(data) {
        $scope.formData = angular.copy(data);
    };

    $scope.editData = function(){
        $http({
            method:"POST",
            url:"edit.php",
            data:$scope.formData,
        }).success(function(data){
            $scope.success = true;
            $scope.successMessage = data.message;
            $scope.fetchData();
            $scope.formData = {};
        });
    };

    $scope.reset = function(){
        $scope.formData = {};
    };

    $scope.closeMsg = function(){
        $scope.success = false;
    };

    $scope.deleteData = function(id){
        if(confirm("Are you sure want to delete ?"))
        {
            $http({
                method:"POST",
                url:"delete.php",
                data:{'id':id}
            }).success(function(data){
                $scope.success = true;
                $scope.successMessage = data.message;
                $scope.fetchData();
            }); 
        }
    };

});

</script>
