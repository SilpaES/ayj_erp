<?php
if(isset($_GET['id'])){
session_start();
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
	  <title>Individual Item</title>
	  <script>
		window.onload = function() {
		    window.print();
		};
	  </script>
	  <style>
	  @media screen
    {
    #screenarea
        {
        display: block;
        }
    #printarea
        {
        display: none;
        }
    }
@media print
    {
    #screenarea
        {
        display: none;
        }
    #printarea
        {
        display: block;
        }
    }
      .del{
          width:100%;
          text-align: center;
          text-decoration: underline;
	  }
	  .bold{
	      font-weight:bold;
	  }
	  div{
	      padding-top:5px;
	      padding-bottom:5px;
	      font-size:18px;
	  }
	  .underline{
	      text-decoration: underline;
	  }
	  .company{
	      text-transform: uppercase;
	  }
	  .square {
          background-color: #fff;
          border:1px solid;
          padding: 2px 18px;
      }
      .left{
	     float:left;
	  	 width:50%;
	  }
	  .right{
	     float:right;
	  	 width:50%;
	  }
	  .text-right{
	      text-align: right;
	  }
	  .text-left{
	      text-align: left;
	  }
	  .no{
	      padding-left: 134px;
	      clear:both;
	  }
	  .clear{
	      clear:both;
	  }
	  .invno{
	      padding-left: 75px;
	  }
	  .line{
            width: 35%;
            height: 18px;
            border-bottom: 1px solid black;
            position: absolute;
        }
        .dline{
            width: 35%;
            height: 18px;
            border-bottom: 1px solid black;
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
	    <h2 class="del">DECLARATION FORM</h2>
	    <div class="bold">Consignment No : </div>
	    <div class="bold">Date : <?php echo date('d/m/Y',strtotime($row_inv['edate'])); ?></div>
	    <div class="underline">Consignor Details:</div>
	    <div class="bold">Name : <span class="underline company"><?php echo $row_com['name']; ?></span></div>
	    <div class="left"><span class="text-left">GST Registered : </span>
	    <span class="text-right"> Yes <span class="square">&nbsp;</span></span></div>
	    <div class="right">If Yes, GST No : <span class="line"><?php echo $row_branch['GSTNO']; ?></span></div>
	    <div class="left"><span class="text-right no clear"> No <span class="square">&nbsp;</span></div>
	    <div class="underline clear bold">Consignee Details:</div>
	    <div class="left bold">Name : <span class="underline company">
        <?php 
        $acid= $row_inv['acid'];
        $sql4 ="SELECT * FROM `accledger` WHERE lid='".$acid."'";
        //echo $sql4;
        $statement4 = $connect->prepare($sql4);
        $statement4->execute();
        $row4 = $statement4->fetch(PDO::FETCH_ASSOC);
        echo $row4['name'];
        ?></span></div>
        <div class="right bold">Place of Delivery : <span class="line"><?php  echo $row4['name']; ?></span></div>
        <div class="left"><span class="text-left">GST Registered : </span>
	    <span class="text-right"> Yes <span class="square">&nbsp;</span></span></div>
	    <div class="right">If Yes, GST No : <span class="line"><?php  echo $row4['GSTno']; ?></span></div><br clear="all">
	    <div class="left"><span class="text-right no clear"> No <span class="square">&nbsp;</span></div>
        	<?php
        	$pidorg= $_GET['detid'];
        	$query_itm = "SELECT * FROM `saldet` WHERE id='".$pidorg."'";
        	//echo $query_itm;
        	$statement_itm = $connect->prepare($query_itm);
        	if($statement_itm->execute())
        	{
        		$n=1;
        	 	while( $row_itm = $statement_itm->fetch(PDO::FETCH_ASSOC))
        	 	{ //print_r($row_inv);
        	  	?>
        	
                    <div class="bold clear">Name : <span class="underline company">
                        <?php
                    $query_itmn = "SELECT * FROM `mst_item` WHERE barcode='".$row_itm['ibarcode']."'";
                    $statement_itmn = $connect->prepare($query_itmn);
                    if($statement_itmn->execute())
                    {
                      $row_itmn = $statement_itmn->fetch(PDO::FETCH_ASSOC);
                      echo $row_itmn['name'];
                      //echo $row_itmn['barcode'];
                    }
                     ?>, <?php echo $row_itm['qty']; ?></span></div>
                     <div>If consignor or Consignee is gst registered, mention HSN Code
                     <span class="line"><?php echo $row_itmn['hsncode']; ?></span></div>
                    
        	<div class="clear bold">Reason for Transportation : <span class="underline company"><?php echo $row_com['name']; ?></span></div>
            <div>If this consignment is of commercial value : Yes <span class="square">&nbsp;</span>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; No <span class="square">&nbsp;</span></div>
             <div>Value of Consignment : (Irrespective of commercial/Non-commercial nature of consignment)</div>
             <div>Rs. <span class="square"><?php  echo $row_inv['netamt']; ?></span></div>
             <div>( Rupees <span class="underline company"><?php echo convertToIndianCurrency($row_itm['netamt']); ?></span> )</div>
             <?php
        	 	}
        	}
        	?>
             <div class="left"><span class="text-left">Invoice : </span>
        	    <span class="text-right"> &nbsp;Yes <span class="square">&nbsp;</span></span></div>
        	    <div class="right">If Yes, Invoice No : <span class="line"><?php  echo $sprfx.'/'.str_pad($row_inv['entno'], 4, '0', STR_PAD_LEFT); ?></span></div>
        	    <div class="left"><span class="text-right no clear invno"> No <span class="square">&nbsp;</span></div>
        	    
        	    <div class="left clear"><span class="text-left">Challan : </span>
        	    <span class="text-right"> Yes <span class="square">&nbsp;</span></span></div>
        	    <div class="right">If Yes, Challan No : <span class="line"></span></div>
        	    <div class="left"><span class="text-right no clear invno"> No <span class="square">&nbsp;</span></div>
        	    
        	    <div class="clear"><p>The above is tue to the best of my knowledge and if found false, I/we will only be responsible for all cost
        	    and cosequences arising out of this declaration.
        	    </p></div><br>
        	    <div style="width:40%;" class="left text-left dline"></div>
        	    <div style="width:40%;" class="right text-right dline">&nbsp;</div><br><br><br>
        	    <div class="left clear">Date &nbsp;&nbsp;&nbsp;&nbsp;: <?php echo date('d/m/Y'); ?><br>
        	    address : </div>
        	    <div style="text-align:center;" class="right">Signature of the Consignor</div>
            <?php
            }
        }
    }
    ?>
    <?php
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
    
 <table style="width:100%; border-left:1px solid #b7bdc1; border-top:1px solid #b7bdc1; border-right:1px solid #b7bdc1;border-bottom:1px solid #b7bdc1; clear: both; margin-top:20%;">
<tr><td style=" font-size: 12px; margin-bottom:20px;">
    <span style="text-align: center; font-size:16px; font-weight: bold; padding: 4px;"><u>Terms and Conditions</u></span><br>
    <span style="color:#f00;">*</span> Subject to Thrissur Jurisdiction<br>
    <?php echo $row_inv['tcond']; ?></td></tr>

</table>	
</div>

<br>
<div  id="footer">
    <img src="../uploads/a4.png"></div>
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