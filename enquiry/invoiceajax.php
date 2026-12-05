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
   $search='c.name'; //Customer Name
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

$sql="SELECT s.id,s.enqno, s.enqdt, s.enqtype, s.acphno, s.enqby, s.tqty, s.netamt, s.remarks, c.name,c.email as email, a2.gcap, e.ename, s.enqstatus,a1.gcap as status FROM enq s 
LEFT JOIN accledger c ON s.acid=c.lid LEFT JOIN emp e ON s.enqattby=e.emp_id LEFT JOIN (select gcap,glist,gid from 
genopt where glist='ENQTYPE') a2 ON s.enqtype=a2.gid LEFT JOIN (select gcap,glist,gid from 
genopt where glist='ENQSTATUS') a1 ON s.enqstatus=a1.gid WHERE enqdt BETWEEN '$ddfrom' AND '$ddto' ". $con."
 AND s.brid='".$branch."' AND enqenttype='".$_SESSION['type_of_enq']."' ORDER BY enqdt DESC";
//echo $sql;
//die();

$statement = $connect->prepare($sql);

if($statement->execute())
{
 $count = $statement->rowCount();



?>   

<br><div class="table-responsive container" style="overflow-x: unset;" >
     
        <table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped" >
          <thead>
          <tr>
                <th style="font-size: 11px">Enq.Date</th>
                <th style="font-size: 11px">Enq.No.</th>
                <th style="font-size: 11px;">Type</th>
                <th style="font-size: 11px" class="text-center"> Customer</th>
                <th style="font-size: 11px" class="text-center"> Phone No.</th>
                <th style="font-size: 11px" class="text-center"> Enquired By </th>
                <th style="font-size: 11px"> Enq.Status</th>
                <th style="text-align:right;font-size: 11px">Qty</th>
                <th style="text-align:right;font-size: 11px">Net Amt.</th>
                
                 <th style="text-align:center;font-size: 11px">Remarks</th>
                <th style="font-size: 11px" class="text-center">Action</th>

            </tr>
          </thead>
          <tbody>

            <?php 
if($count>0){
$i=0;
            while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {
    $i++;
    ?>
           <tr>
                <td><?php echo date('d-m-Y', strtotime($row['enqdt'])); ?></td>
                <td><?php echo $row['enqno'] ?></td>
                <td><?php echo $row['gcap'] ?></td>
                <td><?php echo $row['name'] ?></td>
                <td><?php echo $row['acphno']?></td>
                <td><?php echo $row['enqby']?></td>
                <td><?php echo $row['status']?></td>
                <td style="text-align:right;"><?php echo $row['tqty']?></td>
                <td style="text-align:right;"><?php echo $row['netamt']?></td>
                  <td style=""><?php echo $row['remarks']?></td>
                    <td  style="text-align:center; width: 15%;">
           
            <?php
if($role_id==1)
{
  ?>
   <a target="_new" title="Edit enquiry?" href="index.php?id=<?php echo $row['id'];?>&f=2"><button type="button" class="btn btn-warning btn-sm"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button></a>
   <button type="button" onclick="removeinv(<?php echo $row['id'] ?>,<?php echo $row['entno']?>);" class="btn btn-danger btn-sm" title="Delete Invoice?" disabled > <i class="fa fa-trash" aria-hidden="true"></i></button>
    <button type="button" onclick="clickpop(<?php echo $row['id']; ?>);" class="btn btn-primary btn-sm" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></button>
     <a target="_new" title="Copy & Save New Sales invoice?" href="index.php?id=<?php echo $row['id'];?>&c=2"><button type="button" class="btn btn-danger btn-sm"><i class="glyphicon glyphicon-copyright-mark" aria-hidden="true"></i></button></a>
 <?php   
}
else
{
$url = explode("/",$_SERVER['REQUEST_URI']);
 

  $button_access = $connect->prepare("SELECT button1,button2,button3,button4,button5 FROM `sub_menu` LEFT JOIN menu_user ON sub_menu.submenu_id=menu_user.menu_id WHERE submenu_link='$url[1]/?type=$_SESSION[type_of_enq]' AND menu_user.menu_roleid='$role_id'");
            $button_access->execute();
            $permission = $button_access->fetch(PDO::FETCH_ASSOC);

               if($permission['button1']==1)
               {
               
                   ?>
            <a target="_new" title="Edit enquiry?" href="index.php?id=<?php echo $row['id'];?>&f=2"><button type="button" class="btn btn-warning btn-sm"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button></a>
               <?php 
               }
               if($permission['button2']==1)
               {
               ?>
                <button type="button" onclick="removeinv(<?php echo $row['id'] ?>,<?php echo $row['entno']?>);" class="btn btn-danger btn-sm" title="Delete Invoice?" disabled > <i class="fa fa-trash" aria-hidden="true"></i></button>
                <?php 
                }
                if($permission['button3']==1)
               {
                  ?>
               <button type="button" onclick="clickpop(<?php echo $row['id']; ?>);" class="btn btn-primary btn-sm" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></button>
               <?php 
               }
               
               if($permission['button4']==1)
               {
                  ?>
               <a target="_new" title="Copy & Save New Sales invoice?" href="index.php?id=<?php echo $row['id'];?>&c=2"><button type="button" class="btn btn-danger btn-sm"><i class="glyphicon glyphicon-copyright-mark" aria-hidden="true"></i></button></a>
               <?php 
               }

               if($permission['button5']==1)
               {
                  ?>
               <?php
                if($row['payment_status']==0 AND $row['netamt']>0)
                  {?>
               <button type="button" onclick="receipt_voucher(<?php echo $row['id']; ?>);" class="btn btn-warning btn-sm" id="printBtn_<?php echo $i; ?>" title="Receipt Voucher" > <i class="fa fa-inr" aria-hidden="true"></i></button>
              
                
               <?php }  
               else
                  {
                  
                  if($row['payment_status']==2 AND $row['netamt']>0)
                  {
                  ?>
               <button type="button" onclick="receipt_voucher_update(<?php echo $row['id']; ?>);" class="btn btn-success btn-sm" id="printBtn_<?php echo $i; ?>" title="Update Voucher" disabled> <i class="fa fa-inr" aria-hidden="true"></i></button>
               <?php
                  }
                  else if($row['netamt']==0)
                    {
                      ?>
               <button type="button" class="btn btn-default btn-sm" id="printBtn_<?php echo $i; ?>" style="display: none;" title="Disabled" disabled > <i class="fa fa-inr" aria-hidden="true"></i></button>
               <?php
                  }
                    else
                    {
                      ?>
               <button type="button" class="btn btn-default btn-sm" id="printBtn_<?php echo $i; ?>" title="Disabled" disabled> <i class="fa fa-inr" aria-hidden="true"></i></button>
               <?php
                  }
                  ?>
            
               <?php 
            }
         }
       }
               ?>
	            
						
            </tr>
            <!--onclick="sprint(<?php //echo $row['id']?>);">-->
          </tbody>
          <!-- The Modal -->
          <div id="MmyModal" class="Mmodal">

  <!-- Modal content -->
  <div class="rmodal-content" style=" width: 30%;">
    <div class="rmodal-header">
      <span class="rclose">&times;</span>
      <h4 style="margin-top: 6px; margin-bottom: 4px; text-align : center;">Email To<a href="#"  target="_blank"><span style="text-align:right; float:right; padding-right:10%; color: #e0dcdc;"><i class="fas fa-arrow-right"></i></span></a></h4>
      
    </div>
    <div class="rmodal-body">
      <br><label>Email-Id</label>
      <input type="email" id="tmail" class="form-control" name="tmail" required="true">
      <input type="hidden" id="mid" class="form-control" name="mid"><br>
    <input type="submit" class="btn btn-primary btn-sm" value="Send" onclick="semail();"><br>
      
      
    </div>
    <div class="rmodal-footer">
    </div>
  </div>

</div> 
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





<script>
  function semail(){
    mid=document.getElementById('mid').value;
    tmail=document.getElementById('tmail').value;
    
    $.ajax({
    url: 'semail.php',
    type: 'post',
    data: {mid : mid, tmail : tmail},
    success: function(response){ 
        alert(response);
        window.location.href='index.php';
      }
    });
  }
  function clickpop(invid){
  printWindow = window.open('../print/print_enq_a4.php?id='+invid, '_blank');
        printWindow.print();  
}

function clickpopmail(invid){
  var mmyModal = document.getElementById('MmyModal');
  mmyModal.style.display = "block";

// When the user clicks on <span> (x), close the modal
document.getElementById('mid').value=invid;
}

// Get the <span> element that closes the modal
var mrspan = document.getElementsByClassName("rclose")[0];
mrspan.onclick = function() {
    
var mmyModal = document.getElementById('MmyModal');
  mmyModal.style.display = "none";
}

function removeinv(id,inv){
    var r = confirm("Are you sure want to delete this Inv.No."+inv+"?");
    if (r == true) {
     $.ajax({
    url: 'removeinv.php',
    type: 'post',
    data: {id: id},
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