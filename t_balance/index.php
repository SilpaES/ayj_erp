<?php
    session_start();
    if(!isset($_SESSION['username'])) 
    {
      header('Location:../login.php');
      die();
    }
    ?>
    <html>
<head>
  <title>Trial Balance</title>
  <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
  <script src="https://code.jquery.com/jquery-3.3.1.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js"></script>
  <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>


<?php
include('../config/database_connection.php');
include('../config/functions.php');
  $cust="";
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
<style type="text/css">
  table tr td{
    font-size: 14px;
  }
  table.dataTable, table.dataTable th, table.dataTable td
  {
    box-sizing: border-box;
    font-size: 14px;
  }
</style>

<body>
   <div class="container">
      <div class="col-md-12">
       
         <form id="debit-card-report" action="export-report.php" method="post">
         <div class="row">
            <div class="col-md-3 ">From Date
               <input type="date" class="form-control"  name="from_date"  value="<?php echo date("Y-m-01"); ?>">
            </div>
            <div class="col-md-3">To Date
               <input type="date" name="to_date" class="form-control"  value="<?php echo date("Y-m-d"); ?>" >
            </div>
         
      
        
            <div class="col-md-2"><br>
               <button type="reset" class="btn btn-success" style="width: 100%" onclick="showReport()">View <i class="fa fa-search"></i></button>
            </div>
            <div class="col-md-2 "><br>
               <button type="submit" class="btn btn-success" style="width: 100%" name="export">Export <i class="fa fa-file-excel-o"></i></button>
             </div>
            <div class="col-md-2 "><br>
               <button type="reset" class="btn btn-warning" style="width: 100%" id="clear" onClick="window.location.reload();">Refresh <i class="fa fa-refresh "></i></button>
            </div>
            
         </div>
         </form>
         <hr style="border-top: solid 1px #000;"><br>
         <div class="col-md-12" id="result"></div>
      </div>
      <br><br><br>
   </div>
   </form>
   <?php include '../footer.php'; ?>
   <script type="text/javascript">
     
   function showReport()
   {
    console.log($("#debit-card-report").serialize());
    event.preventDefault();
    $.ajax({
        url:"export-report.php",
        method:"POST",
        data:$("#debit-card-report").serialize(),
        success:function(data){
        $('#result').html(data).show();
        
     }
    })
 
}

   </script>
</body>
</html>