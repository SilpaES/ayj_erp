<!DOCTYPE html>
<?php 
session_start();
 $branch=$_SESSION['selbranch'];
 $finyr=$_SESSION['finid'];
$role_id=$_SESSION['role_id'];
?>
<html>

  <head>
    <title>Ledger List</title>
    <meta charset="UTF-8">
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

     
    <style type="text/css">

      @media (min-width: 768px)
      {
.modal-dialog {
    width: 60%;
    margin: 30px auto;
}
}
.form-control {
  font-size: 11px;
      font-weight: bold;
}
    </style>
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
::placeholder {
  color: red;
  opacity: 1; /* Firefox */
}
</style>



  </head>

  <body ng-app="crudApp" ng-controller="crudController">

    

    <div class="container" ng-init="fetchData()">

      <br />
<div class="row">
  <div class="col-md-11">
        <span style="padding-left: 46%; padding-top: 2%; font-size: 23px;  text-align: right; ">Ledger List</span>
                            
                            <span style="padding-left:22%;">
                            <?php

                            include("../header.php");

                            ?></span></div>
        
    </div>
    <div class="row">
 <div class="col-md-12" style=" margin-left: 88%; margin-bottom: 1%; margin-top: 1%;" >

        <button type="button" name="add_button" ng-click="addData()" class="btn btn-success">New</button>

      </div>
    </div>
      <div class="alert alert-success alert-dismissible" ng-show="success" >

        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>

        {{successMessage}}

      </div>

    
      <div class="table-responsive" style="overflow-x: unset;">

        <table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped">

          <thead>

            <tr>

              <th style="width: 5%;">Code</th>
              <th style="text-align: center;">Ledger</th>
              <th style="width: 10%;">A/c Group</th>
              <th style="width: 10%;">Mobile</th>
              <th style="width: 25%;">Address</th>
              <th style="text-align: right; width: 15%;">Gst No.</th>
              <th style="text-align: right; width: 10%;">State</th>
              <th style="text-align: center; width: 10%;">Action</th>

              
            </tr>

          </thead>

          <tbody>

            <tr ng-repeat="name in namesData">

              <td style="width: 7%;">{{name.code}}</td>
              <td style="width: 15%;">{{name.name}}</td>
              <td style="width: 10%;">{{name.groupname}}</td>
              <td style="width: 10%;">{{name.mobileno}}</td>
              <td style="width: 20%;">{{name.address}}</td>
              <td style="text-align: right; width: 15%;">{{name.GSTno}}</td> 
              <td style="text-align: right; width: 10%;">{{name.gcap}}</td>

              <td style="width: 10%; text-align: center;"><button type="button" ng-click="fetchSingleData(name.lid)" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-pencil"></i></button>
               
              <button type="button" ng-click="deleteData(name.lid)" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i></button></td>
           

            </tr>

          </tbody>

        </table>

      </div>



    </div>
    <!-- Actived User in chat box-->
<?php 
include('../footer.php');
?>
<!-- End Actived User in chat box -->

  </body>

</html>



<div class="modal fade" tabindex="-2" role="dialog" id="crudmodal" >

  <div class="modal-dialog" role="document">

      <div class="modal-content">

        <form method="post" ng-submit="submitForm()" autocomplete="off">
  <span class="error" ng-show="myForm.mobile.$error.pattern">Plese Enter Valid Mobile Number</span>
            <div class="modal-header">

              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

            <div class="row">
              
                  <div class="col-lg-10">
                  
                    <h4 class="modal-title">{{modalTitle}}</h4>   </div><div class="col-sm-2"><input type="checkbox"  ng-model="active"  name="active" ng-init="active=true" />&nbsp;&nbsp;Active</div></div>

            </div>

            <div class="modal-body" >

              <div class="alert alert-danger alert-dismissible" ng-show="error" >

            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>

            {{errorMessage}}

          </div>

          <div class="form-group">
             <div role="tabpanel">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs" role="tablist">
                        <li role="presentation" class="active"><a href="#Personel_Details" aria-controls="Personel_Details" role="tab" data-toggle="tab">Personel Details</a>

                        </li>
                        <li role="presentation"><a href="#Bank_Details" aria-controls="Bank_Details" role="tab" data-toggle="tab">Bank Details</a>

                        </li>
                        <li role="presentation"><a href="#Other_Details" aria-controls="Other_Details" role="tab" data-toggle="tab">Other Details</a>

                        </li>
                    </ul>
  <div class="tab-content">
<div role="tabpanel" class="tab-pane active" id="Personel_Details">
    

               <span id="error" style="color: Red; display: none">
        * Special Characters not allowed
    </span><br>
           
                  <div class="row">
                    <div class="col-sm-2" style="font-weight: 100;">Ledger</div>
                                 <div class="col-sm-6"> 
                                      <input type="text" class="form-control" id="newcustname" placeholder="Ledger Name" required="true"
                                 ng-change="blur(name)" onblur="validate_name(this.value)" name="newcustname" style="text-transform: capitalize; margin-left: -10%;" ng-model="name"/>
                               <span style="color:red; font-size: 10px; display: none;" id="display_checkname">Ledger Already Exist</span></div>
                           

                    <div class="col-sm-1" style="font-weight: 100; margin-left: -4%;">Code</div>
                             <div class="col-sm-3"> <input type="text" class="form-control" placeholder="Code" ng-required="true" id="code"  ng-model="code" name="code" style="text-transform: uppercase; width: 116%;" readonly /></div>
                                </div>
                                 <br>
                            
                               <div class="row">
                                 <div class="col-sm-2" style="font-weight: 100;">
                                 A/C Group 
                                <button type="button" class="btn btn-info btn-sm"  onclick="runMyFunction()" data-toggle="modal" data-target="#add_accgroup1"> + </button>
                              </div>
                              <div class="col-sm-6" >
                            <select name="accgroup" ng-model="accgroup" ng-required="true"   
                     class="form-control" style="margin-left: -10%;">
                  <option ng-value="21" ng-selected="true">Sundry Debtors</option>
                  <option  ng:repeat="facility in testAccounts" 
                  value="{{facility.id}}"  
                  ng-selected="{{facility.id == groupname.accgroupid }}"    >
                  {{facility.groupname}}</option>
                  </select> </div>

                    <div class="col-sm-1" style="font-weight: 100; margin-left: -4%;">phone</div>
                             <div class="col-sm-3"> 
                                <input type="text" class="form-control" placeholder="Phone Number"  ng-model="phoneno" onkeypress="return isNumberKey(event)" style="width: 116%;" /></div>
                                
                             </div>
                          <br>
                              <div class="row">
                    <div class="col-sm-2" style="font-weight: 100;">Address</div>
                            <div class="col-sm-6" >  <textarea name="address"  class="form-control" id="" placeholder="Address"  ng-model="address" rows="5" style="margin-left: -10%;"/></textarea></div>
                            <div class="col-sm-1" style="font-weight: 100; margin-left: -4%;">Email</div>
                             <div class="col-sm-3"> <input type="email" class="form-control" placeholder="Email Address" ng-model="email" name="email"  onblur="checkEmail(this.value)" style="width: 116%;" />
                                <span style="color:red"></div>

                                  <div class="col-sm-1" style="font-weight: 100; margin-left: -4%; margin-top: 2%;">Pincode</div>
                                  <div class="col-sm-3" style="margin-top: 2%;"><input type="text" class="form-control" placeholder=" Pin code" ng-model="pincode"  name="pincode"  onkeypress="return isNumeric(event);" ondrop="return false;"  onpaste="return false;" max="999999" prevent-typing-greater style="width: 116%; "/></div>

                       </div>
                              
                              <br>
                       <div class="row">
                                <div class="col-sm-2" style="font-weight: 100;">Country / state</div>
                                 <div class="col-sm-3">
                                    <select name="country" ng-model="country"  id="country" 
                     class="form-control" ng-selected="true" onchange="sele_state(this.value)" style=" margin-left: -22%; width: 82%;">
                <option value="113" >India</option>
                  <option  ng:repeat="fac in testcountry" 
                  value="{{fac.gid}}">
                  {{fac.gcap}}</option>
                  </select>

                                 </div>
                                
                                 <div class="col-sm-4">
                                    <select name="state" id="state" ng-model="state"   
                     class="form-control" ng-selected="true" style=" margin-left: -40%; width: 96%;  ">
                <option value="13" >Kerala</option>
                  <option  ng:repeat="facility in teststates" 
                  value="{{facility.gid}}">
                  {{facility.gcap}}</option>
                  </select>

                                 </div>


                    <div class="col-sm-1" style="font-weight: 100; display: none;">Pincode</div>
                             
                    <div class="col-sm-2"><!-- <input type="number" class="form-control"  placeholder=" Pin code" ng-required="true"  ng-model="pincode" name="pincode"  onkeypress="return isNumeric(event);" ondrop="return false;"  onpaste="return false;" max="999999" prevent-typing-greater /> -->

                      <input type="text" class="form-control" placeholder=" Pin code" ng-model="pincode"  name="pincode"  onkeypress="return isNumeric(event);" ondrop="return false;"  onpaste="return false;" max="999999" prevent-typing-greater style="display: none;" />


                                <span style="color:red"></div>
 
                    </div>

     <br/>
<div class="row">
                                 <div class="col-sm-2" style="font-weight: 100;">
                          Mobile</div>
                              <div class="col-sm-2">
                             <input type="text" class="form-control" name="mobprfx" ng-model="mobprfx" id="mobprfx" ng-value="91" placeholder="+Country code" title="County Code" style=" margin-left: -37%; width: 134%;"/> 
                  </div>
                    <div class="col-sm-4"><input fontcolor="red" type="number" class="form-control" placeholder="Mobile Number"  ng-model="mobileno" onkeypress="return isNumeric(event);" ondrop="return false;"
           onpaste="return false;" max="9999999999" prevent-typing-greater style=" margin-left: -12%; width: 96%;"/>
                         </div>

                    <div class="col-sm-1" style="font-weight: 100; display: none;">Email 1</div>
                             <div class="col-sm-3" style="display: none;"> <input type="email" class="form-control" placeholder="Email Address" ng-model="email" name="email"  onblur="checkEmail(this.value)"  width="116%" />
                                <span style="color:red"></div>
                                
                             </div></div>
 <br>
                          <div role="tabpanel" class="tab-pane" id="Bank_Details">
                               <div class="row">
  <div class="col-sm-2"><input type="text" class="form-control" placeholder="HSN Code" ng-model="hsncode" />
                                </div>
                       <div class="col-sm-2"><input type="text" class="form-control" placeholder="Opening Balance"  title="Opening Balance" ng-model="opbal" name="opbal"  style="text-align:center; width: 127%;"/></div> 
                        <div class="col-sm-2">
                          <select name="acctype" ng-model="acctype"  style=" width: 163%;"  
                     class="form-control" title="Account Type" ng-selected="true">
                      <option value="" >--Account Type--</option>
                  <option  ng:repeat="facility in AccountType" 
                  value="{{facility.gid}}"  
                  ng-selected="{{facility.gid == gcap.crdr}}"    >
                  {{facility.gcap}}</option>
                  </select>
                        </div> 
<div class="col-sm-1" style="font-weight: 100;"></div>                                                 
<div class="col-sm-2" style="font-weight: 100;">Discount</div>                    
<div class="col-sm-3">
<input type="number" class="form-control" placeholder="Discount(%)"  ng-model="disc" name="disc"  ng-max="100"  prevent-typing-greater step="any" title="Discount" />

                      
                                </div></div>

 <br>
                               <div class="row">
                    <div class="col-sm-2" style="font-weight: 100;">Bank</div>
                             
                    <div class="col-sm-5"><select name="bank" ng-model="bank"  
                     class="form-control">
                    <option ng-value="0">---Choose Your Bank--- </option>
                  <option   ng:repeat="facility in testbank" 
                  value="{{facility.lid}}"  
                  ng-selected="{{facility.lid == name.accgroupid }}"    >
                  {{facility.name}}</option>
                  </select> 
                                </div>
                  <div class="col-sm-2" style="font-weight: 100;">Interest</div>              
                  <div class="col-sm-3"> 
                                 
                    <input type="number" class="form-control" placeholder="Interest(%)"  ng-model="interest" title="Interest" name="interest"  ng-max="100"  prevent-typing-greater step="any" /></div>
                              </div><br>
                                 <div class="row">
                    <div class="col-sm-2" style="font-weight: 100;">A/c No.</div>
                             
                    <div class="col-sm-5">
                     <input type="number" class="form-control" placeholder="Account Number"  ng-model="accnumber" value="{{accnumber}}"  />
                                </div>
                                <div class="col-sm-2" style="font-weight: 100;">Credit days</div>
                                <div class="col-sm-3"><input type="text" class="form-control" placeholder="Credit Days"  title="Credit Days" ng-model="creditdays" name="creditdays"  step="1"   onkeypress="return isNumberKey(event)" style="text-align:left"/>
                                </div>

                              </div><br>
     <div class="row">
                    <div class="col-sm-2" style="font-weight: 100;">Bank Branch</div>
                                 
                    <div class="col-sm-5"><input type="text" class="form-control" placeholder="Bank Branch "  ng-model="branch" name="branch"  />
                                </div>

                    <div class="col-sm-2" style="font-weight: 100;">IFSC Code</div>
                             
                    <div class="col-sm-3" ><input   class="form-control text1" placeholder="IFSC Code" ng-model="ifsc" name="ifsc" style="text-transform: uppercase;"  type="text"  onkeypress="return IsAlphaNumeric(event);" ondrop="return false;" onpaste="return false;" style="margin-left: -50%"/>
                       </div></div></div>
                                <br>
  <div role="tabpanel" class="tab-pane" id="Other_Details">
   <div class="row">
                    <div class="col-sm-2" style="font-weight: 100;">GST No</div>
                             
                    <div class="col-sm-4"><input type="text" class="form-control" placeholder="GST No" ng-model="gstno" name="gstno" id="check_gst" style="text-transform: uppercase;background-color:lightblue; margin-left: -15%;"  /> </div> 
                  <div class="col-sm-1" style="font-weight: 100; margin-left: -5%; width: 10%;" >
                      <button type="button" class="btn btn-info btn-sm"  onclick="runMyFunction()" data-toggle="modal" data-target="#myModal"> Verify</button>
                     </div>
                    
                    <div class="col-sm-1" style="font-weight: 100; margin-left: -2%; width: 10%;">PAN No</div>
                                 
                    <div class="col-sm-4"><input type="text" class="form-control text1" placeholder="PAN No"  ng-model="panno" name="panno" style="text-transform: uppercase;" onkeypress="return IsAlphaNumeric(event);" ondrop="return false;"
           onpaste="return false;"/>
                                </div></div>
                                 <br>
                  <div class="row">             
   
                    <div class="col-sm-2" style="font-weight: 100;">Reg. No</div>
                                 
                    <div class="col-sm-5"><input type="text" class="form-control" placeholder="Registration No"  ng-model="regno" name="regno" style="text-transform: uppercase; margin-left: -15%;" />
                                </div>
                           
                             
                                  <div class="col-sm-1" style="font-weight: 100; margin-left: -5%;"> Remarks </div>
                           <div class="col-sm-3"><textarea class="form-control" id="" ng-model="remarks"  name="remarks" placeholder="Remarks" rows="1" style="  margin-left: 8%;  width: 139%;"/></textarea></div>
                           
</div></div>
                       </div>
                   </div>
                 
          <div class="modal-footer" style="height: 2%;">

              <input type="hidden" name="hidden_id" id="hidden_id" value="{{hidden_id}}" />

              <input type="submit" name="submit" id="submit" class="btn btn-info" value="{{submit_button}}" />

              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

            </div>

          </form>
      </div>

    </div>

</div>
<!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog" >
    <div class="modal-dialog" style="  border: 2px solid coral;
  border-radius: 10px;  box-shadow: 10px 10px;">
    
      <!-- Modal content-->
      <div class="modal-content">
        
        <div class="modal-body">
         <div id="trades_0" style="display: none">
          <center><h4 style="color: red">Invalid GST No.</h4></center>
         </div>
          <div id="trades" style="display: none" >
            <div class="row">
          <div class="col-sm-6"> <label>Trade Name</label><input id="company" class="form-control" readonly="" style="color: #00FF00; background-color: black;border: 2px solid coral"></div>
          <div class="col-sm-6"> <label>Date of Registration</label><input id="dor" class="form-control" readonly="" style="color: red"></div>
        </div>
          <div class="row">
            <div class="col-sm-6"><label>Type</label><input id="type" class="form-control" readonly="" style="color: red"></div>
           <div class="col-sm-6"> <label>Nature of Business Activity</label> <input id="cons" class="form-control" readonly="" style="color: red"></div>
         </div>
         <div class="row">
            <div class="col-sm-6">
            <label>Principal place of business</label> <input id="place" class="form-control" readonly="" style="color: red"></div>
            <div class="col-sm-6">
            <label>Constitution of business</label> <input id="act" class="form-control" readonly="" style="color: red"></div>
        </div></div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" onclick="runMyFunction_1()" >Close</button>
        </div>
      </div>
      
    </div>
  </div>
</div>
<!-- Modal -->
  <div class="modal fade" id="add_accgroup1" role="dialog" >
    <div class="modal-dialog" style="  border: 2px solid coral;
  border-radius: 10px;  box-shadow: 10px 10px;">
    
      <!-- Modal content-->
      <div class="modal-content">
        
        <div class="modal-body">
          <div class="row">
          <div class="col-sm-12"> <input id="groupname" class="form-control" name="groupname" placeholder="Account Group"></div>
          </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" onclick="save_accgroup()" >Save</button>
        </div>
      </div>
      
    </div>
  </div>


<script> 
function runMyFunction_1()
{
  document.getElementById("myModal").style.display="none";
}
function save_accgroup()
{
  var val = $('#groupname').val();
    $.ajax({
        url: 'add_group.php',
        type: 'post',
        data: {val:val},
        success: function(response){ 
          alert(response);
          document.getElementById("crudmodal").style.display="none";
          document.getElementById("add_accgroup1").style.display="none";
          location.reload();
          
      }
      });
}
 function runMyFunction()
  {
    var val = $('#check_gst').val();
    $.ajax({
        url: 'ajax.php',
        type: 'post',
        data: {val:val},
        success: function(response){ 
          var obj = JSON.parse(response);
          if(obj!="")
          {
         document.getElementById("trades").style.display="block";
         document.getElementById("trades_0").style.display="none";
          $('#company').val(obj['company']);
          $('#type').val(obj['type']);
          $('#dor').val(obj['dor']);
          $('#cons').val(obj['cons']);
          $('#act').val(obj['act']);
          $('#place').val(obj['place']);
          }
          else
          {
            document.getElementById("trades").style.display="none";
            document.getElementById("trades_0").style.display="block";
            document.getElementById("check_gst").focus();
          }
      }
      });

  }


</script>
<script> 
function sele_state(val)
  {
    if(val==113)
    {
      document.getElementById("state").disabled=false;
      document.getElementById("state").value="";
      $("#state option[value='99']").hide();
      
    }
    else
    {
      document.getElementById("state").value=99;
        document.getElementById("state").disabled=true;
    }
  }
  
function isNumberKey(evt)
       {
          var charCode = (evt.which) ? evt.which : evt.keyCode;
          if ( charCode > 31 
            && (charCode < 48 || charCode > 57))
             return false;

          return true;
       }


var app = angular.module('crudApp', ['datatables']);

app.controller('crudController', function($scope, $http){



    


  $scope.success = false;



  $scope.error = false;



  $scope.fetchData = function(){

    $http.get('fetch_data.php').success(function(data){

      $scope.namesData = data;
    
    });

  };
$scope.teststates = [];

$http({
    method: 'GET',
    url: '../config/fetchstates.php',
    
  }).success(function (result) {
  $scope.teststates = result;
});

  $scope.testcountry = [];

$http({
    method: 'GET',
    url: '../config/fetchcountry.php',
    
  }).success(function (result) {
   //alert(result);
  $scope.testcountry = result;
});
$scope.testAccounts = [];

$http({
    method: 'GET',
    url: '../accgroup/fetch_data.php',
    
  }).success(function (result) {
  $scope.testAccounts = result;
});
  $scope.AccountType = [];

$http({
    method: 'GET',
    url: 'fetch_acctype.php',
    
  }).success(function (result) {
  $scope.AccountType = result;
});
     $scope.testbank = [];

$http({
    method: 'GET',
    url: 'fetch.php',
    
  }).success(function (result) {
  $scope.testbank = result;
});
  

$http({
    method: 'GET',
    url: 'fetchcode.php',
    
  }).success(function (result) {
    
  $scope.testcode = result;

});



    $scope.openModal = function(){

    var modal_popup = angular.element('#crudmodal');

    modal_popup.modal('show');
    var specialKeys = new Array();
        specialKeys.push(8); //Backspace Character
        specialKeys.push(9); //Tab Character
        specialKeys.push(46); //Delete Character
        specialKeys.push(36); //Home Character
        specialKeys.push(35); //End Character
        specialKeys.push(37); //Left Character
        specialKeys.push(39); //Right Character
       
      $scope.blur = function(value){

        
        var str = value;
      var matches = str.match(/\b(\w)/g); // ['J','S','O','N']
      var acronym = matches.join(''); // JSON
      

        if(acronym.length==1)
      {
        acronym=acronym+'000';
      }
      else if(acronym.length==2)
      {
        acronym=acronym+'00';
      }
      else if(acronym.length==3)
      {
        acronym = acronym+'0';
      }
      else if(acronym.length>3)
      {
      acronym=acronym+'';
      }
        
        
      $scope.code = (acronym+$scope.testcode).replace(/\s/g,'');
      }     
  };


  $scope.closeModal = function(){

    var modal_popup = angular.element('#crudmodal');

    modal_popup.modal('hide');
location.reload();

  };



  $scope.addData = function(){

    $scope.modalTitle = 'New Ledger';

    $scope.submit_button = 'Save';
    $scope.name = '';
    $scope.code = '';
    
    $scope.accgroup = '';
    $scope.mobileno = '';
    $scope.phoneno= '';
    $scope.address= '';
    $scope.email = '';
    $scope.remarks = '';
    $scope.opbal = '';
    $scope.acctype = '';
    $scope.creditdays = '';
    $scope.hsncode = '';
    $scope.interest = '';
    $scope.disc= '';
    $scope.country= '';
    $scope.pincode= '';
    $scope.state= '';
    $scope.bank = '';
    $scope.branch = '';
    $scope.ifsc = '';
    $scope.panno = '';
    $scope.gstno = '';
    $scope.regno = '';
    $scope.accnumber = '';

    $scope.hidden_id = '';
    $scope.openModal();
  };
$scope.submitForm = function(){
  $scope.state = document.getElementById("state").value;

    $http({

      method:"POST",

      url:"insert.php",

      data:{
        'name':$scope.name, 
        'code': $scope.code,
        'accgroup' : $scope.accgroup,       
        'mobileno': $scope.mobileno,
        'address': $scope.address,
        'email':$scope.email,
        'phoneno':$scope.phoneno,
        'hsncode':$scope.hsncode,
        'state':$scope.state,
        'opbal':$scope.opbal,
        'acctype':$scope.acctype,
        'creditdays':$scope.creditdays,
        'country':$scope.country,
        'pincode':$scope.pincode,
        'interest':$scope.interest,
        'disc':$scope.disc,
        'bank':$scope.bank,
        'accnumber':$scope.accnumber,
        'branch':$scope.branch,
        'ifsc':$scope.ifsc,
        'gstno' :$scope.gstno,
         'panno':$scope.panno, 
         'regno':$scope.regno,
        'remarks':$scope.remarks,

       'action':$scope.submit_button, 
       'id':$scope.hidden_id}

    }).success(function(data){
      
console.log(data);

        $scope.success = true;

        $scope.error = false;

        alert(data.message);
        location.reload();
        $scope.form_data = {};

        $scope.closeModal();

        $scope.fetchData();



    });

  };



  $scope.fetchSingleData = function(id){


    $http({

      
      method:"POST",

      url:"insert.php",

      data:{'id':id, 'action':'fetch_single_data'}

    }).success(function(data){
   // alert(data.opbal);

     $scope.name = data.name;
     $scope.code = data.code;
     
     $scope.accgroup = data.accgroup;
    $scope.mobileno = data.mobileno;
    $scope.phoneno= data.phoneno;
    $scope.address= data.address;
    $scope.email = data.email;
    $scope.remarks = data.remarks;
    $scope.opbal = data.opbal;
    $scope.acctype = data.acctype;
    $scope.creditdays = data.creditdays;
    $scope.hsncode = data.hsncode;
    $scope.interest = data.interest;
$scope.disc= data.disc;
$scope.country= data.country;
 $scope.pincode=data.pincode;
// alert($scope.pincode);
$scope.state= data.state;
    $scope.bank = data.bank;
    $scope.branch = data.branch;
    $scope.ifsc = data.ifsc;
    $scope.panno = data.panno;
    $scope.gstno = data.gstno;
    $scope.regno = data.regno;
    $scope.accnumber = data.accnumber;

    $scope.hidden_id = id;

      $scope.modalTitle = 'Edit Ledger';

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
app.directive("preventTypingGreater", function() {
  return {
    link: function(scope, element, attributes) {
      var oldVal = null;
      element.on("keydown keyup", function(e) {
    if (Number(element.val()) > Number(attributes.max) &&
          e.keyCode != 46 // delete
          &&
          e.keyCode != 8 // backspace
        ) {
          e.preventDefault();
          element.val(oldVal);
        } else {
          oldVal = Number(element.val());
        }
      });
    }
  };
});



</script><script type="text/javascript">
          var specialKeys = new Array();
          specialKeys.push(8); //Backspace Character
          specialKeys.push(9); //Tab Character
          specialKeys.push(46); //Delete Character
          specialKeys.push(36); //Home Character
          specialKeys.push(35); //End Character
          specialKeys.push(37); //Left Character
          specialKeys.push(39); //Right Character
          function IsAlphaNumeric(e) {
              var keyCode = e.keyCode == 0 ? e.charCode : e.keyCode;
              var ret = ((keyCode >= 48 && keyCode <= 57) || (keyCode >= 65 && keyCode <= 90) || (keyCode >= 97 && keyCode <= 122) || (specialKeys.indexOf(e.keyCode) != -1 && e.charCode != e.keyCode));
              document.getElementById("error").style.display = ret ? "none" : "inline";
              return ret;
          }


    </script>
</script><script type="text/javascript">
          var specialKeys = new Array();
          specialKeys.push(8); //Backspace Character
          specialKeys.push(9); //Tab Character
          specialKeys.push(46); //Delete Character
          specialKeys.push(36); //Home Character
          specialKeys.push(35); //End Character
          specialKeys.push(37); //Left Character
          specialKeys.push(39); //Right Character
          function isNumeric(e) {
              var keyCode = e.keyCode == 0 ? e.charCode : e.keyCode;
              var ret = ((keyCode >= 48 && keyCode <= 57) || (keyCode >= 65 && keyCode <= 90) || (keyCode >= 97 && keyCode <= 122) || (specialKeys.indexOf(e.keyCode) != -1 && e.charCode != e.keyCode));
              document.getElementById("error").style.display = ret ? "none" : "inline";
              return ret;
          }



// validate ledger name

    function validate_name(name)

    {
    	$('#display_checkname').hide();
    	if(document.getElementById("hidden_id").value=="")
    	{	

       $.ajax({

        url: '../config/validate_name.php',

        type: 'post',

        data: {name:name},

        success: function(response){ 
        	//alert(response);

      if(response==0)

      {

         $('#display_checkname').hide();

      

    }

     if(response==1)

      {

      $('#display_checkname').show();

      document.getElementById("newcustname").focus();
      document.getElementById("submit").style.disabled="true";
      

     }

      }

      });

    }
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