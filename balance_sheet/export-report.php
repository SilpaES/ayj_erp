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


$salescount = 0;


		$html='
		<table style="width:100%;" class="table table-responsive">
			<thead>
				<tr style="color:red">
					<th colspan="2" style="border: 1px solid black !important;"> 
					  <b>Balance Sheet '.date('d-M-Y',strtotime($from_date)).' to '.date('d-M-Y',strtotime($to_date)).'</b><span style="float: right;">Branch : '.$rowbrnch['name'].'</span>
					</th></tr>
					
				
				</tr>
				<tr>	<th style="border: 1px solid black !important;">Capital Account</th>
				<th style="border: 1px solid black !important;">0.00</th>
				
				</tr>

				<tr>	<th style="border: 1px solid black !important;">Loans (Liabilities)</th>
				<th style="border: 1px solid black !important;">0.00</th>
				
				</tr>

				<tr>	<th style="border: 1px solid black !important;">Current Liabilities</th>
				<th style="border: 1px solid black !important;">0.00</th>
				
				</tr>

				<tr>	<th style="border: 1px solid black !important;">Suspense Accounts</th>
				<th style="border: 1px solid black !important;">0.00</th>
				
				
				</tr>

				<tr>	<th style="border: 1px solid black !important;">Profit & Loss </th>
				<th style="border: 1px solid black !important;">0.00</th>
				
				</tr>
				<tr>	<td style="border: 1px solid black !important;">Opening Balance </td>
				<td style="border: 1px solid black !important;">0.00</td></tr>
					<tr>	<td style="border: 1px solid black !important;">Current Period </td>
				<td style="border: 1px solid black !important;">0.00</td></tr>
				<tr>	<td style="border: 1px solid black !important;">Difference in Opening Balance </td>
				<td style="border: 1px solid black !important;">0.00</td></tr>
				
				</tr>

	

				<tr style="color:red">	<th style="border: 1px solid black !important;"> Total</th>
				<th style="border: 1px solid black !important;">0.00</th></tr>
				</tr>



				<tr>	<th style="border: 1px solid black !important;">Fixed Assets</th>
				<th style="border: 1px solid black !important;">0.00</th>
				
				</tr>

				<tr>	<th style="border: 1px solid black !important;">Current Assets</th>
				<th style="border: 1px solid black !important;">0.00</th>
				
				</tr>

				<tr>	<th style="border: 1px solid black !important;">Misc. Expenses (ASSETS)</th>
				<th style="border: 1px solid black !important;">0.00</th>
				
				</tr>

				<tr style="color:red">	<th style="border: 1px solid black !important;"> Total</th>
				<th style="border: 1px solid black !important;">0.00</th></tr>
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