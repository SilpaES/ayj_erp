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



 $sql="SELECT a2.gcap,etype,tigst,edt,id,entno,l.name as customer ,id,netamt,tqty,docdiscamt,tamt,tdamt,e.username as employee from dpo s LEFT JOIN accledger l ON s.acid=l.lid LEFT JOIN mst_user e ON s.empid=e.userid LEFT join (select gcap,glist,gid from genopt where glist='etype') a2 ON s.etype=a2.gid WHERE edt BETWEEN '$ddfrom' AND '$ddto' ". $con."
 AND s.brid='".$branch."' ORDER BY edt DESC";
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
              <th style="font-size: 11px">Sl.No</th>
               <th style="font-size: 11px;width:100px;text-align:center;">Date</th>
              <th style="font-size: 11px"> Type</th>
              <th style="font-size: 11px"> Invoice No.</th>
              <th style="font-size: 11px"> Customer </th>
              <th style="text-align:right;font-size: 11px"> Net Amount</th>
              <th style="text-align:right;font-size: 11px">Qty</th>
              <th   style="text-align:right;font-size: 11px">Tax</th>
              <th  style="text-align:right;font-size: 11px">Discount</th>
            
              <th style="text-align:right;font-size: 11px">Total Amount</th>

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

$smt_itid = $connect->prepare("SELECT tottax FROM `dpodet` WHERE pid= ".$row['id']);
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
                <td style="text-align:right;"><?php echo $row['netamt']?></td>
                <td style="text-align:right;"><?php echo $row['tqty']?></td>
                <td style="text-align:right;"><?php echo $rowitid['tottax']?></td>
                <td style="text-align:right;"><?php echo $row['tdamt']?></td>
                <td style="text-align:right;"><?php echo $row['tamt']?></td>

                <td><?php echo $row['employee']?></td>
                    
               <td  style="text-align:center; width: 10%;">
	            <?php
				if($role_id==1)
				{
			?>
				<a target="_new" title="Edit ?" href="index.php?id=<?php echo $row['id'];?>&f=2"><button type="button" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button></a>
                
               <button type="button" onclick="clickpop(<?php echo $row['id']; ?>);" class="btn btn-primary btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></button>
                <button type="button" onclick="removeinv(<?php echo $row['id'] ?>,'<?php echo $row['entno']?>');" class="btn btn-danger btn-xs" title="Delete Invoice?" > <i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button>
            
            	<?php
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
                <a target="_new" title="Edit order?" href="index.php?id=<?php echo $row['id'];?>&f=2"><button type="button" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button></a>
                 <?php 
               }
               if($permission['button2']==1)
               {
               ?>
                <button type="button" onclick="removeinv(<?php echo $row['id'] ?>,'<?php echo $row['entno']?>');" class="btn btn-danger btn-xs" title="Delete Invoice?" > <i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button>
                 <?php 
                }
                if($permission['button3']==1)
               {
                  ?>
                <button type="button" onclick="clickpop(<?php echo $row['id']; ?>);" class="btn btn-primary btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></button>  
            <?php
							}
                        }
                            ?>
							
            </tr>
            <!--onclick="sprint(<?php //echo $row['id']?>);">-->
          </tbody>
          <!-- The Modal -->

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
  function clickpop(invid){
  printWindow = window.open('../print/print_dpo_a4.php?id='+invid, '_blank');
        printWindow.print();  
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