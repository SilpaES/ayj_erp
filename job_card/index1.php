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
      <tr><th>General Information</th><th></th></tr>
<tr><td>A. Material : </td><td><input type="text" class="form-control" name ="Material" value="<?php echo $etype11['Material']; ?>"></td>

<th colspan="1"></th><th>Other Card Features</th>

</tr>
<tr><td>B. Card Size : </td><td><input type="text" class="form-control" name="Card_Size" value="<?php echo $etype11['Card_Size']; ?>"></td>
<td colspan="1"></td><td>(i). Magnetic Strip :&ensp;&ensp;&ensp;&ensp;&ensp;&nbsp;<input type="radio" value="1" name="Magnetic_Strip" <?php if($etype11['Magnetic_Strip']==1) { ?> checked <?php } ?> >&ensp;Yes&ensp;&ensp;<input type="radio" value="0" name="Magnetic_Strip" <?php if($etype11['Magnetic_Strip']==0) { ?> checked <?php } ?>>&ensp;No
&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
</td>

</tr>
<tr><td>C. Card Thickness : </td><td><input type="text" class="form-control"name="Card_Thickness" value="<?php echo $etype11['Card_Thickness']; ?>"></td>
<td colspan="1"></td><td>(ii). Hologram (Regd.) :&ensp;&ensp;<input type="radio" value="1" name="Hologram" <?php if($etype11['Hologram']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;&ensp;<input type="radio" value="0" name="Hologram" <?php if($etype11['Hologram']==0) { ?> checked <?php } ?>>&ensp;No
&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
</td>

</tr>
<tr><td>D. Printing Process : </td><td><input type="text" class="form-control" name="Printing_Process" value="<?php echo $etype11['Printing_Process']; ?>"></td>
<td colspan="1"></td><td>(iii). Smart Card Chip :&ensp;&ensp;&nbsp;<input type="radio" value="1" name="Smart_Card_Chip" <?php if($etype11['Smart_Card_Chip']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;&ensp;<input type="radio" value="0" name="Smart_Card_Chip" <?php if($etype11['Smart_Card_Chip']==0) { ?> checked <?php } ?>>&ensp;No
&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&nbsp;&nbsp;&nbsp;
</td>

</tr>
<tr><td>E. Card Quantity : </td><td><input type="text" class="form-control" name="Card_Quantity" value="<?php echo $etype11['Card_Quantity']; ?>"> </td>
<td colspan="1"></td><td>(iv).Signature Panel&ensp;&ensp;&ensp;&ensp;&nbsp;<input type="radio" value="1" name="Signature_Panel" <?php if($etype11['Signature_Panel']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;&ensp;<input type="radio" value="0" name="Signature_Panel"  <?php if($etype11['Signature_Panel']==0) { ?> checked <?php } ?>>&ensp;No
&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
</td>

</tr>
<tr><td>F. Chip : </td><td><input type="text" class="form-control" name="Chip" value="<?php echo $etype11['Chip']; ?>"></td>
<td colspan="1"></td><td>(v). Spot UV&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;;<input type="radio" value="1" name="Spot_UV"  <?php if($etype11['Spot_UV']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;&ensp;<input type="radio" value="0" name="Spot_UV"  <?php if($etype11['Spot_UV']==0) { ?> checked <?php } ?>>&ensp;No
&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
</td>

</tr>
<tr><td>G. Serial Number : </td><td><input type="text" class="form-control" name="Serial_Number" value="<?php echo $etype11['Serial_Number']; ?>"></td>
<td colspan="1"></td><td>(vi). Die Cut&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;<input type="radio" value="1" name="Die_Cut"  <?php if($etype11['Die_Cut']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;&ensp;<input type="radio" value="0" name="Die_Cut"  <?php if($etype11['Die_Cut']==0) { ?> checked <?php } ?>>&ensp;No
&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
</td></tr>
</table>
<table   style="font-size: 12px; border-collapse: collapse; width:90%; align:justify">

 <tr><th colspan="2">Personalization Information</th></tr>

<tr><td>Contact IC</td><td width="100px"><input type="radio" value="1" name="Contact_IC"  <?php if($etype11['Contact_IC']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;&ensp;<input type="radio" value="0" name="Contact_IC" <?php if($etype11['Contact_IC']==0) { ?> checked <?php } ?>>&ensp;No</td><td  width="380px"><input type="text" class="form-control" name="Contact_IC_text" value="<?php echo $etype11['Contact_IC_text']; ?>">
<td>(vii). Metallic Effect :&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;<input type="radio" value="1" name="Metallic_Effect" <?php if($etype11['Metallic_Effect']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;&ensp;<input type="radio" value="0" name="Metallic_Effect" <?php if($etype11['Metallic_Effect']==0) { ?> checked <?php } ?>>&ensp;No</td><td colspan="2"></td></tr>
<tr><td>Serial Number</td><td><input type="radio" value="1" name="Serial_No"  <?php if($etype11['Serial_No']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;&ensp;<input type="radio" value="0" name="Serial_No" <?php if($etype11['Serial_No']==0) { ?> checked <?php } ?>>&ensp;No</td><td><input type="text" class="form-control" name="Serial_No_text" value="<?php echo $etype11['Serial_No_text']; ?>"></td>
<td>(viii). Hot Stamping&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;<input type="radio" value="1" name="Hot_Stamping" <?php if($etype11['Hot_Stamping']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;&ensp;<input type="radio" value="0" name="Hot_Stamping" <?php if($etype11['Hot_Stamping']==0) { ?> checked <?php } ?>>&ensp;No</td></tr>
<tr><td>Photo Printing</td><td><input type="radio" value="1" name="Photo_Printing" <?php if($etype11['Photo_Printing']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;<input type="radio" value="0" name="Photo_Printing" <?php if($etype11['Photo_Printing']==0) { ?> checked <?php } ?>>&ensp;No</td><td><input type="text" class="form-control" name="Photo_Printing_text" value="<?php echo $etype11['Photo_Printing_text']; ?>"></td>
<td>(ix).Scratch Panel&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;<input type="radio" value="1" name="Scratch_Panel"  <?php if($etype11['Scratch_Panel']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;&ensp;<input type="radio" value="0" name="Scratch_Panel"  <?php if($etype11['Scratch_Panel']==0) { ?> checked <?php } ?>>&ensp;No</td></tr>
<tr><td>Barcode</td><td><input type="radio" value="1" name="Barcode" <?php if($etype11['Barcode']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;<input type="radio" value="0" name="Barcode" <?php if($etype11['Barcode']==0) { ?> checked <?php } ?>>&ensp;No</td><td><input type="text" class="form-control" name="Barcode_text" value="<?php echo $etype11['Barcode_text']; ?>"></td>
<td>(x). UV Printing&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;<input type="radio" value="1" name="UV_Printing"  <?php if($etype11['UV_Printing']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;&ensp;<input type="radio" value="0" name="UV_Printing"  <?php if($etype11['UV_Printing']==0) { ?> checked <?php } ?>>&ensp;No</td></tr>
<tr><td>Magnetic Encoding</td><td><input type="radio" value="1" name="Magnetic_Encoding" <?php if($etype11['Magnetic_Encoding']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;<input type="radio" value="0" name="Magnetic_Encoding" <?php if($etype11['Magnetic_Encoding']==0) { ?> checked <?php } ?>>&ensp;No</td><td><input type="text" class="form-control" name="Magnetic_Encoding_text" value="<?php echo $etype11['Magnetic_Encoding_text']; ?>"></td>
<td>(xi). Transparent Card&ensp;&ensp;&ensp;&ensp;<input type="radio" value="1" name="Transparent_Card"  <?php if($etype11['Transparent_Card']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;&ensp;<input type="radio" value="0" name="Transparent_Card"  <?php if($etype11['Transparent_Card']==0) { ?> checked <?php } ?>>&ensp;No</td></tr>
<tr><td>Encoding </td><td><input type="radio" value="1" name="Encoding" <?php if($etype11['Encoding']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;<input type="radio" value="0" name="Encoding" <?php if($etype11['Encoding']==0) { ?> checked <?php } ?>>&ensp;No</td><td><input type="text" class="form-control" name="Encoding_text" value="<?php echo $etype11['Encoding_text']; ?>"></td>
<td>(xii). Other Requirements&ensp;<input type="radio" value="1" name="Other_Requirement"  <?php if($etype11['Other_Requirement']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;&ensp;<input type="radio" value="0" name="Other_Requirement"  <?php if($etype11['Other_Requirement']==0) { ?> checked <?php } ?>>&ensp;No</td></tr>
<tr><td>QR Code</td><td><input type="radio" value="1" name="QR_Code" <?php if($etype11['QR_Code']==1) { ?> checked <?php } ?>>&ensp;Yes&ensp;<input type="radio" value="0" name="QR_Code" <?php if($etype11['QR_Code']==0) { ?> checked <?php } ?>>&ensp;No</td><td><input type="text" class="form-control" name="QR_Code_text" value="<?php echo $etype11['QR_Code_text']; ?>"></td></tr>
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
    
    <td align="left" colspan="4" style="color:red"><p>
COLOR WILL BE MATCHED WITH PANTONE NO. PROVIDED BY CUSTOMER OR SAMPLE . 
THERE WILL BE 2-3% COLOR VARIATION AS COME UNDER ACCEPTABLE LIMITS. 
Imp: BECAUSE OF BASE COLOUR OF SHEET DIFFERENCE WHICH IS BEYOND CONTROL
THERE WILL BE A VARIATION OF 2-3% IN BASE COLOUR & SCREEN.</p></td></tr>
<tr>
    
    <td align="left" colspan="4" >
} Final Quality. The Nature of printing necessitates slight overruns or
 under runs. However, we will not ship more or less than 10% order
 quantity. Our billing reflects the actual quality shipped.<br>
} 100% color match cannot be guaranteed. we will come as close as 
 possible to match colors provided in your artwork, certain ink colors 
 very after lamination or when printed on colored stock.<br>
} Check the Magnetic Stripe (if applicable) for size and position.<br>
} Check spelling, positioning and location of hole punch, die cut and 
 signature panel.<br>
} Manufacturer reserve the right to use all products in our advertising 
 and display unless otherwise specified in writing at the time of order.<br>
} Manufacturer assumes no liability for design and logos that do not
 meet corporate or brand standard requirement. A signed proof
 establishes full responsibility by the signer and asserts that the signer
 has that legal right to use any marks and/or logos.
 Manufacturer recommends brand standard be confirmed before signing 
 final proof.<br>
} Note: A final signed proof establishes fill responsibility by the signer,
 including assuming any liability resulting from any actions brought against
 us for copyright infringements.<br>
} By indication “Proof OK Proceed with order” job will then proceed into 
 production. if a proof needs to be corrected, indicate appropriate box. A
 revised proof will be followed.<br>
} While every precaution is taken to ensure accuracy, final approval is the
 client’s responsibility and we cannot be held responsible for any unnoticed 
 errors on this proof approval. Please check the appropriate box below, sign
 and date.<br><br>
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
                            
                           