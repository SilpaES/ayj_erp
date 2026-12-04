<html>

<head>

  <title>Accounts Report</title>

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

     input[type=text] {

  width: 100%;

  padding: 12px 20px;

  margin: 8px 0;

  box-sizing: border-box;

  border: none;

  background-color: skyblue;

  color: white;

}

/*select {



  /* styling */

  background-color: white;

  border: thick solid blue;

  border-radius: 4px;

  display: inline-block;

  font: inherit;

  line-height: 1.5em;

  padding: 0.5em 3.5em 0.5em 1em;



  /* reset */



  margin: 0;      

  -webkit-box-sizing: border-box;

  -moz-box-sizing: border-box;

  box-sizing: border-box;

  -webkit-appearance: none;

  -moz-appearance: none;

}

*/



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
        <h3 style="text-align: center;">Accounts Report</h3><hr></div>
         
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

          From Date<input type="text" class="form-control" id="dfrom" name="ddfrom"  value="<?php echo date('d-m-Y'); ?>"

          onchange="CheckDate();"></div>

          <div class="col-md-3">

            To Date<input type="text" name="ddto" class="form-control" id="dto" value="<?php echo date('d-m-Y'); ?>" onchange="CheckDate();"></div>

          </div>



          <input type="hidden" id="cid" name="cid" value="<?php echo $cid; ?>">

         

          <div class="row">

            <div class="col-md-2 col-md-offset-3">

            	<select name="account" id="account" class="form-control">

              <option value="1"> Profit & Loss</option>

              <option value="2"> Trail Balance</option>

              <option value="3"> Balance Sheet</option>
              <option value="4">Itemwise Profit_Loss</option>
               <option value="5">Categorywise Profit_Loss</option>

            </select></div>

            <div class="col-md-2">

           <button type="button" class="btn btn-success" id="save" onclick="getsid(1)">Search <i class="fa fa-search"></i></button> 

            <!--<button type="button" class="btn btn-primary" onclick="getsid(2)">Print <i class="fa fa-print"></i></button>--></div>

            <div class="col-md-2">

            <select name="export" id="export" class="form-control">

              <option value="">---Export Type---</option>

              <option value="1"> PDF</option>

              <option value="2"> EXCEL</option>

            </select>

          

          </div></div>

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





  function getsid(value)

  {

    var ddfrom = document.getElementById("dfrom").value;

    var ddto = document.getElementById("dto").value;

    CheckDate(document.getElementById("dto").value);

    var account = document.getElementById("account").value;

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

  if(value==1 ){

  	if(account==1 || account==4 || account==5)

  	{

      $.ajax({

        url: 'invoiceajax.php',

        type: 'post',

        data: {account:account,ddfrom: ddfrom, ddto: ddto},

        success: function(response){ 



          $('#result').html(response);



        }

      });

    }

    else if(account==2)

  	{

      $.ajax({

        url: '../Trial_Balance/invoiceajax.php',

        type: 'post',

        data: {ddfrom: ddfrom, ddto: ddto},

        success: function(response){ 



          $('#result').html(response);



        }

      });

    }

     else if(account==3)

  	{

      $.ajax({

        url: '../Balance_Sheet/invoiceajax.php',

        type: 'post',

        data: {ddfrom: ddfrom, ddto: ddto},

        success: function(response){ 



          $('#result').html(response);



        }

      });

    }

    }

    else if(value==2)

    {

      $.ajax({

        url: 'invoiceajax.php', 

        type: 'post',

        data: {ddfrom: ddfrom, ddto: ddto},

        success: function(response){

        $('#result').html(response);

    var divName='result';

    var printContents = document.getElementById(divName).innerHTML;
      document.body.innerHTML = printContents;

      window.print();
      window.location.reload();


        }

      });

    }

  }

return 1;

}

</script>



<script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>

<link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">

<?php include '../footer.php' ?>

<!-- ------- End Actived User in chat box------------- -->

</body>

</html>

