<html>
<head>
  <title>Item details</title>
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
session_start();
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

<?php
include('../config/database_connection.php');
$ddfrom1 = $_POST['ddfrom'];
$ddfrom2=explode("-",$ddfrom1);
$ddfrom=$ddfrom2[2].'-'.$ddfrom2[1].'-'.$ddfrom2[0];
$ddto1 = $_POST['ddto'];
$ddto2=explode("-",$ddto1 );
$ddto=$ddto2[2].'-'.$ddto2[1].'-'.$ddto2[0];
$cust=$_POST['cust'];
$e_type=$_POST['e_type'];
$td= date("m/d/Y");

?>

<?php
if($cust==''){
    if($e_type=='')
    {
     $sql="SELECT s.`id`, s.`edt`, s.`cmplby`, s.`customer`, s.`online_offline`, s.`cmpl`, s.`emplid`, s.`sols`, s.`etype`, s.`solsdt`, s.`intialdt`, s.`lnotes`, c.name
    FROM `cmpl` s LEFT JOIN accledger c ON s.customer=c.lid WHERE edt BETWEEN '$ddfrom' AND '$ddto' 
     ORDER BY id DESC";
    }
    else
    {
         $sql="SELECT s.`id`, s.`edt`, s.`cmplby`, s.`customer`, s.`online_offline`, s.`cmpl`, s.`emplid`, s.`sols`, s.`etype`, s.`solsdt`, s.`intialdt`, s.`lnotes`, c.name
    FROM `cmpl` s LEFT JOIN accledger c ON s.customer=c.lid WHERE (edt BETWEEN '$ddfrom' AND '$ddto') AND etype='$e_type'
     ORDER BY id DESC"; 
    }
   
}
else{
     if($e_type=='')
    {
       $sql="SELECT s.`id`, s.`edt`, s.`cmplby`, s.`customer`, s.`online_offline`, s.`cmpl`, s.`emplid`, s.`sols`, s.`etype`, s.`solsdt`, s.`intialdt`, s.`lnotes`, c.name
    FROM `cmpl` s LEFT JOIN accledger c ON s.customer=c.lid WHERE edt BETWEEN '$ddfrom' AND '$ddto' 
     AND s.customer= '$cust' ORDER BY id DESC";  
    }
    else
    {
         $sql="SELECT s.`id`, s.`edt`, s.`cmplby`, s.`customer`, s.`online_offline`, s.`cmpl`, s.`emplid`, s.`sols`, s.`etype`, s.`solsdt`, s.`intialdt`, s.`lnotes`, c.name
    FROM `cmpl` s LEFT JOIN accledger c ON s.customer=c.lid WHERE (edt BETWEEN '$ddfrom' AND '$ddto') 
     AND s.customer= '$cust' AND etype='$e_type' ORDER BY id DESC";
    }
    
}


$statement = $connect->prepare($sql);

if($statement->execute())
{
 $count = $statement->rowCount();



?>   

 <table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped" id="result">
          <thead>
          <tr>
                <th style="font-size: 11px;">No.</th>
                 <th style="font-size: 11px;">CaseType</th>
                <th style="font-size: 11px; width:15px">Date</th>
                <th style="font-size: 11px"> Compl.By</th>
                <th style="font-size: 11px"> Customer</th>
                <th style="font-size: 11px">online_offline </th>
                <th style="font-size: 11px">Complaint</th>
                <th style="text-align:right;font-size: 11px">Employee</th>
                <th style="font-size: 11px">Solution</th>
               
                <th style="font-size: 11px">Soln.date</th>
                <th style="font-size: 11px">Notes</th>
                <th style="font-size: 11px">Action</th>

            </tr>
            </thead>    
        

            <?php 
if($count>0){
$i=0;
            while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {
    $i++;
    ?>
           <tr>
                <td style="font-size: 10px;"><?php echo $row['id'] ?></td>
                 <td style="font-size: 12px;"><?php if($row['etype']=='0') { echo "<span style='color:red;'>Case</span>"; } if($row['etype']=='1') { echo "Close";  } ?></td>
                <td style="font-size: 10px;"><?php echo date('d-m-Y', strtotime($row['edt'])); ?></td>
                <td style="font-size: 10px;"><?php echo $row['cmplby'] ?></td>
                <td style="font-size: 10px;"><?php echo $row['name'] ?></td>
                <td style="font-size: 10px;"><?php echo $row['online_offline'] ?></td>
                <td style="font-size: 12px;"><?php echo $row['cmpl']?></td>
                <td style="font-size: 10px;"><?php echo $row['emplid']?></td>
                <td style="font-size: 12px;"><?php echo $row['sols']?></td>
               
                <td style="font-size: 10px;"><?php echo date('d-m-Y', strtotime($row['solsdt'])); ?></td>
                <td style="font-size: 10px;"><?php echo $row['lnotes'] ?></td>
	            <td  style="text-align:center; width: 8%;">
	               <?php  if($row['etype']=='1') { ?>
                   <a title="Edit Compliant?"><a href="index.php?id=<?php echo $row['id']?>" class="btn btn-warning btn-xs" >
                       <i class="glyphicon glyphicon-pencil" aria-hidden="true" ></i></a>
                    </a>
                    <a title="Delete Compliant?"><a href="remove.php?id=<?php echo $row['id']?>" class="btn btn-danger btn-xs" >
                       <i class="glyphicon glyphicon-remove" aria-hidden="true"></i></a>
                    </a>
                    <?php
	               }
	               else
	               {
	                   ?>
	                  <a title="Edit Compliant?"><a href="index.php?id=<?php echo $row['id']?>" class="btn btn-warning btn-xs">
                       <i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></a>
                    </a>
                    <a title="Delete Compliant?"><a href="remove.php?id=<?php echo $row['id']?>" class="btn btn-danger btn-xs">
                       <i class="glyphicon glyphicon-remove" aria-hidden="true"></i></a>
                    </a> 
	                   <?php
	               }
	               ?>
                </td>		
            </tr>
          
          <!-- The Modal -->

          <?php
        }
      }}
if($count==0) 
{
echo '<tr><td colspan="12" style="text-align:center">No Data Found..</td></tr>';
}
?>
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
    //alert(ddto);
   $.ajax({
    url: 'invoiceajax.php',
    type: 'post',
    data: {custm: custm, ddfrom: ddfrom, ddto: ddto},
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