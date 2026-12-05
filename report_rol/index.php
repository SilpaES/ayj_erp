<?php
    session_start();
    if(empty($_SESSION['username'])) {
   header('Location:login.php');
    }
    ?>
    <html>
<head>
  <title>ROL Report</title>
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
  <style>
body {font-family: Arial, Helvetica, sans-serif;}
#error,#error0,#error1,#error2{
  color:red;
}
 input[type=text] {
  width: 100%;
  padding: 12px 20px;
  margin: 8px 0;
  box-sizing: border-box;
  border: none;
  background-color: skyblue;
  color: white;
}
</style>
 

<?php
include('../config/database_connection.php');
include('../config/functions.php');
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
?>
</head>
<body>


      

<form action="invoiceajax.php" method="post">

    <div class="container">
       <div class="col-md-4" style="float: right;">
          
        <?php
        include("../header.php");
        ?>
      </div>
        <h3 style="text-align: center;">Re-Ordered Level Report</h3>
          <hr>
            <div id="error"></div>
            <div id="error0"></div>
            <div id="error1"></div>
            
            <div class="row">
          <div class="col-md-2"> </div>
              <div class="col-md-3">
               <input type="text" name="min" id="min" class="form-control" value="0" placeholder="Enter ROL">
             </div>
             <div class="col-md-1">
               <button type="button" class="btn btn-success" onclick="min_report(1)">Search <i class="fa fa-search"></i></button></div>
               <div class="col-md-4">
              <button type="button" class="btn btn-primary" onclick="min_report(2)">Print <i class="fa fa-print"></i></button>
                <button type="submit" class="btn btn-danger" name="export">Export <i class="fa fa-file-excel-o"></i></button>
                
              </div>

            </div>
            <div style="margin-top: 20px; background-color: #fff;" class="col-md-12 text-center" id="result">

            </div>
      </div>
  </form>


<script>

$(function() {
  $.ajax({
    url: 'invoiceajax.php',
    type: 'post',
   
    success: function(response){ 
    //alert(response);
    if(response==0){
           alert("No data found!");
           //window.location.reload();
       }
       else{
    $('#result').html(response);
    }
    }
  });
});
function min_report(value)
{
  var min = document.getElementById("min").value;
  if(value==1)
  {
  $.ajax({
    url: 'invoiceajax.php',
    type: 'post',
   data:{min:min},
    success: function(response){ 
    //alert(response);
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
else if(value==2)
{
  $.ajax({
    url: 'print.php',
    type: 'post',
   data:{min:min},
    success: function(response){ 
    //alert(response);
    if(response==0){
           alert("No data found!");
           //window.location.reload();
       }
       else{
    $('#result').html(response);
    var divName='result';
    var printContents = document.getElementById(divName).innerHTML;
      var originalContents = document.body.innerHTML;
      document.body.innerHTML = printContents;
      window.print();
      document.body.innerHTML = originalContents; 
    }
    }
  });
}
}
function PrintDiv() 
{    
  var divToPrint = document.getElementById('result');
  var popupWin = window.open();
  popupWin.document.open();
  popupWin.document.write('<html><style type="text/css">table, th, td { font-size: 10px !important;}</style><body onload="window.print(),self.close();">' + divToPrint.innerHTML);
  popupWin.document.close();
}
</script>
 <script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <!-- ------- Actived User in chat box------------- -->
<?php include '../footer.php' ?>

<!-- ------- End Actived User in chat box------------- -->
</body>
</html>
