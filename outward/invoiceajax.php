  
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
 
  <?php
  session_start();
  $role_id=$_SESSION['role_id'];
include('../config/database_connection.php');
$ddfrom1 = $_POST['ddfrom'];
$branch=$_SESSION['branch'];

 if( $role_id == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}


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


 $sql="SELECT a2.gcap,etype,tigst,edt,entno , tbrid, docno,docdt,transno,l.name as customer ,id,netamt,docdiscamt,tamt,tdamt,docate_no,e.ename as employee from iout s LEFT JOIN accledger l ON s.acid=l.lid LEFT JOIN emp e ON s.empid=e.emp_id LEFT join (select gcap,glist,gid from genopt where glist='etype') a2 ON s.etype=a2.gid WHERE edt BETWEEN '$ddfrom' AND '$ddto' and s.brid = '$branch' ". $con."ORDER BY edt DESC";


$statement = $connect->prepare($sql);

if($statement->execute())
{
 $count = $statement->rowCount();

?>   

<br><div class="table-responsive container" style="overflow-x: unset;" >
     
    <!--  <select class  ="form-control" name="state" id="maxRows" style="display: none;">
             <option value="5000">Show ALL Rows</option>
             <option value="5">5</option>
             <option value="10" selected="">10</option>
             <option value="15">15</option>
             <option value="20">20</option>
             <option value="50">50</option>
             <option value="70">70</option>
             <option value="100">100</option>
            </select> -->
        <table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped" id= "table-id">
          <thead>
          <tr>
              <th style="font-size: 11px">Sl.No</th>
               <th style="font-size: 11px;width:100px;text-align:center;">Date</th>
              <th style="font-size: 11px"> Type</th>
              <th style="font-size: 11px"> Invoice No.</th>
              <th style="font-size: 11px"> Customer </th>
                <th style="font-size: 11px">Doc No </th>
            <th style="font-size: 11px"> Doc Date </th>
            <th style="font-size: 11px"> Transport No </th>
              <th style="text-align:right;font-size: 11px"> Net Amount</th>
              <th style="text-align:right;font-size: 11px">Qty</th> 
              <th   style="text-align:right;font-size: 11px">Tax</th>
             
              <th  style="text-align:right;font-size: 11px">Discount</th>
            
              <th style="text-align:right;font-size: 11px">Total Amount</th>
                <th style="font-size: 11px">To Branch</th>
               <th style="text-align:right;font-size: 11px">Docate No.</th>
              
              <!-- <th style="text-align:right;font-size: 11px">Balance</th> -->
               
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

    ?>
           <tr>
                <td><?php echo $i ?></td>
                <?php
                $dt=explode("-",$row['edt']);
                
              $dd=$dt[2].'-'.$dt[1].'-'.$dt[0];  
              
              
              $tbrid =  $row['tbrid'];
              $smt = $connect->prepare("SELECT name FROM `branch` where id='$tbrid'" );
$smt->execute();
$custid= $smt->fetchAll();
$tobranch=$custid[0]['name'];
                
                ?>
                <td><?php echo $dd ?></td>
              <td><?php echo $etype ?></td>
              <td><?php echo $row['entno']?></td>
              <td><?php echo $row['customer']?></td>
                <td><?php echo $row['docno']?></td>
              <td><?php echo $row['docdt']?></td>
              <td><?php echo $row['transno']?></td>
              <td style="text-align:right;"><?php echo $row['netamt']?></td>
               <td style="text-align:right;"><?php echo $row['tqty']?></td> 
                <td style="text-align:right;"><?php echo $row['tigst']?></td>
              <td style="text-align:right;"><?php echo $row['tdamt']?></td>
               
              <td style="text-align:right;"><?php echo $row['tamt']?></td>
           
             <td style="text-align:right;"><?php echo $tobranch ;?></td>
               <td style="text-align:right;"><?php echo $row['docate_no'] ;?></td>
             <td  style="text-align:center; width: 10%;">
	<?php
							if($role_id==1)
							{
						
							    ?>
                 <a target="_new" title="Update Outward?"><button type="button" class="btn btn-warning btn-xs" onclick="update_docate(<?php echo $row['id']; ?>);"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button></a> 
               <button type="button" onclick="clickpop(<?php echo $row['id']; ?>);" class="btn btn-primary btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></button>
            <button type="button" onclick="removeinv(<?php echo $row['id'] ?>,<?php echo $row['entno']?>);" class="btn btn-danger btn-xs" title="Delete Invoice?" > <i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button>

            	<?php
							}
							else
							{
                $url = explode("/",$_SERVER['REQUEST_URI']);
 
  $button_access = $connect->prepare("SELECT button1,button2,button3,button4,button5 FROM `sub_menu` LEFT JOIN menu_user ON sub_menu.submenu_id=menu_user.menu_id WHERE submenu_link='$url[1]' AND menu_user.menu_roleid='$role_id'");
            $button_access->execute();
            $permission = $button_access->fetch(PDO::FETCH_ASSOC);
           // print_r($permission);
            if($permission['button1']==1)
               {
               
                   ?>
							
							
<a target="_new" title="Update Outward?"><button type="button" class="btn btn-warning btn-xs" onclick="update_docate(<?php echo $row['id']; ?>);"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button></a> 
<?php 
}
if($permission['button3']==1)
               {

?>
               <button type="button" onclick="clickpop(<?php echo $row['id']; ?>);" class="btn btn-primary btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></button>

<?php
}
                if($permission['button2']==1)
               {
                ?>
            <button type="button" onclick="removeinv(<?php echo $row['id'] ?>,<?php echo $row['entno']?>);" class="btn btn-danger btn-xs" title="Delete Invoice?" disabled > <i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button>
            <?php
							}
            }?>
            </td>
							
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

        <!-- ---------------------pagination ---------------- -->
        <div class='pagination-container' >
        <nav>
          <ul class="pagination">
            
            <li data-page="prev" >
                     <span> < <span class="sr-only">(current)</span></span>
                    </li>
                      <li data-page="next" id="prev">
                       <span> > <span class="sr-only" st>(current)</span></span>
                    </li>
          </ul>
        </nav>
      </div>

      </div>


       <style>

/* The Modal (background) */
.modal {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: 100px; /* Location of the box */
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
  margin: auto;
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



<!--Modal For update Docate Number-->
<div id="osModal" class="modals">

  <!-- Modal content -->
  <div class="modal-contents" style="max-width: 45%;">
     <span class="close" name="close" onclick="closecust();">&times;</span>
    <br>

              
          <div class="form-group">
   
   
    <label style="text-align: left">Docate No.</label>
    <input type="text" name="docate_no" id="docateno" class="form-control" style="width: 83%" />

<input type="hidden" name="invid" id="invid" class="form-control" style="width: 83%" />    <button style="float: right; margin-top: -30px;" type="button" class="btn btn-info btn-sm" id="osinsertbtn" name="osinsertbtn"  onclick="insertdno();">
     Update</button>
   </div>
 </div>
</div>
<!--End Of Modal Docate number-->
<script>
  function insertdno(){
  var docate_no = document.getElementById('docateno').value;
  
   var invid = document.getElementById('invid').value;
  
  $.ajax({
    url: 'insertdno.php',
    type: 'post',
    data:{'op':docate_no, 'invid':invid, 'action':'insertos'},
    success: function(response){
      //alert(response);
      var modal = document.getElementById('osModal');
      modal.style.display = "none";
    }
  });
}
function myFunction() {
	document.getElementById("test1").style.display = "none"; 
  document.getElementById("test2").style.display = "none";
}
</script>
<script>
function myFunction1() {
	document.getElementById("test1").style.display = "block"; 
  document.getElementById("test2").style.display = "none"; 
}
function deFunction(){
  var checkBox = document.getElementById("multi");
  if (checkBox.checked == true){
   document.getElementById("test2").style.display = "block"; 
  } else {
     document.getElementById("test2").style.display = "none"; 
  }
}
$("#test2").hide();


  //Update Docate No. In Outwad
   function update_docate(invid){
var message = confirm("Update Docate No.");
if(message==true)
{
var modal = document.getElementById('osModal');
 modal.style.display = "block";
 $.ajax({
  url: 'get_docateno.php',
  type: 'post',
  data: {invid: invid},
  success: function(response){ 
   document.getElementById('docateno').value = response;
    document.getElementById('invid').value = invid;     

}
});   
}
else
{
  window.location='index.php?id='+invid;
}


   }
   function clickpop(invid){

printWindow = window.open('print.php?id='+invid, '_blank');
      //  printWindow.print(); 
   }


// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks the button, open the modal 

// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}
var modal = document.getElementById('printModal');
// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
$(document).on('keyup',function(e){
  
  if(e.keyCode==115){

   sprint();
  }

});
function sprint(){
  var id=document.getElementById('printid').value;
  //alert(id);
  var radioValue = $("input[name='optradio']:checked").val();
  debugger;
  //alert(radioValue);
    if(radioValue==1)
    {
        printWindow = window.open('print_outward.php?id='+id, '_blank');
        printWindow.print(); 
        //printWindow.close();
    }
    if(radioValue==2){
      debugger;
       if(document.getElementById('multi').checked==true && document.getElementById('indiv').checked==false)
      {
        printWindow = window.open('multipleitem.php?id='+id, '_blank');
        printWindow.print(); 
        //printWindow.close();
      }
      if(document.getElementById('sales').checked==true)
      {
        printWindow = window.open('print.php?id='+id, '_blank');
        //printWindow.print(); 
        //printWindow.close();
        
      }
      if(document.getElementById('deliv').checked==true)
      {
        printWindow = window.open('delivery_note.php?id='+id, '_blank');
        printWindow.print(); 
        //printWindow.close();
      } 
      if(document.getElementById('indiv').checked==true)
      {
        printWindow = window.open('individualitem.php?id='+id, '_blank');
        printWindow.print(); 
        //printWindow.close();
      }
     
    }
}
function removeinv(id,inv){
   var r = confirm("Are you sure want to delete this Inv.No."+inv+"?");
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
$('#result').html(response);

     
    }
  });
   
 }
</script>


<!-- ----------------pagination ------------------------- -->


<script type="text/javascript">
            getPagination('#table-id');
          //getPagination('.table-class');
          //getPagination('table');

      /*          PAGINATION 
      - on change max rows select options fade out all rows gt option value mx = 5
      - append pagination list as per numbers of rows / max rows option (20row/5= 4pages )
      - each pagination li on click -> fade out all tr gt max rows * li num and (5*pagenum 2 = 10 rows)
      - fade out all tr lt max rows * li num - max rows ((5*pagenum 2 = 10) - 5)
      - fade in all tr between (maxRows*PageNum) and (maxRows*pageNum)- MaxRows 
      */
     
  function getPagination (table){

            var lastPage = 1 ; 

      $('#maxRows').on('change',function(evt){
        //$('.paginationprev').html('');            // reset pagination 


    lastPage = 1 ; 
         $('.pagination').find("li").slice(1, -1).remove();
        var trnum = 0 ;                 // reset tr counter 
        var maxRows = parseInt($(this).val());      // get Max Rows from select option

        if(maxRows == 5000 ){

          $('.pagination').hide();
        }else {
          
          $('.pagination').show();
        }

        var totalRows = $(table+' tbody tr').length;    // numbers of rows 
       $(table+' tr:gt(0)').each(function(){      // each TR in  table and not the header
        trnum++;                  // Start Counter 
        if (trnum > maxRows ){            // if tr number gt maxRows
          
          $(this).hide();             // fade it out 
        }if (trnum <= maxRows ){$(this).show();}// else fade in Important in case if it ..
       });                      //  was fade out to fade it in 
       if (totalRows > maxRows){            // if tr total rows gt max rows option
        var pagenum = Math.ceil(totalRows/maxRows); // ceil total(rows/maxrows) to get ..  
                              //  numbers of pages 
        for (var i = 1; i <= pagenum ;){      // for each page append pagination li 
        $('.pagination #prev').before('<li data-page="'+i+'">\
                      <span>'+ i++ +'<span class="sr-only">(current)</span></span>\
                    </li>').show();
        }                     // end for i 
      }                         // end if row count > max rows
      $('.pagination [data-page="1"]').addClass('active'); // add active class to the first li 
      $('.pagination li').on('click',function(evt){   // on click each page
        evt.stopImmediatePropagation();
        evt.preventDefault();
        var pageNum = $(this).attr('data-page');  // get it's number

        var maxRows = parseInt($('#maxRows').val());      // get Max Rows from select option

        if(pageNum == "prev" ){
          if(lastPage == 1 ){return;}
          pageNum  = --lastPage ; 
        }
        if(pageNum == "next" ){
          if(lastPage == ($('.pagination li').length -2) ){return;}
          pageNum  = ++lastPage ; 
        }

        lastPage = pageNum ;
        var trIndex = 0 ;             // reset tr counter
        $('.pagination li').removeClass('active');  // remove active class from all li 
        $('.pagination [data-page="'+lastPage+'"]').addClass('active');// add active class to the clicked 
        // $(this).addClass('active');          // add active class to the clicked 
         $(table+' tr:gt(0)').each(function(){    // each tr in table not the header
          trIndex++;                // tr index counter 
          // if tr index gt maxRows*pageNum or lt maxRows*pageNum-maxRows fade if out
          if (trIndex > (maxRows*pageNum) || trIndex <= ((maxRows*pageNum)-maxRows)){
            $(this).hide();   
          }else {$(this).show();}         //else fade in 
         });                    // end of for each tr in table
          });                   // end of on click pagination list

    }).val(10).change();

                        // end of on select change 
     
    
  
                // END OF PAGINATION 
  } 







$(function(){
  // Just to append id number for each row  
          $('table tr:eq(0)').prepend('<th style="display:none"> ID </th>')

          var id = 0;

          $('table tr:gt(0)').each(function(){  
            id++
            $(this).prepend('<td style="display:none">'+id+'</td>');
          });
})

//  Developed By Yasser Mas 
// yasser.mas2@gmail.com
</script>
 <script>


$(document).ready(function() {
    $('#dataTable').DataTable();
});

</script>