<html>
<head>
  <title>Reminder</title>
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
    $sql= "SELECT r.Id, r.rdt, r.remfrom, r.remlist, r.rstatus, r.fdt, r.cdt, r.qid, r.enqid,r.inwid,r.fdet, e.enqno, q.entno,n.entno FROM `remindr` r 
    LEFT JOIN enq e ON r.enqid=e.id LEFT JOIN quot q ON r.qid=q.id LEFT JOIN inw n ON r.inwid=n.id LEFT JOIN sal s ON r.salid=s.id WHERE r.Id=".$_GET['id']; 
   //ho $sql; 
    $xquery = $connect->query($sql);
    $xquery->execute();
    while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
    {
        $output= $xrow;
    }
}
$smt = $connect->prepare("select id, gid, gcap from  genopt where glist='ENQSTATUS'");
$smt->execute();
$enqstatus= $smt->fetchAll();
?>
</head>



<body style="font-size: 11px;background-color: #fff" >




    <div class="container">
      <div class="col-md-12">
        <span style="padding-left: 40%; font-size: 20px; text-align: right;">Reminder</span>
                            
                            <span style="padding-left:35%;">
                            <?php

                            include("../header.php");

                            ?></span>
          <hr>
            <div id="error"></div>
            <div id="error0"></div>
            <div id="error1"></div>
    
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
                        <?php foreach($enqstatus as $en): ?>
                        <option value=
    
                        <?= $en['gid']; ?>>
                        <?= $en['gcap']; ?>
                      </option>
                    <?php endforeach; ?>
                    </select>
               
              </div>
             
              
              <div class="col-md-3" style="padding-top : 11px;"><button type="button" class="btn btn-success" id="save" onclick="getsid()">Search...<i class="fa fa-search"></i></button>
                <!--<button type="reset" class="btn btn-warning" id="clear" onClick="window.location.reload();">Clear</button>-->
                <a title="New Reminder?"><a href="index.php" class="btn btn-info">
                       NEW</a></div>

            </div>
            <!--<div style="margin-top: 20px; background-color: #fff;" class="col-md-12" id="result">
            </div>-->
            </div>

      </div>
    </div>
  </form>
  <br>
   <div class="container">
      <div class="col-md-12">
        <div class="row">
     <div class="col-md-2"></div> 
      <div class="col-md-2">
                <input type="hidden" id="cid" name="cid" value="<?php echo $cid; ?>">

               <select class="selectpicker form-control" name="rlist" data-show-subtext="true" id="rlist" data-live-search="true">
               <option value="">---Select Reminder---</option>
                    <?php
                      $sql="SELECT DISTINCT remlist FROM `remindr` ORDER BY `remindr`.`remlist` DESC";
                      //echo $sql;
                      $statement = $connect->prepare($sql);
                      if($statement->execute())
                      {
                        $i=0;
                        while($row = $statement->fetch(PDO::FETCH_ASSOC))
                        {
                            
                            if($row['remlist']!='')
                            {
                              ?>
                              <option value="<?php echo $row['remlist']; ?>"><?php echo $row['remlist']; ?></option>
                              <?php
                            }
                          }
                        }
                     
                      ?>
                </select>
               
              </div>    
 <div class="col-md-2">
               <input type="text" class="form-control" id="srch_keyword" name="dfrom" placeholder="Search Entry No." onkeyup="keyword_search(this.value)"></div>
             </div>
           </div>
         </div>             
           </div>
         </div>
</div>
 <!-- <div id="dd"></div>-->
  <form id="rmform">
<div style="margin-top: 20px; clear: both;" class="col-md-12"  id="result">
                <table id="dtBasicExample" dt-options="vm.dtOptions" class="table table-bordered table-striped">
          <thead>
          <tr>
                <th style="font-size: 11px; width:8%; text-align:center;">Date</th>
                <th style="font-size: 11px; width:9%;">From</th>
                <th style="font-size: 11px; width:7%;">Entry No.</th>
                <th style="font-size: 11px; width : 20%;">List</th>
                <th style="font-size: 11px; width:12%; text-align:center;">Status</th>
                <th id="fth" style="font-size: 11px; display : none; text-align:center;" <?php if(isset($output['rstatus'])&&($output['rstatus']!=2)){ ?> style="display : block"; <?php }  else { ?> style="display : none"; <?php } ?>>Follow up date</th>
                <th style="font-size: 11px; width : 27%;">Follow up details</th>
                <th style="font-size: 11px">Action</th>

            </tr>
            </thead>
           <tr>
                <td>
                    <input type="text"  class="form-control" id="rdt" name="rdt" value="<?php if(isset($output['rdt'])) { echo date('d-m-Y',strtotime($output['rdt'])); } else { echo date('d-m-Y'); }?>">

                <input type="hidden" class="form-control" name="hdnid" id="hdnid" value="<?php if(isset($output['Id'])) { echo $output['Id']; } else echo "";?>">

                </td>

                <td>
                	<select class="form-control" name="remfrom" id="remfrom" onchange="Entrydet(this.value);">
                        <option value="">Select</option>
                        <option <?php if(isset($output['remfrom'])&&$output['remfrom']=='ENQ') { ?> selected="selected" <?php } ?> 
                        <?php if(isset($_GET['value'])&&$_GET['value']=='ENQ') { ?> selected="selected" <?php } ?> value="ENQ">Enquiry</option>

                        <option <?php if(isset($output['remfrom'])&&$output['remfrom']=='QTN') { ?> selected="selected" <?php } ?> 
                        <?php if(isset($_GET['value'])&&$_GET['value']=='QTN') { ?> selected="selected" <?php } ?> value="QTN">Quotation</option>

                        <option <?php if(isset($output['remfrom'])&&$output['remfrom']=='INW') { ?> selected="selected" <?php } ?> 
                        <?php if(isset($_GET['value'])&&$_GET['value']=='INW') { ?> selected="selected" <?php } ?> value="INW">Inward</option>

                        <option <?php if(isset($output['remfrom'])&&$output['remfrom']=='SALES') { ?> selected="selected" <?php } ?> 
                        <?php if(isset($_GET['value'])&&$_GET['value']=='SALES') { ?> selected="selected" <?php } ?> value="SALES">SALES</option>
                    </select>
                </td>

                <td>
                    <select name="entid" id="entid" class="form-control txtborder" onchange="rList(this.value);">
                   <option value="">Select</option>
                <?php
                if(isset($_GET['value'])&&($_GET['value']=='ENQ')) {
                    $sqlc="SELECT DISTINCT enqno,id  FROM `enq` where brid='".$branch."' ORDER BY id DESC";
                    $statementc = $connect->query($sqlc);
                    $statementc->execute();
                    while($rowc=$statementc->fetch(PDO::FETCH_ASSOC))
                    {
                            ?> 
                            <option value="<?php echo $rowc['id']; ?>"><?php echo $rowc['enqno'];  ?></option>
                            <?php
                    }
                }
                elseif(isset($_GET['value'])&&($_GET['value']=='QTN')) {
                    $sqlc="SELECT DISTINCT entno,id  FROM `quot` where brid='".$branch."' ORDER BY id DESC";
                    $statementc = $connect->query($sqlc);
                    $statementc->execute();
                    while($rowc=$statementc->fetch(PDO::FETCH_ASSOC))
                    {
                            ?> 
                            <option value="<?php echo $rowc['id']; ?>"><?php echo $rowc['entno'];  ?></option>
                            <?php
                    }
                }
                 elseif(isset($_GET['value'])&&($_GET['value']=='INW')) {
                    $sqlc="SELECT DISTINCT entno,id  FROM `inw` where brid='".$branch."' ORDER BY id DESC";
                    $statementc = $connect->query($sqlc);
                    $statementc->execute();
                    while($rowc=$statementc->fetch(PDO::FETCH_ASSOC))
                    {
                            ?> 
                            <option value="<?php echo $rowc['id']; ?>"><?php echo $rowc['entno'];  ?></option>
                            <?php
                    }
                }
                elseif(isset($_GET['value'])&&($_GET['value']=='SALES')) {
                    $sqlc="SELECT DISTINCT entno,id  FROM `sal` where brid='".$branch."' ORDER BY id DESC";
                    $statementc = $connect->query($sqlc);
                    $statementc->execute();
                    while($rowc=$statementc->fetch(PDO::FETCH_ASSOC))
                    {
                            ?> 
                            <option value="<?php echo $rowc['id']; ?>"><?php echo $rowc['entno'];  ?></option>
                            <?php
                    }
                }
               
                ?>
                </select>
                </td>
                <td>
                    <textarea type="text" style="resize: none;" readonly style="height: 34px;" class="form-control" name="remlist" id="remlist"><?php if(isset($output['remlist'])) { echo $output['remlist']; }?></textarea>
                    </td>
                    
                    <td>
                      <select type="text" class="form-control" name="rstatus" id="rstatus" onchange="getfdate(this.value);">
                        <?php foreach($enqstatus as $en): ?>
                        <option <?php if(isset($output['rstatus'])&&$output['rstatus']==$en['gid']){?> selected="selected" <?php } ?> value=
    
                        <?= $en['gid']; ?>>
                        <?= $en['gcap']; ?>
                      </option>
                    <?php endforeach; ?>
                    </select>
                </td>
                <td id="ftd" style="display : none;"<?php if($output['rstatus']!=2){?> style="display : block"; <?php } else { ?> style="display : none"; <?php } ?>><input type="text" class="form-control" name="fdt" id="fdt" value="<?php if(isset($output['fdt'])) { echo date('d-m-Y',strtotime($output['fdt']));}
                else { echo date('d-m-Y', strtotime(' +1 day')); }?>"></td>





                
                <td>
                    <textarea type="text" style="height: 34px;" class="form-control" name="fdet" id="fdet"><?php if(isset($output['fdet'])) { echo $output['fdet']; }?></textarea>
                </td>
                <td  style="text-align:center; width: 8%; padding-top: 6px;">
                    <button type="button" onclick="insertremainder();" title="Save Compliant?" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-ok" aria-hidden="true"></i></button>
                    <button type="submit"  title="Clear Reminder?" onclick="clearfo();" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-refresh" aria-hidden="true"></i></button>
               <script>
               function getfdate(fstat){
                    var x = document.getElementById("fth");
                    var y = document.getElementById("ftd");
                    //alert(fstat);
                    if(fstat=='2'){
                        x.style.display = "block";
                        y.style.display = "block";
                    }
                    else{
                        x.style.display = "none";
                        y.style.display = "none";
                    }
                }
                function insertremainder(){
                    
                   $.ajax({
                       url: 'insert.php',
                        type: 'POST',
                        data:$("#rmform").serialize(),
                            success: function(data){ 
                                alert("Data saved successfully.");
                                //alert(data);
                                //var text=document.getElementById
                                //document.getElementById("text").value = data;

                                //$('#dd').html(data);
                            }
                        });
                }
                function Entrydet(value){
                    if(value!=''){
                        window.location.href="index.php?value="+value;
                    }
                    else{
                        window.location.href="index.php";
                    }
                }
                function rList(id){
                    var type = document.getElementById("remfrom").value;
                    //alert(id);
                    $.ajax({
                        url: 'getrlist.php',
                        type: 'POST',
                        data: {type : type, id : id},
                        success: function(data){ 
                            //alert(data);
                            document.getElementById("remlist").value=data;
                        }
                    });
                }
               </script>
               
               
                </td>		
            </tr>
            
            
        </table>
</form>
<script>
function removerem(id){
    //var id = document.getElementById("hdnrid").value;
    //alert(id);
    var r = confirm("Are you sure want to delete this reminder?");
    if (r == true) {
     $.ajax({
    url: 'remove.php',
    type: 'post',
    data: {id: id},
    success: function(response){ 
        window.location.reload();
        /*if(response==1){
            alert("Record Deleted Successfully");
        }*/
    }
    });
    }
}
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
   $("#rdt").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
  $("#fdt").datepicker({
    minDate: new Date(nextDay),
    dateFormat: 'dd-mm-yy'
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
  //To Search By Keyword
  function keyword_search(id)
  {
   
    var r = 1;
$.ajax({
    url: 'invoiceajax.php',
    type: 'post',
    data: {id: id,r: r},
    success: function(response){ 
    $('#result').html(response);
    var divName='result';
    var printContents = document.getElementById(divName).innerHTML;
      var originalContents = document.body.innerHTML;
      document.body.innerHTML = printContents;
     // window.print();
      document.body.innerHTML = originalContents;    
    }
    });
    }
  
  function getsid()
  {
     
    var ddfrom = document.getElementById("dfrom").value;
    var ddto = document.getElementById("dto").value;
    var status = document.getElementById("status").value;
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
    var rlist=document.getElementById("rlist").value;
    //alert(ddto);
   $.ajax({
    url: 'invoiceajax.php',
    type: 'post',
    data: {rlist: rlist, ddfrom: ddfrom, ddto: ddto, status: status},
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
