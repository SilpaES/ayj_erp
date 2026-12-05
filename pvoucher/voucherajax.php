<?php
  session_start();
  $role_id=$_SESSION['role_id'];
include('../config/database_connection.php');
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
$searchby=$_POST['searchby'];
$searchby_value=$_POST['searchby_value'];

if($searchby=='1')
{
$search='entno'; //Invoice Number
}

if(!empty($searchby_value))
{
  if($searchby=='2')
  {
    $con=" AND(IFNULL(l.name ,e.ename) LIKE '%$searchby_value%')";
  }
  else
  {
$con=" AND($search LIKE '%$searchby_value%')";
}
}
else if(empty($searchby_value))
{
$con=" ";

}

$td= date("m/d/Y");

?>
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
  background-color: #556B2F;
  color: white;
}
</style>                            
<script>
$(document).ready(function() {
    $('#customers').DataTable();
} );

</script>
<?php
  $sql="SELECT rcppay.*,IFNULL(l.name ,e.ename) AS customer,b.name as bank,p.gcap as paymode FROM `rcppay` LEFT JOIN accledger l ON rcppay.accid=l.lid LEFT JOIN emp e ON rcppay.empid=e.emp_id LEFT JOIN accledger b ON rcppay.lid=b.lid LEFT JOIN genopt p ON rcppay.paymode=p.id WHERE (edate BETWEEN '$ddfrom' AND '$ddto' ". $con." ) AND rcppay.brid='".$branch."' AND etype=2 ORDER BY edate DESC,entno DESC";
$statement = $connect->prepare($sql);

if($statement->execute())
{
 $count = $statement->rowCount();
?>
<br><div class="table-responsive container" style="overflow-x: unset;" >
     
     
        <table class="table table-bordered table-striped" id= "customers">
          <thead>
          <tr>
               <th style="font-size: 11px; text-align: center;">Sl.No </th>
               <th style="font-size: 11px;width:100px;text-align:center;">Date</th>
              
              <th style="font-size: 11px;text-align: center;"> Payment No.</th>
              <th style="font-size: 11px; text-align: center;"> Customer </th>
              <th style="font-size: 11px; text-align: center;"> Narration</th>
              <th style="font-size: 11px;text-align:right;"> Doc. Amount</th>
              <th style="font-size: 11px;text-align:right;">Pay.Amount</th>
              <th style="font-size: 11px;text-align: center;">Paymode</th>
              <th style="font-size: 11px;text-align: center;">Ledger</th>
              <th style="font-size: 11px;text-align: center;">Status</th>
                  <th style="font-size: 11px;text-align: center;" >Action</th>
 </tr>
          </thead>
         

            <?php 
if($count>0){
$i=0;
$netamt = 0;
            while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {
    $i++;

  ?>
           <tbody> <tr>
                <td style="font-size: 11px;text-align: center;"><?php echo $i ?></td>
               <td style="font-size: 11px;text-align: center;"><?php echo date("d-m-Y", strtotime($row['edate'])) ?></td>
                 <td style="font-size: 11px; text-align: center;"><?php echo $row['entno']?></td>
               <td style="font-size: 11px;text-align: center;"><?php echo $row['customer']?></td>
               <td style="font-size: 11px; text-transform: capitalize;"><?php echo $row['narr']?></td>
               <td style="font-size: 11px;text-align:right;"><?php echo $row['docamt']?></td>
             <td style="text-align:right; font-size: 11px"><?php echo $row['pamt']?></td>
             <td style="font-size: 11px;text-align: center;"><?php echo $row['paymode']?></td>
             <td style="font-size: 11px;text-align: center;"><?php echo $row['bank']?></td>
             <?php 
             $sql_status="select * from genopt WHERE gid='".$row['chqstatus']."' AND glist='ChqStatus'";
             $stmt_status=$connect->prepare($sql_status);
             $stmt_status->execute();
             $row_status = $stmt_status->fetch(PDO::FETCH_ASSOC);
             ?>
              <td style="font-size: 11px"><?php echo $row_status['gcap']?></td>
           	<td>
           		<button type="button" onclick="sprint(<?php echo $row['Id']?>)" class="btn btn-primary btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true" title="Print Payment"></i></button>
              <button type="button" onclick="update(<?php echo $row['Id']?>)" class="btn btn-warning btn-xs" title="Update Payment"> <i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button>
               <a href="ajax_upload.php?id=<?php echo $row['Id']?>" target="_blank"><button type="button" onclick="view_attachment()" class="btn btn-info btn-xs" title="View Attachment"> <i class="glyphicon glyphicon-paperclip" aria-hidden="true"></i></button></a>
              <?php if($role_id == 1)
                    {
                      ?>
                <button type="button" onclick="r_delete(<?php echo $row['Id']; ?>);" class="btn btn-danger btn-xs" title="Delete Payment" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button>
                <?php 
                  }
                ?>
           	</td>		
            </tr>
           
           </tbody>
         <?php
         $netamt= $netamt+$row['pamt'];
        }
         echo "<tr><td colspan='6' align='right'>Tot. Pay.Amount</td><td  align='right'>". $netamt ."</td><td colspan='4'></td></tr>";
      }}

      ?>
         
        </table>
        <!-- ---------------------pagination ---------------- -->


      </div>


       <style>

/* The Modal (background) */
.modal {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: -80px; /* Location of the box */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content */
.modal-content {
  background-color: #fefefe;
  margin: 20px;
  /*padding: 20px;*/
  border: 1px solid #888;
  width: 30%;
  font-size: 14px;
  float: center;
}

.printclass{
  padding-left: 50px;
}

/* The Close Button */
.close {
  color: #aaaaaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
  padding: 10px;
}

.close:hover,
.close:focus {
  color: #000;
  text-decoration: none;
  cursor: pointer;
}
h3{
  text-align: center;
}
#ok{

  float:center;
  margin-bottom:20px;
  margin-left:55%;
}
</style>
<!--pop up--> <!-- Modal content -->
<!-- <div id="attach_Modal" class="modals">
 
  <div class="modal-contents" style="max-width: 70%; ">
     <span class="close" name="close" onclick="javascript:document.getElementById('attach_Modal').style.display = 'none';">&times;</span>
    <h3>Attachments</h3>
    <input type="hidden" id="id_number">
<table>
  <tr>
    <td>

<div id="att1" style="display: none">
  <input type="file" name="attachment1" id="attachment1">
<button type="button" class="btn btn-warning btn-sm"onclick="attachment_view(1)"><i class="glyphicon glyphicon-upload" aria-hidden="true" ></i></button>
</div>
<span id="file1"></span>
<button type="button" class="btn btn-warning btn-sm"onclick="attachment_view(1)"><i class="glyphicon glyphicon-edit" aria-hidden="true" ></i></button>
<button type="button" class="btn btn-info btn-sm"onclick="attachment_view(1)"><i class="glyphicon glyphicon-eye-open" aria-hidden="true" ></i></button>
<button type="button" class="btn btn-danger btn-sm" onclick="attachment_view(10)"><i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button>
</td></tr>
<tr><td>
<span id="file2"></span>
<button type="button" class="btn btn-warning btn-sm"onclick="attachment_view(1)"><i class="glyphicon glyphicon-upload" aria-hidden="true" ></i></button>
<button type="button" class="btn btn-info btn-sm" onclick="attachment_view(2)"><i class="glyphicon glyphicon-eye-open" aria-hidden="true"></i></button>
<button type="button" class="btn btn-danger btn-sm" onclick="attachment_view(20)"><i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button>
</td></tr>
<tr><td>
<span id="file3"></span>
<button type="button" class="btn btn-warning btn-sm"onclick="attachment_view(1)"><i class="glyphicon glyphicon-upload" aria-hidden="true" ></i></button>
<button type="button" class="btn btn-info btn-sm" onclick="attachment_view(3)"><i class="glyphicon glyphicon-eye-open" aria-hidden="true"></i></button>
<button type="button" class="btn btn-danger btn-sm" onclick="attachment_view(30)"><i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button>
</td></tr>
</table>

 </div>
</div> -->
<!-- End Attachment popup -->

<!--pop up-->
<div id="osModal" class="modals">
  <!-- Modal content -->
  <div class="modal-contents" style="max-width: 70%;">
     <span class="close" name="close" onclick="javascript:document.getElementById('osModal').style.display = 'none';">&times;</span>

   <form method="post" action="" id="f1" name="f1">
  <center> 
      <table style="border-radius: 10%;
  border: 2px solid #73AD21; width:100%;">
    <tr>
    <th colspan="3">
          <h3 style="text-align: center;"><b>Payment voucher</b></h3>
        </th>
      </tr>
      <tr>
        <td>
         <img src="../uploads/logo.png"  width="180px"> 
       </td>
       <td></td>
<?php 
$query_com = "SELECT * FROM `company` WHERE id='".$_SESSION['company']."'";
$statement_company = $connect->prepare($query_com);
$statement_company->execute();
 $row_com = $statement_company->fetch(PDO::FETCH_ASSOC);

$query_branch = "SELECT * FROM `branch` WHERE id='".$branch."'";
$statement_branch = $connect->prepare($query_branch );
$statement_branch ->execute();
$row_branch = $statement_branch ->fetch(PDO::FETCH_ASSOC);
?>
    <td><?php echo $row_com['name']; echo "<br>"; echo $row_branch['name']." Branch"; echo "<br>"; echo $row_branch['email']; echo "<br>"; echo "Mob.No:".$row_branch['tel'];?> 
         </td>
</tr>
         <tr><td> <hr style="border: solid 1px;"></td><td> <hr style="border: solid 1px;"></td><td> <hr style="border: solid 1px;"></td></tr>

           <tr><td>  <span style="padding-top: 8px; font-weight: bold;">Entry No&nbsp;:</span>
           	<input type="text" id="id" name="id" style="display: none">
           	<input type="text" id="salid" name="salid" style="display: none">
        <input type="text" name="recno1" id="recno1" class="text-line" style="width: 40%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;text-align: center" >
        </td>
        <td>
        </td>
         <td>
            <span style="padding-top: 8px; font-weight: bold;">Date&nbsp;:</span>
           
            <input type="text" name="date1" id="date1" class="text-line"  style="width: 75%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;text-align: center;  ">
           </td></tr>
         <tr><td>
           <span style="padding-top: 8px; font-weight: bold;">Type&nbsp;:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
      
            <input type="text" name="role1" id="role1" class="text-line"  style="width: 70%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;" readonly="readonly">
        </td>
        <td>&nbsp;</td>
       <td>
            <b> To&nbsp;:</b>
           
           <input type="text" name="recfrom" id="recfrom"  style="width: 87%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;" onclick="myfunction()"> 
           <input type="text" id="recfromid" name="recfromid" style="display: none">
          <?php
            $smt1 = $connect->prepare("SELECT *  from emp ORDER BY ename ASC");
            $smt1->execute();

            $smt2 = $connect->prepare("SELECT * from accledger where lid>200 AND (branch_id=$branch or branch_id=0) ORDER BY name ASC");
            $smt2->execute();
            $smt3 = $connect->prepare("SELECT * from accledger where lid<=200 AND (branch_id=$branch or branch_id=0) ORDER BY name ASC");
            $smt3->execute();


            ?>
           <div id="acc">
            <select class="form-control" name="apaidto1" id="accounts1" style="width: 87%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
              <option value="">--- Choose Name ---</option>
              <?php
              while($emp3 = $smt3->fetch(PDO::FETCH_ASSOC))
              {
                ?>

                <option value="<?php echo $emp3['lid']?>"><?php echo $emp3['name'];?></option>
                <?php
              }
              ?>
            </select>
            </div>
            <div id="cust">
            <select class="form-control"name="cpaidto1" id="customer1" style="width: 87%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
              <option value="">--- Choose Name ---</option>
              <?php
              while($emp2 = $smt2->fetch(PDO::FETCH_ASSOC))
              {
                ?>

                <option value="<?php echo $emp2['lid']?>"><?php echo $emp2['name'];?></option>
                <?php
              }
              ?>
            </select>
            </div>
            <div id="emp">
            <select class="form-control" name="epaidto1" id="employee1" style="width:87%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
              <option value="">--- Choose Name ---</option>
              <?php
              while($emp1 = $smt1->fetch(PDO::FETCH_ASSOC))
              {
                ?>

                <option value="<?php echo $emp1['emp_id'];?>"><?php echo $emp1['ename'];?></option>
                <?php
              }
              ?>
            </select>
</div>


         </td></tr>
    <tr>
           <td> <span style="padding-top: 8px; font-weight: bold;">Ledger&nbsp;:</span>
            <input type="text" id="recfrom1id" name="recfrom1id" style="display: none">
            <input type="text" name="recfrom1" id="recfrom1" class="text-line"  style="width: 70%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;" readonly="readonly" onclick="load_ledger()">
           <?php
            $smt4 = $connect->prepare("SELECT * from accledger where (lid<=200 OR accgroupid=5) AND (branch_id=$branch or branch_id=0) ORDER BY name ASC");
            $smt4->execute();
            ?> 
            <select class="form-control" selected="seleceted" name="ledger" id="ledger" style="width: 70%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
              <option value="">--- Choose Name ---</option>
              <?php
              while($emp4 = $smt4->fetch(PDO::FETCH_ASSOC))
              {
                ?>

                <option value="<?php echo $emp4['lid']?>"><?php echo $emp4['name'];?></option>
                <?php
              }
              ?>
            </select>
          </td>
           <td> <span style="padding-top: 8px; font-weight: bold;">PayType&nbsp;:</span>
           <?php
            $smt4 = $connect->prepare("SELECT * from genopt where glist='PAYMODE'");
            $smt4->execute();
            ?> 
            <select class="selectpicker form-control" data-show-subtext="true" data-live-search="true" name="paymode1" id="paymode1" style="width: 90%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;" onchange="load_Bank(this.value)">
             
              <?php
              while($emp4 = $smt4->fetch(PDO::FETCH_ASSOC))
              {
                ?>

                <option value="<?php echo $emp4['id']?>"><?php echo $emp4['gcap'];?></option>
                <?php
              }
              ?>
            </select>
      
          </td>
          <td> <span style="padding-top: 8px; font-weight: bold;">Amount&nbsp;:</span><br>
      
          <p style="font-size:40px">&nbsp;&nbsp;&nbsp;&#8377;</p> 
          <input type="text" name="bal" id="bal" style="display: none">
          <input type="text" name="amount" id="amount" style="display: none">
        <input type="text" name="amt1" id="amt1" class="form-control" required style="display: block;width: 65%;height: 34px;padding: 6px 12px;font-size: 24px;line-height: 1.42857143;color: brown;background-color: #fff;background-image: none;border: 1px solid #ccc;border-radius: 4px; text-align:right;margin-left: 100px; margin-top: -50px;" onkeyup="Max_Amount(this.value)">
      
     
           
          </td>

     </tr>
     <tr><td>&nbsp;<td><td>&nbsp;</td>&nbsp;</tr>
     <tr><td colspan="3">
       <span style="padding-top: 8px; font-weight: bold;">Narration&nbsp;:
      
      
          <textarea class="text-line" rows="1" name="narration1" id="narration1"  style="width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px; text-transform: capitalize;" required></textarea></span>
       </td>

     
        </tr>
        <br>
      </table>

        <table style="border: 2px solid brown; width:100%;" id="Bank_Details">
        <div class="toggle" style="background-color:brown;">

        	<tr>
    <th colspan="3">
          <center><h4 style="text-align: center; background-color: #66FFFF;
  width: 200px;
  border: 5px solid green; border-radius: 20%" id="bank_head"><b>Bank Details</b></h4></center>
        </th>
      </tr>
      <tr><td>
           <span style="padding-top: 8px; font-weight: bold;">Cheque Date&nbsp;:</span>
         
         <input type="text" name="c_date" id="c_date1" class="form-control" required style="width: 100%;background-color: transparent;color: red;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
  </td>
         <td>
             <span style="padding-top: 8px; font-weight: bold;">Cheque No&nbsp;:</span>
        <input type="text" name="c_no" id="c_no1" class="form-control" required style="width: 100%;background-color: transparent;color: red;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
    </td>
          <td>
             <span style="padding-top: 8px; font-weight: bold;">Bank&nbsp;:</span>
          
         <select name="c_bank" id="c_bank1" class="form-control">
         <option value="0">---Choose Your Bank--- </option>
 <?php
  $query = "SELECT * FROM `accledger` where accgroupid=5 ORDER BY name Asc";

$statement = $connect->prepare($query);

if($statement->execute())

{

  while($row = $statement->fetch(PDO::FETCH_ASSOC))

  {?>

    <option value="<?php echo $row['lid']; ?>"><?php echo $row['name']; ?></option>

<?php }

}
?>
 </select>
   </td>
          </tr>
          <tr>
            <td>
      <span style="padding-top: 8px; font-weight: bold;">A/c No&nbsp;:</span>
         
          
         <input type="text" name="c_acno" id="c_acno1" class="form-control" required style="width: 100%;background-color: transparent;color: red;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
         </td>
         <td>
            <span style="padding-top: 8px; font-weight: bold;">Branch&nbsp;:</span>
         
        <input type="text" name="c_branch" id="c_branch1" class="form-control" required style="width: 100%;background-color: transparent;color: red;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
    </td>
    <td>
    <span style="padding-top: 8px; font-weight: bold;">IFSC&nbsp;:</span>
         
       <input type="text" name="c_ifsc" id="c_ifsc1" class="form-control" required style="width: 100%;background-color: transparent;color: red;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px #f00;padding: 3px 10px;">
   </td></tr>
   <tr><td>&nbsp;<td><td>&nbsp;</td>&nbsp;</tr>

        </div>
        
</table>

      <br>
        <div class="row">
            <div class="col-md-4">
            </div>
          <div class="col-md-8" align="right">
            <input type="submit" value="Update" class="btn btn-success" name="save1" id="save1">
           <!--  <input type="button" value="Print" class="btn btn-primary" name="print1" id="print1"> -->
            <input type="button" value="Close" class="btn btn-danger" onclick="javascript:document.getElementById('osModal').style.display = 'none';" id="close1">
          
          </div>
        </div>
      </form>

 </div>
</div>
<!--End Of Receipt voucher popup-->

<script>

$(document).on('keyup',function(e){
  
  if(e.keyCode==115){

   sprint();
  }

});
function sprint(id)
{
  printWindow = window.open('print.php?id='+id, '_blank');
  printWindow.print(); 
}
function update(value)
{
  var modal = document.getElementById('osModal');
  modal.style.display = "block";
  $.ajax({
    url: 'select.php',
    type: 'post',
    data: {invid: value,no:0},
    success: function(response){ 
     var obj = JSON.parse(response);
     console.log(obj);
      var dt = obj['dt'];
     var dt1 = dt.split("-");
     dt=dt1[2]+"-"+dt1[1]+"-"+dt1[0];
if(obj['purid']>0)
{
     var min = obj['edate'];
     var res = min.split("-");
     min=res[2]+"-"+res[1]+"-"+res[0];

     var max = obj['chkdt'];
     var res1 = max.split("-");
     max=res1[2]+"-"+res1[1]+"-"+res1[0];

     $("#date1").datepicker({
      dateFormat: 'dd-mm-yy',
      minDate: min,
      maxDate: max,
    });
var amount=parseInt(obj['netamt']-obj['totamt']);
document.getElementById('bal').value = amount;
 }
 else
 {
 	document.getElementById('bal').value = "";
 }
 
document.getElementById("emp").style.display = "none";
document.getElementById("cust").style.display = "none";
document.getElementById("acc").style.display = "none";
document.getElementById('ledger').style.display="none";
document.getElementById('recfrom').style.display="block";
document.getElementById('recfrom1').style.display="block";

document.getElementById('id').value = obj['id'];
document.getElementById('recno1').value = obj['entno'];
document.getElementById('salid').value = obj['salid'];
document.getElementById('date1').value = dt;
document.getElementById('amount').value = obj['pamt'];
document.getElementById('amt1').value = obj['pamt'];

document.getElementById('paymode1').selectedIndex = obj['i'];
document.getElementById('narration1').value = obj['narr'];
if(obj['i']=='1')
{
document.getElementById("Bank_Details").style.display="none";
document.getElementById('c_date1').value="";
document.getElementById('c_no1').value="";
document.getElementById('c_bank1').value="";
document.getElementById('c_branch1').value="";
document.getElementById('c_acno1').value="";
document.getElementById('c_ifsc1').value="";

document.getElementById('c_date1').disabled="true";
document.getElementById('c_no1').disabled="true";
document.getElementById('c_bank1').disabled="true";
document.getElementById('c_branch1').disabled="true";
document.getElementById('c_acno1').disabled="true";
document.getElementById('c_ifsc1').disabled="true";
}
else
{
document.getElementById('c_date1').value = obj['chkdt'];
document.getElementById('c_no1').value = obj['chkno'];
document.getElementById('c_bank1').value = obj['bankid'];
document.getElementById('c_branch1').value = obj['bankbr'];
document.getElementById('c_acno1').value = obj['bankacno'];
document.getElementById('c_ifsc1').value = obj['bankbrIFSC'];
}
document.getElementById('recfrom1').value = obj['ledgername'];
document.getElementById('recfrom1id').value = obj['lid'];
if(obj['accid']!=0)
{
if(obj['accid']<=200)
{
  document.getElementById('role1').value = "Accounts";
}
else
{
document.getElementById('role1').value = "Customer";
}
}
else if(obj['empid']!=0)
{
  document.getElementById('role1').value = "Employee";
}
if(obj['customer']!=null)
{
  document.getElementById('recfromid').value = obj['accid'];
document.getElementById('recfrom').value = obj['customer'];
}
else
{
 document.getElementById('recfromid').value = obj['empid'];
 document.getElementById('recfrom').value = obj['ename']; 
}


}
});  
  }
//   function view_attachment(value)
// {
//   var modal = document.getElementById('attach_Modal');
//   modal.style.display = "block";
//   $.ajax({
//     url: 'select.php',
//     type: 'post',
//     data: {invid: value,no:1},
//     success: function(response){ 
//     var object = JSON.parse(response);
// if(object['attachment1']=="")
// {

// }
//     $('#file1').html(object['attachment1']);
//     $('#file2').html(object['attachment2']);
//     $('#file3').html(object['attachment3']);
//     document.getElementById('id_number').value= object['id'];
//     }
//       });  
//   }
// function attachment_view(value)
// {
// if(value==1)
// {
//   var file1 =  $('#file1').html();
//    window.open("../uploads/"+file1);
// }
// if(value==2)
// {
//   var file2 =  $('#file2').html();
//    window.open("../uploads/"+file2);
// }
// if(value==3)
// {
//   var file3 =  $('#file3').html();
//    window.open("../uploads/"+file3);
// }
// if(value==10 OR value==20 OR value==30)
// {
//   $.ajax({
//     url: 'delete.php',
//     type: 'POST',
//     data: {id:id,value:value},
//     success: function(data){
//     window.location.href="index.php";
//     alert("Attachment removed");
//         }
//     });
// }
// }
  function load_Bank(value)
  {
  	if(value==59)
  	{
 $('#Bank_Details').show().find("table#Bank_Details").slideDown();
 document.getElementById('c_date1').disabled=false;
document.getElementById('c_no1').disabled=false;
document.getElementById('c_bank1').disabled=false;
document.getElementById('c_branch1').disabled=false;
document.getElementById('c_acno1').disabled=false;
document.getElementById('c_ifsc1').disabled=false;
  	}
  	else
  	{
 document.getElementById('c_date1').value="";
document.getElementById('c_no1').value="";
document.getElementById('c_bank1').value="";
document.getElementById('c_branch1').value="";
document.getElementById('c_acno1').value="";
document.getElementById('c_ifsc1').value="";

document.getElementById('c_date1').disabled="true";
document.getElementById('c_no1').disabled="true";
document.getElementById('c_bank1').disabled="true";
document.getElementById('c_branch1').disabled="true";
document.getElementById('c_acno1').disabled="true";
document.getElementById('c_ifsc1').disabled="true";
  }
}
   function myfunction()
      {
        var value = document.getElementById("role1").value;
        if(value=="Accounts")
        {
            document.getElementById("recfrom").style.display = "none";
          document.getElementById("emp").style.display = "none";
           document.getElementById("cust").style.display = "none";
          document.getElementById("acc").style.display = "block";
        }
        if(value=="Customer")
        {
           document.getElementById("recfrom").style.display = "none";
           document.getElementById("acc").style.display = "none";
          document.getElementById("emp").style.display = "none";
          document.getElementById("cust").style.display = "block";
        }
        if(value=="Employee")
        {
           document.getElementById("recfrom").style.display = "none";
           document.getElementById("acc").style.display = "none";
          document.getElementById("cust").style.display = "none"  
          document.getElementById("emp").style.display = "block";

        }
      }
      function load_ledger()
      {
        document.getElementById("recfrom1").style.display = "none";
        document.getElementById("ledger").style.display = "block";
      }
function Max_Amount(value)
{
var balance = document.getElementById("bal").value;
var amount = document.getElementById("amount").value;
if(balance!='')
{
	var new_amount = parseInt(amount)+parseInt(balance);
	if(value>new_amount)
	{
		document.getElementById("amt1").value=new_amount;
	}
}

}

$(document).on('click', '#save1', function(){
var id = document.getElementById('id').value; 
var recno1 = document.getElementById('recno1').value;
var salid = document.getElementById('salid').value;
var date1 = document.getElementById('date1').value;
var amt1 = document.getElementById('amt1').value;
var narr1 = document.getElementById('narration1').value;
var role1 = document.getElementById("role1").value;
var recfrom = document.getElementById("recfrom").value;
var recfrom1 = document.getElementById("recfrom1").value;
var recfromid = document.getElementById("recfromid").value;
var recfrom1id = document.getElementById("recfrom1id").value;
var accounts1 = document.getElementById("accounts1").value;
var customer1 = document.getElementById("customer1").value;
var employee1 = document.getElementById("employee1").value;
var ledger = document.getElementById("ledger").value;

var paymode1 = document.getElementById("paymode1").value;
var c_date1 = document.getElementById("c_date1").value;
var c_no1 = document.getElementById("c_no1").value;
var c_bank1 = document.getElementById("c_bank1").value;
var c_acno1 = document.getElementById("c_acno1").value;
var c_branch1 = document.getElementById("c_branch1").value;
var c_ifsc1 = document.getElementById("c_ifsc1").value;
 $.ajax({
    url: 'update.php',
    type: 'POST',
    data:{'id':id,'recno1':recno1,'salid':salid,'date1':date1,'amt1':amt1,'narr1':narr1,'role1':role1,'recfrom':recfrom,'recfrom1':recfrom1,'recfromid':recfromid,'recfrom1id':recfrom1id,'accounts1':accounts1,'customer1':customer1,'employee1':employee1,'ledger':ledger,'paymode1':paymode1,'c_date1':c_date1,'c_no1':c_no1,'c_bank1':c_bank1,'c_branch1':c_branch1,'c_acno1':c_acno1,'c_ifsc1':c_ifsc1},
    success: function(data){ 
   var obj = JSON.parse(data);
   console.log(obj);
    var invoiceno=obj;
    alert("Payment Voucher ("+invoiceno+") Sucessfully Updated" );
   
    window.location.reload();
   
    }

  });
 });
function r_delete(id)
{
	$.ajax({
    url: 'delete.php',
    type: 'POST',
    data: {id:id},
    success: function(data){
    alert(data);
    window.location.href="index.php";

        }
    });
}

</script>
  