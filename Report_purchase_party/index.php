
<html>
<head>
  <title>Purchase Report</title>
  <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css">
  <script src="../dist/datatable/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
  <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/css/bootstrap-select.min.css" />
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.22/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.0.272/jspdf.debug.js"></script>
  <style>
    body {font-family: Arial, Helvetica, sans-serif;}
    #error,#error0,#error1,#error2{
      color:red;
    }
/* arrows */

select#dfrom, select#dto, select#party, select#taxtype, select#export {
  background-image:
    linear-gradient(45deg, transparent 50%, blue 50%),
    linear-gradient(135deg, blue 50%, transparent 50%),
    linear-gradient(to right, skyblue, skyblue);
  background-position:
    calc(100% - 20px) calc(1em + 2px),
    calc(100% - 15px) calc(1em + 2px),
    100% 0;
  background-size:
    5px 5px,
    5px 5px,
    2.5em 2.5em;
  background-repeat: no-repeat;
}

select#dfrom, select#dto, select#party, select#taxtype, select#export:focus {
  background-image:
    linear-gradient(45deg, red 50%, transparent 50%),
    linear-gradient(135deg, transparent 50%, white 50%),
    linear-gradient(to right, gray, gray);
  background-position:
    calc(100% - 15px) 1em,
    calc(100% - 20px) 1em,
    100% 0;
  background-size:
    5px 5px,
    5px 5px,
    2.5em 2.5em;
  background-repeat: no-repeat;
  border-color: grey;
  outline: 0;
}
  </style>


  <?php 
  session_start();
  if($_SESSION==[])
  {
    header('location:../login.php');
  }
  include('../config/database_connection.php');
  $branch=$_SESSION['branch'];
  $cust="";
  $cid="";
  ?>
</head>
<body>
 <span style="float: right;">
                            <?php
                            include("../header.php");
                            ?></span>
                            <br>
                            <div class="container">
                              <h3><center>Purchase Report</center></h3>
         <div class="row">
            <div class="col-md-2">Reports
              <select style="text-align: center;" id="sale_rpt" onchange="Checktype(this.value)" class="form-control">
            <option value="1"> Purchase Report</option>
            <option value="2"> Partywise Purchase</option>
            <option value="3"> Itemwise Purchase</option>
            <option value="4"> GSTwise Purchase</option>
            <option value="5"> Partywise GST Purchase</option>
            <option value="6"> Partywise Higher Purchase</option>
            <option value="7"> Itemwise Higher Purchase</option>
          </select>
      </div>
          <div class="col-md-2">Period
            <select style="text-align: center;" id="type_rpt" onchange="CheckDate()" class="form-control">
            <option value="1"> Daily </option>
            <option value="2"> Weekly </option>
            <option value="3"> Monthly </option>
            <option value="4"> Annual</option>
            <option value="5"> Custom</option>
          </select>
        </div>  <div class="col-md-2">
From Date
            <input type="date" class="form-control" id="dfrom" name="ddfrom" value="<?php echo date("Y-m-d"); ?>" onchange="Checknew_Date()">
        </div>
        <div class="col-md-2">
          To date
<input type="text" name="ddto" class="form-control" id="dto" 
value="<?php echo date("d-m-Y"); ?>" style="color:black"></div>
<div class="col-md-2">
              <div id="type_of_party" style="display: none">Party
             <select class="selectpicker form-control" name="party" data-show-subtext="true" id="party" data-live-search="true">
               <option value="">---Select Customer---</option>
               <?php
               $sql="SELECT DISTINCT LEFT(name,15) AS name,lid FROM `accledger` ORDER BY name ASC";
                  //echo $sql;
               $statement = $connect->prepare($sql);
               if($statement->execute())
               {
                $i=0;
                while($row = $statement->fetch(PDO::FETCH_ASSOC))
                {
                  $i++;
                  ?>
                  <option value="<?php echo $row['lid']; ?>"><?php echo $row['name']; ?></option>
                  <?php
                }
              }
              ?>
            </select>
          </div>
           <div id="type_of_item" style="display: none">Item
            <?php
        $sql="SELECT DISTINCT LEFT(name,15) AS name,id  FROM `mst_item` WHERE code!='' AND barcode!='' AND branch_id='".$branch."' GROUP BY name ORDER BY name ASC";
                  $statement = $connect->prepare($sql);
                  ?>
           <select class="selectpicker form-control" name="item" data-show-subtext="true" id="item" data-live-search="true" style="max-width: 40%">
               <option value="">---Select Item---</option>
                <?php
                  if($statement->execute())
                  {
                    $i=0;
                    while($row = $statement->fetch(PDO::FETCH_ASSOC))
                    {
                    ?>
                          <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
                          <?php
                        }
                      }
                  ?>
                </select>
</div>
          <div id="type_of_tax" style="display: none">Tax-Type
            <select class="selectpicker form-control" name="taxtype" data-show-subtext="true" id="taxtype" data-live-search="true">
               <option value="">---Select TaxType---</option>
               <?php
               $sql="SELECT DISTINCT gcap,id FROM `genopt` WHERE glist='Etype' ORDER BY id ASC";
                  //echo $sql;
               $statement = $connect->prepare($sql);
               if($statement->execute())
               {
                $i=0;
                while($row = $statement->fetch(PDO::FETCH_ASSOC))
                {
                  $i++;
                  ?>
                  <option value="<?php echo $row['id']; ?>"><?php echo $row['gcap']; ?></option>
                  <?php
                }
              }
              ?>
            </select>
          
          </div></div>
     <div class="col-md-2"><br>    
<button type="button" class="btn btn-success" id="save" onclick="getsid(1)">Search <i class="fa fa-search"></i></button> 
            <button type="reset" class="btn btn-primary" onclick="getsid(2)">Print <i class="fa fa-print"></i></button>
          </div></div>
          <br>
        <div class="row">
          <div class="col-md-10"></div>
          <div class="col-md-2">
             <select name="export" id="export" class="form-control">
              <option value="">---Export In---</option>
              <option value="1"> PDF</option>
              <option value="2"> EXCEL</option>
            </select>
          
          </div>

      </div>
          <div style="margin-top: 20px; background-color: #fff;" class="col-md-12" id="result">
          </div>
    </form>
<script>
  function Checktype(val)
  {
    if(val==1)
    {
      document.getElementById("type_of_tax").style.display='none';
      document.getElementById("type_of_party").style.display='none';
      document.getElementById("type_of_item").style.display='none';
    }
    else if(val==2)
    {
      document.getElementById("type_of_tax").style.display='none';
      document.getElementById("type_of_party").style.display='block';
      document.getElementById("type_of_item").style.display='none';
    }
    else if(val==3)
    {
      document.getElementById("type_of_tax").style.display='none';
      document.getElementById("type_of_party").style.display='none';
      document.getElementById("type_of_item").style.display='block';
    } 
    else if(val==4)
    {
      document.getElementById("type_of_tax").style.display='block';
      document.getElementById("type_of_party").style.display='none';
      document.getElementById("type_of_item").style.display='none';
    }  
    else if(val==5)
    {
      document.getElementById("type_of_tax").style.display='none';
      document.getElementById("type_of_party").style.display='block';
      document.getElementById("type_of_item").style.display='none';
    }
    else if(val==6)
    {
      document.getElementById("type_of_tax").style.display='none';
      document.getElementById("type_of_party").style.display='block';
      document.getElementById("type_of_item").style.display='none';
    } 
    else if(val==7)
    {
      document.getElementById("type_of_tax").style.display='none';
      document.getElementById("type_of_party").style.display='none';
      document.getElementById("type_of_item").style.display='block';
    } 

  }
 function Checknew_Date()
{
    var ddfrom = document.getElementById("dfrom").value;
    var type_rpt = document.getElementById("type_rpt").value;
    if(type_rpt==1)
    {
      var nameArr = ddfrom.split('-');
      document.getElementById("dto").value = nameArr[2]+"-"+nameArr[1]+"-"+nameArr[0];
    }
    else if(type_rpt==2)
    {
 // Days you want to ADD
var date = new Date(ddfrom);
var last = new Date(date.getTime() + (7 * 24 * 60 * 60 * 1000));
var day =last.getDate();
var month=last.getMonth()+1;
var year=last.getFullYear();
var to=day+'-'+month+'-'+year;
document.getElementById("dto").value = to;
}
    else if(type_rpt==3)
    {
 // Days you want to ADD
var date = new Date(ddfrom);
var last = new Date(date.getTime() + (30 * 24 * 60 * 60 * 1000));
var day =last.getDate();
var month=last.getMonth()+1;
var year=last.getFullYear();
var to=day+'-'+month+'-'+year;
document.getElementById("dto").value = to;
}
else if(type_rpt==4)
    {
var date = new Date(ddfrom);
var last = new Date(date.getTime() + (365 * 24 * 60 * 60 * 1000));
var day =last.getDate();
var month=last.getMonth()+1;
var year=last.getFullYear();
var to=day+'-'+month+'-'+year;
document.getElementById("dto").value = to;
}
}
function CheckDate()
{
  var now = new Date();
    var month = (now.getMonth() + 1);               
    var day = now.getDate();
    if (month < 10) 
        month = "0" + month;
    if (day < 10) 
        day = "0" + day;
    var today = now.getFullYear() + '-' + month + '-' + day;
 
    var type_rpt = document.getElementById("type_rpt").value;

    if(type_rpt==1)
    {
         $('#dfrom').val(today);
        $("#dto").attr('type', 'text');
      var nameArr = today.split('-');
      document.getElementById("dto").value = nameArr[2]+"-"+nameArr[1]+"-"+nameArr[0];
    }
    else if(type_rpt==2)
    {
      $("#dto").attr('type', 'text');

      var today_rev =  day+'-'+month+'-'+now.getFullYear();
    
      var last = new Date(now.getTime() - (7 * 24 * 60 * 60 * 1000));
      var day =last.getDate();
      var month=last.getMonth()+1;
      var year=last.getFullYear();
      if (month < 10) 
        month = "0" + month;
    if (day < 10) 
        day = "0" + day;

      var to = year + '-' + month + '-' + day;
      $('#dto').val(today_rev);
      $("#dfrom").val(to);
  }
    else if(type_rpt==3)
    {
      $("#dto").attr('type', 'text');

      var today_rev =  day+'-'+month+'-'+now.getFullYear();
    
      var last = new Date(now.getTime() - ((day-1) * 24 * 60 * 60 * 1000));
      var day =last.getDate();
      var month=last.getMonth()+1;
      var year=last.getFullYear();
      if (month < 10) 
        month = "0" + month;
    if (day < 10) 
        day = "0" + day;

      var to = year + '-' + month + '-' + day;
      $('#dto').val(today_rev);
      $("#dfrom").val(to);
}
    else if(type_rpt==4)
    {
        $("#dto").attr('type', 'text');
        var financial_year = "";
        var today = new Date();
        if ((today.getMonth() + 1) <= 3) {
            financial_year = (today.getFullYear() - 1) + "-" + today.getFullYear()
        } else {
            financial_year = today.getFullYear() + "-" + (today.getFullYear() + 1)
        }
var nameArr = financial_year.split('-');
var first = nameArr[0];
var second = nameArr[1];
 document.getElementById("dfrom").value = first+"-04-01";
document.getElementById("dto").value = "31-03-"+second;
}
else
{
  $("#dto").attr('type', 'date');
  document.getElementById("dto").style.readonly="false";
}
}
  function getsid(value)
  {
  	var ddfrom = document.getElementById("dfrom").value;
  	var ddto = document.getElementById("dto").value;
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
	    var party=document.getElementById("party").value;
      var taxtype=document.getElementById("taxtype").value;
      var item =document.getElementById("item").value;
      if(value==1){
      
      var sale_rpt=document.getElementById("sale_rpt").value;
      if(sale_rpt==1)
      {
      var r = confirm("Detailed Report?");
	    $.ajax({
	    	url: 'invoiceajax.php',
	    	type: 'post',
	    	data: {ddfrom: ddfrom, ddto: ddto,r:r},
	    	success: function(response){
	    		$('#result').html(response);
	    	}
	    });
     }
    if(sale_rpt==2)
      {
      var r = confirm("Detailed Report?");
      $.ajax({
        url: 'party_invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto, party : party, r:r},
        success: function(response){
          $('#result').html(response);
        }
      });
     }
      if(sale_rpt==3)
      {
      $.ajax({
        url: 'item_invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto, item: item},
        success: function(response){
          $('#result').html(response);
        }
      });
     }
      if(sale_rpt==4)
      {
      $.ajax({
        url: 'gst_invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto,taxtype: taxtype},
        success: function(response){
          $('#result').html(response);
        }
      });
     }
      if(sale_rpt==5)
      {
      $.ajax({
        url: 'party_gst_invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto, party : party},
        success: function(response){
          $('#result').html(response);
        }
      });
     }
  if(sale_rpt==6)
      {
      $.ajax({
        url: 'high_party_invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto, party : party},
        success: function(response){
          $('#result').html(response);
        }
      });
     }
  if(sale_rpt==7)
      {
      $.ajax({
        url: 'high_item_invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto, item : item},
        success: function(response){
          console.log(response);
          $('#result').html(response);
        }
      });
     }



    }
    else if(value==2)
    {

    var divName='result';
    var printContents = document.getElementById(divName).innerHTML;
      var originalContents = document.body.innerHTML;
      document.body.innerHTML = printContents;
      window.print();
      document.body.innerHTML = originalContents;
      window.location.reload(); 
    }
}
</script>

<script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
<link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
<?php include '../footer.php' ?>
<!-- ------- End Actived User in chat box------------- -->
</body>
</html>
