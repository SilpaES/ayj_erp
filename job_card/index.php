<!-- Include a required theme -->
<link rel="stylesheet" href="@sweetalert2/themes/dark/dark.css">
<script src="sweetalert2/dist/sweetalert2.min.js"></script>
<?php
session_start();
include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 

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
		
			$query_branchfinsrno = "SELECT * FROM `branchfinsrno` WHERE brid='".$branch."' AND finid='".$_SESSION['finid']."'";
			$statement_branchfinsrno = $connect->prepare($query_branchfinsrno );
			if($statement_branchfinsrno ->execute())
			{
			  $row_branchfinsrno = $statement_branchfinsrno ->fetch(PDO::FETCH_ASSOC);
			 $job_no = $row_branchfinsrno['job_no']+1;
			 
		}
	}

$smt1 = $connect->prepare("select lid , name from  accledger");
$smt1->execute();
$etype1 = $smt1->fetchAll();
if(isset($_GET['id']))
{
$idno = $_GET['id'];
$smt11 = $connect->prepare("select * from  job_card where job_no='$idno'");
$smt11->execute();
$etype11 = $smt11->fetch(PDO::FETCH_ASSOC);

}
?>
<title>Print Proof</title>
 <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css">


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.3.1.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script> 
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
    #customer_chosen
    {
        width: 400px !important;
    }
  #front {
         width: 500px;
         height: 250px;
      }
  #back {
         width: 500px;
         height: 250px;
      }
</style>
<script>
$(document).ready( function() {
 $('select').chosen({  });
});
 function previewImage1(event) {
         var input = event.target;
         var image = document.getElementById('front');
         if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
               image.src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
         }
      }
      function previewImage2(event) {
         var input = event.target;
         var image = document.getElementById('back');
         if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
               image.src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
         }
      }
</script>
<br>

 

<body style="font-size: 11px;font-weight: bold;" >  
<h3><center> PRINT PROOF </center></h3>
<center>
    <form action="insert.php" enctype='multipart/form-data' method="post">
<table  style="font-size: 12px; border-collapse: collapse; width:90%; align:justify">
    <tr>
       
    <td colspan="4"><center><img src="../uploads/logo.png" width="180px"><br><span style="font-size:14px"><?php echo $row_com['name']; ?> </span></center> <br> <br> <br></td></tr>
  <input type="text" name="idno" style="display:none" value="<?php if(isset($_GET['id'])) { echo $idno; } else { echo 0; } ?>"> 
    <tr><td>JOB CARD No </td> <td><input type="text" name="job_no" class="form-control" value="<?php if(isset($_GET['id'])) { echo  $row_branch['code']."-".$etype11['date']."-".'00'.$etype11['job_no'];} else { echo $row_branch['code']."-".date('d/m/Y')."-".'00'.$job_no; }?>"></td>
   <td align="center">JOB NAME &ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp; </td> 
    <td><select id="customer" name="customer" class=" form-control txtborder" >
  <option value="0">---Select customer---</option>
  <?php foreach($etype1 as $e): ?>
                 <option <?php if(isset($etype11['custid'])&&$etype11['custid']==$e['lid']){?> selected="selected" <?php } ?> 
                 value=<?= $e['lid']; ?>><?= $e['name']; ?></option>
                  <?php
                
                   endforeach; ?>
      </select></td></tr>
     </table>
<table style="font-size: 12px; border-collapse: collapse; width:90%; align:justify">
<tr>
    
    <td align="center" colspan="2"> <br>FRONT SIDE
         <input type="file" accept="image/*" onchange="previewImage1(event)" name="front_image"><a target="_new" href="card_pics/<?php echo $etype11['front_image']; ?>"><?php echo $etype11['front_image']; ?></a>
   <br>
   <img id="front" >
    </td>
    <td align="center" colspan="2"> <br>BACK SIDE
        <input type="file" accept="image/*" onchange="previewImage2(event)" name="back_image"><a target="_new" href="card_pics/<?php echo $etype11['back_image']; ?>"><?php echo $etype11['back_image']; ?></a>
   <br>
   <img id="back" >
    </td>
</tr>

<tr>
    
    <td align="center" colspan="4"><h4>IMPORTANT REMINDER</h4></td></tr>

<tr>
    
    <td align="left" colspan="4" ><p>
} Color will be matched with Pantone number provided by the customer or sample. 
There will be a 2-3% color variation, which is within acceptable limits. Important:
Due to the base color of the sheet, which is beyond our control, there will be a variation of 2-3% in base color and screen.
<br><br>


} 100% color match cannot be guaranteed. We will come as close as possible to match colors provided in your artwork. Certain ink colors may vary after lamination or when printed on colored stock.<br><br>

} Please check spelling, positioning, and location of hole punch, die cut, and signature panel. A final signed proof establishes full responsibility by the signer, including assuming any liability resulting from any actions brought against us for copyright infringements.<br><br>
} By indicating "Proof OK, proceed with order," the job will then proceed into production. If proof needs to be corrected, indicate the appropriate box. A revised proof will follow.<br><br>
<br><br>
<input type="checkbox" name="checkbox1" value="1" <?php if($etype11['checkbox1']==1) { ?> checked <?php } ?>>&ensp;Proof OK Proceed with production<br>
<input type="checkbox"  name="checkbox2" value="1" <?php if($etype11['checkbox2']==1) { ?> checked <?php } ?>>&ensp;Make noted revision and reproof</td></tr>
<tr><td colspan="4"><hr style="width:50%;text-align:left;margin-left:0; color:black"></td></tr>
<tr><td colspan="2">Signature</td><td colspan="2" align="right">Stamp & Date</td></tr>
<tr> <td align="center" colspan="4" style="color:red"><p>Proof must be signed & appropriate box checked before production</td></tr>
<tr><td align="right" colspan="4"><button type="submit" value="Save" class="btn btn-success">Save</button>
<a href="../index.php"><button type="button" value="Close" class="btn btn-danger">Close</button></a>
<a href=""><button type="button" value="Refresh" class="btn btn-info">Refresh</button></a>
<a href="list.php"><button type="button" value="List" class="btn btn-primary">List</button></a></td></tr>
    </table>
    </form>
                            
                           