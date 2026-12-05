<?php 


session_start();
if (!isset($_SESSION['role_id'])) 
{
	echo "Session Expired... Login Again....";
 	die();
}
include('../config/database_connection.php');
$from_date=$_POST['from_date'];  
$to_date=$_POST['to_date'];

$branch=$_SESSION['branch'];
$role_id=$_SESSION['role_id'];
$html="";
date_default_timezone_set('Asia/Kolkata');
if( $role_id == 1)
{
	$branch= $_SESSION['selbranch'] ;
}
else
{
	$branch=$_SESSION['branch'];
}


$statementbrnch = $connect->prepare("select name from branch where id ='$branch'");
$statementbrnch->execute();
$rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);


$tot_sale = $connect->prepare("select SUM(netamt) as netamt from sal where brid ='$branch' AND  (edate BETWEEN '$from_date' AND '$to_date'  ) ");
$tot_sale->execute();
$sale = $tot_sale->fetch(PDO::FETCH_ASSOC);

$tot_pur = $connect->prepare("select SUM(netamt) as netamt from pur where brid ='$branch' AND  (edate BETWEEN '$from_date' AND '$to_date'  ) ");
$tot_pur->execute();
$pur = $tot_pur->fetch(PDO::FETCH_ASSOC);




		$html='
		<table style="width:100%;" class="table table-responsive">
			<thead>
				<tr style="color:red">
					<th colspan="4" style="border: 1px solid black !important; text-align:center"> 
					  <b>Profit & Loss '.date('d-M-Y',strtotime($from_date)).' to '.date('d-M-Y',strtotime($to_date)).'</b><span style="float: right;">Branch : '.$rowbrnch['name'].'</span>
					</th></tr>
					
				<tr style="color:red">	<th colspan="2" style="border: 1px solid black !important;">Particulars</th>
				
				<th colspan="2" style="border: 1px solid black !important;">Particulars</th>
				</tr>
				</tr>
				<tr>	<th style="border: 1px solid black !important;">Opening Stock</th>
				<th style="border: 1px solid black !important;">0.00</th>
				<th style="border: 1px solid black !important;">Sales Account</th>
				<th style="border: 1px solid black !important;">'.$sale['netamt'].'</th>
				</tr>

				<tr>	<th style="border: 1px solid black !important;">Purchase Accounts</th>
				<th style="border: 1px solid black !important;">'.$pur['netamt'].'</th>
				<th style="border: 1px solid black !important;">Direct Incomes</th>
				<th style="border: 1px solid black !important;">0.00</th>
				</tr>

				<tr>	<th style="border: 1px solid black !important;">Direct Expenses</th>
				<th style="border: 1px solid black !important;">0.00</th>
				<th style="border: 1px solid black !important;">Closing Stock</th><th style="border: 1px solid black !important;">0.00</th>
				</tr>

				<tr>	<th style="border: 1px solid black !important;">Gross Profit</th>
				<th style="border: 1px solid black !important;">0.00</th>
				<th style="border: 1px solid black !important;">-------------</th>
				<th style="border: 1px solid black !important;">-------------</th>
				
				</tr>

				<tr style="color:red">	<th style="border: 1px solid black !important;">Total </th>
				<th style="border: 1px solid black !important;">0.00</th>
				<th style="border: 1px solid black !important;">Total </th>
				<th style="border: 1px solid black !important; ">0.00</th>
				</tr>

				<tr>	<th style="border: 1px solid black !important;"> Indirect Expenses</th>
				<th style="border: 1px solid black !important;">0.00</th>
					<th style="border: 1px solid black !important;"> Gross Profit</th>
				<th style="border: 1px solid black !important;">0.00</th></tr>

				<tr>	<th style="border: 1px solid black !important;"> Net Profit </th>
				<th style="border: 1px solid black !important;">0.00</th>
					<th style="border: 1px solid black !important;"> Indirect Incomes</th>
				<th style="border: 1px solid black !important;">0.00</th>	</tr>

				<tr style="color:red">	<th style="border: 1px solid black !important;"> Total</th>
				<th style="border: 1px solid black !important;">0.00</th><th style="border: 1px solid black !important;">Total</th><th style="border: 1px solid black !important;">0.00</th></tr>
				</tr>
			</thead>
			<tbody>';
				

						$html.='</tbody>
							<tfoot>
							  <tr>
							  <td colspan="4" style="text-align:right"><i>Created : '.date("d-m-Y h:i:sA").'</i></td> </tr>
							</tfoot>
					</table>';


				
			
			if (isset($_POST['export'])) 
			{
				header('Content-Type: application/xls');
				header('Content-Disposition: attachment;filename="'.$rowbrnch['name'].'-card-report.xls"');
			}
			
			echo $html;
			?>