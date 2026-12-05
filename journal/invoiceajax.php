    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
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


?>
                             
                             <script>


$(document).ready(function() {
    $('#dataTable').DataTable();
} );

</script>
<?php



//$sql="SELECT a2.gcap,etype,tIgst,edt,entno,l.name as customer ,id,netamt,docno,docdt,transno,docdiscamt,tamt,tqty,tdamt,e.ename as employee,fbrid from inw s LEFT JOIN accledger l ON s.acid=l.lid LEFT JOIN emp e ON s.empid=e.emp_id LEFT join (select gcap,glist,gid from genopt where glist='etype') a2 ON s.etype=a2.gid WHERE doctype!='1' and edt BETWEEN '$ddfrom' AND '$ddto' and s.brid = '$branch' ". $con."ORDER BY id DESC";

    $sql="select *,al.name as cust,al1.name as ledger  from journal LEFT JOIN accledger as al ON journal.custid=al.lid LEFT JOIN accledger as al1 ON journal.ledger=al1.lid where date BETWEEN '$ddfrom' AND '$ddto' and brid = '$branch' Order by date DESC";


$statement = $connect->prepare($sql);

if($statement->execute())
{
 $count = $statement->rowCount();



?>   

<br><div class="table-responsive container" style="overflow-x: unset;" >
     
     <select class  ="form-control" name="state" id="maxRows" style="display: none;">
             <option value="5000">Show ALL Rows</option>
             <option value="5">5</option>
             <option value="10" selected="">10</option>
             <option value="15">15</option>
             <option value="20">20</option>
             <option value="50">50</option>
             <option value="70">70</option>
             <option value="100">100</option>
            </select>
        <table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped" id="table-id">
          <thead>
          <tr>
             
              <th style="font-size: 11px">J.No</th>
               <th style="font-size: 11px;width:100px;text-align:center;">Date</th>
             
           
              <th style="text-align:right;font-size: 11px"> By/To</th>
               <th style="text-align:right;font-size: 11px">Account</th>
              <th style="text-align:right;font-size: 11px">Ledger</th>
             <th style="text-align:right;font-size: 11px"> Dr</th>
              <th style="text-align:right;font-size: 11px"> Cr</th>
               <th style="text-align:right;font-size: 11px"> Action</th> 
             
          
            
             
                
         
               <!--   <th style="font-size: 11px">Action</th>-->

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
               
                
                  <td><?php echo $row['jno'] ?></td>
                <?php
                $dt=explode("-",$row['date']);
                
              $dd=$dt[2].'-'.$dt[1].'-'.$dt[0];  
                
                ?>
                <td><?php echo $dd ?></td>
              
         
            
     
              
             
              <td style="text-align:right;"><?php echo $row['ByTo']?></td>
              <td style="text-align:right;"><?php echo $row['cust']?></td>
               <td style="text-align:right;"><?php echo $row['ledger']?></td>
               <td style="text-align:right;"><?php echo $row['dr']?></td>
                <td style="text-align:right;"><?php echo $row['cr']?></td>
              <td  style="text-align:center; width: 10%;"> <a title="Edit ?" href="index.php?id=<?php echo $row['Id']?>"><button type="button" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button></a></td>
	<?php
							if($role_id==1)
							{
						
							    ?>
          <!--   <td  style="text-align:center; width: 10%;"> 
             
                <a href="index.php?id=<?php echo $row['Id']; ?>" class="btn btn-warning btn-xs" > <i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></a>

                <a href="print.php?id=<?php echo $row['Id']; ?>" target="-blank" class="btn btn-primary btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></a> -->
            
            	<?php
							}
							else
							{
							?>
						<!--	  <td  style="text-align:center; width: 10%;"> <!--<a title="Edit sales invoice?" href="index.php?id=<?php echo $row['id']?>"><button type="button" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button></a>-->
                
            <!--   <a href="print.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></a>  <?php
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
echo '<tr><td colspan="14" style="text-align:center">No Data Found...</td></tr>';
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


</div>

<script>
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
  var checkBox = document.getElementById("decl");
  if (checkBox.checked == true){
   document.getElementById("test2").style.display = "block"; 
  } else {
     document.getElementById("test2").style.display = "none"; 
  }
}
$("#test2").hide();



</script>



<script>
  function clickpop(invid){
      alert(invid);
    printWindow = window.open('print.php?id='+invid, '_blank');
        printWindow.print();
}
$(document).on('keyup',function(e){
  
  if(e.keyCode==115){

   sprint();
  }

});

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