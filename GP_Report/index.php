<html>
<head>
  <title>GP Report</title>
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
  <style>
    body {font-family: Arial, Helvetica, sans-serif;}
    #error,#error0,#error1,#error2{
      color:red;
    }
     input[type=text] {
  width: 100%;
  padding: 12px 20px;
  margin: 8px 0;
  box-sizing: border-box;
  border: none;
  background-color: skyblue;
  color: white;
}
  </style>


  <?php 
  session_start();
  include('../config/database_connection.php');
  $cust="";
  $cid="";
  ?>
</head>
<body>




  <form action="invoiceajax.php" method="post">

       <div class="container">
      <div class="col-md-4"></div>
        <div class="col-md-4">
        <h3 style="text-align: center;">GP Report</h3><hr></div>
          
        <div class="col-md-4" style="float: right;">
          
        <?php
        include("../header.php");
        ?>
      </div>
      
      <div id="error"></div>
      <div id="error0"></div>
      <div id="error1"></div>

      <div class="row">
        <div class="col-md-3 col-md-offset-3">
          From Date<input type="text" class="form-control" id="dfrom" name="ddfrom"  value="<?php echo date("d-m-Y"); ?>"
          onchange="CheckDate();"></div>
          <div class="col-md-3">
            To Date<input type="text" name="ddto" class="form-control" id="dto"  value="<?php echo date("d-m-Y"); ?>" onchange="CheckDate();"></div>
          </div><br>
          <div class="row">
            <div class="col-md-5"></div>
          <div class="col-md-4"><br><button type="button" class="btn btn-success" id="save" onclick="getsid()">Search <i class="fa fa-search"></i></button>
             <button type="reset" class="btn btn-primary" onclick="PrintDiv()">Print <i class="fa fa-print"></i></button>
            <button type="submit" class="btn btn-danger" name="export">Export <i class="fa fa-file-excel-o"></i></button>
           
          </div>
        </div>
        </div>
          <div style="margin-top: 20px; background-color: #fff;" class="col-md-12" id="result">
          </div>
    </form>


    <script>
      $(function() {
        var currentYear = (new Date).getFullYear();
        var currentMonth = (new Date).getMonth();
        var currentDay = (new Date).getDate();

        $("#dfrom").datepicker({
          dateFormat: 'dd-mm-yy',
          maxDate: new Date(currentYear, currentMonth, currentDay)
        });
        $("#dto").datepicker({
          dateFormat: 'dd-mm-yy',
          maxDate: new Date(currentYear, currentMonth, currentDay)
        });
      });
    </script>

    <script>

   
      function CheckDate()
      {

        var ddfrom = document.getElementById("dfrom").value;
        var ddto = document.getElementById("dto").value;
    var varDate = new Date(ddfrom); //dd-mm-YYYY
    var today = new Date(ddto);

    if(today < varDate) 
    {
      var btn = document.getElementById("save").disabled = true;
      document.getElementById("error").innerHTML="Invalid date!";
      document.getElementById("error0").innerHTML="";
      document.getElementById("error1").innerHTML="";
    }
    else
    {
      var btn = document.getElementById("save").disabled = false;
      document.getElementById("error").innerHTML="";
      document.getElementById("error0").innerHTML="";
      document.getElementById("error1").innerHTML="";
    }
  }


  function getsid()
  {
  	var ddfrom = document.getElementById("dfrom").value;
  	var ddto = document.getElementById("dto").value;
  	CheckDate(document.getElementById("dto").value);
  	if(ddfrom===""||ddto==="")
  	{
  		if(ddfrom==="")
  		{
  			document.getElementById("error0").innerHTML="From date Required!";
  		}
  		if(ddto==="")
  		{
  			document.getElementById("error1").innerHTML="To date Required!";
  		}
  	}
  	else
  	{
  		document.getElementById("error0").innerHTML="";
  		document.getElementById("error1").innerHTML="";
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
	    $.ajax({
	    	url: 'invoiceajax.php',
	    	type: 'post',
	    	data: {ddfrom: ddfrom, ddto: ddto},
	    	success: function(response){ 
	    		$('#result').html(response);

	    	}
	    });
	}
return 1;
}

function PrintDiv() 
{    
	var divToPrint = document.getElementById('result');
	var popupWin = window.open();
	popupWin.document.open();
	popupWin.document.write('<html><style type="text/css">table, th, td { font-size: 10px !important;line-height: 0.3 !important;} h4{font-size: 18px;}</style><body onload="window.print(),self.close();">' + divToPrint.innerHTML);
	popupWin.document.close();
}
</script>
<script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
<link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
<?php include '../footer.php' ?>
<!-- ------- End Actived User in chat box------------- -->
</body>
</html>
