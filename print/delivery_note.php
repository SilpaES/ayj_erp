<?php
if(isset($_GET['id'])){
session_start();
if(empty($_SESSION['username'])) {
   header('Location:../login.php');
    }
include('../config/database_connection.php');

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

<!DOCTYPE html>
<html lang="en">
	<head>
	  <title>Delivery Note</title>
	  <script>
		window.onload = function() {
			window.print();
		};
	  </script>

	  <style>
	  .logo{
	  	float:left;
	  	text-align: left;
	  	width:30%;
	  }
	  .address{
	  	float:right;
	  	text-align: right;
	  	width:60%;
	  	font-size: 10px;
	  }
	  .del{
	      width:100%;
	      text-align: center;
	      padding-top:11%;
	      text-decoration: underline;
	  }
	  .left{
	     float:left;
	  	 text-align: left;
	  	 width:50%;
	  }
	  .right{
	     float:right;
	  	 text-align: right;
	  	 width:50%;
	  }
	  .line{
        width: 40%;
        height: 14px;
        border-bottom: 1px solid black;
        position: absolute;
      }
     
      .inv{
          margin-top:5%;
          margin-bottom:5%;
      }
      table{
          font-size:16px;
      }
      th,td{
        padding-top:10px; 
        padding-bottom:10px;
      }
      .company{
          font-size:12px;
      }
	</style>
	</head>
	<body>

	<?php
	//print_r($_SESSION);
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
		  $sprfx=$row_branch['sprfx'];
			 
		}
		$id=$_GET['id'];
		$query_inv = "SELECT * FROM `sal` WHERE id='".$id."'";
		//echo $query_inv;
		$statement_inv = $connect->prepare($query_inv);
		if($statement_inv->execute())
		{
		  	$row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
		  	//print_r($row_inv);
		  	
		  ?>
				<div class="logo">
					<img src="../uploads/logo.png" width="180px">
				</div>
				<div class="address company">
					<label><b style="font-size: 14px;"><?php echo $row_com['name']; ?></b></label>
					<br>
					<span class="company"><?php echo $row_branch['address'];?></span><br>
					<span class="company">Email : <?php echo $row_branch['email'];?></span>
					<span class="company">Web : <?php echo $row_branch['website'];?></span><br>
					<span class="company">Tel(Off) : <?php echo $row_branch['tel'];?></span>
					<span class="company">Mobile : <?php echo $row_branch['mobile'];?></span>
				</div>
		<br><br>
		<div>
			<h2 class="del">DELIVERY NOTE</h2>
		</div>
		<!--<div class="left">INVOICE NUMBER:<?php echo $sprfx.'/'.str_pad($row_inv['entno'], 4, '0', STR_PAD_LEFT); ?></div>-->
		<div class="right"><?php echo date('d/m/Y',strtotime($row_inv['edate'])); ?></div>
		<div class="left inv">TO,<br> <span style="padding-left: 20px;">
		    <?php 
            $acid= $row_inv['acid'];
            $sql4 ="SELECT * FROM `accledger` WHERE lid='".$acid."'";
            //echo $sql4;
            $statement4 = $connect->prepare($sql4);
            $statement4->execute();
            $row4 = $statement4->fetch(PDO::FETCH_ASSOC);
            echo $row4['name'];
            ?></span><br>
            <span style="padding-left: 20px;"><?php  echo $row4['address']; ?></span></div>
            <table class="inv" style="width:100%; font-size: 18px; border:1px solid #b7bdc1; border-collapse: collapse;">
            	<tr>
            		<th style="border:1px  solid #b7bdc1; border-collapse: collapse; width:6%;">S.No.</th>
            		<th style="border:1px  solid #b7bdc1; border-collapse: collapse;">Description of goods</th>
            		<th style="border:1px  solid #b7bdc1; border-collapse: collapse; ">QUANTITY</th>
            		<th style="border:1px  solid #b7bdc1; border-collapse: collapse;">REMARKS</th>
            	</tr>
	<?php
	$pidorg= $row_inv['id'];
	$flag = 0;
	$query_itm = "SELECT * FROM `saldet` WHERE pid='".$pidorg."'";
	//echo $query_itm;
	$statement_itm = $connect->prepare($query_itm);
	if($statement_itm->execute())
	{
		
		$n=1;
	 	while( $row_itm = $statement_itm->fetch(PDO::FETCH_ASSOC))
	 	{ 
	 		 $query_itmn = "SELECT * FROM `mst_item` WHERE id='".$row_itm['itemid']."'";
            $statement_itmn = $connect->prepare($query_itmn);
            if($statement_itmn->execute())
            {
              $row_itmn = $statement_itmn->fetch(PDO::FETCH_ASSOC);
              if($row_itmn['nonqty']!=1)
              {
           
	  	?>
		<tr>
			<td style="border-right:1px  solid #b7bdc1;border-left:1px  solid #b7bdc1; text-align: center;"> <?php echo $n++; ?></td>
			<td style="border-right:1px  solid #b7bdc1;">
            <?php
           
              echo $row_itmn['name'].'<br>';
          
             ?>
            </td>
            <td  style="border-right:1px  solid #b7bdc1; text-align: right;">
            <?php echo $row_itm['qty']; ?>
            </td>
            <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itmn['remarks']; ?></td>
            </tr>
            <?php
        }
        }
	 	}
	}
	?>
	<tr style="border-top:1px  solid #b7bdc1;">
	    <td style="border-right:1px  solid #b7bdc1; text-align: right;"></td>
	    <th style="border-right:1px  solid #b7bdc1; text-align: right;">TOTAL</th>
	    <th style="border-right:1px  solid #b7bdc1; text-align: right;">
	    	 <?php if($flag!=0) { echo $row_inv['tqty']-$flag; echo ".000";}
      else { echo $row_inv['tqty']; }?>
	    </th>
	    <td style="border-right:1px  solid #b7bdc1; text-align: right;"></td>
	</tr>
		
		
		<?php
		}
	}
}
	?>
	</table>
	<div>DELIVERED BY &nbsp;&nbsp;: &nbsp;<input type="text" value="<?php echo $row_inv['delvby']; ?>">
	<div class="inv">RECEIVED BY &nbsp;&nbsp; : &nbsp;&nbsp;<input type="text" value="<?php echo $row_inv['recvby']; ?>">
	</div>
	
<table style="width:100%; border-left:1px solid #b7bdc1; border-top:1px solid #b7bdc1; border-right:1px solid #b7bdc1;border-bottom:1px solid #b7bdc1; clear: both; margin-top:2%;">
<tr><td style="margin-bottom:20px;">
    <span style="text-align: center; font-size:15px; font-weight: bold; padding: 4px;"><u>Terms and Conditions</u></span><br>
    <span style="color:#f00;">*</span> <span style="font-size: 13px;">Subject to Thrissur Jurisdiction</span><br>
     <span style="font-size: 11px;"><?php echo $row_inv['tcond']; ?></span></td></tr>

</table>	
</div>

<br>
<div  id="footer">
   <!--  <img src="../uploads/a4.png"> --></div>
<style type="text/css" media="print">

#footer {
    display: table-footer-group;
    position: fixed;
    bottom: 0;
    width: 100%;
}
    </style>	
	</body>
</html>