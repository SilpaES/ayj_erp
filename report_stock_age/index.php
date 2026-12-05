<?php
    session_start();
    include('../config/database_connection.php');
    if(empty($_SESSION['username'])) {
   header('Location:login.php');
    }
    ?>
    <html>
<head>
  <title>Stock Ageing Report</title>
 <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css">
  <script src="../dist/datatable/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script type="text/javascript" charset="utf8" src="https://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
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

select#category {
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

select#category:focus {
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
        <h3 style="text-align: center;">Stock Ageing Report</h3>
          <hr>
            <div id="error"></div>
            <div id="error0"></div>
            <div id="error1"></div>
            
           <div class="row">
          <div class="col-md-3"> 
          	<select class="form-control" name="category" id="category">
          		<option value="0">---Choose Item Category---</option>
          		<?php
echo $query_catg = "SELECT distinct h.name as category,s.branch_id,h.id as category_id  FROM mst_item s LEFT JOIN mst_category h on s.catid = h.id WHERE s.branch_id='$branch'  ORDER BY h.name ASC";
$statement_catg = $connect->prepare($query_catg); 

            $statement_catg->execute();

            while($row_catg = $statement_catg->fetch(PDO::FETCH_ASSOC))
            {
              	?>
            
 <option value="<?php echo $row_catg['category_id'] ?>"><?php echo $row_catg['category'] ?> 
</option>
          		<?php
          	}
          		?>
          	</select></div>
          <div class="col-md-1"><br> Ageing
             </div>
              <div class="col-md-2">
               <input type="text" name="days" id="days" class="form-control" placeholder="Enter No.of Days"></div><div class="col-md-1"><br> Days
             </div>
             <div class="col-md-1">
               <button type="button" class="btn btn-success" onclick="age_report(1)">Search <i class="fa fa-search"></i></button></div>
               <div class="col-md-4">
              <button type="button" class="btn btn-primary" onclick="age_report(2)">Print <i class="fa fa-print"></i></button>
                <button type="submit" class="btn btn-danger" name="export" id="export">Export <i class="fa fa-file-excel-o"></i></button>
                
              </div>

            </div>
            <div style="margin-top: 20px; background-color: #fff;" class="col-md-12 text-center" id="result">

            </div>
      </div>
  </form>


<script>

function age_report(value){
	var days = document.getElementById("days").value;
   var category = document.getElementById("category").value;
	if(value==1)
	{
  $.ajax({
    url: 'invoiceajax.php',
    type: 'post',
   data:{days:days,category:category},
    success: function(response){ 
    //alert(response);
    if(response==0){
           alert("No data found!");
           window.location.reload();
       }
       else{
    $('#result').html(response);
    }
    }
  });
}
else if (value==2)
{
	$.ajax({
        url: 'print.php',
        type: 'post',
        data:{days:days,category:category},
        success: function(response){
        $('#result').html(response);
    var divName='result';
    var printContents = document.getElementById(divName).innerHTML;
      var originalContents = document.body.innerHTML;
      document.body.innerHTML = printContents;
      window.print();
      document.body.innerHTML = originalContents;
      
}
});
}
return 1;
}
</script>
 <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <!-- ------- Actived User in chat box------------- -->
<?php include '../footer.php' ?>

<!-- ------- End Actived User in chat box------------- -->
</body>
</html>
