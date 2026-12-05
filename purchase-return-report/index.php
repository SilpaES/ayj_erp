
<html>
<head>
  <title>Purchase Return Report</title>
  <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css">
  <script src="../dist/datatable/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script type="text/javascript" charset="utf8" src="https://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
  <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/css/bootstrap-select.min.css" />
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.22/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.0.272/jspdf.debug.js"></script>
 <script type="text/javascript" src="jspdf.min.js"></script> 
 <script type="text/javascript" src="jquery-git.js"></script>

 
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
<body oncontextmenu="return false">
 <span style="float: right;">
                            <?php
                            include("../header.php");
                            ?></span>
                            <br>
                            <div class="container">
                               <div class="row">
                                <div class="col-md-10">
                              <h3><center>
                               <!--  <select class="form-control" id="report" style="width: 20%; color: red; font-weight: bold;">
                                  <option value="13">Sales Report</option>
                                  <option value="14">Purchase Report</option>
                                  <option value="115">Sales Return Report</option>
                                  <option value="116">Purchase Return Report</option>
                                  <option value="112">Inward Report</option>
                                  <option value="113">Outward Report</option>
                                </select> -->
                             Purchase Return Report
                             </center></h3></div><br>
                             <div class="col-md-2"><center>
          <button style="width: 50%; margin-left: -80px" type="button" class="btn btn-warning" id="graph" onclick="getsid(3)">Graph<i class="fa fa-line-chart"></i> </button> </div>
          </div>
          <div class="row">
            <div class="col-md-2">Reports
        <?php
        $sql="SELECT ord,submenu_name,submenu_mainid  FROM `sub_menu` WHERE submenu_mainid=116 ORDER BY ord ASC";
                  $statement = $connect->prepare($sql);
                  ?>
          <select style="text-align: center;" id="sale_rpt" onchange="Checktype(this.value)" class="form-control">
             <option value="0">---Select---</option>
          <?php
          if($statement->execute())
               {
                $i=0;
                while($row = $statement->fetch(PDO::FETCH_ASSOC))
                {
                  $i++;
                  ?>
                  <option class="<?php echo $row['submenu_mainid']; ?>" value="<?php echo $row['ord']; ?>"><?php echo $row['submenu_name']; ?></option>
                  <?php
                }
              }
              ?>
          </select>
        </div>
          <div class="col-md-2">Period
<select style="text-align: center;" id="type_rpt" onchange="CheckDate()" class="form-control">
            <option value="1"> Daily </option>
            <option value="2"> Weekly </option>
            <option value="3"> Monthly </option>
            <option value="4"> Annual</option>
            <option value="5">Custom</option>
          </select>
        </div>  <div class="col-md-2">
          <div style="display: none" id="fromday">
From Date
            <input type="date" class="form-control" id="dfrom" name="ddfrom" value="<?php echo date("Y-m-d"); ?>"   onchange="Checknew_Date()">
          </div>
        </div>
        <div class="col-md-2">
          <div style="display: none" id="today">
          To date
<input type="text" name="ddto" class="form-control" id="dto" 
value="<?php echo date("d-m-Y"); ?>" style="color:black; "></div></div>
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
          
          </div>
  <div id="type_of_year" style="display: none">Year
            <select class="selectpicker form-control" name="year" data-show-subtext="true" id="year" data-live-search="true">
               <option value="">---Select Year---</option>
               <?php
                $sql="SELECT LEFT(from_date,4) as fromdate FROM `fin_yr`";
    
                $statement = $connect->prepare($sql);
                $statement->execute(); 
                while($row = $statement->fetch(PDO::FETCH_ASSOC))
                {
                  ?>
                  <option><?php echo $row['fromdate']; echo "-"; echo $row['fromdate']+1; ?></option>
                  <?php
                }
              
              ?>
            </select>
          
          </div>

        </div>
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

        <center>
          <canvas id="graphCanvas" style="max-width: 60% !important; max-height: 60%"></canvas>
    </center>
          <div style="margin-top: 20px; background-color: #fff;" class="col-md-12" id="result">
        
   
          </div>

    </form>
    <script type="text/javascript" src="Chart.min.js"></script>
<script>
// $(document).ready(function($) {
//    var selected_report= $("#report").val(); // get the selected state
//     $("#sale_rpt").children().hide(); // hide all the options
//     $("." + selected_report).show();
//   $("#report").change(function() {
//     var selected_report= $("#report").val(); // get the selected state
//     $("#sale_rpt").children().hide(); // hide all the options
//     $("." + selected_report).show(); // only show cities in selected state
//   });
// });
  function Checktype(val)
  {
        var type_rpt = document.getElementById("type_rpt").value;
    var sale_rpt = document.getElementById("sale_rpt").value;

   if(sale_rpt==1)
      {
        document.getElementById("fromday").style.display="none";
      document.getElementById("today").style.display="none";
      document.getElementById("graph").style.display="block";
      document.getElementById("type_of_year").style.display="block";


      }
    else
    {
      
      document.getElementById("type_of_year").style.display="none";
      document.getElementById("fromday").style.display="block";
      document.getElementById("today").style.display="block";
       document.getElementById("graph").style.display="none";

    }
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
    var sale_rpt = document.getElementById("sale_rpt").value;
     if(sale_rpt==1)
      {
        document.getElementById("fromday").style.display="none";
      document.getElementById("today").style.display="none";
      document.getElementById("graph").style.display="block";
      document.getElementById("type_of_year").style.display="block";
      }
    else
    {
     
      document.getElementById("type_of_year").style.display="none";
       document.getElementById("fromday").style.display="block";
      document.getElementById("today").style.display="block";
       document.getElementById("graph").style.display="none";
    }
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

      var report=116;
      if(value==1){
      
      var sale_rpt=document.getElementById("sale_rpt").value;

      if(sale_rpt==1)
      {
       var type_rpt=document.getElementById("type_rpt").value;
       var year=document.getElementById("year").value;
       
	     $.ajax({
	    	url: 'invoiceajax.php',
	    	type: 'post',
	    	data: {type_rpt:type_rpt,year:year,report:report},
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
        data: {ddfrom: ddfrom, ddto: ddto, party : party, r:r,report:report},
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
        data: {ddfrom: ddfrom, ddto: ddto, item: item,report:report},
        success: function(response){
          $('#result').html(response);
        }
      });
     }
      if(sale_rpt==4)
      {
      var r = confirm("Detailed Report?");
      $.ajax({
        url: 'gst_invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto,taxtype: taxtype, r:r,report:report},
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
        data: {ddfrom: ddfrom, ddto: ddto, party : party,report:report},
        success: function(response){
          $('#result').html(response);
        }
      });
     }
  if(sale_rpt==6)
      {
        if(report==13 || report==14)
        {
      $.ajax({
        url: 'high_party_invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto, party : party,report:report},
        success: function(response){
          $('#result').html(response);
        }
      });
       }
      else if(report==112)
       {
        $.ajax({
        url: '../partywise_inward/invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto, party : party,report:report},
        success: function(response){
          $('#result').html(response);
        }
      });
       }
      else if(report==113)
       {
        $.ajax({
        url: '../partywise_outward/invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto, party : party,report:report},
        success: function(response){
          $('#result').html(response);
        }
      });
       }
      else if(report==115 )
       {
        $.ajax({
        url: '../partywise_sal_return/invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto, party : party,report:report},
        success: function(response){
          $('#result').html(response);
        }
      });
       }
      else if(report==116)
       {
        $.ajax({
        url: '../partywise_pur_return/invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto, party : party,report:report},
        success: function(response){
          $('#result').html(response);
        }
      });
       }
     }
  if(sale_rpt==7)
      {
        if(report==13 || report==14)
        {
      $.ajax({
        url: 'high_item_invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto, item : item,report:report},
        success: function(response){
          console.log(response);
          $('#result').html(response);
        }
      });

    }
     if(report==112)
        {
      $.ajax({
        url: '../report_inward/invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto, item : item,report:report},
        success: function(response){
          console.log(response);
          $('#result').html(response);
        }
      });
      
    }
 if(report==113)
        {
      $.ajax({
        url: '../report_outward/invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto, item : item,report:report},
        success: function(response){
          console.log(response);
          $('#result').html(response);
        }
      });
      
    }
 if(report==115)
        {
      $.ajax({
        url: '../report_salesReturn/invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto, item : item,report:report},
        success: function(response){
          console.log(response);
          $('#result').html(response);
        }
      });
      
    }
 if(report==116)
        {
      $.ajax({
        url: '../itemwise_pur_return/invoiceajax.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto, item : item,report:report},
        success: function(response){
          console.log(response);
          $('#result').html(response);
        }
      });
      
    }


     }
     if(sale_rpt==8)
      {
      	$.ajax({
        url: 'tax_rpt.php',
        type: 'post',
        data: {ddfrom: ddfrom, ddto: ddto},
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
    else if(value==3)
    {
        document.getElementById("result").innerHTML = "";
        
        showGraph();
        }
     
    }

 function showGraph()
        {
            {
               var report = $("#report").val();
               var type_rpt = $("#type_rpt").val();
               var year = $("#year").val();

                $.post("graph_fetch.php",{report: report, type_rpt: type_rpt, year: year},
                function (data)
                {
                  var obj= JSON.parse(data);
                    console.log(obj);
                     var name = [];
                    var marks = [];

                    for (var i in obj) {
                        name.push(obj[i].name);
                        marks.push(obj[i].marks);
                    }
                     
                     // if (chartdata) {
                     // chartdata.destroy();
                     //   }
                    var chartdata = {
                        labels: name,
                        datasets: [
                            {
                                label: 'Net Amt',
                                backgroundColor: '#6495ED',
                                borderColor: '#46d5f1',
                                hoverBackgroundColor: '#CCCCCC',
                                hoverBorderColor: '#666666',
                                data: marks
                            }
                        ]
                    };
                    var graphTarget = $("#graphCanvas");
                    if(window.bar != undefined) 
                    window.bar.destroy();
                     window.bar = new Chart(graphTarget, {
                        type: 'bar',
                        data: chartdata
                    });
                });
            }
        }
</script>

<script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">


</body>
</html>
