<!DOCTYPE html>

<html>

<head>

	<title></title>
	<?php 

	  session_start();

	  include('../config/database_connection.php');
	  
	?>

</head>

<body>

<form action="invoiceajax.php" method="post">

    <div class="col-md-12">

       
      <h3 style=" font-size: 18px; text-align: center;">
         
          <select style="text-align: center" id="type_rpt" onchange="CheckDate()">

            <option value="1"> Daily Report</option>

            <option value="2"> Weekly Report</option>

            <option value="3"> Monthly Report</option>

            <option value="4"> Annual Report</option>

            <option value="5">Custom</option>

          </select>
        
</h3>  <hr></div>

<script type="text/javascript">
	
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
  var date = new Date();
  var day =date.getDate();
  var month=date.getMonth()+1;
  var year=date.getFullYear();
  var from=year+'-'+month+'-'+day;
document.getElementById("dfrom").value = from;
var type_rpt = document.getElementById("type_rpt").value;
    if(type_rpt==1)
    {
        $("#dto").attr('type', 'text');
      var nameArr = from.split('-');
      document.getElementById("dto").value = nameArr[2]+"-"+nameArr[1]+"-"+nameArr[0];
    }
    else if(type_rpt==2)
    {
  $("#dto").attr('type', 'text');
 // Days you want to ADD
var date = new Date(from);
var last = new Date(date.getTime() + (7 * 24 * 60 * 60 * 1000));
var day =last.getDate();
var month=last.getMonth()+1;
var year=last.getFullYear();
var to=day+'-'+month+'-'+year;
document.getElementById("dto").value = to;
}
    else if(type_rpt==3)
    {
$("#dto").attr('type', 'text');
 // Days you want to ADD
var date = new Date(from);
var last = new Date(date.getTime() + (30 * 24 * 60 * 60 * 1000));
var day =last.getDate();
var month=last.getMonth()+1;
var year=last.getFullYear();
var to=day+'-'+month+'-'+year;
document.getElementById("dto").value = to;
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
</script>

</body>

</html>