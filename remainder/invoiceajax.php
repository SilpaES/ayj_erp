<html>
<head>
  <title>Item details</title>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.11.2/jquery-ui.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>
<link rel="stylesheet" href="bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="custom-style.css"> 
<!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">-->
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
<script src="../dist/datatable/jquery.dataTables.min.js"></script>
    <script src="../dist/datatable/angular-datatables.min.js"></script>
    <script src="../dist/datatable/bootstrap.min.js"></script>
    <link rel="stylesheet" href="../dist/datatable/bootstrap.min.css">
    <link rel="stylesheet" href="../dist/datatable/datatables.bootstrap.css">
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
     <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
  <script type="text/javaScript">
/*$(document).ready(function(){
$('#result').tablePaginate({navigateType:'full',recordPerPage:2});
});*/
</script>
<script src="../config/paginator.js"></script>

   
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
$rlist=$_POST['rlist'];
$status=$_POST['status'];
$r=0;
$r=$_POST['r'];

$id = $_POST['id'];

$td= date("m/d/Y");

?>

<?php
if($r==1)
{
   $sql="SELECT r.Id, r.rdt, r.remfrom, r.remlist, r.rstatus, r.fdt, r.cdt, r.qid, r.enqid, r.fdet, e.enqno, q.entno,n.entno FROM `remindr` r 
    LEFT JOIN enq e ON r.enqid=e.id LEFT JOIN quot q ON r.qid=q.id LEFT JOIN inw n ON r.inwid=n.id WHERE r.rdt BETWEEN '$ddfrom' AND '$ddto' OR e.enqno like '%$id%' OR q.entno like '%$id%' OR n.entno like '%$id%' AND r.rstatus='$status' ORDER BY r.Id DESC";
}
else
{
if($rlist==''){
    $sql="SELECT r.Id, r.rdt, r.remfrom, r.remlist, r.rstatus, r.fdt, r.cdt, r.qid, r.enqid, r.fdet, e.enqno, q.entno,n.entno FROM `remindr` r 
    LEFT JOIN enq e ON r.enqid=e.id LEFT JOIN quot q ON r.qid=q.id LEFT JOIN inw n ON r.inwid=n.id WHERE r.rdt BETWEEN '$ddfrom' AND '$ddto' AND r.rstatus='$status' ORDER BY r.Id DESC";
}
else{
    $sql="SELECT r.Id, r.rdt, r.remfrom, r.remlist, r.rstatus, r.fdt, r.cdt, r.qid, r.enqid, r.fdet, e.enqno, q.entno,n.entno FROM `remindr` r 
    LEFT JOIN enq e ON r.enqid=e.id LEFT JOIN quot q ON r.qid=q.id LEFT JOIN inw n ON r.inwid=n.id WHERE r.rdt BETWEEN '$ddfrom' AND '$ddto'  OR r.remlist='$rlist' AND r.rstatus='$status' ORDER BY r.Id DESC ";
}
}
// echo $sql;
// exit();

$statement = $connect->prepare($sql);

if($statement->execute())
{
 $count = $statement->rowCount();



?>   
<table id="table-demo" class="table table-striped table-bordered" cellspacing="0" width="100%" >
          <thead>
          <tr>
                <th style="font-size: 11px; text-align:center;">Date</th>
                <th style="font-size: 11px;">From</th>
                <th style="font-size: 11px;">Entry No.</th>
                <th style="font-size: 11px;">List</th>
                <th style="font-size: 11px; text-align:center;">Status</th>
                <th style="font-size: 11px; text-align:center;">Follow up date</th>
                <th style="font-size: 11px;">Follow up details</th>
                <th style="font-size: 11px;">Action</th>

            </tr>
            </thead>    
        

    <?php 
    if($count>0){
    $i=0;
    while($row = $statement->fetch(PDO::FETCH_ASSOC))
    {
        $i++;
        $enqno=$row['entno'];
        if($enqno==''){
            $enqno=$row['enqno'];
        }
        $smt = $connect->prepare("select id, gid, gcap from  genopt WHERE glist='ENQSTATUS' AND gid='".$row['rstatus']."'");
        $smt->execute();
        $enqstatus= $smt->fetch(PDO::FETCH_ASSOC);
        ?>
           <tr>
                <td style="text-align:center;">
                  <a title="Edit Remainder?" href="index.php?id=<?php echo $row['Id']?>" class="btn btn-warning btn-xs">
                    <i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></a>

                   &nbsp;&nbsp;&nbsp;

                    <?php echo date('d-m-Y', strtotime($row['rdt'])); ?></td>

                <td><?php echo $row['remfrom'] ?></td>
                <td><?php echo $enqno; ?></td>
                <td><?php echo $row['remlist'] ?></td>
                <td style="text-align:center;"><?php echo $enqstatus['gcap']; ?></td>
                <td style="text-align:center;"><?php $fdte=date('d-m-Y', strtotime($row['fdt']));
                if($row['rstatus']=='2'){ echo $fdte; }?></td>
                <td><?php echo $row['fdet']?></td>
                <td style="text-align:center; width: 8%; padding-top: 6px;">
                  
                    <?php 
                    if( $role_id == 1)
                    {
                      ?>
                    <a title="Delete Remainder?" onclick="removerem(<?php echo $row['Id']?>);" class="btn btn-danger btn-xs">
                       <i class="glyphicon glyphicon-remove" aria-hidden="true"></i></a>
                       <?php 
                     }
                     else
                     {
                      ?>
                       <a title="Delete Remainder?" onclick="" class="btn btn-danger btn-xs">
                       <i class="glyphicon glyphicon-remove" aria-hidden="true"></i></a>
                       <?php
                     }
                     ?>

                       <input type="hidden" name="hdnrid" id="hdnrid" value="<?php echo $row['Id']; ?>">
                       <script>
                        function removerem(id){
                            //var id = document.getElementById("hdnrid").value;
                            //alert(id);
                            var r = confirm("Are you sure want to delete this remainder?");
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
                       </script>
                </td>		
            </tr>
            
            <!--onclick="sprint(<?php //echo $row['id']?>);">-->
          
          <!-- The Modal -->

          <?php
        }
      }}
if($count==0) 
{
echo '<tr><td colspan="12" style="text-align:center">No Data Found..</td></tr>';
}
?>
</table>


  <script>
  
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
 $('#table-demo').paging({limit:5});
 $('#table-demo').paging({
limit: 5,
rowDisplayStyle: 'block',
activePage: 0,
rows: []
});


 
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
