<html>
<head>
  <title>CashBook</title>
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
  <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
  <style>
body {font-family: Arial, Helvetica, sans-serif;}
#error,#error0,#error1,#error2{
  color:red;
}
</style>
 

<?php 
session_start();
include('../config/database_connection.php');
include('../config/functions.php');
  $cust="";
  $cid="";

   // ---------update by jesna 26-10-22-------

   $branch=0;
  $role_id=$_SESSION['role_id'];
 if( $role_id == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}

  // ------------------------------------
?>
</head>
<body style="font-size: 11px;background-color: #b1ab7d">


      


    <div class="container">
      <div class="col-md-12">
        <h3 style="text-align: center;"> CashBook</h3>
          <hr>
            <div id="error"></div>
            <div id="error0"></div>
            <div id="error1"></div>
        
              <div class="row"><form action="daybook_summary.php" method="post">
              <div class="col-md-3 col-md-offset-1">


                            <input type="text" class="form-control" id="dfrom" name="dfrom"  value="<?php echo date("d-m-Y"); ?>"
                  value="<?php if(isset($_POST['dfrom'])) { echo $_POST['dfrom']; } ?>" onchange="CheckDate();">
                </div>
                  <div class="col-md-3">
                   <input type="text" class="form-control" id="dto" name="dto"  value="<?php echo date("d-m-Y"); ?>"
                  value="<?php if(isset($_POST['dto'])) { echo $_POST['dto']; } ?>" >
               
              </div>
              <div class="col-md-4">
                 <button type="button" class="btn btn-success" id="save" onclick="getsid()">Search...<i class="fa fa-search"></i></button>


                <button type="submit" class="btn btn-success"  onclick="PrintDiv()">Print</button>
                <button type="reset" class="btn btn-warning" id="clear" onClick="window.location.reload();">Clear</button></div>

            </div></div>

             <!-- ---------Update by jesna-------------------- -->
             <input type="hidden" name="branch_id" class="form-control" id="branch_id"  value="<?php echo $branch ?>" >
            <!-- ---------------------------------------------------- -->
            <div style="margin-top: 20px; background-color: #fff;" class="col-md-12" id="result">
            </div>

            </div>
      </div>
    </div>
  </form>


<script>
$(function() {
  var currentYear = (new Date).getFullYear();
  var currentMonth = (new Date).getMonth();
  var currentDay = (new Date).getDate();

  $("#dfrom").datepicker({
    minDate: new Date((currentYear - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
  $("#dto").datepicker({
    minDate: new Date((currentYear - 1), 12, 1),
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
     // var ddto = document.getElementById("dto").value;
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
    // alert("fgf");
    var ddfrom = document.getElementById("dfrom").value;
   
    // CheckDate(document.getElementById("dto").value);
    if(ddfrom===""){
    // if(ddfrom===""){
      //var btn = document.getElementById("save").disabled = true;
       document.getElementById("error0").innerHTML="From date Required!";
    // }
   // if(ddto===""){
      //var btn = document.getElementById("save").disabled = true;
       // document.getElementById("error1").innerHTML="To date Required!";
    // }
    }
    
    else{
      // alert("hi");
    document.getElementById("error0").innerHTML="";
    document.getElementById("error1").innerHTML="";
    var dfrom = document.getElementById("dfrom").value;
    // var fdd = dfrom.getDate();
    // var fmm = dfrom.getMonth()+1; //January is 0!
    // var fyyyy = dfrom.getFullYear();
    // var from=fyyyy+'-'+fmm+'-'+fdd;
    var dto =document.getElementById("dto").value;
    //alert(dfrom);
    // var dto = new Date(ddto);
    // var tdd = dto.getDate();
    // var tmm = dto.getMonth()+1; //January is 0!
    // var tyyyy = dto.getFullYear();
    // var to=tyyyy+'-'+tmm+'-'+tdd;
    // var party=document.getElementById("party").value;

    var branch=document.getElementById("branch_id").value;
    var urlp= 'daybook_summary.php';

   $.ajax({
    url: urlp,
    type: 'post',
    data: {ddfrom: dfrom, ddto: dto},
    success: function(response){ 
   // alert(response);
   if(response==0){
           alert("No data found!");
           //window.location.reload();
       }
       else{
         $('#result').html(response);
       }
    }
  });
 }
 }

   function PrintDiv() 
{    
  // var divToPrint = document.getElementById('result');
  // var popupWin = window.open();
  // popupWin.document.open();
  // popupWin.document.write('<html><body onload="window.print(),self.close();">' + divToPrint.innerHTML);
  // popupWin.document.close();
  var divName='result';
    var printContents = document.getElementById(divName).innerHTML;
      var originalContents = document.body.innerHTML;
      document.body.innerHTML = printContents;
      window.print();
      document.body.innerHTML = originalContents;
      window.location.reload();
}
</script>
 <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <!-- ------- Actived User in chat box------------- -->
<?php 
// include '../footer.php'; 
?>
<!-- ------- End Actived User in chat box------------- -->
<?php include '../footer.php'; ?>
</body>
</html>
