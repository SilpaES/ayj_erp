<html>
<head>
  <title>Label Print</title>
 <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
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
      <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/css/bootstrap-select.min.css" />
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
  <style>
body {font-family: Arial, Helvetica, sans-serif;}
#error,#error0,#error1,#error2{
  color:red;
}
</style>
 

<?php 
include('../config/database_connection.php');
include('../config/functions.php');
 
?>
</head>
<body style="font-size: 11px;background-color: #068971; color: white;">


      


    <div class="container">
      <div class="col-md-12">
        <span style="padding-left: 40%; font-size: 23px; color: white; text-align: right;">Label Print</span>
                            
                            <span style="padding-left:25%;">
                            <?php

                            include("../header.php");

                            ?></span>
          <hr>
            <div class="row">
              <div class="col-md-3 col-md-offset-3">To :
          <select class="selectpicker form-control" name="party" data-show-subtext="true" id="party" data-live-search="true" required="required" onchange="get_customer_address(this.value)">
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
                      <option value="<?php echo $row['name']; ?>"><?php echo $row['name']; ?></option>
                      <?php
                    }
                  }
                  ?>
                </select>
              </div>
                <div class="col-md-2"> Layout :
               <select name="layout" id="layout" class="form-control">
                <option>Portrait</option>
                <option>Landscape</option>
               
              
                 <option>Landscape-Large</option>
               

              </select>
              </div>
            </div>
<br>
              <div class="row">
              <div class="col-md-5 col-md-offset-3">
                Address :
               <textarea name="address" class="form-control" id="address" rows="6" required="required" style="resize: none;"></textarea>
              </div>
            
            </div>
                 <br>
            <div class="row">
              <div class="col-md-5 col-md-offset-3">Caption :
            <input type="text" name="caption" class="form-control" id="caption" required="required" style="text-transform:uppercase;">
              </div>
            </div>
            <br>
              <div class="row">
              <div class="col-md-4 col-md-offset-3"><br><button type="button" class="btn btn-success" id="print" onclick="getsid()">Print...<i class="fa fa-print"></i></button>
                <button type="reset" class="btn btn-warning" id="clear" onClick="window.location.reload();">Clear</button></div>

            </div></div>

            <div style="margin-top: 20px; background-color: #fff;" class="col-md-12" id="result">
            </div>
      </div>
    </div>
  </form>

  <script>
  	//Fill Address when customer name chooses
  	function get_customer_address(value)
  {
   $.ajax({
    url: 'get_customer_address.php',
    type: 'post',
    data: { name: value},
    success: function(response){ 
    $('#address').html(response);
    }
  });
 }
  
  function getsid()
  {
    var address = document.getElementById("address").value;
    var caption = document.getElementById("caption").value;
    var party=document.getElementById("party").value;
     var layout=document.getElementById("layout").value;
   $.ajax({
    url: 'invoiceajax.php',
    type: 'post',
    data: {party: party, address: address, caption: caption, layout: layout},
    success: function(response){ 
   // alert(response);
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
 
</script>
 <script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <!-- ------- Actived User in chat box------------- -->
<?php 
include('../footer.php');
?>
<!-- ------- End Actived User in chat box------------- -->
</html>
