<!DOCTYPE html>
<html>
	<head>
		<title>User </title>
		<script src="../dist/datatable/jquery.min.js"></script>
		<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.3.15/angular.min.js"></script>
		<script src="../dist/datatable/jquery.dataTables.min.js"></script>
		<script src="../dist/datatable/angular-datatables.min.js"></script>
		<script src="../dist/datatable/bootstrap.min.js"></script>
		<link rel="stylesheet" href="../dist/datatable/bootstrap.min.css">
		<link rel="stylesheet" href="../dist/datatable/datatables.bootstrap.css">
		  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
	</head>
<?php 

include('../config/database_connection.php');

if(isset($_POST['submit']))
{
$name = $_POST['name'];
$password = $_POST['password'];
$email = $_POST['email'];
$role = $_POST['role'];
$branch =$_POST['branch'];

for($i=0;$i<count($name); $i++)
{
 /*$salt = md5(unique_id().mt_rand().microtime());
$pass = sha1($salt.$password[$i]);
echo "Test" .$pass;
exit;
*/

$datas = array(
 ':roleid'  => $role[$i],
 ':username'  => $name[$i],
 ':password'  => $password[$i],
 ':mailid'=>$email[$i],
':branchid'=>$branch,
':password_md5' => $password[$i]
 );

 
 $qry = "INSERT INTO  mst_user (roleid,username,password,mailid,branchid,password_md5) VALUES(:roleid, :username, :password, :mailid,:branchid, :password_md5 )";
$stmt = $connect->prepare($qry);
$stmt->execute($datas);

}
$url="index.php";

    header('Location: '.$url);
   

/*
echo "<pre>" ; print_r($_POST) ; echo "<pre>" ;
echo "Welcome" ;
exit;
*/


}

?>



			 <?php
$smt = $connect->prepare('select id ,name from branch ');
$smt->execute();
$dataemp = $smt->fetchAll();

$smt1 = $connect->prepare('select id ,name from mst_role ');
$smt1->execute();
$dataemp1 = $smt1->fetchAll();



               
			 ?>

<form name="new user" method="post" action="">

<h3 align="center"  style="color: green"> New Users  </h3>
<hr>
 


<div class="row">
  <div class="col-sm-7"></div>
  <div class="col-sm-5">
    <select name="branch" class="form-control" style="width: 52%">
      <option selected disabled>Select Branch</option>
    <?php foreach($dataemp as $branch): ?>
        <option value="<?= $branch['id']; ?>"><?= $branch['name']; ?></option>
    <?php endforeach; ?>
</select></div>
  
</div>
	
	<div class="container" ng-app="invoice">

  <section class="row" ng-controller="InvoiceController">
    <table class="table table-hover" id = "pricetable" >
      <thead>
        <tr>
		  <th>Sl.No</th>
		   <th>User Name</th>
          <th>Password</th>
		  <th>Rule</th>
          <th>Email</th>
		 <th></th>   
        </tr>
      </thead>
      <tbody>
        <tr ng-repeat="item in invoice.items">
		<td>{{$index + 1}}</td>
		
	


  
          <td><input type="text" name="name[]"  id="name{{$index}}"  ng-model="item.name" class="form-control" /></td>
          <td><input type="password" name="password[]"  id="password{{$index}}"  ng-model="item.password" class="form-control" /></td>
         	<td><select name="role[]" style="width: 200px;" class="form-control" >
    <?php foreach($dataemp1 as $role): ?>
        <option value="<?= $role['id']; ?>"><?= $role['name']; ?></option>
    <?php endforeach; ?>
</select></td>
          <td><input type="email" ng-model="item.email" style="width: 150px;" name="email[]" class="form-control" /></td>
          <td></td>
		  
		   <td></td>
		  
          <td><button type="button" class="btn btn-danger" ng-click="remove($index)">x</button></td>
        </tr>
        <tr>
        <td><button type="button" name="submit" id="submit" class="btn btn-primary" ng-click="add()">+</button></td>
          <td></td>
          <td></td>
          <td> </td>
          <td></td>
        </tr>
      </tbody>
    </table>
	  <div>
            <button type="submit"  name="submit" class="btn btn-primary" ng-click="submit()">Save</button>   
  <a  href="#" onclick="popupCenter('index.php','web',500,550)">	<button type="button" name="add_button"  class="btn btn-success">Cancel</button> </a>
        </div>

  </section>
</div>

</form>

<?php


?>	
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
</html>

<script>
var invoice = angular.module('invoice', []);
invoice.controller('InvoiceController', function($scope){
  $scope.invoice = {
    items: [{
      name: '',
      description: '',
      qty: '',
      price: ''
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
   // window.alert("Selected Value: "  );

 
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
      price: ''
    });
  },
    $scope.remove = function(index){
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

function popupCenter(pageURL, title, w, h) {
   // var left = (screen.width / 2)  - (w / 2);
   // var top  = (screen.height / 2) - (h / 2);
    var targetWin = window.open(pageURL, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=yes, copyhistory=no, width=900, height=500, top=90, left=200');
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
