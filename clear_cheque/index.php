<html>
<head>
  <title>Cheque Clearance</title>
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
      <script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
      <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/css/bootstrap-select.min.css" />
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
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
td,th{
    font-size:11px;
}
td{
padding-left:1px !important;
padding-right:1px !important;
padding: 1px !important;
}
.form-control,.selectpicker {
    height:25px !important;
    font-size: 11px;
}
th{
   padding: 2px !important; 
}
</style>

<?php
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
?>
</head>
<body style="font-size: 11px;background-color: #fff">
<div class="container">
      <div class="col-md-12">
        <span style="padding-left: 40%; font-size: 23px; color: green; text-align: right;">Cheque Clearance</span>
                            
                            <span style="padding-left: 18%;">
                            <?php

                            include("../header.php");

                            ?></span>
            
            <div class="row">
                 <div class="col-md-2">
                 </div>
              <div class="col-md-2">
                From Date<input type="text" class="form-control" id="dfrom" name="dfrom"  value="<?php echo date("d-m-Y"); ?>"
                  value="<?php if(isset($_POST['dfrom'])) { echo $_POST['dfrom']; } ?>" onchange="CheckDate();"></div>
              <div class="col-md-2">
                To Date<input type="text" name="dto" class="form-control" id="dto"  value="<?php echo date("d-m-Y"); ?>"value="
                <?php if(isset($_POST['dto'])) { echo $_POST['dfrom']; } ?>" onchange="CheckDate();">
               
              </div>
               <br>
               <div class="col-md-2">
  <select class="form-control" name="status" id="status">
  	<option value="0">-Select Status-</option>
  	                <?php
                $sql_chqstatus="select * from genopt where glist='ChqStatus'";
$stmt_chqstatus = $connect->prepare($sql_chqstatus);

$stmt_chqstatus->execute();
 while($row_chqstatus = $stmt_chqstatus->fetch(PDO::FETCH_ASSOC))
 {
?>
           <option value="<?php echo $row_chqstatus['gid'] ?>"><?php echo $row_chqstatus['gcap']?></option>
            <?php
          }
            ?>
  </select>
   </div>
 <div class="col-md-3" style="padding-top : 0px;"><button type="button" class="btn btn-success" id="save" onclick="getsid()">Search...<i class="fa fa-search"></i></button>
               </div>

            </div>
            </div>

      </div>
    </div>
  </form>
  <br>
<div id="result"></div>
<script>
$(function() {
  var currentYear = (new Date).getFullYear();
  var currentMonth = (new Date).getMonth();
  var currentDay = (new Date).getDate();

var day = new Date(currentYear, currentMonth, currentDay);
console.log(day); 

var nextDay = new Date(day);
nextDay.setDate(day.getDate()+1);
console.log(nextDay); 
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
   $("#clrdt").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
});
</script>


  <script>
  function getsid()
   {
   var ddfrom = document.getElementById('dfrom').value;
   var ddto =  document.getElementById('dto').value;
   var status =  document.getElementById('status').value;
$.ajax({
    url: 'invoiceajax.php',
    type: 'post',
    data: {ddfrom: ddfrom , ddto: ddto,status:status},
    success: function(response){ 
// alert(response);
$('#result').html(response);
     
    }
  });
   
 }
</script>
 <script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <!-- ------- Actived User in chat box------------- -->
<?php 
include('../footer.php');
?>
<!-- ------- End Actived User in chat box------------- -->
</body>
</html>
