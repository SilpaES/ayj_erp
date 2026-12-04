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

if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {
    ?><script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
   //header('Location:../login.php');
   exit;
}


?>
<html>
<head>
  <title>Bank Book</title>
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

/*@media print {
    #result {
        padding-left: 6%;
    }*/
 
</style>
 

<?php 
if(!isset($_SESSION)) 
    { 
        session_start(); 
    } 
// session_start();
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

include('../config/database_connection.php');
include('../config/functions.php');
  $cust="";
  $cid="";
?>
</head>
<body style="font-size: 11px;background-color: #b1ab7d">


      


    <div class="container">
      <div class="col-md-12">
        <h3 style="text-align: center;"> Bank Book</h3>
          <hr>
            <div id="error"></div>
            <div id="error0"></div>
            <div id="error1"></div>
        
              <div class="row">
              <div class="col-md-3 col-md-offset-1">

<form action="daybook_summary.php" method="post">
                           <input type="text" class="form-control" id="dfrom" name="dfrom"  value="<?php echo date("d-m-Y"); ?>"
                  value="<?php if(isset($_POST['dfrom'])) { echo $_POST['dfrom']; } ?>" onchange="CheckDate();">
                </div>
                  <div class="col-md-3">
                   <input type="text" class="form-control" id="dto" name="dto"  value="<?php echo date("d-m-Y"); ?>"
                  value="<?php if(isset($_POST['dto'])) { echo $_POST['dto']; } ?>" >
               
              </div>
  <div class="col-md-3">
  
               <select class="form-control" id="acc" name="acc"  style="margin-left: -18px;width:120%;text-align: center;" required="">
                      <?php
                      $smt1 = $connect->prepare("select lid , name from  accledger WHERE accgroupid=5 AND branch_id='$branch'");
            $smt1->execute();
            $acc = $smt1->fetchAll();
            ?>
             <option value="0"> Select</option>
                       <?php foreach($acc  as $e): ?>
                        <option value=<?= $e['lid']; ?>>
                        <?= $e['name']; ?>
                      </option>
                    <?php endforeach; ?>
                    </select>
                  </div>
               <div class="col-md-4"><br> <button type="button" class="btn btn-success" id="save" onclick="getsid()">Search...<i class="fa fa-search"></i></button>
                
                <button type="reset" class="btn btn-primary" onclick="PrintDiv()">Print <i class="fa fa-print"></i></button>
                <button type="reset" class="btn btn-warning" id="clear" onClick="window.location.reload();">Clear</button></div>

            </div></div>
            <div style="margin-top: 20px; background-color: #fff;" class="col-md-12" id="result">
            </div>
      </div>
    </div>
    <input type="hidden" id="brid" name="brid" value="<?php echo $branch; ?>">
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
   
   
   
    if(ddfrom===""){
      //var btn = document.getElementById("save").disabled = true;
       document.getElementById("error0").innerHTML="From date Required!";
    }
   
    
    
    else{
    document.getElementById("error0").innerHTML="";
    document.getElementById("error1").innerHTML="";
    var dfrom = document.getElementById("dfrom").value;
    var dto = document.getElementById("dto").value;
    // var fdd = dfrom.getDate();
    // var fmm = dfrom.getMonth()+1; //January is 0!
    // var fyyyy = dfrom.getFullYear();
    // var from=fyyyy+'-'+fmm+'-'+fdd;
    //alert(dfrom);
  
    var acc=document.getElementById("acc").value;
    var url="";    

      url='daybook_summary.php';
      // alert(url);
   $.ajax({
    url: url,
    type: 'post',
    data: {dfrom: dfrom,dto:dto,acc,acc},
    success: function(response){ 
   console.log(response);
    $('#result').html(response);
    }
    
  });
 }
 }
 function PrintDiv() 
{    
  //Get the print button and put it into a variable
   var printButton = document.getElementById("printpagebutton");
  //Set the print button visibility to 'hidden' 
  printButton.style.visibility = 'hidden';
  var divToPrint = document.getElementById('result');
  var popupWin = window.open();
  popupWin.document.open();
  popupWin.document.write('<html><body onload="window.print(),self.close();" style="margin-left:6%;margin-right:6%">' + divToPrint.innerHTML);
  popupWin.document.close();
}
</script>
 <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <!-- ------- Actived User in chat box------------- -->
<?php 
// include '../footer.php'; 
?>
<!-- ------- End Actived User in chat box------------- -->
</body>
<?php include("../footer.php"); ?>
</html>
