<html>
<head>
  <title>Compliant</title>
 <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<link rel="stylesheet" type="text/css" href="custom-style.css"> 
<!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">-->
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
<script src="../dist/datatable/jquery.dataTables.min.js"></script>
    <script src="../dist/datatable/angular-datatables.min.js"></script>
    <script src="../dist/datatable/bootstrap.min.js"></script>
    <link rel="stylesheet" href="../dist/datatable/bootstrap.min.css">
    <link rel="stylesheet" href="../dist/datatable/datatables.bootstrap.css">
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
      <script type="text/javascript" charset="utf8" src="https://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
      <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/css/bootstrap-select.min.css" />
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
  <style>
body {font-family: Arial, Helvetica, sans-serif;}
#error,#error0,#error1,#error2{
  color:red;
}
</style>
 <style>
body {font-family: Arial, Helvetica, sans-serif;}
#error,#error0,#error1,#error2{
color:red;
}
table{
width:100%;
}
td{
padding-left:1px !important;
padding-right:1px !important;
}
th{
text-align: center;
}
.form-control,.selectpicker {
    height:28px !important;
}

</style>

<?php
session_start();
include('../config/database_connection.php');
include('../config/functions.php');
include("../config/sidenavbar.php");
  $cust="";
  $cid="";
    $branch=$_SESSION['branch'];
  $role_id=$_SESSION['role_id'];
 if( $role_id == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}
$output = array();
if(isset($_GET['id']))
{
    $id=$_GET['id'];
    $sql= "SELECT * FROM cmpl WHERE id=".$_GET['id']; 
    
    $xquery = $connect->query($sql);
    $xquery->execute();
    while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
    {
        $output= $xrow;
    }
}
$smt = $connect->prepare("SELECT cmplno from `branch` where id = $branch");

$smt->execute();
$invl = $smt->fetchAll();
?>
</head>
<body style="font-size: 11px;background-color: #fff" >
  
    <div class="container">
      <div class="col-md-12">
        <span style="padding-left: 35%; font-size: 23px; text-align: right;">Compliant Details</span>
                            
                            <span style="padding-left:32%;">
                            <?php

                            include("../header.php");

                            ?></span>
          <hr>
            <div id="error"></div>
            <div id="error0"></div>
            <div id="error1"></div>
            
            <div class="row">
              <div class="col-md-2">
                From Date<input type="text" class="form-control" id="dfrom" name="dfrom"  value="<?php echo date("d-m-Y"); ?>"
                  value="<?php if(isset($_POST['dfrom'])) { echo $_POST['dfrom']; } ?>" onchange="CheckDate();"></div>
              <div class="col-md-2">
                To Date<input type="text" name="dto" class="form-control" id="dto"  value="<?php echo date("d-m-Y"); ?>"value="
                <?php if(isset($_POST['dto'])) { echo $_POST['dfrom']; } ?>" onchange="CheckDate();"></div>
            
              <input type="hidden" id="cid" name="cid" value="<?php echo $cid; ?>">

              <div class="col-md-3">Customer


               <select class="selectpicker form-control" name="custm" data-show-subtext="true" id="custm" data-live-search="true" >
               <option value="">---Select Customer---</option>
                    <?php
                      $sql="SELECT DISTINCT name,lid  FROM `accledger` WHERE branch_id='".$branch."' GROUP BY name ORDER BY name ASC";
                      //echo $sql;
                      $statement = $connect->prepare($sql);
                      if($statement->execute())
                      {
                        $i=0;
                        while($row = $statement->fetch(PDO::FETCH_ASSOC))
                        {
                            
                            if($row['name']!='')
                            {
                              ?>
                              <option value="<?php echo $row['lid']; ?>"><?php echo $row['name']; ?></option>
                              <?php
                            }
                          }
                        }
                     
                      ?>
                </select>
               
              </div>
               <div class="col-md-2"> Case Type
              <select class="form-control" name="e_type" id="e_type">
                   <option value="">---Select Type---</option>
                        <option value="0">Case</option>
                        <option value="1">Closed</option>
                    </select></div>
              <div class="col-md-3"><br><button type="button" class="btn btn-success" id="save" onclick="getsid()">Search...<i class="fa fa-search"></i></button>
                <!--<button type="reset" class="btn btn-warning" id="clear" onClick="window.location.reload();">Clear</button>-->
                <a title="New Compliant?"><a href="index.php" class="btn btn-info">
                       NEW</a></div>

            </div></div>
            <!--<div style="margin-top: 20px; background-color: #fff;" class="col-md-12" id="result">
            </div>-->
      </div>
    </div>
  </form>
  
  <form id="complform">
<div style="margin-top: 20px; clear: both;" class="col-md-12"  id="result">
                <table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped">
          <thead>
          <tr>
                <th style="font-size: 11px; width:6%;">Compliant No.</th>
                <th style="font-size: 11px;">Date</th>
                <th style="font-size: 11px"> Compliant By</th>
                <th style="font-size: 11px"> Customer</th>
                <th style="font-size: 11px">online/offline </th>
                <th style="font-size: 11px">Compliant</th>
                <th style="text-align:right;font-size: 11px">Employee</th>
                <th style="text-align:right;font-size: 11px">Solution</th>
                <th style="text-align:right;font-size: 11px; width: 7%;">Case Type</th>
                <th style="text-align:right;font-size: 11px">Solution Date</th>
                <th style="text-align:right;font-size: 11px">Notes</th>
                <th style="font-size: 11px">Action</th>

            </tr>
            </thead>
           <tr >
                <td><input type="number" name="cmplno" class="form-control"  <?php if($_GET['id']!='') { ?> value="<?php echo $output['id'];?>" <?php  } else { ?> value="<?php echo $invl[0]['cmplno']+1; ?>" <?php } ?> readonly></td>
                <td>
                    <input type="text" class="form-control" id="edt" name="edt" value="<?php if(isset($output['edt'])) { echo date('d-m-Y',strtotime($output['edt'])); } else { echo date('d-m-Y'); }?>">
                <input type="hidden" class="form-control" name="hdnid" id="hdnid" value="<?php if(isset($output['id'])) { echo $output['id']; } else echo "";?>"></td>
                <td><input type="text" class="form-control" name="cmplby" id="cmplby" value="<?php if(isset($output['cmplby'])) { echo $output['cmplby']; }?>"></td>
                <td>
                    <select class="selectpicker form-control" name="customer" data-show-subtext="true" id="customer" data-live-search="true">
                        <option value="">---Select Customer---</option>
                        <?php
                          $sql="SELECT DISTINCT name,lid  FROM `accledger` WHERE branch_id='".$branch."' GROUP BY name ORDER BY name ASC";
                          //echo $sql;
                          $statement = $connect->prepare($sql);
                          if($statement->execute())
                          {
                            $i=0;
                            while($row = $statement->fetch(PDO::FETCH_ASSOC))
                            {
                                
                                if($row['name']!='')
                                {
                                  ?>
                                  <option<?php if(isset($output['customer'])&&$output['customer']==$row['lid']){?> selected="selected" <?php } ?>
                                  value="<?php echo $row['lid']; ?>"><?php echo $row['name']; ?></option>
                                  <?php
                                }
                              }
                            }
                         
                          ?>
                    </select>
                </td>
                <td>
                    <select type="text" class="form-control" name="online_offline" id="online_offline">
                        <option <?php if(isset($output['online_offline'])&&$output['online_offline']=='offline') { ?> selected="selected" <?php } ?> value="offline">Offline</option>
                        <option <?php if(isset($output['online_offline'])&&$output['online_offline']=='online') { ?> selected="selected" <?php } ?> value="online">Online</option>
                    </select>
                   </td>
                <td><input type="text" class="form-control" name="cmpl" id="cmpl" value="<?php if(isset($output['cmpl'])) { echo $output['cmpl']; }?>"></td>
                <td><input type="text" class="form-control" name="emplid" id="emplid" value="<?php if(isset($output['emplid'])) { echo $output['emplid']; }?>"></td>
                <td><input type="text" class="form-control" name="sols" id="sols" value="<?php if(isset($output['sols'])) { echo $output['sols']; }?>"></td>
                <td><select type="text" class="form-control" name="etype" id="etype">
                        <option <?php if(isset($output['etype'])&&$output['etype']=='0') { ?> selected="selected" <?php } ?> value="0">Case</option>
                        <option <?php if(isset($output['etype'])&&$output['etype']=='1') { ?> selected="selected" <?php } ?> value="1">Closed</option>
                    </select>
                </td>
                <td><input type="text" class="form-control" name="solsdt" id="solsdt" value="<?php if(isset($output['solsdt'])) { echo date('d-m-Y',strtotime($output['solsdt'])); }?>"></td>
                <td><textarea type="text" style="height: 34px;" class="form-control" name="lnotes" id="lnotes"><?php if(isset($output['lnotes'])) { echo $output['lnotes']; }?></textarea></td>
                <td  style="text-align:center; width: 8%;">
                    <button type="button" onclick="insertcompliant();" title="Save Compliant?" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-ok" aria-hidden="true"></i></button>
                    <button type="submit"  title="Clear Compliant?" onclick="clearfo();" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-refresh" aria-hidden="true"></i></button>
               <script>
               function load_cust(val)
               {
                    $.ajax({
                       url: '../config/venddisplayfile.php',
                        type: 'POST',
                        data: {userid:val},
                            success: function(data){ 
                                var obj = JSON.parse(data);
                                // console.log(obj);
                                document.getElementById('phno1').value = obj['mobileno'];
                            }
                        });
                   
               }
                function insertcompliant(){
                   $.ajax({
                       url: 'insert.php',
                        type: 'POST',
                        // data: {email: name,custname:custname},
                        data:$("#complform").serialize(),
                            success: function(data){ 
                                var obj = JSON.parse(data);
                                console.log(obj);
                                var pid=obj['id'];
                                if(pid!="")
                                {
                                    alert("Data Updated successfully."); 
                                }
                                else
                                {
                               alert("Data Inserted successfully.");
                                }
                            }
                        });
                }
               </script>
               
               
                </td>		
            </tr>
            
            
        </table>
</form>
<script>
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
   $("#edt").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
  $("#solsdt").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
  


});
</script>

  <script>
  
  $(document).ready(function () {
    $('#dtBasicExample').DataTable();
    $('.dataTables_length').addClass('bs-select');
  });
  function CheckDate(){

    var ddfrom = document.getElementById("dfrom").value;
     var ddto = document.getElementById("dto").value;
    var varDate = new Date(ddfrom); //dd-mm-YYYY
    var today = new Date(ddto);

    if(today < varDate) {
      var btn = document.getElementById("save").disabled = true;
      document.getElementById("error").innerHTML="Invalid date!";
      document.getElementById("error0").innerHTML="";
      document.getElementById("error1").innerHTML="";
    }
    else{
      var btn = document.getElementById("save").disabled = false;
      document.getElementById("error").innerHTML="";
      document.getElementById("error0").innerHTML="";
      document.getElementById("error1").innerHTML="";
    }
  }
  function getsid()
  {
     
    var ddfrom = document.getElementById("dfrom").value;
    var ddto = document.getElementById("dto").value;
    CheckDate(document.getElementById("dto").value);
    
    if(ddfrom===""||ddto===""){
    if(ddfrom===""){
      //var btn = document.getElementById("save").disabled = true;
       document.getElementById("error0").innerHTML="From date Required!";
    }
   if(ddto===""){
      //var btn = document.getElementById("save").disabled = true;
       document.getElementById("error1").innerHTML="To date Required!";
    }
    }
    
    else{
        
    document.getElementById("error0").innerHTML="";
    document.getElementById("error1").innerHTML="";
    var dfrom = new Date(document.getElementById("dfrom").value);
    var fdd = dfrom.getDate();
    var fmm = dfrom.getMonth()+1; //January is 0!
    var fyyyy = dfrom.getFullYear();
    var from=fyyyy+'-'+fmm+'-'+fdd;//alert(dfrom);
    var dto = new Date(ddto);
    var tdd = dto.getDate();
    var tmm = dto.getMonth()+1; //January is 0!
    var tyyyy = dto.getFullYear();
    var to=tyyyy+'-'+tmm+'-'+tdd;
    var custm=document.getElementById("custm").value;
     var e_type = document.getElementById("e_type").value;
   $.ajax({
    url: 'invoiceajax.php',
    type: 'post',
    data: {custm: custm, ddfrom: ddfrom, ddto: ddto,e_type:e_type},
    success: function(response){ 
   // alert(response);
    $('#result').html(response);
    var divName='result';
    var printContents = document.getElementById(divName).innerHTML;
      var originalContents = document.body.innerHTML;
      document.body.innerHTML = printContents;
     // window.print();
      document.body.innerHTML = originalContents;
      //window.location.reload();
    }
  });
 }
    
 }
</script>
 <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <!-- ------- Actived User in chat box------------- -->
<?php 
include('../footer.php');
?>
<!-- ------- End Actived User in chat box------------- -->
</body>
</html>
