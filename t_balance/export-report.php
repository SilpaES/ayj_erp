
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

$tot_sundrydebt = $connect->prepare("select SUM(netamt) as netamt from sal LEFT JOIN accledger ON sal.acid=accledger.lid where brid ='$branch' AND accledger.accgroupid=21 AND  (edate BETWEEN '$from_date' AND '$to_date'  ) ");
$tot_sundrydebt->execute();
$sundrydebt = $tot_sundrydebt->fetch(PDO::FETCH_ASSOC);

$tot_sundrycred = $connect->prepare("select SUM(netamt) as netamt from pur LEFT JOIN accledger ON pur.acid=accledger.lid where brid ='$branch' AND accledger.accgroupid=20 AND  (edate BETWEEN '$from_date' AND '$to_date') ");
$tot_sundrycred->execute();
$sundrycred = $tot_sundrycred->fetch(PDO::FETCH_ASSOC);

$tot_rcp = $connect->prepare("select SUM(ramt) as netamt from rcppay where brid ='$branch' AND  etype=1 AND (edate BETWEEN '$from_date' AND '$to_date') ");
$tot_rcp->execute();
$rcp = $tot_rcp->fetch(PDO::FETCH_ASSOC);

$tot_pay = $connect->prepare("select SUM(pamt) as netamt from rcppay where brid ='$branch' AND  etype=2 AND (edate BETWEEN '$from_date' AND '$to_date') ");
$tot_pay->execute();
$pay = $tot_pay->fetch(PDO::FETCH_ASSOC);
 $tot_debt=0;
 $tot_debt =$tot_debt+$sundrydebt['netamt']+$rcp['netamt']+$pur['netamt'];
 $tot_crdt=0;
 $tot_crdt =$tot_crdt+$sundrycred['netamt']+$pay['netamt']+$sale['netamt'];
		$html='
		<table style="width:100%;" class="table table-responsive">
			<thead>
				<tr style="color:red"><th style="border: 1px solid black !important; text-align: center" rowspan="3">Particulars</th>

					<th colspan="9" style="border: 1px solid black !important; text-align: center"> 
					  <b>Trial Balance '.date('d-M-Y',strtotime($from_date)).' to '.date('d-M-Y',strtotime($to_date)).'</b><span style="float: right;">Branch : '.$rowbrnch['name'].'</span>
					</th></tr>
					<tr>
				<th style="border: 1px solid black !important;" colspan="2" text-align: center>Opening Balance</th><th style="border: 1px solid black !important; text-align: center" colspan="2">Closing Balance</th>
					
				</tr>
				<tr>
				<th style="border: 1px solid black !important; text-align: center">Debit</th><th style="border: 1px solid black !important; text-align: center">Credit</th>
					<th style="border: 1px solid black !important; text-align: center">Debit</th><th style="border: 1px solid black !important; text-align: center">Credit</th>
				</tr>

				<tr>	<th style="border: 1px solid black !important;"> Capital Ac</th>
				<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th>
					<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th>
					</tr>
				<tr>	<th style="border: 1px solid black !important;"> Loans (Liability)</th>
				<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th>
					<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th>
					</tr>
					<tr>	<th style="border: 1px solid black !important;"> Current Liability</th>
				<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th>
					<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th>
					</tr>
				<tr>	<th style="border: 1px solid black !important;">Fixed Assets</th>
				<th style="border: 1px solid black !important;">0.00</th><th style="border: 1px solid black !important;"></th>
				<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th></tr>

				<tr>	<th style="border: 1px solid black !important;">Current Assets</th>
				<th style="border: 1px solid black !important;">0.00</th><th style="border: 1px solid black !important;"></th>
				<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th></tr>

				<tr>	<th style="border: 1px solid black !important;">Misc. Expenses (Assets)</th>
				<th style="border: 1px solid black !important;">0.00</th><th style="border: 1px solid black !important;"></th>
				<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th></tr>

				<tr>	<th style="border: 1px solid black !important;">Suspense A/c</th>
				<th style="border: 1px solid black !important;">0.00</th><th style="border: 1px solid black !important;"></th>
				<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th></tr>


				<tr>	<th style="border: 1px solid black !important;"> Sales Accounts</th>
				<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">'.$sale['netamt'].'</th><th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th>
				</tr>

				<tr>	<th style="border: 1px solid black !important;"> Purchase Accounts</th>
				<th style="border: 1px solid black !important;">'.$pur['netamt'].'</th><th style="border: 1px solid black !important;"></th>
				<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th>
				</tr>

				<tr>	<th style="border: 1px solid black !important;">Suspense A/c</th>
				<th style="border: 1px solid black !important;">0.00</th><th style="border: 1px solid black !important;"></th>
				<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th></tr>

				<tr>	<th style="border: 1px solid black !important;">Direct Expenses</th>
				<th style="border: 1px solid black !important;">0.00</th><th style="border: 1px solid black !important;"></th>
				<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th></tr>

				<tr>	<th style="border: 1px solid black !important;">Indirect incomes</th>
				<th style="border: 1px solid black !important;">0.00</th><th style="border: 1px solid black !important;"></th>
				<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th></tr>

				<tr>	<th style="border: 1px solid black !important;">Indirect Expenses</th>
				<th style="border: 1px solid black !important;">0.00</th><th style="border: 1px solid black !important;"></th>
				<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th></tr>

				<tr>	<th style="border: 1px solid black !important;">Profit & Loss A/c</th>
				<th style="border: 1px solid black !important;">0.00</th><th style="border: 1px solid black !important;"></th>
				<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th></tr>

				<tr>	<th style="border: 1px solid black !important;">Difference in Op.Bal</th>
				<th style="border: 1px solid black !important;">0.00</th><th style="border: 1px solid black !important;"></th>
				<th style="border: 1px solid black !important;"></th><th style="border: 1px solid black !important;">0.00</th></tr>

				<tr style="color:red">	<th style="border: 1px solid black !important;"> Grand Total</th>
				<th style="border: 1px solid black !important;">'.$tot_debt.'</th>
				<th style="border: 1px solid black !important;">'.$tot_crdt.'</th>
				<th style="border: 1px solid black !important;">'.$tot_debt.'</th>
				<th style="border: 1px solid black !important;">'.$tot_crdt.'</th></tr>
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