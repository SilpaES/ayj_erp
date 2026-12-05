    	<title>Receipt Voucher</title>
	 <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">  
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
      <script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
 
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


?>
                             
 <script>


$(document).ready(function() {
    $('#dataTable').DataTable();
} );

</script>

 <h3 style="text-align: center;">List Vouchers </h3>
<a href="/pvoucher"> <button type="button" class="btn btn-primary" style="margin-left:1100px">Go To Back</button></a>
                     
                      <hr>
                      	<?php
						$month = date('m');
						$day = date('d');
						$year = date('Y');
						$today = $day . '-' . $month . '-' . $year;
						?>
<form name="test">
                          <div class="row">
                            <div class="col-md-2 col-md-offset-1">From Date<input type="text"  class="form-control" id="dfrom" name="dfrom" value="<?php echo $today; ?>"></div>
                            <div class="col-md-2">To Date<input type="text" name="dto" class="form-control" id="dto" value="<?php echo $today; ?>"></div>
                           <div class="col-md-2">Search By<select id="searchby"  name="searchby" class="form-control">
                
                  <option value="2">Invoice No</option>
                  <option value="3">Customer Name</option>
                  <option value="4">Employee Name</option>
                </select></div>

                            <div class="col-md-2">Value<input type="text" name="searchby_value"  id="searchby_value" class="form-control"></div>
                            <div class="col-md-2"><br><button type="button" class="btn btn-success" onclick="getsid()">Search...<i class="fa fa-search"></i></button></div>
                          </div>
<div id="result">
      
    </div>
                        </div>

     </form>




    	

    	
        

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

  $("#currentdate").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
   $("#docdate").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });


});
function getsid()
 {
   var ddfrom = document.getElementById('dfrom').value;
   var ddto =  document.getElementById('dto').value;
   var searchby =  document.getElementById('searchby').value;
 var searchby_value= document.getElementById('searchby_value').value;


   $.ajax({
    url: 'voucherajax.php',
    type: 'post',
    data: {ddfrom: ddfrom , ddto: ddto,searchby:searchby,searchby_value:searchby_value},
    success: function(response){ 
//alert(response);
$('#result').html(response);
     
    }
  });
   
 }
  $(document).keydown(function(e) {
if (e.keyCode == 27) {
    var ok = confirm("Close the current tab ?");
    if(ok==true)
    {
        window.close ();
    }
         }
		});
			document.onkeydown = function(e) {
      // keycode for F5 function
      if (e.keyCode === 116) {
        var r = confirm("Are you want to refresh?");
    if (r == true) {
        return true;
    }
    else{
         return false;
    }
      }
     
    };

</script>