<?php

    session_start();

    if(empty($_SESSION['username'])) {

   header('Location:login.php');

    }

    ?>

<html>

<head>

  <title>Stock Items</title>

 <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css">
  <script src="../dist/datatable/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
  <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/css/bootstrap-select.min.css" />
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
<script type="text/javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
  <style>

body {font-family: Arial, Helvetica, sans-serif;}

#error,#error0,#error1,#error2{

  color:red;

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



select#stock {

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



select#stock:focus {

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

include('../config/database_connection.php');

include('../config/functions.php');

$branch=0;

    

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

       <div class="col-md-4" style="float: right;">
          
        <?php
        include("../header.php");
        ?>
      </div>

        <h3 style="text-align: center;">Stock Report</h3>

          <hr>

              <div class="row">

                <div class="col-md-4"></div>

              <div class="col-md-3"> 

               <select name="stock" id="stock" class="form-control" style="width:250px;" >
                 <option value="">---Select---</option>
                 <option value="0">Out Of Stock</option>

                 <option value="1">In Stocks</option>
                 <option value="3">Categorywise Stock</option>
                  <option value="4">Category-Item Stock</option>
                
               </select> </div>

              <div class="col-md-3">
                 <button type="button" class="btn btn-success" onclick="fetchData()">Search <i class="fa fa-search"></i></button>

              <button type="button" class="btn btn-primary" onclick="PrintDiv()">Print <i class="fa fa-print"></i></button>

                <button type="submit" class="btn btn-danger" name="export">Export <i class="fa fa-file-excel-o"></i></button>

              </div>

              <div class="col-md-3">

                <input type="radio" checked="checked" value="s" onclick="fetchData_radio(this.value)" name="s" id="s" >Sale Amount<br>

                <input type="radio" value="p" name="s" id="s" onclick="fetchData_radio(this.value)" >Purchase Amount

              </div>

            </div></div>

            <div style="margin-top: 20px; background-color: #fff;" class="col-md-12 text-center" id="result">



            </div>

      </div>

  </form>





<script>

// $(function() {

//   var s='s';

//   $.ajax({

//     url: 'invoiceajax.php',

//     type: 'post',

//    data :{value:0,s:s},

//     success: function(response){ 

//     // alert(response);

//     if(response==0){

//            alert("No data found!");

//        }

//        else{

//     $('#result').html(response);

//     $('#stock_image').html('<img src="outstock.png" height="120px" style="background-color:red; border-radius:50%; border:2px solid black">');

//     }

//     }

//   });

// });

function fetchData()

{
  var value = document.getElementById("stock").value;
  var s = document.getElementById("s").value;



  $.ajax({

    url: 'invoiceajax.php',

    type: 'post',

   data :{value:value,s:s},

    success: function(response){ 

    // alert(response);

    if(response==0){

           alert("No data found!");

           //window.location.reload();

       }

       else{

    $('#result').html(response);

    // if(document.getElementById("stock").value==0)

    // {

    //   $('#stock_image').html('<img src="outstock.png" height="120px" style="background-color:red; border-radius:50%; border:2px solid black">');

    // }

    // if(document.getElementById("stock").value==1)

    // {

    //   $('#stock_image').html('<img src="instock.png" height="120px" style="background-color:orange; border-radius:50%; border:2px solid black">');

    // }
    // if(document.getElementById("stock").value==3)
    // {
    //     $('#stock_image').html('<img src="category.png" height="120px" style="background-color:lightblue; border-radius:50%; border:2px solid black">');
    // }
    // if(document.getElementById("stock").value==4)
    // {
    //     $('#stock_image').html('<img src="ca_item.png" height="120px" style="background-color:green; border-radius:50%; border:2px solid black">');
    // }

    }

    }

  });

}

function fetchData_radio(value1)

{

  var stock = document.getElementById("stock").value;

  $.ajax({

    url: 'invoiceajax.php',

    type: 'post',

   data :{value:stock,s:value1},

    success: function(response){ 

    //alert(response);

    if(response==0){

           alert("No data found!");

           //window.location.reload();

       }

       else{

    $('#result').html(response);

    }

    }

  });

}

function PrintDiv() 

{    

 var stock = document.getElementById("stock").value;

  var s = document.getElementById("s").value;

  $.ajax({

    url: 'print.php',

    type: 'post',

   data :{value:stock,s:s},

    success: function(response){ 

    //alert(response);

    if(response==0){

           alert("No data found!");

           //window.location.reload();

       }

       else{

   $('#result').html(response);

    var divName='result';

    var printContents = document.getElementById(divName).innerHTML;

      var originalContents = document.body.innerHTML;

      document.body.innerHTML = printContents;

      window.print();

      document.body.innerHTML = originalContents;

    }

    }

  });

}

</script>

 <script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>

  <link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">

  <!-- ------- Actived User in chat box------------- -->

<?php include '../footer.php' ?>



<!-- ------- End Actived User in chat box------------- -->

</body>

</html>

