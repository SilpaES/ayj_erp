<?php
session_start();
$branch=$_SESSION['branch'] ;
$id = $_GET['id'];
include('../config/database_connection.php');
session_start();
$branch=$_SESSION['branch'];
$finyr=$_SESSION['finyr'];
$role_id=$_SESSION['role_id'];
echo "id..........". $id;

$qr = "SELECT sdt,prate,srate,mrp,opqty FROM istock where sdt = $id";
echo $qr ;
$smtx1 = $connect->prepare($qr);
$smtx1->execute();
$items1= $smtx1->fetchAll();



$itemscount = count($items1);


?>
<head>
  <title>Opening stock</title>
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
      <script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
  <script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  
 
  <style type="text/css">
  .table-hight{
    height: 25px;
  }
  .td-padding{
    padding-left: 0 !important;
    padding-right: 1 !important;
  }
  label {
    display: block;
    text-align: right;
    font-weight: bold;
  }
  div{
   font-weight: bold;
 }
 table tr td{
  font-weight:bold !important; 
}

input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;
  margin: 0; 
}
.form-control{
  font-size: 11px
}
.div-txt{
  padding-top: 10px
}


.modal-open .modal{
  background:transparent;
}
.modal-dialog{
  background-color: #fff;
}
.modal-header{
  background-color: #fff;
}
.modal-body{
  background-color: #fff;
}

table thead tr th{
  font-size: 11px
}
table tr td{
  font-size: 11px
}
@media (max-width: 2500px) 
{
  .due-width{
    width: 100%
  }
}
@media (max-width: 1600px) 
{
  .due-width{
    width: 112%
  }
}
</style>


<?php 
include('../config/database_connection.php');
include('../config/functions.php');

$maxvalue = getmaxvalue('inv_sal');
$date = date("Y/m/d");

$smt = $connect->prepare('select id , name from  mst_area ');
$smt->execute();
$date = $smt->fetchAll();
$smt = $connect->prepare('select emp_id ,ename from emp' );
$smt->execute();
$dataemp = $smt->fetchAll();

$smt = $connect->prepare("select id , gcap from  genopt where glist='Etype'");
$smt->execute();
$etype = $smt->fetchAll();

$smt = $connect->prepare("select id , gcap from  genopt where glist='PAYMODE'");
$smt->execute();
$paymode = $smt->fetchAll();

$smt = $connect->prepare("select id , gcap from  genopt where glist='salemode'");
$smt->execute();
$salemode = $smt->fetchAll();



$smt = $connect->prepare("select id , name from  mst_unit ");
$smt->execute();
$unitmode = $smt->fetchAll();


$smt = $connect->prepare("select gid , gval1 from  genopt where glist='InTaxper'");
$smt->execute();
$taxvalue = $smt->fetchAll();
$taxrate = $taxvalue[0]['gval1'];

$smt = $connect->prepare("SELECT sno from `branch` where id=$branch");
$smt->execute();
$invl = $smt->fetchAll();



?>

</head>
<body style="font-weight: bold;">
  <form id="f1">
    <div class="row">
      <div class="col-md-12">
        <div class="panel with-nav-tabs panel-default">

          <div class="text-center"> 
            <h3 style="    text-align: center;"> Stock update</h3>
          </div>
          
          <div class="text-center" style="text-align: center;padding-left: 26%;">
            <?php 

            $month = date('m');
            $day = date('d');
            $year = date('Y');
            $today = $day . '-' . $month . '-' . $year;
            $due_date= date('Y-m-d', strtotime($today. ' + 30 days'));
            ?>
     
            <input type="text" name="contactno"  id="contactno" class="form-control txtborder" value="<?php echo $_GET['id'] ?>" >
            
          </div>


          <hr>

          <div class="container-fluid">

            <section class="row"  ng-app="invoice" ng-controller="InvoiceController">
              <div>


                <table class="table table-hover" id = "pricetable" >
                 <thead style="font-size:10px;">
                  <tr>
                    <th width="1%">Sl. No</th>
                    <th width="13%">Barcode</th>
                    <th width="13%">Name</th>
                    <th width="5%">Unit</th>
                    <th width="5%">Qty</th>
                    <th width="5%" class="text-center">MRP</th>
                    <th width="5%" class="text-center">P.Rate</th>
                    <th width="5%" class="text-center">Product Rate</th>
                    <th width="13%">Note</th>
                    <td width="2%" class="text-center">x</td>

                  </tr>
                </thead>
                <tbody>
                  <tr ng-repeat="item in invoice.items">
                    <td>{{$index + 1}}</td>

                    <td class="td-padding">
                      <div style="display: table;">
                        <input type="text" class="form-control table-hight"
                        placeholder="Search"  onkeyup="itemkey(this.id);"  id="barcode{{$index}}" name="barcode[]" maxlength="16" ng-model="order" onblur="displayrate(this.id)" ng-focus="add()" onkeypress="return runScript(event,this.id)"    />
                        <span class="input-group-addon table-hight">
                          <i class="fa fa-search" id="search{{$index}}" onclick=display(this.id)></i>
                        </span>
                        <input type="hidden" name="itemid[]"  id="itemid{{$index}}"     ng-model="item.itemid" />
                      </div>
                    </td class="td-padding">
                    <td class="td-padding"><input type="hidden" name="code[]"  id="code{{$index}}"     ng-model="item.Code" /><input type="text" name="name[]" id="name{{$index}}" ng-model="item.name" onfocusout="dispitemname(this.id)"   onkeypress="return runScript(event,this.id)"  class="form-control table-hight"  />
                      
                     
                      <input type="hidden" name="bcode[]"  id="bcode{{$index}}"     ng-model="item.bCode" />
                      <input type="hidden" name="sgst[]"  id="sgst{{$index}}"     ng-model="item.sgst" />
                      <input type="hidden" name="cgst[]"  id="cgst{{$index}}"     ng-model="item.cgst" />
                    </td>
                    <td class="td-padding">



                      <select id="unitmode{{$index}}"  name="unitmode" class="form-control txtborder table-hight" s>
                       <?php foreach($unitmode  as $e): ?>
                        <option value=

                        <?= $e['id']; ?>>
                        <?= $e['name']; ?>
                      </option>
                    <?php endforeach; ?>
                  </select>

                  <!-- <input type="text" name="unit[]" id="unit{{$index}}" ng-model="item.unit"    class="form-control table-hight"   /> -->
                  <input type="hidden" name="mainunit[]"  id="mainunit{{$index}}"     ng-model="item.mainunit" />
                </td>
                <td class="td-padding"><input type="number" ng-model="item.qty"   id="qty{{$index}}"  name="qty[]" style="text-align: right;" onkeypress="return runScript(event,this.id)"  class="form-control table-hight"    /></td>
                <td class="td-padding"><input type="number" ng-model="item.mrp" id="mrp{{$index}}" name="mrp[]" style="text-align: right;"  class="form-control table-hight"  /></td>
                <td class="td-padding"><input type="number" ng-model="item.prate" id="prate{{$index}}" name="prate[]" style="text-align: right;"  class="form-control table-hight"  /></td>
                <td class="td-padding"><input type="number" ng-model="item.salerate" id="salerate{{$index}}" name="salerate[]" style="text-align: right;"  class="form-control table-hight"  /></td>
                <td class="td-padding"><input type="text" ng-model="item.note" id="note{{$index}}" name="note[]" style="text-align: right;"  class="form-control table-hight"  /></td>
                <td class="td-padding text-center"><button type="button" class="btn btn-danger btn-xs table-hight" ng-click="remove($index)">X</button></td>

              </tr>
              <tr>
               <td><button type="button" class="btn btn-primary btn-xs" ng-click="add()">+ New</button></td>
               <td></td>
               <td></td>
               <td style="display: none;">Total : </td>
               <td style="display: none;"><input type="text" name="grandtotal" ng-model="grandtotal" id="grandtotal" class="form-control" /> </td>
             </tr>
           </tbody>
         </table>
       </div>

       <div class="row">
        <div class="col-md-offset-8 col-md-1 td-padding"><button class="btn btn-default" id="save" style="width: 100%">Save</button></div>
        <div class="col-md-1 td-padding"><button class="btn btn-default" style="width: 100%">Refresh</button></div>
        <div class="col-md-1 td-padding"><button class="btn btn-default" style="width: 100%">Close</button></div>

      </div>
    </section>

</div>
</div>
</div>
</div>
  </form>






<!-- Modal -->
<div class="modal fade" id="myModal" role="dialog">
  <div class="modal-dialog" style="width: 80%;max-height:  700px;overflow: scroll;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"></h4>

      </div>
      <div class="modal-body">

      </div>

      <br />

      <script language="javascript">
       function cls() {

         window.close();
       }

       function sprint(id){
        if(confirm("Is it Slip Format?"))
        {
          window.open('/testinvoice/print.php?id='+id, '_blank');
        }
        else{
          window.open('/testinvoice/print_sale.php?id='+id, '_blank');
        }
      }

</script>

      <script>
   
      
      
      function runScript(e,id1) {
    //See notes about 'which' and 'key'
   
       var num = id1.match(/\d+/g);
      var idx = num[0];
    if (e.keyCode == 13) {
        var idx = parseFloat(idx) + 1;
       $("#barcode"+idx).focus();
        return false;
    }
}
    </script>


<script>


function itemkey(searchid){
     //alert();
       // alert(event.which);
        if(event.which==119){
            display('search'+searchid);
            //$('div.dataTables_filter input').focus();
        }
    
}
    function display(id)
    {


     var value = $("#"+id).val();
     // alert(value);
     // var value = this.value;

     $.ajax({
     url: 'ajaxfile.php',
     type: 'post',
     data: {userid: value , barid: id},
     success: function(response){ 
     // Add response in Modal body
     $('.modal-body').html(response);

     // Display Modal
     $('#myModal').modal('show'); 
   }
 });

}







function dispcode(id)
{
  var value = $("#"+id).val();
  // alert(value);

  $.ajax({
  url: 'sendajaxcode.php',
  type: 'post',
  data: {userid: value , barid: id},
  success: function(response){ 
  //  alert(response);
  var obj = JSON.parse(response);
  //alert("code"+ obj['code'] );
  if(typeof(obj['code']) != 'undefined' )
  {
   document.getElementById("code"+obj['barid'] ).value =obj['code'] ;
 }
 if(typeof(obj['name']) != 'undefined' )
 {
   document.getElementById("name"+obj['barid'] ).value =obj['name'] ;
 }
 if(typeof(obj['srate']) != 'undefined' )
 {
   document.getElementById("salerate"+obj['barid'] ).value =obj['srate'] ;
 }
 if(typeof(obj['mrp']) != 'undefined' )
 {
  document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
}
document.getElementById("grossamount"+obj['barid'] ).value =obj['srate'] ;
document.getElementById("ptotal"+obj['barid'] ).value =obj['srate'] ;

grandtotalamt();

//alert(obj['code']);
console.log(obj);
console.log(obj['code']);

}

});

}


function dispitemname(id)
{
  var value = $("#"+id).val();
  // alert(value);

  $.ajax({
  url: 'sendajaxitemname.php',
  type: 'post',
  data: {userid: value , barid: id},
  success: function(response){ 

  var obj = JSON.parse(response);
  var obj = JSON.parse(response);
  //alert("code"+ obj['code'] );
  if(typeof(obj['code']) != 'undefined' )
  {
   document.getElementById("code"+obj['barid'] ).value =obj['code'] ;
 }
 if(typeof(obj['name']) != 'undefined' )
 {
   document.getElementById("name"+obj['barid'] ).value =obj['name'] ;
 }
 if(typeof(obj['srate']) != 'undefined' )
 {
   document.getElementById("salerate"+obj['barid'] ).value =obj['srate'] ;
 }
 //alert(obj['mainunit']);
 if(typeof(obj['mainunit']) != 'undefined' )
 {
   document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;
 }

 //taxtype =  document.getElementById("taxtype").value

   if(typeof(obj['mrp']) != 'undefined' )
   {
     document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
   }
    if(typeof(obj['id']) != 'undefined' )
   {
     document.getElementById("itemid"+obj['barid'] ).value =obj['id'] ;
   }
   
   
    if(typeof(obj['purchaserate']) != 'undefined' )
   {
     document.getElementById("prate"+obj['barid'] ).value =obj['purchaserate'] ;
   }
 //alert(obj['staxincl']);
 //alert(obj['taxrate']);
 //alert(taxtype);
 //alert(obj['srate']);

 //if(typeof(obj['mrp']) != 'undefined' )
 // {
 //  document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
 //}

 if(typeof(obj['barcode']) != 'undefined' )
 {
  document.getElementById("barcode"+obj['barid'] ).value =obj['barcode'] ;
}



document.getElementById("bcode"+obj['barid'] ).value =obj['barcode'] ;
var  srate = obj['srate'];


if(obj['staxincl'] == 0)
{
  var devide1 =  parseFloat(obj['taxrate']) + 100;
  //alert(devide1);
  //var srateamt = parseFloat(obj['srate']) * parseFloat(obj['taxrate']) / devide1 ;
  var srate1 = parseFloat(srate) - parseFloat(srateamt);
  var srate = srate1 ;
  document.getElementById("salerate"+obj['barid'] ).value =srate.toFixed(2);

  //document.getElementById("amount"+obj['barid'] ).value = srate.toFixed(2); 

}
else
{

  //document.getElementById("amount"+obj['barid'] ).value = obj['srate']; 
  //document.getElementById("grossamount"+obj['barid'] ).value = obj['srate'];
  //document.getElementById("ptotal"+obj['barid'] ).value =obj['srate']; ; 
  document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;

}


//alert("taxlvvvbbblll");




  var ids = parseFloat(obj['barid']) + 1; 
  
document.getElementById("barcode"+ids).focus() ;


//alert(obj['code']);
console.log(obj);
console.log(obj['code']);

}

});



}

$(document).ready(function(){

    $('#datepicker').change(function() {

        var value = $(this).val();//use jquery built in functions
        alert(value);
        
         $.ajax({
 url: 'searchstock.php',
 type: 'post',
 data: {cdate: value },
 success: function(response){ 
         alert(response) ;
<?php header('location:user-home.php'); ?>
 }
});

    });

});




function displayrate(id)
{

 var value = $("#"+id).val();
 //alert(value); 
 if(value != '')
 {
   $.ajax({
   url: 'sendajaxfile.php',
   type: 'post',
   data: {userid: value , barid: id},
   success: function(response){ 
   //alert(response);
   var obj = JSON.parse(response);
   if(typeof(obj['code']) != 'undefined' )
   {
     document.getElementById("code"+obj['barid'] ).value =obj['code'] ;
   }
   if(typeof(obj['name']) != 'undefined' )
   {
     document.getElementById("name"+obj['barid'] ).value =obj['name'] ;
   }
   if(typeof(obj['srate']) != 'undefined' )
   {
     document.getElementById("salerate"+obj['barid'] ).value =obj['srate'] ;
   }
   //alert(obj['mainunit']);
   if(typeof(obj['mainunit']) != 'undefined' )
   {
     document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;
   }


     if(typeof(obj['mrp']) != 'undefined' )
   {
     document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
   }
 
   
     if(typeof(obj['id']) != 'undefined' )
   {
     document.getElementById("itemid"+obj['barid'] ).value =obj['id'] ;
   }
   
   
   
   
    if(typeof(obj['purchaserate']) != 'undefined' )
   {
     document.getElementById("prate"+obj['barid'] ).value =obj['purchaserate'] ;
   }
   
   //alert(obj['mainunit']);
   if(typeof(obj['mainunit']) != 'undefined' )
   {
     document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;
   }



   //taxtype =  document.getElementById("taxtype").value


   //alert(obj['staxincl']);
   //alert(obj['taxrate']);
   //alert(taxtype);
   //alert(obj['srate']);

   //if(typeof(obj['mrp']) != 'undefined' )
   // {
   //  document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
   //}

   if(typeof(obj['barcode']) != 'undefined' )
   {
    document.getElementById("barcode"+obj['barid'] ).value =obj['barcode'] ;
  }



  document.getElementById("bcode"+obj['barid'] ).value =obj['barcode'] ;
  var  srate = obj['srate'];


  if(obj['staxincl'] == 0)
  {
    var devide1 =  parseFloat(obj['taxrate']) + 100;
    //alert(devide1);
    //var srateamt = parseFloat(obj['srate']) * parseFloat(obj['taxrate']) / devide1 ;
    var srate1 = parseFloat(srate) - parseFloat(srateamt);
    var srate = srate1 ;
    document.getElementById("salerate"+obj['barid'] ).value =srate.toFixed(2);

    //document.getElementById("amount"+obj['barid'] ).value = srate.toFixed(2); 

  }
  else
  {

    //document.getElementById("amount"+obj['barid'] ).value = obj['srate']; 
    //document.getElementById("grossamount"+obj['barid'] ).value = obj['srate'];
    //document.getElementById("ptotal"+obj['barid'] ).value =obj['srate']; ; 
    document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;

  }


  //alert("taxlvvvbbblll");





  var ids = parseFloat(obj['barid']) + 1; 
  
document.getElementById("barcode"+ids).focus() ;

  //grandtotalamt();

  //alert(obj['code']);
  console.log(obj);
  console.log(obj['code']);

}


});

}

}




function venddisplay()
{

 var value = $("#custname").val();
 $.ajax({
 url: '../config/vendajaxfile.php',
 type: 'post',
 data: {userid: value },
 success: function(response){ 
 // Add response in Modal body
 $('.modal-body').html(response);

 // Display Modal
 $('#myModal').modal('show'); 
}
});


}


function dispcust(custname)
{

 $.ajax({
 url: '../config/venddetails.php',
 type: 'post',
 data: {userid: custname },
 success: function(response){ 

 if ( response.length == 0 ) {
 alert("No Data Found")
}
else
{
  var obj = JSON.parse(response);

  if(typeof(obj['name']) != 'undefined' )
  {
   document.getElementById("custname").value = obj['name'] ;
 }
 else
 {
  alert("No data Found");
}

if(typeof((obj['address'])) != 'undefined' )
{
 document.getElementById("address").value = obj['address'] ;
}

if(typeof(obj['phoneno']) != 'undefined' )
{
 document.getElementById("contactno").value = obj['phoneno'] ;
}
document.getElementById("acid").value = obj['id'] ;


}

}
});



}

































/*

$(document).keyup(function(e) {

// Set self as the current item in focus
var self = $(':focus'),
// Set the form by the current item in focus
form = self.parents('form:eq(0)'),
focusable;

// Array of Indexable/Tab-able items
focusable = form.find('input,a,button,textarea,div[contenteditable=true]').filter(':visible');

function enterKey(){
if (e.which === 13 && !self.is('textarea,div[contenteditable=true]')) { // [Enter] key

// If not a regular hyperlink/button/textarea
if ($.inArray(self, focusable) && (!self.is('a,button'))){
// Then prevent the default [Enter] key behaviour from submitting the form
e.preventDefault();
} // Otherwise follow the link/button as by design, or put new line in textarea

// Focus on the next item (either previous or next depending on shift)
focusable.eq(focusable.index(self) + (e.shiftKey ? -1 : 1)).focus();

return false;
}
}

// We need to capture the [Shift] key and check the [Enter] key either way.
if (e.shiftKey) { enterKey() } else { enterKey() }



});

*/




// $(document).on('keyup, function(e) {
//     if(e.keyCode == 113)
//     {
//        alert("test");
//     }


//     });





$(document).on('click', '#example', function(){ 

var barid = document.getElementById("barcode").value;
//alert(barid);

var num = barid.match(/\d+/g);
var idx = num[0];
var qty  = 1 ;

var tbl = document.getElementById("example");
//alert(tbl);
for (var i = 0; i < tbl.rows.length; i++) {

// for (var j = 0; j < tbl.rows[i].cells.length; j++)

tbl.rows[i].onclick = function () { 
//alert("welcome");
var person = this.innerHTML;
//alert(this.innerHTML);
var rex = /(<([^>]+)>)/ig;
var rex1 = person.replace(rex , " ");

str = rex1.replace(/\s{2,}/g,' ');
string = str .split(" ");

//alert(idx);
//alert("Testing");
// document.getElementById("code"+idx ).value = string[1] ;
$.ajax({
url: 'searchcode.php',
type: 'post',
data: {userid: string[1] , barid: idx},
success: function(response){ 
//alert(response);
var obj = JSON.parse(response);
//alert("code"+ obj['code'] );

if(typeof(obj['code']) != 'undefined' )
{
 document.getElementById("code"+obj['barid'] ).value =obj['code'] ;
}
if(typeof(obj['name']) != 'undefined' )
{
 document.getElementById("name"+obj['barid'] ).value =obj['name'] ;
}
if(typeof(obj['srate']) != 'undefined' )
{
 document.getElementById("salerate"+obj['barid'] ).value =obj['srate'] ;
}
//alert(obj['mainunit']);
if(typeof(obj['mainunit']) != 'undefined' )
{
 document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;
}



     if(typeof(obj['mrp']) != 'undefined' )
   {
     document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
   }
   
   
    if(typeof(obj['purchaserate']) != 'undefined' )
   {
     document.getElementById("prate"+obj['barid'] ).value =obj['purchaserate'] ;
   }
   
   
    if(typeof(obj['id']) != 'undefined' )
   {
     document.getElementById("itemid"+obj['barid'] ).value =obj['id'] ;
   }
   

//taxtype =  document.getElementById("taxtype").value


//alert(obj['staxincl']);
//alert(obj['taxrate']);
//alert(taxtype);
//alert(obj['srate']);

//if(typeof(obj['mrp']) != 'undefined' )
// {
//  document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
//}

if(typeof(obj['barcode']) != 'undefined' )
{
  document.getElementById("barcode"+obj['barid'] ).value =obj['barcode'] ;
}



document.getElementById("bcode"+obj['barid'] ).value =obj['barcode'] ;
var  srate = obj['srate'];


if(obj['staxincl'] == 0)
{
  var devide1 =  parseFloat(obj['taxrate']) + 100;
  //alert(devide1);
  //var srateamt = parseFloat(obj['srate']) * parseFloat(obj['taxrate']) / devide1 ;
  var srate1 = parseFloat(srate) - parseFloat(srateamt);
  var srate = srate1 ;
  document.getElementById("salerate"+obj['barid'] ).value =srate.toFixed(2);

  //document.getElementById("amount"+obj['barid'] ).value = srate.toFixed(2); 

}
else
{

  //document.getElementById("amount"+obj['barid'] ).value = obj['srate']; 
  //document.getElementById("grossamount"+obj['barid'] ).value = obj['srate'];
  //document.getElementById("ptotal"+obj['barid'] ).value =obj['srate']; ; 
  document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;

}


//alert("taxlvvvbbblll");





document.getElementById("qty"+obj['barid'] ).focus() ;
//grandtotalamt();

$('#myModal').modal('hide'); 

//alert(obj['code']);
console.log(obj);
console.log(obj['code']);
}
});


//grandtotal();

};

}

});








$(document).on('click', '#datatablevend', function(){ 

var tbl = document.getElementById("datatablevend");

for (var i = 0; i < tbl.rows.length; i++) {
tbl.rows[i].onclick = function () { 

var person = this.innerHTML;
var rex = /(<([^>]+)>)/ig;
var rex1 = person.replace(rex , " ");

str = rex1.replace(/\s{2,}/g,' ');
string = str .split(" ");
//alert(string[1]);


/*

if(typeof(string[4]) != 'undefined' )
{
 document.getElementById("address").value = string[4] ;
}

if(typeof(string[1]) != 'undefined' )
{
 document.getElementById("custname").value = string[1] ;
}

if(typeof(string[3]) != 'undefined' )
{
  document.getElementById("contactno").value = string[3] ;
}

*/
$.ajax({
url: '../config/venddisplayfile.php',
type: 'post',
data: {userid: string[1] },
success: function(response){ 
//alert(response);
var obj = JSON.parse(response);
//alert("name"+ obj['name'] );


if(typeof(obj['name']) != 'undefined' )
{
 document.getElementById("custname").value = obj['name'] ;
}

if(typeof(obj['address']) != 'undefined' )
{
 document.getElementById("address").value = obj['address'] ;
}

if(typeof(obj['phoneno']) != 'undefined' )
{
 document.getElementById("contactno").value = obj['phoneno'] ;
}






$('#myModal').modal('hide'); 

//alert(obj['code']);
console.log(obj);
console.log(obj['code']);
}
});


$('#myModal').modal('hide'); 


};

}

});



$(document).ready( function() {
var now = new Date();
var today = now.getDate()  + '/' + (now.getMonth() + 1) + '/' + now.getFullYear();
// alert(today);
document.getElementById("datePicker").value =today;
$('#datePicker').val(today);
})





$(document).on('click', '#print', function(){ 
//var name =($('[name="code[]"]').serialize());
//alert($("#f1").serialize());

//var custname =($('[name="name[]"]').serialize());
//alert(custname);
//var customername = $("#custname").val();
//alert(customername);

$('input[name="code[]"]').each(function(){
//alert($(this).val());
//var name = $(this).val();
});
//alert(name);
var id=document.getElementById("invoiceno").value;

$.ajax({
url: 'insert.php',
type: 'POST',
// data: {email: name,custname:custname},
data:$("#f1").serialize(),
success: function(data){ 

alert("Sucessfully Saved");



}

});


});

$('input').keydown( function(e) {
        var key = e.charCode ? e.charCode : e.keyCode ? e.keyCode : 0;
        if(key == 13) {
            e.preventDefault();
            var inputs = $(this).closest('form').find(':input:visible');
            inputs.eq( inputs.index(this)+ 1 ).focus();
        }
    });


$(document).on('click', '#save', function(){ 

alert("save");
//var name =($('[name="code[]"]').serialize());
//alert($("#f1").serialize());


//var custname =($('[name="name[]"]').serialize());
//alert(custname);
//var customername = $("#custname").val();
//alert(customername);

$('input[name="code[]"]').each(function(){
//alert($(this).val());
//var name = $(this).val();
});
//alert(name);
//var id=document.getElementById("invoiceno").value;
$.ajax({
url: 'insert.php',
type: 'POST',
// data: {email: name,custname:custname},
data:$("#f1").serialize(),
success: function(data){ 
alert("Sucessfully Updated");
window.location.reload();

}

});


});
</script>


</div>

</div>

</div>

<script>
  var invoice = angular.module('invoice', []);
  invoice.controller('InvoiceController', function($scope){

    $scope.invoice = {
      items: [{
        name: '',
        description: '',
        qty: 1,
        price: 5.5,
        ptotal: 0.00
      }]
    };






  // <!--edited by me--> 
  $scope.update = function() {
  // $scope.invoice.items.splice($index, 1);
  window.alert("Selected Value: "  );
}
$scope.loadEditForm = function () {
  alert("Welcome") ;
       // $scope.checkItem = "yes";
       $modal.open({
        templateUrl: 'modal.html',
        controller: 'modalController',
        scope: $scope
      })
       .result.then(function() {
        alert('closed');
      }, function() {
        alert('canceled');
      });
     };
// <!--end-->




$scope.add = function(){

 var newItemNo = $scope.invoice.items.length+1;
 

 // $scope.choices.push({'id' : 'choice' + newItemNo, 'name' : 'choice' + newItemNo});

 $scope.invoice.items.push({
  name: '',
  description: '',
  qty: 1,
  price: 0,
  ptotal : 0.00
});
},

$scope.onEnterKeyPress = function (event) {
        if (event.charCode == 13) //if enter is hot then call ValidateInputvalue().
          alert("text");
        $scope.add();
      }





      $scope.remove = function(index){

        $scope.invoice.items.splice(index, 1);
//alert(index);
granddecreaseamt(index);
},

      // REMOVE SELECTED ROW(s) FROM TABLE.

      $scope.total = function(){
        var total = 0;
        angular.forEach($scope.invoice.items, function(item){
          total += item.qty * item.mrp;
        })
        return total;
      }
    });
  </script>



  <!--tab-->

  <!--end-->
  <!--footer section-->

  <!--end--->
  <!---->
  <!-- <input type="submit" name="test"> -->
  <!--</form>-->


  <!-- ------- Actived User in chat box------------- -->
  <link href="../dist/css/msgbox.css" rel="stylesheet">
  <div id="live-chat">       
    <header class="clearfix">           
      <a href="" class="chat-close">x</a>
      <h4 style="color: white"><?php echo $_SESSION['c_name']." - ".$_SESSION['u_name'] ?>   </h4>
      <span class="chat-message-counter">3</span>
    </header>
  </div>
  <!-- ------- End Actived User in chat box------------- -->
</body>
</html>



<!--<script>
document.getElementById("x").onclick = function () {
var xpopup = document.getElementById("xPopup");
    xpopup.style.display = "block";
}
</script>-->
<script type="text/javascript">
$(function() {
var date = new Date();
var currentMonth = date.getMonth();
var currentDate = date.getDate();
var currentYear = date.getFullYear();
$('#datepicker').datepicker({
maxDate: new Date(currentYear, currentMonth, currentDate)
});
});
</script>



<script type="text/javascript">
    function tabE(obj, e) {
        var e = (typeof event != 'undefined') ? window.event : e; // IE : Moz 
        if (e.keyCode == 13) {
            var ele = document.forms[0].elements;
            for (var i = 0; i < ele.length; i++) {
                var q = (i == ele.length - 1) ? 0 : i + 1; // if last element : if any other 
                if (obj == ele[i]) {
                    ele[q].focus();
                    break
                }
            }
            return false;
        }
    }
</script>
