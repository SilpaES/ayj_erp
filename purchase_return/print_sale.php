<?php
if(isset($_GET['id'])){
?>
<!DOCTYPE html>
<html>
<head>
	<title>Print Invoice</title>
<style>
body{
    /*font-family:  Verdana, Geneva, sans-serif;*/
    font-family: Arial, Helvetica, sans-serif;
    font-size: 12px;
  }
.text-center{
	text-align: center;
}
td{
	padding-left: 4px;
	padding-right: 4px;
}
</style>
<script>
window.onload = function() {
	window.print();
};
</script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</head>
<body>
<div style="width:100%; border-collapse: collapse;">
	<div style="text-align: center;
    font-weight: bold;
    font-size: 16px;
    padding: 3px;    border-top: 1px solid #b7bdc1;
    border-left: 1px solid #b7bdc1;
    border-right: 1px solid #b7bdc1;" class="text-center">Tax Invoice</div>
	<?php
	   session_start();
	include('../config/database_connection.php');
	//print_r($_SESSION);
	$query_com = "SELECT * FROM `company` WHERE id='".$_SESSION['company']."'";
	$statement_company = $connect->prepare($query_com);
	if($statement_company->execute())
	{
	  $row_com = $statement_company->fetch(PDO::FETCH_ASSOC);
	  //print_r($row_com);

	      	$query_branch = "SELECT * FROM `branch` WHERE id='".$_SESSION['branch']."'";
			$statement_branch = $connect->prepare($query_branch );
			if($statement_branch ->execute())
			{
			  $row_branch = $statement_branch ->fetch(PDO::FETCH_ASSOC);
			  //print_r($row_com);
			 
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

<table style="border:1px  solid #b7bdc1;  font-size: 12px; border-collapse: collapse; width:100%">
  <tr>
    <td style="width:10%;"><img src="../uploads/nisarga-logo.png" width="80px"></th>
    <th><span style="font-size:22px"><?php echo $row_com['name']; ?>
    	
    </span><br>
    <span style="font-size:14px">[<?php echo $row_branch ['name'];?>]
    </span></th>
    <th style="width:10%;">&nbsp;</th>
    <td style="border:1px  solid #b7bdc1; font-size: 14px; border-collapse: collapse;">Invoice No.<br><b><?php echo $row_inv['entno']; ?><b></td>
    <td style="border:1px  solid #b7bdc1; border-collapse: collapse; font-size: 14px; ">Dated : <br><b><?php
			      	$originalDate = $row_inv['edate'];
			  		$newDate = date("d-m-Y", strtotime($originalDate));
			  		echo $newDate;
			      ?></b></td>
  </tr>
  <tr>
    <td  rowspan="1"></td>
    <td rowspan="2" style="width:30%; text-align: center;">
    	<?php echo $row_com['address']; ?><br>
    		<?php echo $row_com['email']; ?>,
            <?php echo $row_com['website']; ?><br>
            Phone:<span  style="font-weight: bold;"><?php echo $row_com['tel']; ?></span>
    	</td>
    	<td rowspan="2"></td>
    <td style="border:1px  solid #b7bdc1; border-collapse: collapse;">Mode/Terms of Payment</td>
    <td style="border:1px  solid #b7bdc1; font-weight: bold; border-collapse: collapse;"><?php 
    $etype= $row_inv['paymode'];
    $sql3 = "select gcap from genopt where glist='PAYMODE' AND id ='$etype'";
    $statement3 = $connect->prepare($sql3);
    $statement3->execute();
    $row3 = $statement3->fetch(PDO::FETCH_ASSOC);
    echo $row3['gcap'];
    ?></td>
  </tr>

  <tr style="border-bottom:1px  solid #b7bdc1; border-collapse: collapse;">
  	<td>
  	<b>GSTNo.&nbsp;:&nbsp;<?php echo $row_branch['GSTNO']; ?></b></td>
  	
    <td>Other Reference(s) </td>
    <td style="border:1px  solid #b7bdc1; border-collapse: collapse;"><?php echo $row_inv['lnotes']; ?></td>
  </tr>
  <tr>
  	<td colspan="3" rowspan="6">Buyer&nbsp;&nbsp;:&nbsp;
  	
  	<?php 
            $acid= $row_inv['acid'];
            $sql4 ="SELECT * FROM `accledger` WHERE lid='".$acid."'";
            //echo $sql4;
            $statement4 = $connect->prepare($sql4);
            $statement4->execute();
            $row4 = $statement4->fetch(PDO::FETCH_ASSOC);
            echo $row4['name'];
            ?><br>
  	<?php  echo $row4['address']; ?><br>
  	Phone&nbsp;:&nbsp;<?php  echo $row4['phoneno']; ?><br>
  <b>GSTNO.&nbsp;:&nbsp;<?php  echo $row4['GSTno']; ?></b></td>
  <td style="border:1px  solid #b7bdc1; height: 30px; border-collapse: collapse; border-collapse: collapse;">Buyer order number<br>
  </td>
  <td style="border:1px  solid #b7bdc1; height: 30px; border-collapse: collapse;">dated&nbsp;:&nbsp;</td>
  </tr>
  <tr>
  	<td style="border:1px  solid #b7bdc1; height: 30px; border-collapse: collapse;">Credit days</td>
  	<td style="border:1px  solid #b7bdc1; height: 30px; border-collapse: collapse;">Due Date : <br><?php echo date("d-m-Y", strtotime($row_inv['duedate'])); ?><br>
  	</td>
  </tr>
  
  <tr>
  	<td colspan="2" style="border:1px  solid #b7bdc1;">Transportation Details : <br>
  	<?php echo $row_inv['transno']; ?></td>
  </tr>
  
  <tr>
  	<td colspan="2" style="border: 1px  solid #b7bdc1; border-collapse: collapse;">Terms<br>
  	<?php echo $row_inv['sterms']; ?></td>
  </tr>
</table>
<table style="width:100%; font-size: 12px; border:1px  solid #b7bdc1; border-collapse: collapse;">
	<tr>
		<th style="border:1px  solid #b7bdc1; border-collapse: collapse; width:6%;">Sr.No.</th>
		<th style="border:1px  solid #b7bdc1; border-collapse: collapse;">Description of goods</th>
		<th style="border:1px  solid #b7bdc1; border-collapse: collapse;">HSN/SAC</th>
		<th style="border:1px  solid #b7bdc1; border-collapse: collapse; ">Qty</th>
		<th style="border:1px  solid #b7bdc1; border-collapse: collapse;">Unit</th>
		<th style="border:1px  solid #b7bdc1; border-collapse: collapse;">Rate</th>
		<th style="border:1px  solid #b7bdc1; border-collapse: collapse;">Amount</th>
		<th style="border:1px  solid #b7bdc1; border-collapse: collapse;">Disc. | Amt</th>
		<th style="border:1px  solid #b7bdc1; border-collapse: collapse;">Tot.Amt</th>
	</tr>
	<?php
	$pidorg= $row_inv['id'];
	$query_itm = "SELECT * FROM `saldet` WHERE pid='".$pidorg."'";
	//echo $query_itm;
	$statement_itm = $connect->prepare($query_itm);
	if($statement_itm->execute())
	{
		$n=1;
	 	while( $row_itm = $statement_itm->fetch(PDO::FETCH_ASSOC))
	 	{ //print_r($row_inv);
	  	?>
		<tr>
			<td style="border-right:1px  solid #b7bdc1;border-left:1px  solid #b7bdc1;"><?php echo $n++; ?></td>
			<td style="border-right:1px  solid #b7bdc1;">
            <?php
            $query_itmn = "SELECT * FROM `mst_item` WHERE barcode='".$row_itm['ibarcode']."'";
            $statement_itmn = $connect->prepare($query_itmn);
            if($statement_itmn->execute())
            {
              $row_itmn = $statement_itmn->fetch(PDO::FETCH_ASSOC);
              echo $row_itmn['name'].'<br>';
              //echo $row_itmn['barcode'];
            }
             ?>
            </td>
            <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itmn['hsncode']; ?></td>
            <td  style="border-right:1px  solid #b7bdc1; text-align: right;">
            <?php echo $row_itm['qty']; ?>
            </td>
	        <td style="border-right:1px  solid #b7bdc1;">
	        	<?php
            $query_unit = "SELECT * FROM `mst_unit` WHERE id='".$row_itm['uomid']."'";
            $statement_unit = $connect->prepare($query_unit);
            if($statement_unit->execute())
            {
              $row_unit = $statement_unit->fetch(PDO::FETCH_ASSOC);
              $unit=$row_unit['name'];
              echo $row_unit['name'];
          	}
	        ?>
	        </td>
	        <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['irate']; ?></td>
	        
	        <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['amt']; ?></td>
	        <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['discper'].'% | '.$row_itm['discamt']; ?></td>
	        <td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['netamt']; ?></td>
		</tr>
		<?php
		}
	}
	?>

	<tr>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1; border-top: 1px  solid #b7bdc1; text-align: right;">
			<?php echo $row_inv['tgamt']; ?></td>
	</tr>
	
	<?php for($i=$n;$i<4;$i++){ ?>
	<tr>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
	</tr>
	<?php } ?>

	<tr>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1; text-align: right;">CGST</td>
		<td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php if($row_inv['tcgst']=='') { ?>0.00 <?php } else { echo $row_inv['tcgst']; } ?></td>
	</tr>
	<tr>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1; text-align: right;">SGST</td>
		<td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php if($row_inv['tsgst']=='') { ?>0.00 <?php } else { echo $row_inv['tsgst']; } ?></td>
	</tr>
	<?php for($i=$n;$i<15;$i++){ ?>
	<tr>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
	</tr>
	<?php } ?>

	
	<tr style="border:1px  solid #b7bdc1;">
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1; text-align: right;">Total</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_inv['tqty']; ?></td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>
		<td style="border-right:1px  solid #b7bdc1; text-align: right;"><?php echo $row_inv['netamt']; ?></td>
	</tr>
	<tr>
		<td colspan="9" style="border:1px  solid #b7bdc1;">
			<span style="font-size: 8px;">Amount chargeable (In words) </span>
			<span style="float:right; text-align: right; font-style: italic;">E & O.E</span>
			<br>
			<span style="font-size: 14px; font-weight: bold;">INR <?php echo convertToIndianCurrency($row_inv['netamt']); ?></span>

		</td>
	</tr>
</table>
<table style="width:100%; font-size: 12px;  border-collapse: collapse;">
	<tr>
		<tr style="border:1px  solid #b7bdc1;">
		<th style="width:15%; border-left:1px  solid #b7bdc1;">HSN/SAC</th>
		<th style="width:15%; border-left:1px  solid #b7bdc1;">Taxable Value</th>
		<th style="width:20%; border:1px  solid #b7bdc1;" colspan="2">Central Tax</th>
		<th style="width:20%; border:1px  solid #b7bdc1;" colspan="2">State Tax</th>
		<th style="width:15%; border-right: 1px solid #b7bdc1;">Total Tax Amount</th>
	</tr>
	<tr>
		<tr>
		<th style="border-left:1px  solid #b7bdc1; border-right:1px  solid #b7bdc1;"></th>
		<th></th>
		<th style="border:1px  solid #b7bdc1;">Rate</th>
		<th style="border:1px  solid #b7bdc1;">Amount</th>
		<th style="border:1px  solid #b7bdc1;">Rate</th>
		<th style="border:1px  solid #b7bdc1;">Amount</th>
		<th style="border-right: 1px  solid #b7bdc1;"></th>
	</tr>
	<?php
	$pidorg= $row_inv['id'];
	$query_itm = "SELECT * FROM `saldet` WHERE pid='".$pidorg."'";
	//echo $query_itm;
	$statement_itm = $connect->prepare($query_itm);
	if($statement_itm->execute())
	{
		$i=1;
		$tamt=0.00;
		$sgstamt=0.00;
		$cgstamt=0.00;
		$igstamt=0.00;
	 	while( $row_itm = $statement_itm->fetch(PDO::FETCH_ASSOC))
	 	{ //print_r($row_inv);
            $query_itmn = "SELECT * FROM `mst_item` WHERE barcode='".$row_itm['ibarcode']."'";
            $statement_itmn = $connect->prepare($query_itmn);
            if($statement_itmn->execute())
            {
              $row_itmn = $statement_itmn->fetch(PDO::FETCH_ASSOC);
              ?>
	  	<tr>
	  		<td style="border:1px  solid #b7bdc1;"><?php echo $row_itmn['hsncode']; ?></td>
	  		<td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['tamt']; ?></td>
	  		<td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itmn['sgstper']; ?>%</td>
	  		<td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['sgstamt']; ?></td>
	  		
	  		<td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itmn['cgstper']; ?>%</td>
	  		<td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['cgstamt']; ?></td>
	  		<td style="border:1px  solid #b7bdc1; text-align: right;"><?php echo $row_itm['igstamt']; ?></td>
	  	</tr>
	  	<?php
	  	$tamt=$tamt+$row_itm['tamt'];
	  	$sgstamt=$sgstamt+$row_itm['sgstamt'];
	  	$cgstamt=$cgstamt+$row_itm['cgstamt'];
	  	$igstamt=$igstamt+$row_itm['igstamt'];
	  }
	  }
	  ?>
	  <tr>
	  	<td style="border-left: 1px  solid #b7bdc1; border-right: 1px  solid #b7bdc1; text-align: right;">Total</td>
	  	<td style="border-right: 1px  solid #b7bdc1; text-align: right;"><?php echo $tamt; ?></td>
	  	<td style="border-right: 1px  solid #b7bdc1;"></td>
	  	<td style="text-align: right; border-right: 1px  solid #b7bdc1;"><?php echo $cgstamt; ?></td>
	  	<td style="border-right: 1px  solid #b7bdc1;"></td>
	  	<td style="text-align: right; border-right: 1px  solid #b7bdc1;"><?php echo $sgstamt; ?></td>
	  	<td style="text-align: right; border-right: 1px  solid #b7bdc1;"><?php echo $igstamt; ?></td>
	  </tr>

	<?php
	}
	  ?> 
</table>
<table style="width: 100%; font-size: 12px; border: 1px  solid #b7bdc1;">
	<tr><td colspan="2">Tax amount (In words) : 
  	<b style="font-size: 14px;"><?php echo convertToIndianCurrency($igstamt); ?></b><br><br></td>
	</tr>
	<?php
            $query_cl = "SELECT * FROM `accledger` WHERE lid='".$row_com['compbankaccid']."'";
            $statement_cl = $connect->prepare($query_cl);
            if($statement_cl->execute())
            {
              $row_cl = $statement_cl->fetch(PDO::FETCH_ASSOC);
	        ?>
	<tr>
		<td style="width:50%">
			<span style="font-weight: bold;">Company Bank Details:</span><br>
			<span>Account Number&nbsp;:&nbsp;<span style="font-weight: bold;"><?php echo $row_cl['bankacno']; ?></span></span><br>
			<span>Bank Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<span style="font-weight: bold;"><?php echo $row_cl['name']; ?></span></span><br>
			<span>Branch Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<span style="font-weight: bold;"><?php echo $row_cl['bankbr']; ?></span></span><br>
			<span>IFSC Code&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<span style="font-weight: bold;"><?php echo $row_cl['bankbrIFSC']; ?></span></span>
			<?php
		}
			?><br><br>
			<span style="text-decoration: underline;
		text-decoration-color: #b7bdc1;
}">Declaration</span><br>
	We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct. </td>
		<td style="border-top: 1px  solid #b7bdc1; border-left: 1px  solid #b7bdc1; text-align: right;">For <span style="font-size: 14px; font-weight: bold;"><?php echo $row_com['name']; ?></span><br><br><br><br><br><br>
		<span style="">Authorised Signatory</span></td>
	</tr>
 </table>
 
<table style="width:100%; border-left:1px  solid #b7bdc1;border-right:1px  solid #b7bdc1;border-bottom:1px  solid #b7bdc1;">
<tr><td style="text-align: center; font-size: 12px;">This is a Computer Generated Invoice</td></tr></table>	
</div>

<?php
}
}
	}
else
{
	echo '<p style="text-align:center; color:red">Print Error!...</p>';
}
function convertToIndianCurrency($number) {
    $no = round($number);
    $decimal = round($number - ($no = floor($number)), 2) * 100;    
    $digits_length = strlen($no);    
    $i = 0;
    $str = array();
    $words = array(
        0 => '',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety');
    $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
    while ($i < $digits_length) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += $divider == 10 ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;            
            $str [] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural : $words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural;
        } else {
            $str [] = null;
        }  
    }
    
    $Rupees = implode(' ', array_reverse($str));
    $paise = ($decimal) ? "And Paise " . ($words[$decimal - $decimal%10]) ." " .($words[$decimal%10])  : '';
    return ($Rupees ? $Rupees : '') . $paise . " Only";
}

?>
</body>
</html>