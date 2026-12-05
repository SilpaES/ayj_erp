<!-- print -->
   <?php
session_start();
include('../config/database_connection.php');
$roleid =$_SESSION['role_id'];
$finyr =$_SESSION['finyr'];

if( $roleid == 1)
{
	$branch= $_SESSION['selbranch'] ;
}
else
{
	$branch=$_SESSION['branch'];
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Print Voucher</title>
  <script>
  window.onload = function() {
     window.print();
    //document.getElementById('printMe').style.display = 'none';
  };
  function printDiv(divName){ 
    var printContents = document.getElementById(divName).innerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
  }
  </script>
  <style>
  
  body{
    /*font-family:  Verdana, Geneva, sans-serif;*/
    font-family: Arial, Helvetica, sans-serif;
  }
  @page{
    margin-left: 1px;
    margin-right: 1px;
    margin-top: 1px;
    margin-bottom: 1px;
  }
  

table {
  border-collapse: collapse;
  width: 35%;
}
/*@page{
margin-left: 0px;
margin-right: 0px;
margin-top: 0px;
margin-bottom: 0px;
}*/
</style>
<?php
$id=$_GET['id'];
$query_com = "SELECT * FROM `company` WHERE id='".$_SESSION['company']."'";
$statement_company = $connect->prepare($query_com);
$statement_company->execute();
 $row_com = $statement_company->fetch(PDO::FETCH_ASSOC);

$query_branch = "SELECT * FROM `branch` WHERE id='".$branch."'";
$statement_branch = $connect->prepare($query_branch );
$statement_branch ->execute();
 $row_branch = $statement_branch ->fetch(PDO::FETCH_ASSOC);
 $sql="select Id,edate, entno, etype,salid,paymode,chkno,chkdt,l.name as customer,l1.name as bankid,l.bankbr as bankbr, l.bankbrIFSC as ifsc,l.bankacno as bankacno, narr, ramt, pamt,e.ename as employee from rcppay as s LEFT JOIN accledger l ON s.accid=l.lid LEFT JOIN emp e ON s.empid=e.emp_id LEFT JOIN accledger l1 ON s.bankid=l1.lid WHERE s.brid='$branch' and etype=1 and  salid='$id'";
$statement = $connect->prepare($sql);

$statement->execute();
$row = $statement->fetchAll();
?> 
 	<div id="divToPrint">
 		<?php
 		if($row[0]['paymode']=="59")
 		{
 			?>
 		<div  style=" padding-top: 0; border: 1.5px solid;border-radius: 5%;min-height: 500px;width: 100%;" >
 			<?php
 		}
 			else
 				{
 					?>
 <div  style="padding-top: 20px; border: 0.5px solid;border-radius: 5%;min-height: 400px;width: 100%" >
 	<?php
 }
 	?>
				<div style="margin-left: 8.33333333%;width: 83.33333333%; float: left;position: relative;min-height: 1px;padding-right: 15px;padding-left: 15px;">
					<h3 style="text-align: center;"><b>Receipt voucher</b></h3>

					<div style="margin-right: -15px;margin-left: -15px;">
						<div style="width: 25%; text-align: right;display: inline-block;"><img src="../uploads/logo.png"  width="180px"> </div>
						<div style="width: 35%; text-align: right;display: inline-block;"></div>

						<div style="width: 38%; text-align: justify;display: inline-block;"><?php echo $row_com['name']; echo "<br>"; echo $row_branch['name']." Branch"; echo "<br>"; echo $row_branch['email']; echo "<br>"; echo "Mob.No:".$row_branch['tel'];?> 
					</div>
						
						
					</div>
					<hr style="border: solid 1px;">
					

				<div style="margin-right: -15px;">
					<div style="width: 11.33333333%;text-align: left;display: inline-block;">
						<span style="padding-top: 8px; font-size: 14px">Entry No&nbsp;:</span>
					</div>
					<div style="width: 33.33333333%;text-align: left;display: inline-block; ">
						<input type="text" name="recno" id="recno" class="text-line" value="<?php echo $row[0]['entno']?>" style="width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;  font-weight: bold;" readonly>
					</div>
					<div style="width: 8.33333333%;text-align: right;display: inline-block;margin-left: 16.66666667%;">
						<label style="padding-top: 8px; font-size: 14px;">Date&nbsp;:</label>
					</div>
					<div style="width:25%;display: inline-block;">
						<?php
						$month = date('m');
						$day = date('d');
						$year = date('Y');
						$today = $day . '-' . $month . '-' . $year;
						?><input type="text" name="date" id="date" class="text-line" value="<?php echo date('d-m-Y',strtotime($row[0]['edate']))?>" style="width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;  font-weight: bold;" readonly>
					</div>
				</div>
				<br>
				<div style="margin-right: -15px;">
					<div style="width: 11.66666667%;text-align: left;display: inline-block;">
						<label style="padding-top: 8px; font-size: 14px;">Receipt From :</label>
					</div>
					<div style="width: 84%;text-align: left;display: inline-block;">
						<input type="text" name="customer" id="customer" class="text-line" value="<?php echo $row[0]['customer']?>" style="width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;  font-weight: bold;" readonly>
						
					</div>
					<div style="width: 16.66666667%;text-align: right;display: inline-block;">
						
					</div>
					<div style="width: 41.66666667%;text-align: left;display: inline-block;">
					</div>
					
				</div>
				<?php
				if($row[0]['paymode']=="59")
				{
					?>
			
			<div style="margin-right: -15px;">
					<div style="width: 11.33333333%;text-align: left;display: inline-block;">
						<label style="padding-top: 8px; font-size: 14px;">Cheque No/Date&nbsp;:</label>
					</div>
					<div style="width: 33.33333333%;text-align: left;display: inline-block;">
						<input type="text" name="recno" id="recno" class="text-line" value="<?php echo $row[0]['chkno']." / ". date('d-m-Y',strtotime($row[0]['chkdt'])) ?>" style="width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px; font-weight: bold;" readonly>
					</div>
					<div style="width: 8.33333333%;text-align: right;display: inline-block;margin-left: 16.66666667%;">
						<label style="padding-top: 8px; font-size: 14px;">Bank&nbsp;:</label>
					</div>
					<div style="width:25%;display: inline-block;">
						<input type="text" name="date" id="date" class="text-line" 
						value="<?php echo $row[0]['bankid']?>" style="width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;font-weight: bold;" readonly>
					</div>
				</div>
				<br>
					<div style="margin-right: -15px;">
					<div style="width: 11.33333333%;text-align: left;display: inline-block;">
						<label style="padding-top: 8px; font-size: 14px;">Acc. No&nbsp;:</label>
					</div>
					<div style="width: 33.33333333%;text-align: left;display: inline-block;">
						<input type="text" name="recno" id="recno" class="text-line" value="<?php echo $row[0]['bankacno']?>" style="width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;font-weight: bold;" readonly>
					</div>
					<div style="width:8.33333333%;text-align: right;display: inline-block;margin-left: 16.66666667%;">
						<label style="padding-top: 8px; font-size: 14px;">Branch & IFSC&nbsp;:</label>
					</div>
					<div style="width:25%;display: inline-block;">
						<input type="text" name="recno" id="recno" class="text-line" value="<?php echo $row[0]['bankbr'].","." ".$row[0]['ifsc']?>" style="width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px; font-weight: bold;" readonly>
					</div>
				</div>
				
				<?php 
			}
			?>
				
			<div style="margin-right: -15px;min-height:39px;width: 100%">
				<div style="width: 10.66666667%;text-align: left;display: inline-block;">
					<label style="padding-top: 8px; font-size: 14px;">Narration&nbsp;:</label>
				</div>
				<div style="width: 50%;text-align: left;display: inline-block;">
					<textarea class="text-line" rows="1" name="narration" id="narration"  style="width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px; font-size: 12px;font-weight: bold; text-transform: capitalize;" required><?php echo $row[0]['narr']?></textarea>
				</div>
				
				<div style="width: 12.66666667%;text-align: right;display: inline-block;">
					<label style="padding-top: 8px;  font-size: 14px;">Amount&nbsp;:</label>
				</div>
				<div style="width: 4.66666667%;text-align: right;display: inline-block;">	
					<p style="font-size:25px">&#8377;</p>	
				</div>
				<div style="width: 16.66666667%;text-align: left;display: inline-block;">
					<input type="text" name="amt" id="amt" class="form-control" required value="<?php echo $row[0]['ramt']?>" style="display: block;width: 100%;height: 34px;padding: 6px 12px;font-size: 14px;line-height: 1.42857143;background-color: #fff;background-image: none;border: 1px solid #ccc;border-radius: 4px;  text-align:right; ; font-weight: bold;">
				</div>
			</div>

			<br>
			<div style="margin-right: -15px;margin-left: -15px;">
			    <br>
						<div style="width: 33.33333333%;text-align: justify;display: inline-block;">Approved By</div>
						<div style="width: 25%;text-align: right;display: inline-block;top: 6px;    margin-left: 15%;"></div>
						<div style="width: 25%;text-align: center;display: inline-block;">Received By</div>
					</div>
				
				</div>
			</div>
		</div>

     