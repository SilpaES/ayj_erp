<?php
session_start();
if(empty($_SESSION['username'])&&(empty($_SESSION['branch']))) {
    ?><script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
   //header('Location:../login.php');
   exit;
}
?>
 
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">

 <script type="text/javascript" src='https://cdn.jsdelivr.net/sweetalert2/6.3.8/sweetalert2.min.js'></script>
<link media="screen" rel="stylesheet" href='https://cdn.jsdelivr.net/sweetalert2/6.3.8/sweetalert2.min.css' />

  <?php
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
include('../config/database_connection.php');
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
$search='gcap'; //bill type
}
if($searchby=='2')
{
$search='entno'; //Invoice Number
}if($searchby=='3')
{
$search='l.name'; //Customer Name
}
if($searchby=='4')
{
$search='e.ename'; //Employee Name
}

if(!empty($searchby_value))
{
$con=" AND($search LIKE '%$searchby_value%')";
}
else if(empty($searchby_value))
{
$con=" ";

}

$td= date("m/d/Y");

?>
                             
                             <script>


$(document).ready(function() {
    $('#dataTable').DataTable();
} );

</script>
<?php



$sql="SELECT a2.gcap,etype,tigst,edt,id,entno,l.name as customer ,id,netamt,tqty,docdiscamt,tamt,tdamt,e.username as employee,rcppayid,docclr from salor s LEFT JOIN accledger l ON s.acid=l.lid LEFT JOIN mst_user e ON s.empid=e.userid LEFT join (select gcap,glist,gid from genopt where glist='etype') a2 ON s.etype=a2.gid WHERE edt BETWEEN '$ddfrom' AND '$ddto' ". $con."
 AND s.brid='".$branch."' ORDER BY edt DESC";
//echo $sql;
//die();

$statement = $connect->prepare($sql);

$statement->execute();

 $count = $statement->rowCount();



?>   

<br><div class="table-responsive container" style="overflow-x: unset;" >
     
        <table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped" >
          <thead>
          <tr>
              <th style="font-size: 11px">Sr.No</th>
               <th style="font-size: 11px;width:100px;text-align:center;">Date</th>
              <th style="font-size: 11px"> Type</th>
              <th style="font-size: 11px"> Invoice No.</th>
              <th style="font-size: 11px"> Customer </th>
             
              <th style="text-align:right;font-size: 11px">Qty</th>

              <th style="text-align:right;font-size: 11px">Total Amount</th>
              <th   style="text-align:right;font-size: 11px">Tax</th>
              <th  style="text-align:right;font-size: 11px">Discount</th>
            
               <th style="text-align:right;font-size: 11px"> Net Amount</th>
                <th style="font-size: 11px" >Employee</th>
                  <th style="font-size: 11px">Action</th>

            </tr>
          </thead>
          <tbody>

            <?php 
if($count>0){
$i=0;
            while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {
    $i++;
if($row['etype'] == 42)
    $etype = "Tax";
elseif ($row['etype'] == 43)
   $etype = "Non Tax";
elseif ($row['etype'] == 44)
    $etype = "Pro-forma";
elseif ($row['etype'] == 553)
    $etype = "Declaration";
  elseif ($row['etype'] == 556)
    $etype = "Tax with Cess";

$smt_itid = $connect->prepare("SELECT tottax FROM `salordet` WHERE pid= ".$row['id']);
$smt_itid->execute();
$rowitid = $smt_itid->fetch(PDO::FETCH_ASSOC); 

    ?>
           <tr>
                <td><?php echo $i ?></td>
                <?php
                $dt=explode("-",$row['edt']);
                
              $dd=$dt[2].'-'.$dt[1].'-'.$dt[0];  
                
                ?>
                <td><?php echo $dd ?></td>
                <td><?php echo $etype ?></td>
                <td><?php echo $row['entno']?></td>
                <td><?php echo $row['customer']?></td>
               
                <td style="text-align:right;"><?php echo $row['tqty']?></td>
    				<td style="text-align:right;"><?php echo $row['tamt']?></td>
                <td style="text-align:right;"><?php echo $rowitid['tottax']?></td>
                <td style="text-align:right;"><?php echo $row['tdamt']?></td>
                 <td style="text-align:right;"><?php echo $row['netamt']?></td>
            
               <td><?php echo $row['employee']?></td>

	            
               <td  style="text-align:center; width: 10%;">

                   <?php
if($role_id==1)
{
   ?>
<a target="_new" title="Edit Invoice?" href="index.php?id=<?php echo $row['id'];?>&f=2"><button type="button" class="btn btn-info btn-xs"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button></a>
 <button type="button" onclick="removeinv(<?php echo $row['id'] ?>,<?php echo $row['entno']?>);" class="btn btn-danger btn-xs" title="Delete Invoice?" > <i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button>
   <button type="button" onclick="clickpop(<?php echo $row['id']; ?>);" class="btn btn-primary btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></button>
    <?php if($row['rcppayid']==0 AND $row['netamt']>0){?>
               <button type="button" onclick="receipt_voucher(<?php echo $row['id']; ?>);" class="btn btn-warning btn-xs" id="printBtn_<?php echo $i; ?>" title="Receipt Voucher"> <i class="fa fa-inr" aria-hidden="true"></i></button>
               <?php
             }
              else
                  {
                  
                  if($row['docclr']==0 AND $row['netamt']>0)
                  {
                  ?>
               <button type="button" onclick="receipt_voucher_update(<?php echo $row['id']; ?>);" class="btn btn-success btn-xs" id="printBtn_<?php echo $i; ?>" title="Update Voucher"> <i class="fa fa-inr" aria-hidden="true"></i></button>
               <?php
                  }
                  else if($row['netamt']==0)
                    {
                      ?>
               <button type="button" class="btn btn-default btn-xs" id="printBtn_<?php echo $i; ?>" style="display: none;" title="Disabled" disabled > <i class="fa fa-inr" aria-hidden="true"></i></button>
               <?php
                  }
                    else
                    {
                      ?>
               <button type="button" class="btn btn-default btn-xs" id="printBtn_<?php echo $i; ?>" title="Disabled" disabled> <i class="fa fa-inr" aria-hidden="true"></i></button>
               <?php
                  }
                 }

}
else
{
$url = explode("/",$_SERVER['REQUEST_URI']);
 
  $button_access = $connect->prepare("SELECT button1,button2,button3,button4,button5 FROM `sub_menu` LEFT JOIN menu_user ON sub_menu.submenu_id=menu_user.menu_id WHERE submenu_link='$url[1]' AND menu_user.menu_roleid='$role_id'");
            $button_access->execute();
            $permission = $button_access->fetch(PDO::FETCH_ASSOC);

               if($permission['button1']==1)
               {
               
                   ?>
           <a target="_new" title="Edit Invoice?" href="index.php?id=<?php echo $row['id'];?>&f=2"><button type="button" class="btn btn-info btn-xs"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button></a>
               <?php 
               }
               if($permission['button2']==1)
               {
               ?>
            <button type="button" onclick="removeinv(<?php echo $row['id'] ?>,<?php echo $row['entno']?>);" class="btn btn-danger btn-xs" title="Delete Invoice?" > <i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button>
                <?php 
                }
                if($permission['button3']==1)
               {
                  ?>
               <button type="button" onclick="clickpop(<?php echo $row['id']; ?>);" class="btn btn-primary btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></button>
               <?php 
               }
               
               if($permission['button4']==1)
               {
                  ?>
               <!-- <a title="Copy & Save New Sales invoice?" href="index.php?id=<?php echo $row['id'];?>&c=2"><button type="button" class="btn btn-danger btn-sm"><i class="glyphicon glyphicon-copyright-mark" aria-hidden="true"></i></button></a> -->
               <?php 
               }

               if($permission['button5']==1)
               {
                  ?>
               <?php if($row['rcppayid']==0 AND $row['netamt']>0){?>
               <button type="button" onclick="receipt_voucher(<?php echo $row['id']; ?>);" class="btn btn-warning btn-xs" id="printBtn_<?php echo $i; ?>" title="Receipt Voucher"> <i class="fa fa-inr" aria-hidden="true"></i></button>
               <?php
             }
              else
                  {
                  
                  if($row['docclr']==0 AND $row['netamt']>0)
                  {
                  ?>
               <button type="button" onclick="receipt_voucher_update(<?php echo $row['id']; ?>);" class="btn btn-success btn-xs" id="printBtn_<?php echo $i; ?>" title="Update Voucher"> <i class="fa fa-inr" aria-hidden="true"></i></button>
               <?php
                  }
                  else if($row['netamt']==0)
                    {
                      ?>
               <button type="button" class="btn btn-default btn-xs" id="printBtn_<?php echo $i; ?>" style="display: none;" title="Disabled" disabled > <i class="fa fa-inr" aria-hidden="true"></i></button>
               <?php
                  }
                    else
                    {
                      ?>
               <button type="button" class="btn btn-default btn-xs" id="printBtn_<?php echo $i; ?>" title="Disabled" disabled> <i class="fa fa-inr" aria-hidden="true"></i></button>
               <?php
                  }
                 }
              }   
         }
               ?>							
            </tr>
            <!--onclick="sprint(<?php //echo $row['id']?>);">-->
          </tbody>
          <!-- The Modal -->

          <?php
        }
      }

if($count==0) 
{
echo '<tr><td colspan="14" style="text-align:center">No Data Found..</td></tr>';
}
      ?>
          </tbody>
        </table>
      </div>



 <!-- Starts Modal pop up for voucher -->

<div id="osModal" class="modals">
<!-- Modal content -->
<div class="modal-contents" style="max-width: 45%;">
<span class="close" name="close" onclick="closecust();">&times;</span>
<label style="text-align: left; color:green">Receipt From :
<span id="customer" style="color: red"></span></label>
<label style="text-align: right; display: none; font-size: 9px; color: green; margin-bottom:-10px;" id="recent_voucher">
Last voucher No:
<span id="last_voucher_no"></span><br>
Amt Received
<span id="received_amt"></span></span>
</label>
<input type="hidden" name="acid" id="accid">
<div class="form-group col-md-12">
   <div class="col-md-2">
      Entry#:
   </div>
   <div class="col-md-4">
      <input type="text" name="entryno" id="entryno" class="form-control" readonly />
   </div>
   <div class="col-md-2">
      Date :
   </div>
   <div class="col-md-4">
      <input type="text" name="today" id="today" class="form-control" value="<?php echo date("d-m-Y"); ?>" />
   </div>
</div>
<div class="form-group col-md-12">
   <div class="col-md-6">
      <input type="hidden" name="acid" id="accid">
      Inv. No:
      <input type="text" name="invno" id="invno" class="form-control" readonly />
   </div>
   <div class="col-md-6">
      Amount :
      <input type="text" name="amount1" id="amount1" class="form-control" style="text-align: right" readonly />
   </div>
</div>
<div class="form-group col-md-12">
   <div class="col-md-6">
      Paymode :
      <br>
      <input type="radio"  id="cash" value="cash" name="paymode" onclick="receipt_voucher_bycash()"/>&nbsp;Cash &ensp; 
      <input type="radio" id="cheque" name="paymode" value="cheque" onclick="load_BankDetails(this.value)"/>&nbsp; Cheque&ensp;<input type="radio" id="neft" name="paymode" value="neft" onclick="load_BankDetails(this.value)"/>&nbsp;NEFT&ensp;<br>
      <input type="radio"  id="imps" value="imps" name="paymode" onclick="load_BankDetails(this.value)"/>&nbsp;IMPS &ensp; 
      <input type="radio" id="rtgs" name="paymode" value="rtgs" onclick="load_BankDetails(this.value)"/>&nbsp; RTGS&ensp;&nbsp;&nbsp;&nbsp;<input type="radio" id="other" name="paymode" value="other" onclick="load_BankDetails(this.value)"/>&nbsp;Other&ensp;
   </div>
   <div class="col-md-4">
      Amount Received
      <input type="text" name="amount2" id="amount2" class="form-control" style="text-align: right" onkeyup="Max_Amount()" />
   </div>
   <div class="col-md-2">
      Balance<input type="text" name="bal"  class="form-control" id="bal" style="text-align: right" readonly></span>
   </div>

</div>
<div>

     <div class="row">
   <div class="form-group col-md-12">
   <div class="col-md-12">

    <input type="text" name="other_value" id="other_value" class="form-control" style="display: none" placeholder="Specify Google Pay, PhonePe OR More" />
  </div>
     

</div></div>
<div class="row">
      <div class="form-group col-md-12">
         <div class="col-md-7">
            <label style="text-align: left; color:green">Debit Account </label>
         </div>
 <div class="col-md-5">
            <input type="checkbox"  id="clramt" value="clramt" name="clramt"/>&nbsp;Clear Amount
         </div>
         </div></div>

<div class="row">
      <div class="form-group col-md-12">
        
         <div class="col-md-12">
            <input type="text" name="cheq_no" id="cheq_no" placeholder="Reference No."  class="form-control" style="text-transform: uppercase;" /></div>
        </div>
     </div>
     <div class="row">
      <div class="form-group col-md-12">
<div class="col-md-6">
<select name="our_bank" id="our_bank"  
               class="form-control" selected="selected" onchange="load_Bank(this.value)">
               <option value="0">---Company Bank--- </option>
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
          </div>
           <div class="col-md-6">
           
            <input type="text" class="form-control" placeholder="Account Number"  id="accnumber" name="accnumber" style="text-transform: uppercase;"  />
         </div>
      </div>
      <div class="form-group col-md-12">
         <div class="col-md-6">
           
            <input type="text" class="form-control" placeholder="Bank Branch" id="branch" name="branch"  />
         </div>
         <div class="col-md-6">
            
            <input   class="form-control text1" placeholder="IFSC Code" id="ifsc" name="ifsc" style="text-transform: uppercase;"  type="text"  onkeypress="return IsAlphaNumeric(event);" ondrop="return false;" onpaste="return false;" style="text-transform: uppercase;"  />
         </div>

       </div>
    </div>

   <div class="row">
      <div class="form-group col-md-12">
         <div class="col-md-6">
            <label style="text-align: left; color:green">Credit Account </label>
         </div>
         
        
      </div>
   </div>
   <div style="width: 100%;">
      <div class="form-group col-md-12" >
         
         <div class="col-md-6">
         
            <input type="text" name="ref_no" id="ref_no" placeholder="Reference No."  class="form-control" style="text-transform: uppercase;" />
         </div>
     
    
         <div class="col-md-5"  id="demo">
           
            <input type="text" name="banknameid" id="banknameid"   class="form-control" style="text-decoration: capitalize; display: none "/>
            <input type="text" name="bankname" id="bankname" placeholder="New Bank"  class="form-control" style="text-decoration: capitalize;" />
            <select name="bank" id="bank"  
               class="form-control"  selected="selected">
               <option value="0">---Customer Bank--- </option>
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
         </div>
         <div class="col-md-1" >
        
            <button type="button" name="new_bank" id="new_bank" class="btn btn-success btn-sm" onclick="insertnewbank()">
            <i class="glyphicon glyphicon-ok"></i></button>
            <input type="button" name="plus" id="plus" class="btn btn-primary btn-sm" value="+" onclick="bankinsert()" >
         </div>
        
      </div>
      
      </div>
   </div>
   <input type="text" name="invid" id="invid" class="form-control" style="width: 83%; display: none"/>  
   <br>
   <div class="row">
      <div class="form-group col-md-12">
         <div class="col-md-8">
         </div>
         <div class="col-md-1">
            <button style="float: right; margin-top: -5px;" type="button" class="btn btn-danger btn-sm" id="voucher_print" name="voucher_print"  onclick="voucher_showprint()">
            Print </button>
         </div>
         <div class="col-md-1"></div>
         <div class="col-md-1">
            <button style="float: right; margin-top: -5px;"  type="button" class="btn btn-success btn-sm" id="insert_voucher" name="insert_voucher"  onclick="voucher_save()">
            Save</button>
         </div>
      </div>
   </div>
</div>
<!--End Of Receipt voucher popup-->



<script>
  // $(function() {
  //  var currentYear = (new Date).getFullYear();
  //  var currentMonth = (new Date).getMonth();
  //  var currentDay = (new Date).getDate();
   
  //  $("#cheq_date").datepicker({
  //    dateFormat: 'dd-mm-yy',
  //    minDate: new Date(currentYear, currentMonth, currentDay)
  //  });
   
  //  });
  function load_Bank(c_bank)
  {
    $.ajax({
    url: '../pvoucher/load_Bank.php',
    type: 'post',
    data: {accid:c_bank},
    success: function(response){ 
    var obj = JSON.parse(response);
    console.log(obj);
document.getElementById("accnumber").value = obj['bankacno'];
document.getElementById("branch").value = obj['bankbr'];
document.getElementById("ifsc").value = obj['bankbrIFSC'];
}
  });
  }
   function Max_Amount()
   {
   var value=document.getElementById("invid").value;
 
    $.ajax({
   url: 'fetch_totamt.php',
   type: 'post',
   data: {invid: value},
   success: function(response){ 
    if(response!=0)
    {
     var recamt = document.getElementById('amount1').value;
     var amount1=recamt-response;
    }
    else
    {
   var amount1 = document.getElementById('amount1').value;
    }
   var amount2 = document.getElementById('amount2').value;
   // if(parseInt(amount2)>parseInt(amount1))
   // {
   // document.getElementById('amount2').value= amount1;
   // }
   var amount2 = document.getElementById('amount2').value;
   var amount = (parseFloat(amount1-amount2)).toFixed(2);
   $('#bal').val(parseFloat(amount).toFixed(2));
   }
      }); 
    
   }
   
   function receipt_voucher(value)
   {
     var modal = document.getElementById('osModal');
     modal.style.display = "block";
     document.getElementById('new_bank').style.display="none";
     document.getElementById('bankname').style.display="none";
      document.getElementById('bank').style.display="block";
     document.getElementById('plus').style.display="block";
     document.getElementById('voucher_print').style.display="none";
     $.ajax({
   url: 'receipt_voucher.php',
   type: 'post',
   data: {invid: value},
   success: function(response){ 
     var obj = JSON.parse(response);
     console.log(obj);

   document.getElementById('cash').checked=true; 
   document.getElementById('entryno').value = obj['entryno'];
   var str = obj['edate'];
   var res = str.split("-");
   str=res[2]+"-"+res[1]+"-"+res[0];
   $(document).ready(function() {
   $("#today").datepicker({
     dateFormat: 'dd-mm-yy',
     maxDate: str
   });
   }); 
   document.getElementById('invid').value = obj['invid'];    
   document.getElementById('invno').value = obj['entno'];
   document.getElementById('accid').value = obj['acid'];
   document.getElementById('amount1').value = obj['netamt'];
   document.getElementById('amount2').value = obj['netamt'];
   var amount1 = document.getElementById('amount1').value;
   var amount2 = document.getElementById('amount2').value;
   var amount = (parseFloat(amount1-amount2)).toFixed(2);
   $('#bal').val(parseFloat(amount).toFixed(2));
   $('#customer').html(obj['customer']);
   if(document.getElementById('cash').checked==true)
     {
      var paymode = "cash";
     }
      if(document.getElementById('cheque').checked==true)
     {
      var paymode = "cheque";
     }
   
   if(paymode=="cash")
   {
   
   document.getElementById("cheq_no").readOnly = true;
   document.getElementById("bank").disabled = true;
    document.getElementById("plus").disabled = true;
   document.getElementById("accnumber").readOnly = true;
   document.getElementById("branch").readOnly = true;
   document.getElementById("ifsc").readOnly = true;
       document.getElementById("other_value").style.display="none";
   }
   else
   {
   load_BankDetails(paymode);
   }
   }
   });  
   }
   function receipt_voucher_update(value)
   {

  
     var modal = document.getElementById('osModal');
     modal.style.display = "block";
     document.getElementById('new_bank').style.display="none";
     document.getElementById('bankname').style.display="none";
     document.getElementById('bank').style.display="block";
     document.getElementById('plus').style.display="block";
     document.getElementById('voucher_print').style.display="block";
     $.ajax({
   url: 'receipt_voucher_update.php',
   type: 'post',
   data: {invid: value},
   success: function(response){ 
      // console.log(response);
     var obj = JSON.parse(response);
   document.getElementById('invid').value = obj['invid']; 
   document.getElementById('entryno').value = obj['entryno'];
   var str = obj['edate'];
   var res = str.split("-");
   str=res[2]+"-"+res[1]+"-"+res[0];
   $("#today").datepicker({
     dateFormat: 'dd-mm-yy',
     maxate: str
   });
   document.getElementById('today').value = str;
   document.getElementById("recent_voucher").style.display="block";   
   // $('#_lastvoucher_no').html(obj['entryno1']);
   // $('#received_amt').html(obj['ramt1']);  
   document.getElementById('invno').value = obj['entno'];
   document.getElementById('accid').value = obj['acid'];
   document.getElementById('amount1').value = obj['netamt'];
   document.getElementById('amount2').value = obj['ramt']; 
   // var str = obj['chkdt'];
   // var res = str.split("-");
   // str=res[2]+"-"+res[1]+"-"+res[0];
   // $("#cheq_date").datepicker({
   //   dateFormat: 'dd-mm-yy',
   //   minDate: str
   // });

receipt_voucher_bycash(cash);
   document.getElementById('cheq_no').value = obj['chkno'];
   document.getElementById('accnumber').value = obj['bankacno'];
   document.getElementById('branch').value = obj['bankbr'];
   document.getElementById('ifsc').value = obj['bankbrIFSC'];
   var value=document.getElementById("invid").value;
   $.ajax({
   url: 'fetch_totamt.php',
   type: 'post',
   data: {invid: value},
   success: function(response){ 
    if(response!=0)
    {
   var amount1 = document.getElementById('amount1').value;
   document.getElementById('amount2').value = response;
   
   var amount2 = document.getElementById('amount2').value;
   var amount = (amount1)-(amount2);
   
   document.getElementById('amount2').value=obj['ramt'];
   $('#bal').val(parseFloat(amount).toFixed(2));
   
    }
    else
    {
   var amount1 = document.getElementById('amount1').value;
   var amount2 = document.getElementById('amount2').value;
   var amount = (amount1)-(amount2);
   $('#bal').val(parseFloat(amount).toFixed(2));
    }
   }
   });
   
   $('#customer').html(obj['customer']);
    
  
   
   }
   });  
   }
   function receipt_voucher_bycash(value)
   {
   
    
   document.getElementById("cheq_no").value = "";
   document.getElementById("bank").value = "";
   document.getElementById("bankname").value = "";
   document.getElementById("accnumber").value = "";
   document.getElementById("branch").value = "";
   document.getElementById("ifsc").value = "";
   
  
   document.getElementById("cheq_no").readOnly = true;
   document.getElementById("bank").disabled = true;
     document.getElementById("bankname").disabled = true;
   document.getElementById("plus").disabled = true;
   document.getElementById("accnumber").readOnly = true;
   document.getElementById("branch").readOnly = true;
   document.getElementById("ifsc").readOnly = true;
   }
   
   
   function load_BankDetails(val)
   {
    if(val== 'cheque' || val== 'neft' || val== 'imps' || val== 'rtgs')
    {
      
       document.getElementById("other_value").style.display="none";
    }
    else if(val== 'other')
    {
   document.getElementById("other_value").style.display="block";
 
    }
    else
    {
     
       document.getElementById("other_value").style.display="none";
    }
  
  
   document.getElementById("cheq_no").readOnly = false;
   document.getElementById("bank").disabled = false;
   document.getElementById("plus").disabled = false;
   document.getElementById("accnumber").readOnly = false;
   document.getElementById("branch").readOnly = false;
   document.getElementById("ifsc").readOnly = false;
   var accid = document.getElementById("accid").value;
    $.ajax({
   url: 'load_Bank.php',
   type: 'post',
   data: {accid: accid},
   success: function(response){ 
     var obj = JSON.parse(response);
     var bankfetch=obj['bankid'];
   
     var str = document.getElementById("today").value;
   // $(document).ready(function() {
   // $("#cheq_date").datepicker({
   //   dateFormat: 'dd-mm-yy',
   //   minDate: str
   // });
   // }); 
  

       document.getElementById("branch").value = obj['bankbr'];
        document.getElementById("ifsc").value = obj['bankbrIFSC'];
         document.getElementById("accnumber").value = obj['bankacno'];
         if(bankfetch==null)
         {
           document.getElementById("bank").style.display="block";
   }
   else
   {
          document.getElementById("bank").style.display="none";
          document.getElementById("bankname").style.display="block";
          document.getElementById("bankname").value = obj['bankid'];
          document.getElementById("bankname").readOnly = true;
     }
      }
   });
   }
   function bankinsert(){
     swal({
                 title: 'Want To Add New Bank ?',
                 showCancelButton: true,
                 showConfirmButton: true,
                 confirmButtonText: 'Yes',
                 cancelButtonText: 'No',
                 confirmButtonClass: 'btn btn-success',
                 cancelButtonClass: 'btn btn-danger',
                 type: 'warning',
                 buttonsStyling: false
             }).then(function (yes) {
                 // Called if you click Yes.
                 if (yes) {
   
                   document.getElementById('bank').style.display="none";
          document.getElementById('plus').style.display="none";
          document.getElementById('new_bank').style.display="block";
          document.getElementById('bankname').style.display="block";
           document.getElementById('bankname').style.readOnly=false;
                 }
             },
             function (no) {
                 // Called if you click No.
                 if (no == 'cancel') {
                     swal('Cancelled', '', 'error');
                 }
             });
     
     
   }
   function insertnewbank(){
   var bankname = document.getElementById('bankname').value;
   var amount2 = document.getElementById('amount2').value;
   var cheq_no = document.getElementById('cheq_no').value;
   $.ajax({
     url: 'insert_newbank.php',
     type: 'post',
     data:{'bankname':bankname},
     success: function(response){
     document.getElementById('banknameid').value=response;
       swal('Success', '', 'success');
   document.getElementById('new_bank').setAttribute("disabled","disabled");
   document.getElementById('bankname').readOnly = true;
     }
   });
   
   }
   
   function voucher_save(){
   var entryno = document.getElementById('entryno').value;
   var today = document.getElementById('today').value;
   var invid = document.getElementById('invid').value;
   var invno = document.getElementById('invno').value;
   var acid = document.getElementById('accid').value;
   var amount2 = document.getElementById('amount2').value;
   var amount1 = document.getElementById('amount1').value;
   var bal = document.getElementById('bal').value;
   var bank = document.getElementById('bank').value;
   var other_value = document.getElementById('other_value').value;
   var our_bank = document.getElementById('our_bank').value;
   if(bank==0)
   {
   var bank = document.getElementById('banknameid').value;
   var bankname = document.getElementById('bankname').value;
   }
   var branch = document.getElementById('branch').value;
   var ifsc = document.getElementById('ifsc').value;
   var accnumber = document.getElementById('accnumber').value;
   
   var cheq_no = document.getElementById('cheq_no').value;
   var ref_no = document.getElementById('ref_no').value;
     if(document.getElementById('cash').checked==true)
     {
      var paymode = "cash";
     }
      else if(document.getElementById('cheque').checked==true)
     {
      var paymode = "cheque";
     }
     else if(document.getElementById('neft').checked==true)
     {
      var paymode = "neft";
     }
     else if(document.getElementById('imps').checked==true)
     {
      var paymode = "imps";
     }
     else if(document.getElementById('rtgs').checked==true)
     {
      var paymode = "rtgs";
     }
     else 
     {
      var paymode = "other";
     }
     if(document.getElementById('clramt').checked==true)
     {
      var clramt = 1;
     }
     else
     {
      var clramt=0;
     }
   $.ajax({
     url: 'voucher_save.php',
     type: 'post',
      data:{'entryno':entryno,'today':today,'invid':invid,'acid':acid,'amount2':amount2,'amount1':amount1,'bank':bank,'branch':branch,'ifsc':ifsc,'accnumber':accnumber,'cheq_no':cheq_no,'ref_no':ref_no,'paymode':paymode,'clramt':clramt,'invno':invno,'bankname':bankname,'bal':bal, 'other_value':other_value, 'our_bank':our_bank},
     success: function(response){
      console.log(response);
       swal('Success', response, 'success');
   var modal = document.getElementById('osModal');
       modal.style.display = "none";
       getsid();
       var r = confirm("Want to print ?");
       if(r==true)
       {
         window.open("print_voucher.php?id="+invid,"_blank");
       
       }
     }
   });
   }
   function voucher_showprint()
   {
   var invid = document.getElementById('invid').value;
   window.open("print_voucher.php?id="+invid,"_blank");
   }

  function clickpop(invid){
  printWindow = window.open('../print/print_salor_a4.php?id='+invid, '_blank');
        printWindow.print();  
}


function removeinv(id,inv){
    var r = confirm("Are you sure want to delete this?");
    if (r == true) {
         var rec = prompt("Reason for deletion");
     $.ajax({
    url: 'removeinv.php',
    type: 'post',
    data: {id: id , rec: rec},
    success: function(response){
        if(response==1){
            alert("Record Deleted Successfully");
            getsid();
        }
   
        
}
});
}
else{
           // alert("Record Not Deleted!");
            
        }
}

function getsid()
 {
   var ddfrom = document.getElementById('dfrom').value;
   var ddto =  document.getElementById('dto').value;
   var searchby =  document.getElementById('searchby').value;
 var searchby_value= document.getElementById('searchby_value').value;


   $.ajax({
    url: 'invoiceajax.php',
    type: 'post',
    data: {ddfrom: ddfrom , ddto: ddto,searchby:searchby,searchby_value:searchby_value},
    success: function(response){ 
//alert(response);
$('#result').html(response);
     
    }
  });
   
 }
</script>