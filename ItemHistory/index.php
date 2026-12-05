<html>
<head>
  <title>Item History</title>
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
?>
</head>
<body style="font-size: 11px;background-color: #b1ab7d">


      <?php
      include("../header.php")
      ?>
    <div class="container">
      <div class="col-md-12">
        <h3 style="text-align: center;">Item History</h3>
          <hr>
            <div id="error"></div>
            <div id="error0"></div>
            <div id="error1"></div>
            
            <div class="row">
              <div class="col-md-3 col-md-offset-3">
                From Date<input type="text" class="form-control" id="dfrom" name="dfrom"  value="<?php echo date("d-m-Y"); ?>"
                  value="<?php if(isset($_POST['dfrom'])) { echo $_POST['dfrom']; } ?>" onchange="CheckDate();"></div>
              <div class="col-md-3">
                To Date<input type="text" name="dto" class="form-control" id="dto"  value="<?php echo date("d-m-Y"); ?>"value="
                <?php if(isset($_POST['dto'])) { echo $_POST['dto']; } ?>" onchange="CheckDate();"></div>
            </div><br>
            
              <input type="hidden" id="cid" name="cid" value="<?php echo $cid; ?>">
              <div class="row">
              <div class="col-md-3 col-md-offset-3">Item


               <select class="selectpicker form-control" name="item" data-show-subtext="true" id="item" data-live-search="true">
               <option value="">---Select Item---</option>
                <?php
                  $sql="SELECT DISTINCT name,id  FROM `mst_item` WHERE code!=''  AND branch_id='".$branch."' GROUP BY name ORDER BY name ASC";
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
                          <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                          <?php
                        }
                      }
                    }
                 
                  ?>
                </select>
               
              </div>
              <div class="col-md-4"><br><button type="button" class="btn btn-success" id="save" onclick="getsid()">Preview</button>
              <!--<button type="button" class="btn btn-info" id="export" onclick="Generate()">Export</button>-->
                <button type="reset" class="btn btn-warning" id="clear" onClick="window.location.reload();">Clear</button></div>

            </div></div>
            <div style="margin-top: 20px; background-color: #fff;" class="col-md-12" id="result">
            </div>
      </div>
    </div>
  </form>


<script>
function Generate(){
	var ddfrom = document.getElementById("dfrom").value;
    var ddto = document.getElementById("dto").value;
    var item=document.getElementById("item").value;
	window.open('excel.php?ddfrom='+ddfrom+'&ddto='+ddto+'&item='+item);
}
/*$(function() {
  var currentYear = (new Date).getFullYear();
  var currentMonth = (new Date).getMonth();
  var currentDay = (new Date).getDate();

 $("#dfrom").datepicker({
    minDate: new Date((currentYear - 1), 12, 1),
    dateFormat: 'yy/mm/dd',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
  $("#dto").datepicker({
    minDate: new Date((currentYear - 1), 12, 1),
    dateFormat: 'yy/mm/dd',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
});*/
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
    var item=document.getElementById("item").value;
    //alert(ddto);
   $.ajax({
    url: 'invoiceajax.php',
    type: 'post',
    data: {item: item, ddfrom: ddfrom, ddto: ddto},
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
    window.location.reload();
       }
    }
  });
 }
    
 }
</script>
 <script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <!-- ------- Actived User in chat box------------- -->
<?php include '../footer.php'; ?>
<!-- ------- End Actived User in chat box------------- -->
</body>
</html>
