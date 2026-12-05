<?php

    session_start();

    if(empty($_SESSION['username'])) {

   header('Location:login.php');

    }

    ?>

    <html>

<head>

  <title>Partywise Sales Return Report</title>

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

  <style>

body {font-family: Arial, Helvetica, sans-serif;}

#error,#error0,#error1,#error2{

  color:red;

}

</style>

 



<?php

include('../config/database_connection.php');

include('../config/functions.php');

  $cust="";

  $cid="";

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

?>

</head>

<body>

<form action="invoiceajax.php" method="post">

      <div class="container">

      <div class="col-md-4"></div>

      <div class="col-md-4">

      <h3 style="text-align: center;">Partywise Sales Return Report</h3><hr></div>

      <div class="col-md-2"></div>

      <div class="col-md-2" style="float: right;">
          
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

          </div>



          <input type="hidden" id="cid" name="cid" value="<?php echo $cid; ?>">

         <div class="row">

            <div class="col-md-3 col-md-offset-3">Party

             <select class="selectpicker form-control" name="party" data-show-subtext="true" id="party" data-live-search="true">

               <option value="">---Select Customer---</option>

               <?php

               $sql="SELECT DISTINCT name,lid FROM `accledger` ORDER BY name ASC";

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

          <div class="col-md-3">Tax Type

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

          <div class="row">

            <div class="col-md-2 col-md-offset-4">

             <br><button type="button" class="btn btn-success" id="save" onclick="getsid(1)">Search <i class="fa fa-search"></i></button> 

            <button type="reset" class="btn btn-success" onclick="getsid(2)">Print <i class="fa fa-print"></i></button></div>

            <div class="col-md-2"><br>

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

  	var cid = document.getElementById("party").value;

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

	    var party=document.getElementById("party").value;

      var taxtype=document.getElementById("taxtype").value;



      if(value==1){

	    $.ajax({

	    	url: 'invoiceajax.php',

	    	type: 'post',

	    	data: {cid: cid, ddfrom: ddfrom, ddto: ddto, party : party, taxtype: taxtype},

	    	success: function(response){ 

	    		$('#result').html(response);



	    	}

	    });

    }

    else if(value==2)

    {

      $.ajax({

        url: 'print.php',

        type: 'post',

        data: {cid: cid, ddfrom: ddfrom, ddto: ddto, party : party, taxtype: taxtype},

        success: function(response){

        $('#result').html(response);

    var divName='result';

    var printContents = document.getElementById(divName).innerHTML;

      var originalContents = document.body.innerHTML;

      document.body.innerHTML = printContents;

      window.print();

      document.body.innerHTML = originalContents;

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

