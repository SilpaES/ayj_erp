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
#error,#error0,#error1,#error2{
  color:red;
}
</style>
<style>
#customers {
  font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: brown;
  color: white;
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
#clrdt
{
  line-height: 10px !important;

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


  $ddfrom1 = $_POST['ddfrom'];
$ddfrom2=explode("-",$ddfrom1);
$ddfrom=$ddfrom2[2].'-'.$ddfrom2[1].'-'.$ddfrom2[0];
$ddto1 = $_POST['ddto'];
$ddto2=explode("-",$ddto1 );
$ddto=$ddto2[2].'-'.$ddto2[1].'-'.$ddto2[0];
$status=$_POST['status'];
if($status==0)
{
 $sql="SELECT rcppay.*,l.name as customer,b.name as bank FROM `rcppay` LEFT JOIN accledger l ON rcppay.accid=l.lid LEFT JOIN accledger b ON rcppay.bankid=b.lid WHERE chkdt BETWEEN '".$ddfrom."' AND '".$ddto."' AND brid='".$branch."' AND etype=1 AND rcppay.paymode=59 ORDER BY chkdt DESC";
}
else
{
  $sql="SELECT rcppay.*,l.name as customer,b.name as bank FROM `rcppay` LEFT JOIN accledger l ON rcppay.accid=l.lid LEFT JOIN accledger b ON rcppay.bankid=b.lid WHERE chkdt BETWEEN '".$ddfrom."' AND '".$ddto."' AND brid='".$branch."' AND etype=1 AND chqstatus='$status' AND  rcppay.paymode=59 ORDER BY chkdt DESC";
}
$statement = $connect->prepare($sql);

if($statement->execute())
{
 $count = $statement->rowCount();
?>

</head>
<body style="font-size: 11px;background-color: #fff">
<br><div class="table-responsive container" style="overflow-x: unset;" >
        <table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped" id= "customers">
          <thead>
          <tr>
            <th>SL.No</th>
              <th style="font-size: 11px; width:5%; text-align:center;">Cheque Date</th>
                <th style="font-size: 11px; width:5%;text-align: center;">Entry No.</th>
                <th style="font-size: 11px; width : 20%;text-align: center;">Customer</th>
        <th style="font-size: 11px; width : 7%; text-align: right;">Doc. Amount</th>
        <th style="font-size: 11px; width : 7%;text-align: right;">Receipt Amount</th>
        <th style="font-size: 11px; width : 7%;text-align: right;">Balance</th>
        <th style="font-size: 11px; width : 20%;text-align: center;">Bank Details</th>
                <th style="font-size: 11px;text-align: center;">Status</th>

            </tr>
          </thead>
          <tbody>

            <?php 

$i=0;
while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {
    if($count>0){
    $i++;
 if($row['chqstatus']==0)
 {
  $color="black";
 }
 else if($row['chqstatus']==1)
 {
$color="green";
 }
 else if($row['chqstatus']==2)
 {
$color="#808000";
 }
 else if($row['chqstatus']==3)
 {
$color="red";
 }
 else if($row['chqstatus']==4)
 {
$color="#FF4500";
 }
 else if($row['chqstatus']==5)
 {
$color="blue";
 }
 else
 {
$color="#FF1493";
 }
  ?>
           <tr>
                <td style="font-size: 11px;color: <?php echo $color; ?>"><?php echo $i ?></td>
               <td style="font-size: 11px;color: <?php echo $color; ?>"><?php echo date("d/m/Y", strtotime($row['chkdt'])) ?></td>
                 <td style="font-size: 11px;text-align:center; color: <?php echo $color; ?>"><?php echo $row['entno']?></td>
                 <td style="font-size: 11px; text-transform: capitalize;color: <?php echo $color; ?>">
                  <?php echo "<b>".$row['customer']."</b><br>".$row['narr']?></td>
             <td style="text-align:right; font-size: 11px; color: <?php echo $color; ?>"><?php echo $row['docamt']?></td>
             <td style="text-align:right; font-size: 11px;color: <?php echo $color; ?>"><?php echo $row['ramt']?></td>
             <td style="text-align:right; font-size: 11px;color: <?php echo $color; ?>"><?php echo $row['balamt']?></td>
             <td style="font-size: 11px;text-align: center;color: <?php echo $color; ?>;"> <?php echo "Cheque No :<b>".$row['chkno']."</b><br>Acc No :<b>".$row['bankacno']."</b><br>Bank Name :<b>".$row['bank']."</b><br>Bank Branch :<b>".$row['bankbr']."</b><br>IFSC :<b>".$row['bankbrIFSC']?></b></td>
            <td style="color:<?php echo $color; ?>">
<select  name="status1" id="status1<?php echo $i; ?>">
                <?php
              $month = date('m');
              $day = date('d');
              $year = date('Y');
              $today = $day . '-' . $month . '-' . $year;
                $sql_chqstatus="select * from genopt where glist='ChqStatus'";
$stmt_chqstatus = $connect->prepare($sql_chqstatus);

$stmt_chqstatus->execute();
 while($row_chqstatus = $stmt_chqstatus->fetch(PDO::FETCH_ASSOC))
 {
?>
<option  <?php if(isset($row['chqstatus'])&&$row['chqstatus']==$row_chqstatus['gid']){?> selected="selected" <?php } ?> value="<?php echo $row_chqstatus['gid'] ?>"><?php echo $row_chqstatus['gcap']?></option>
            <?php
          }
            ?>
  </select>

<input type="date" id="clrdt<?php echo $i; ?>" name="clrdate" value="<?php echo $row['clrdt'] ?>" style="line-height: 20px;">
<textarea name="chqnotes" id="chqnotes<?php echo $i; ?>" placeholder="Remarks on Cheque"><?php echo $row['chqnotes']?></textarea>         
<button type="submit" class="btn btn-primary btn-xs" id="okk" name="okk" onclick="change_chqstatus(<?php echo $row['Id'] ?>,<?php echo $i ?>)"> OK</button>
            </td>   
            </tr>
           
          </tbody>
         <?php
        }
      }}
if($count==0) 
{
echo '<tr><td colspan="14" style="text-align:center">No Data Found..</td></tr>';
}
      ?>
          </tbody>
        </table>


      </div>


</body>
<script type="text/javascript">

function change_chqstatus(id,i)
{
  var status1 =  document.getElementById("status1"+i).value;
  var clrdt = document.getElementById("clrdt"+i).value;
  var chqnotes = document.getElementById("chqnotes"+i).value;
    $.ajax({
    url: 'change_chqstatus.php',
    type: 'POST',
    data: {id:id,status1:status1,clrdt:clrdt,chqnotes:chqnotes},
    success: function(data){
     alert(data);
  getsid();
        }
    });
}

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
