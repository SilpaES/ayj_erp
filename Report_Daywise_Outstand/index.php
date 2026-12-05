<html>
<head>
  <title>Daywise Outstand Report</title>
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
    select {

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


/* arrows */

select#ledger {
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

select#ledger:focus {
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
       <div class="col-md-4" style="float: right;">
          
        <?php
        include("../header.php");
        ?>
      </div>
      <h3 style="text-align: center;">Daywise Outstand Report</h3>
      <hr>

      <div class="row">
        <div class="col-md-3">
        </div>
          <div class="col-md-3">
<?php
$sqlbrnch = "select lid, name from accledger ORDER BY name ASC";
  $statementbrnch = $connect->prepare($sqlbrnch);
  $statementbrnch->execute();
  ?>
          <select class="selectpicker form-control"  data-show-subtext="true" data-live-search="true" name="ledger" id="ledger">
            <option value="0">---Select Customer</option>
           <?php
           while($rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC))
           {
            ?>
            <option value="<?php echo $rowbrnch['lid'] ?>"><?php echo $rowbrnch['name'] ?></option>
            <?php
           }
           ?>
          </select>
         </div>
        
          <div class="col-md-4"><button type="button" class="btn btn-success" id="save" onclick="getsid()">Search <i class="fa fa-search"></i></button>
            
            <button type="reset" class="btn btn-primary" onclick="PrintDiv()">Print <i class="fa fa-print"></i></button>
            <button type="submit" class="btn btn-danger" name="export">Export <i class="fa fa-file-excel-o"></i></button>
          </div>
        </div>
        </div>
          <div style="margin-top: 20px; background-color: #fff;" class="col-md-12" id="result">
          </div>
    </form>

  <script type="text/javascript">

  function getsid()
  {
    var ledger = document.getElementById("ledger").value;
	    $.ajax({
	    	url: 'invoiceajax.php',
	    	type: 'post',
	    	data: {ledger:ledger},
	    	success: function(response){ 
	    		$('#result').html(response);

	    	}
	    });
	
return 1;
}

function PrintDiv() 
{    
   var ledger = document.getElementById("ledger").value;
      $.ajax({
        url: 'print.php',
        type: 'post',
        data: {ledger:ledger},
        success: function(response){ 
$('#result').html(response);
    var divName='result';
    var printContents = document.getElementById(divName).innerHTML;
      var originalContents = document.body.innerHTML;
      document.body.innerHTML = printContents;
      window.print();
      
      window.location.href="index.php"
        }
      });
  
return 1;
}
</script>
<script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
<link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
<?php include '../footer.php' ?>
<!-- ------- End Actived User in chat box------------- -->
</body>
</html>
