<?php
include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
session_start();
$roleid =$_SESSION['role_id'];
if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {
    ?><script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
   //header('Location:../login.php');
   exit;
}



 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}
$query_com = "SELECT * FROM `company` WHERE id='".$_SESSION['company']."'";
	$statement_company = $connect->prepare($query_com);
	if($statement_company->execute())
	{
	  $row_com = $statement_company->fetch(PDO::FETCH_ASSOC);
	  //print_r($row_com);

	      	$query_branch = "SELECT * FROM `branch` WHERE id='".$branch."'";
			$statement_branch = $connect->prepare($query_branch );
			if($statement_branch ->execute())
			{
			  $row_branch = $statement_branch ->fetch(PDO::FETCH_ASSOC);
			  //print_r($row_com);
			 
		}
	}
?>
<title>Job Cards</title>
 <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css">


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.3.1.js"></script>
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap.min.js"></script>

<style type="text/css">
    .col-sm-6{
        width:100%!Important;
    }
    div.dataTables_wrapper div.dataTables_filter{
        text-align: left!Important;
        float:left;
        width:100%!Important;
        margin-left: 5%;
        font-size: 12px;

    }
    #example_length,#example_info{
        display: none;
    }
    thead{
        background-color: #1582dc;
        color: #eff8ff;
    }
    #example{
        margin-left: auto;
        margin-right: auto;
    }
    #example_paginate{
        margin-right: 9%;
    }
    td,th{
        padding:2px!Important;
        font-size: 14px;
    }
    a{
        padding:4px!Important;
        font-size: 14px;
    }

</style>


<span style="padding-left: 40%; font-size: 20px; text-align: right;">List Jobs</span>
                            
                            


<body style="font-size: 11px;font-weight: bold;" >

<table id="example" class="table table-striped table-bordered" style="width:70%">

        <thead>
            <tr>
                <th>Date</th>
                <th>Job No</th>
                <th>Customer</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql="SELECT job_card.*, accledger.name as customer FROM `job_card` LEFT JOIN accledger ON job_card.custid=accledger.lid ORDER BY job_no DESC";
        $statement = $connect->prepare($sql);
        if($statement->execute())
        {
            while($row = $statement->fetch(PDO::FETCH_ASSOC))
            {
                
                ?>   
                <tr>
                    <td><?php echo $row['date']; ?></td>
                    <td><?php echo $row_branch['code']."-".$row['date']."-".'00'.$row['job_no'];  ?></td>
                    <td><?php echo $row['customer']; ?></td>
                     <td> <a target="_new" title="Edit?" href="index.php?id=<?php echo $row['job_no']?>">
                  <button type="button" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i>
                  </button>
                </a>
                <button type="button" onclick="clickpop(<?php echo $row['job_no']; ?>);" class="btn btn-primary btn-xs" id="printBtn_<?php echo $i; ?>"> <i class="glyphicon glyphicon-print" aria-hidden="true"></i></button>

              <button type="button" onclick="removeinv(<?php echo $row['job_no'] ?>);" class="btn btn-danger btn-xs" title="Delete?" > <i class="glyphicon glyphicon-trash" aria-hidden="true"></i></button>
            
            
                </td>
                      
            
                <?php
            }
        }
        ?>
        </tbody>
        
    </table>
<script>
$(document).ready(function() {
    $('#example').DataTable( {
        //"order": [[ 0, "desc" ]],
        "order": false
    } );
} );
 function clickpop(invid){

printWindow = window.open('print.php?id='+invid, '_blank');
      //  printWindow.print(); 
   }
function removeinv(id){
    var r = confirm("Are you sure want to delete this # ."+id+"?");
    if (r == true) {
         var rec = prompt("Reason for deletion");
     $.ajax({
    url: 'removeinv.php',
    type: 'post',
    data: {id: id , rec: rec},
    success: function(response){
        if(response==1){
            alert("Record Deleted Successfully");
            location.reload();
        }
        
}
});
}
else{
           // alert("Record Not Deleted!");
            
        }
}
</script>
<script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <!-- ------- Actived User in chat box------------- -->

<!-- ------- End Actived User in chat box------------- -->