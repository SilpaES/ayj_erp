<?php
session_start();
if(empty($_SESSION['username'])) {
 header('Location:../login.php');
}
?>
<?php
$roleid=$_SESSION['role_id'];
if( $roleid == 1)
{
 $branch= $_SESSION['selbranch'] ;
}
else
{
  $branch=$_SESSION['branch'];
}

?>
<head>
  <title>Contra</title>
  
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>
 
  <link rel="stylesheet" type="text/css" href="custom-style.css"> 
  <!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">-->
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
  <script src="../dist/datatable/angular-datatables.min.js"></script>
  <script src="../dist/datatable/bootstrap.min.js"></script>
  <link rel="stylesheet" href="../dist/datatable/bootstrap.min.css">
  <link rel="stylesheet" href="../dist/datatable/datatables.bootstrap.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
  <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css">
  <script src="../dist/datatable/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
  <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/css/bootstrap-select.min.css" />
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
   <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <style type="text/css">
  .table-hight{
    height: 25px;
  }
  .td-padding{
    padding-left: 0 !important;
    padding-right: 1 !important;
  }
  <?php
  $page_id="Item Consumption";
  include '../theme/set-theme.php'; ?>
  label {
    display: block;
    text-align: right;
    font-weight: bold;
    color: <?php echo $theme_text_colour; ?>
  }
  div{
   font-weight: bold;
   background-color: <?php echo $theme_colour; ?>
 }
 table tr td{
  font-weight:bold !important; 
}

input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;
  margin: 0; 
}
.form-control{
  font-size: 11px
}
.div-txt{
  padding-top: 10px
}
input[type=date]::-webkit-inner-spin-button, 
input[type=date]::-webkit-outer-spin-button { 
  -webkit-appearance: none; 
  margin: 0; 
}
input[type="date"]::-webkit-clear-button {
  display: none;
}

.modal-open .modal{
  background:transparent;
}
.modal-dialog{
  background-color: #fff;
}
.modal-header{
  background-color: #fff;
}
.modal-body{
  background-color: #fff;
}

table thead tr th{
  font-size: 11px
}
table tr td{
  font-size: 11px
}
@media (max-width: 2500px) 
{
  .due-width{
    width: 100%
  }
}
@media (max-width: 1600px) 
{
  .due-width{
    width: 112%
  }
}
</style>
<style>

/* The Modal (background) */
.modals {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: 100px; /* Location of the box */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */

}

/* Modal Content */
.modal-contents {
  background-color: #fefefe;
  margin: auto;
  padding: 20px;
  border: 1px solid #888;
  max-width: 40%;
  font-size: 14px;
  float: center;
  background-color: #fff;
  min-height: 30%;
}


/* The Close Button */
.close {
  color: #aaaaaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close:hover,
.close:focus {
  color: #000;
  text-decoration: none;
  cursor: pointer;
}
h3{
  text-align: center;
}
#ok{

  float:center;
  margin-bottom:20px;
  margin-left:55%;
}
</style>

<?php 
include('../config/database_connection.php');
include('../config/functions.php');


$maxvalue = getmaxvalue('inv_sal');
$date = date("Y/m/d");


$smt1 = $connect->prepare("select lid , name from  accledger WHERE accgroupid=5 OR lid=18");
$smt1->execute();
$itcmode = $smt1->fetchAll();


if( $roleid == 1)
{
 $branch= $_SESSION['selbranch'] ;
}
else
{
  $branch=$_SESSION['branch'];
}


$smt = $connect->prepare("SELECT contrano from `branch` where id = $branch");

$smt->execute();
$invl = $smt->fetchAll();
if($_GET['id']!='')
{
  $q = $connect->prepare("SELECT * from `rcppay` where Id = '".$_GET['id']."'");

$q->execute();
$fetch = $q->fetchAll();


}

?>
<!--<form>-->
  <!--firstheadertable-->

</head>
<body style="font-size: 11px;font-weight: bold;">
  <form id="f1">
    <div class="row">
      <div class="col-md-12">
        <div class="panel with-nav-tabs panel-default" >
          <div class="panel-heading" style="background-color: #fff">
            <ul class="nav nav-tabs">
              <li class="active"><a href="#tab1default" data-toggle="tab">New  </a></li>
              <li><a href="#tab2default" data-toggle="tab">List </a></li>

            </ul>
 <span style="padding-left:22%;">
                            <?php

                            include("../header.php");

                            ?></span>
            <div class="panel-body">
              <div class="tab-content">
                <div class="tab-pane fade in active" id="tab1default">
                 <h3><center>Contra</center></h3>
                 <br>


                 <div class="row" >
                  
                
                     <div class="col-md-2"><label class="div-txt">Contra No# : </label></div>
                    <div class="col-md-2">
                  
                    <input type="text"  class="form-control" id="recno" name="recno"  style="margin-left: -18px;width:120%;text-align: center;" <?php if($_GET['id']!='') { ?> value="<?php echo $fetch[0]['entno'];?>" <?php  } else { ?> value="<?php echo $invl[0]['contrano']+1; ?>" <?php } ?>>
                  </div>
            
                    <div class="col-md-3"><label class="div-txt">Date  : </label></div>
                    <div class="col-md-2"><?php 

                    $month = date('m');
                    $day = date('d');
                    $year = date('Y');
                    $today = $day . '-' . $month . '-' . $year;
                    $due_date= date('Y-m-d', strtotime($today. ' + 30 days'));
                    ?>
                    <input type="text"  class="form-control" id="date" name="date" <?php if($_GET['id']!='') { ?> value="<?php echo date("d-m-Y",strtotime($fetch[0]['edate']));?>" <?php  } else { ?> value="<?php echo $today; ?>" <?php } ?> style="margin-left: -18px;width:120%;text-align: center;" >
                  </div>
                </div>
               <div class="row" >
                  
                
                     <div class="col-md-2"><label class="div-txt">To Account : </label></div>
                    <div class="col-md-2">
                  
                    <select id="acc" name="acc"  class="form-control selectpicker" data-show-subtext="true" data-live-search="true" 
 style="margin-left: -18px;width:120%;text-align: center;" onchange="load_amount(this.value)">
                    	<?php
                    	$smt1 = $connect->prepare("select lid , name from  accledger WHERE accgroupid=5 AND remarks!='' OR lid=18");
						$smt1->execute();
						$acc = $smt1->fetchAll();
						?>
			  <option value="0"> Select</option>
                       <?php foreach($acc  as $e): ?>
                        <option 

                        <?php if(isset($_GET['id'])&&$fetch[0]['bankid']==$e['lid']){?> selected="true" <?php } 
                         else if(isset($_GET['id'])&&$fetch[0]['laccid']==$e['lid']){?> selected="true" <?php } ?> 
                          value=<?= $e['lid']; ?>>
                        <?= $e['name']; ?>
                      </option>
                    <?php endforeach; ?>
                    </select>
                    <br>
                  <button class="btn btn-warning"> <font color="red">Cur Bal: <b><span id="display_bal"> </span></b></font></button>
                  </div>
                  <div class="col-md-3"><label class="div-txt">Narration  : </label></div>
                    <div class="col-md-2">
                      <input type="hidden" name="id" id="id" value="<?php echo $_GET['id']; ?>">
                    <textarea class="form-control" id="narration" name="narration" style="margin-left: -18px;width:120%;text-align: center;" > <?php if($_GET['id']!='') { ?> <?php echo $fetch[0]['narr'];?> <?php  } ?></textarea>
                  </div>
               
            </div>
              


         <hr>


         <div class="container-fluid">

          <section class="row"  ng-app="invoice" ng-controller="InvoiceController">
            <div style="overflow-y: scroll;height: 240px; ">


              <table class="table table-hover" id = "pricetable" width="80%">
                <thead style="font-size:10px;">
                  <tr>
                    <th width="1%">Sl. No</th>
                    
                    <th width="13%">Particulars</th>
                  
                    <th width="6%" class="text-right">Amount</th>
                    
                    <th width="2%">Delete</th>

                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="item in invoice.items">
                    <td>{{$index + 1}}</td>
                    <td class="td-padding">                      
                    <select id="itcmode{{$index}}"   onchange="getval(this.value,this.id);"  name="itcmode[]" class="form-control txtborder table-hight selectpicker" data-show-subtext="true" data-live-search="true">
                        <option value="0"> Select</option>
                       <?php foreach($itcmode  as $e): ?>
                        <option <?php if(isset($_GET['id'])&&$fetch[0]['accid']==$e['lid']){?> selected="selected" <?php } ?> value=<?= $e['lid']; ?>>
                        <?= $e['name']; ?>
                      </option>
                    <?php endforeach; ?>
                <input type="number"  name="qty[]" id="qty{{$index}}"  class="form-control table-hight"  style="text-align: right; display: none"  value="1" />
            </td>
                  

                <td class="td-padding"><input type="number"  name="amount[]" id="amount{{$index}}"  class="form-control table-hight"  style="text-align: right;" onkeyup="grandtotalamt()" <?php if($_GET['id']!='') { ?> value="<?php echo $fetch[0]['ramt'];?>" <?php  } ?> /></td>
                <td class="td-padding"><button type="button" class="btn btn-danger btn-xs table-hight" ng-click="remove($index)">X</button></td>
              </tr>
              <!-- <tr>
               <td><button type="button" class="btn btn-primary btn-xs" ng-click="add()">+ New</button></td></tr> -->
              
           </tbody>
         </table>
       </div>


   </section>

 </div>
<div class="row">
   <div class="col-md-12 col-sm-12 col-md-offset-8">
 <table><td>&nbsp;</td><td>&nbsp;</td><td>Total&nbsp;</td><td><input type="text" name="grandtotal" ng-model="grandtotal" id="grandtotal" class="form-control" <?php if($_GET['id']!='') { ?> value="<?php echo $fetch[0]['ramt'];?>" <?php  } ?>  /> </td></table>

</div>
 </div>

<br>

<div class="row">
  <div class="col-md-2 col-sm-2 col-md-offset-10">
    <button type="button" class="btn btn-primary" style="width: 100%" id="save" >
     <i class="fa fa-save"></i>&nbsp;Save  
   </button> 
 </div>

</div>


<div style="height:100px;">
  <div class="container-fluid">







  </form>
</div>
</div>
</div>

<div class="tab-pane fade" id="tab2default"> 
 <h3 style="text-align: center;">List Contra</h3>
 <hr>
 <form name="test">
  <div class="row">
    <div class="col-md-2 col-md-offset-1">From Date<input type="text"  class="form-control" id="dfrom" name="dfrom" value="<?php echo $today; ?>"></div>
    <div class="col-md-2">To Date<input type="text" name="dto" class="form-control" id="dto" value="<?php echo $today; ?>"></div>
    <!-- <div class="col-md-2">Search By<select id="searchby"  name="searchby" class="form-control">
      <option value="2">Invoice No</option>
      <option value="3">Customer Name</option>
    </select></div> -->

    <!-- <div class="col-md-2">Value<input type="text" name="searchby_value"  id="searchby_value" class="form-control"></div> -->
    <div class="col-md-2"><br><button type="button" class="btn btn-success" onclick="getsid()">Search...<i class="fa fa-search"></i></button></div>
  </div>
  <div id="result">

  </div>
</div>

</form>

</div>
</div>
</div>

</div>

</div>

<!-- The Modal -->
<div id="osModal" class="modals">

  <!-- Modal content -->
  <div class="modal-contents">
    <span class="close">&times;</span>
    <br>
    <label style="text-align: left">Opening Balance</label>
    <input type="number" name="openingbalance" id="openingbalance" class="form-control" />
    <button style="float: right; margin-top: 20px; margin-top: 20px;" type="button" class="btn btn-info btn-sm" id="osinsertbtn" name="osinsertbtn"  onclick="insertos();">
    Save</button>
  </div>

</div>     


<!-- Modal -->
<div class="modal fade" id="myModal" role="dialog">
  <div class="modal-dialog" style="width: 80%; max-height: 700px; overflow: scroll;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>

      </div>
      <div class="modal-body">

      </div>

      <br />

      <script language="javascript">
        $(function() {
    var currentYear = (new Date).getFullYear();
    var currentMonth = (new Date).getMonth();
    var currentDay = (new Date).getDate();

    $("#dfrom").datepicker({
      minDate: new Date((2015 - 1), 12, 1),
      dateFormat: 'dd-mm-yy',
      maxDate: new Date(currentYear, currentMonth, currentDay)
    });
    $("#dto").datepicker({
      minDate: new Date((2015 - 1), 12, 1),
      dateFormat: 'dd-mm-yy',
      maxDate: new Date(currentYear, currentMonth, currentDay)
    });

    $("#date").datepicker({
      minDate: new Date((2015 - 1), 12, 1),
      dateFormat: 'dd-mm-yy',
      maxDate: new Date(currentYear, currentMonth, currentDay)
    });
    $("#docdate").datepicker({
      minDate: new Date((2015 - 1), 12, 1),
      dateFormat: 'dd-mm-yy',
      maxDate: new Date(currentYear, currentMonth, currentDay)
    });


  });
      	function getsid()
{
 var ddfrom = document.getElementById('dfrom').value;
 var ddto =  document.getElementById('dto').value;
$.ajax({
  url: 'invoiceajax.php',
  type: 'post',
  data: {ddfrom: ddfrom , ddto: ddto},
  success: function(response){ 
//alert(response);
$('#result').html(response);

}
});

}

      	
      function load_amount(val)
      {
      	$.ajax({
  		url: 'load_amount.php',
  		type: 'post',
  		data: {val: val},
  		success: function(response){ 
		 var obj = JSON.parse(response);
		 console.log(obj);
		 $('#display_bal').html(obj);

}
});
      }

        function sprint(id){
/*if(confirm("Is it Slip Format?"))
{*/
  window.location.reload();
  printWindow = window.open('/Item Consumption/print.php?id='+id, '_blank');
  printWindow.print(); 
        //printWindow.close();
   /* }
else{
window.open('/testinvoice/print_sale.php?id='+id, '_blank');
}*/
}




function grandtotalamt()
{
  var gtot = 0;
  



  var names = document.getElementsByName('amount[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
    //alert(names[i].value);
    if(names[i].value != '')
    {
      gtot +=  parseFloat(names[i].value) ;
    }

  }

  document.getElementById("grandtotal").value = gtot.toFixed(2);

}

function granddecreaseamt(idx)
{

  var gtot = document.getElementById("grandtotal").value ;
  if(gtot > 0)
  {
    var grossamountval = document.getElementById("amount"+idx).value ;
    var gtotalval = document.getElementById("grandtotal").value ;
    var minusgtotalval = parseFloat(gtotalval) - parseFloat(grossamountval);

    document.getElementById("grandtotal").value =minusgtotalval.toFixed(2);
 
   }

}



$(document).on('keyup', function(e) {
    //alert( e.keyCode) ;
    if(e.keyCode==115){

    // var id=document.getElementById("invoiceno").value;
      net = document.getElementById("currentdate").value;
      if(net!=0){
        saveinv();
      }
      else{
        alert("Item details must be specified!");
      }
    }
    if(e.keyCode==113){
      //var id=document.getElementById("invoiceno").value;
      net = document.getElementById("currentdate").value;
      if(net!=0){
       saveinvs();
     }
     else{
      alert("Item details must be specified!");
    }
  }
});

$(document).on('click', '#save', function(){ 

  net = document.getElementById("grandtotal").value;

  if(net!=''){

   saveinvs();

 }
 else{
  alert("Item details must be specified!");
}

});

function saveinv(){



 $.ajax({
  url: 'insert.php',
  type: 'POST',
   // data: {email: name,custname:custname},
   data:$("#f1").serialize(),
   success: function(data){ 
     alert(data);
   // var obj = JSON.parse(data);
    // var pid=obj['id'];
    // if(pid != 0 )
     {

     // var invoiceno=obj['invoiceno'];
     // alert("Invoice No: "+invoiceno+" Sucessfully Saved" );
   /*if(confirm("Is it Slip Format?"))
   {*/
   // printWindow=window.open('/item-consumption/print.php?id='+pid, '_blank');
   // printWindow.print(); 
  //  window.location.reload();
        //printWindow.close();
   /* }
else{
window.open('/testinvoice/print_sale.php?id='+pid, '_blank');
}*/
}

}

});



}


function saveinvs(){ 

$.ajax({
  url: 'insert.php',
  type: 'POST',
    // data: {email: name,custname:custname},
    data:$("#f1").serialize(),
    success: function(data){ 


   var obj = JSON.parse(data);
   console.log(obj);
    var invoiceno=obj;
   alert("Entry No: "+invoiceno+" Sucessfully Saved" );
 
    window.location.href="index.php";

  }

});

}
</script>
</div>
</div>

</div>

</div>

</div>

<script>
  var invoice = angular.module('invoice', []);
  invoice.controller('InvoiceController', function($scope){

    $scope.invoice = {
      items: [{
        barcode:'' ,   
        name: '',
        description: '',
        qty: 1,
        price: 5.5,
        ptotal: 0.00
      }]
    };

  // <!--edited by me--> 
  $scope.update = function() {
  // $scope.invoice.items.splice($index, 1);
  window.alert("Selected Value: "  );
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
// <!--end-->




$scope.add = function(){

 var newItemNo = $scope.invoice.items.length+1;
 

 // $scope.choices.push({'id' : 'choice' + newItemNo, 'name' : 'choice' + newItemNo});

 $scope.invoice.items.push({
  barcode:'',
  name: '',
  description: '',
  qty: 1,
  price: 0,
  ptotal : 0.00
});
},

$scope.onEnterKeyPress = function (event) {
        if (event.charCode == 13) //if enter is hot then call ValidateInputvalue().
          alert("text");
        $scope.add();
      }





      $scope.remove = function(index){

        $scope.invoice.items.splice(index, 1);

        granddecreaseamt(index);
      },

      // REMOVE SELECTED ROW(s) FROM TABLE.

      $scope.total = function(){
        var total = 0;
        angular.forEach($scope.invoice.items, function(item){
          total += item.qty * item.mrp;
        })
        return total;
      }
    });
  </script>



  <!--tab-->

  <!--end-->
  <!--footer section-->

  <!--end--->
  <!---->
  <!-- <input type="submit" name="test"> -->
  <!--</form>-->


  <!-- ------- Actived User in chat box------------- -->
  <?php include '../footer.php'; ?>
  <!-- ------- End Actived User in chat box------------- -->
</body>
</html>





