<html>
<head>
<title>Compliant</title>
<link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<link rel="stylesheet" type="text/css" href="custom-style.css">
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
<script src="../dist/datatable/jquery.dataTables.min.js"></script>
<script src="../dist/datatable/angular-datatables.min.js"></script>
<script src="../dist/datatable/bootstrap.min.js"></script>
<link rel="stylesheet" href="../dist/datatable/bootstrap.min.css">
<link rel="stylesheet" href="../dist/datatable/datatables.bootstrap.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/css/bootstrap-select.min.css" />
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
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
</style>
 

<?php
//$computerId = $_SERVER['HTTP_USER_AGENT'].$_SERVER['LOCAL_ADDR'].$_SERVER['LOCAL_PORT'].$_SERVER['REMOTE_ADDR'];
//echo $computerId;
session_start();
include('../config/database_connection.php');
include('../config/functions.php');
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
?>
</head>
<body style="font-size: 11px;">
    <form id="complform">
        <div class="container">
        <div class="col-md-12">
        <h3 style="text-align: center;">Compliant</h3>
        <hr>
            <div id="error"></div>
            <div id="error0"></div>
            <div id="error1"></div>
            <div id="ddd"></div>
            <div class="row">
                <div class="col-md-3">
                From Date<input type="text" class="form-control" id="dfrom" name="dfrom"  value="<?php echo date("d-m-Y"); ?>"
                  value="<?php if(isset($_POST['dfrom'])) { echo $_POST['dfrom']; } ?>" onchange="CheckDate();">
                </div>
                <div class="col-md-3">
                To Date<input type="text" name="dto" class="form-control" id="dto"  value="<?php echo date("d-m-Y"); ?>"value="
                <?php if(isset($_POST['dto'])) { echo $_POST['dfrom']; } ?>" onchange="CheckDate();">
                </div>
            
                <input type="hidden" id="cid" name="cid" value="<?php echo $cid; ?>">
                <div class="col-md-3">Customer


                <select class="selectpicker form-control" name="cust" data-show-subtext="true" id="cust" data-live-search="true">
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
              <div class="col-md-3"><br><button type="button" class="btn btn-success" id="save" onclick="getsid()">Search...<i class="fa fa-search"></i></button>
                <button type="reset" class="btn btn-warning" id="clear" onClick="window.location.reload();">Clear</button></div>
            </div></div>
            </div><br>
            <div style="margin-top: 20px; clear: both;" class="col-md-12">
                <table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped" >
          <thead>
          <tr>
                <th style="font-size: 11px; width:6%;">Compl.No.</th>
                <th style="font-size: 11px;">Date</th>
                <th style="font-size: 11px"> Compl.By</th>
                <th style="font-size: 11px"> Customer</th>
                <th style="font-size: 11px">Phno. </th>
                <th style="font-size: 11px">Cmpl</th>
                <th style="text-align:right;font-size: 11px">Employee</th>
                <th style="text-align:right;font-size: 11px">Sols</th>
                <th style="text-align:right;font-size: 11px; width: 7%;">Etype</th>
                <th style="text-align:right;font-size: 11px">Solution date</th>
                <th style="text-align:right;font-size: 11px">lnotes</th>
                <th style="font-size: 11px">Action</th>

            </tr>
          </thead>

          
           <tr>
                <td><input type="number" class="form-control" value="101" readonly></td>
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
                <td><input type="number" class="form-control" name="phno1" id="phno1" value="<?php if(isset($output['phno1'])) { echo $output['phno1']; }?>"></td>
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
                   function insert(){
                       alert();
                   }
               </script>
               
               
                </td>		
            </tr>
            <tbody id="result"></tbody>
            
        </table>
</div>
</form>
<div id="ddd"></div>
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
  function insertcompliant(){
      alert();
      $.ajax({
   url: 'insert.php',
    type: 'POST',
    data: {email: name,custname:custname},
    //data:$("#complform").serialize(),
        success: function(data){ 
            //alert(data);
            $('#ddd').html(data);
            //var obj = JSON.parse(data);
           // var pid=obj['id'];
        }
    });
  }
  
function clearfo()
{ 
    document.getElementById("complform").reset();
}
function edit(id){ 
    if(id!=''){
        window.location.href="index.php?id="+id;
    }
    else{
        window.location.href="index.php";
    }
}
function delete(id){
    var r = confirm("Are you sure want to delete this Complaint?");
    if (r == true) {
     $.ajax({
    url: 'removedel.php',
    type: 'post',
    data: {id: id},
    success: function(response){ 
        if(response==1){
            alert("Record Deleted Successfully");
            document.forms["complform"].reset();
        }
   
        
}
});
}
else{
           // alert("Record Not Deleted!");
            
    }
}

  
  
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
    var cust=document.getElementById("cust").value;
    //alert(ddto);
   $.ajax({
    url: 'invoiceajax.php',
    type: 'post',
    data: {cust: cust, ddfrom: ddfrom, ddto: ddto},
    success: function(response){ 
   // alert(response);
    $('#result').html(response);
    var divName='result';
    var printContents = document.getElementById(divName).innerHTML;
      var originalContents = document.body.innerHTML;
      document.body.innerHTML = printContents;
      //window.print();
      document.body.innerHTML = originalContents;
      //window.location.reload();
    }
  });
 }
    
 }
</script>
 <script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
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
