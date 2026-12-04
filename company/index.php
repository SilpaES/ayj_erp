 
 <?php
    session_start();
    if(empty($_SESSION['username'])) {
   header('Location:../login.php');
    }
	include('../config/database_connection.php');
    if(isset($_POST['insert'])) 
{

	 
	
	if(empty($_SESSION['username'])) {
	header('Location:../login.php');
	}
	$branch=$_SESSION['branch'];
	$u=$_SESSION['username'];
	
$message = '';
 $cod  = $_POST['code'];
 $code=strtoupper($cod);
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
$activate  = $_POST['activate'];
$gs  = $_POST['gst'];
$gst=strtoupper($gs);
$cs  = $_POST['cst'];
$cst=strtoupper($cs);
  $pa  = $_POST['pan'];
$pan=strtoupper($pa);
  $img=$_FILES['img']['name'];
  move_uploaded_file($_FILES['img']['tmp_name'],"../config/".$img);
   $footer=$_FILES['footer']['name'];
  move_uploaded_file($_FILES['footer']['tmp_name'],"../config/".$footer);
   $query="INSERT INTO `company` ( `code`, `name`, `address`, `pobox`,`tel`, `mobile`, `fax`, `email`, `website`, `gstno`, `tinno`, `panno`, `contactname`, `contactno`,branchid,logo,activate,footer) VALUES ('$code', '$first_name', '$address', '$po','$tel', '$mobile', '$fax', '$email', '$website', '$gst', '$cst','$pan','$contname','$contmobile', '$branch','$img','$activate','$footer')";

mysqli_query($con,$query);
?>
<script>
alert("New Company Info. Successfully Inserted");
top.location.href="../company";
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    
       <script src="http://ajax.googleapis.com/ajax/libs/angularjs/1.5.7/angular.min.js"></script>  
        <script src="../angularjs/angular.js"></script>
        <script>
        function cls()
        {
        window.close();
        }
        </script>
   
<script>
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
</script>
<title>New Company</title>

<body>
		<div ng-app="liveApp" ng-controller="liveController" class="container-fluid">

<div class="container" style="max-width: 1100px;
	background: #FAFAFA;
	padding: 30px;
	margin: 10px auto;
	box-shadow: 1px 1px 25px rgba(0, 0, 0, 0.35);
	border-radius: 10px;
	border: 6px solid #305A72;">
	
 <form name="testform" method="post" enctype="multipart/form-data" action="">
<h2 style="color: #347d06"><center>Company Information</center></h2>
<div class="row">
												<div class="col-md-9 col-sm-9">
													<br>
													<input type="text" name="code" class="form-control" placeholder="Company Code" ng-required="true" style="width: 31%; text-transform:uppercase" />
												</div>
											
												<div class="col-md-3 col-sm-3">
													<img src="../assets/images/your-logo.png" width="200px" alt="IMG-LOGO"  height="100px" id="blah">
												</div>
											</div>
											<div class="row">
												<div class="col-md-3  col-sm-3">
													<br> 
													<input type="text" name="first_name" class="form-control" placeholder="Company Name" ng-required="true" style="text-transform:capitalize"  />
												</div>
												<div class="col-md-3  col-sm-3">
											<br>  
											<input type="text" name="contname" class="form-control" placeholder="Contact Person Name" ng-required="true" style="text-transform:capitalize"/>
										</div>
										<div class="col-md-3  col-sm-3">
											<br>   
											<input type="number" ng-model="conmobile" name="contmobile" class="form-control" placeholder=" Contact Person Mobile No" ng-required="true" ng-minlength="10" ng-maxlength="12" lang="en-150" />
																				</div>	
										<div class="col-md-3  col-sm-3">
													  <br>
<input type='file' name="img" onchange="readURL(this);" class="form-control" accept="image/*">
																						
												</div>
												<div class="col-md-3  col-sm-3">
													 <br>
													<textarea name="address" class="form-control" placeholder="Address" style="height: 34px" ></textarea>
												</div>
												<div class="col-md-3  col-sm-3">
													
													<br> 
													<input type="number" name="po" class="form-control" placeholder="P.O Box" ng-minlength="6" ng-maxlength="6" ng-model="pin" />
												</div>
												<div class="col-md-3  col-sm-3">
													
													<br>
													<input type="number" ng-model="tel" name="tel" class="form-control" placeholder="Tel. No" ng-minlength="11" />
												
												</div>
												<div class="col-md-3  col-sm-3">
													<br> 
													<input type="number" ng-minlength="10" name="mobile" ng-model="mobile" class="form-control" ng-maxlength="12" placeholder="Mobile No." />
																								</div>
												
												<div class="col-md-3  col-sm-3">

													<br>  
													<input type="text" name="fax" class="form-control" placeholder="Fax" />
												</div>
												<div class="col-md-3  col-sm-3">		
													<br>
													<input type="email" name="email" class="form-control" placeholder="Email" ng-required="true" />
													
												</div>
												<div class="col-md-3  col-sm-3">	
													<br> 
													<input type="text" name="website" class="form-control" placeholder="Website" />
												</div> 
												<div class="col-md-3  col-sm-3">
											<br>  
											<select name="activate" class="form-control" ng-required="true">
											<option value="1">Activate</option>
											<option value="0">Deactivate</option>
											</select>
										</div>
												
												<div class="col-md-3  col-sm-3">	        
													<br>
													<input type="text" name="gst" class="form-control" placeholder="GST No." style=" text-transform:uppercase"/>
												</div>
												<div class="col-md-3  col-sm-3">	
													<br>
													<input type="text" name="cst" class="form-control" placeholder="CST TIN No" style="text-transform:uppercase"/>
													
												
										</div>
											<div class="col-md-3  col-sm-3">
											<br>  
											<input type="text" name="pan" class="form-control" placeholder="PAN No." style="text-transform:uppercase" />
										</div>	
										<div class="col-md-3  col-sm-3">
											<br>  
										<span style="color:red"><b>Upload Footer</b></span>	<input type="file" name="footer" />
										</div>									
								
										<div class="col-md-12" style="height: 150px; text-align: center;"><br>
											<input type="submit" class="btn btn-success btn-md" value="SAVE" name="insert" style="width: 150px">
											&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;

											<button type="submit" class="btn btn-danger btn-md" onclick="return cls()" style="width: 150px">CLOSE</button>
										</div>
									</div>
								
									
											</form>
	
  </div>
  </div>  
 
<!-- ------- Actived User in chat box------------- -->
<link href="../dist/css/msgbox.css" rel="stylesheet">
<div id="live-chat">       
        <header class="clearfix">           
            <a href="" class="chat-close">x</a>
            <h4 style="color: white"><?php echo $_SESSION['c_name'] ?></h4>
            <span class="chat-message-counter">3</span>
        </header>
    </div>
<!-- ------- End Actived User in chat box------------- -->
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
