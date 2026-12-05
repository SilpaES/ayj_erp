<?php
session_start();

include('../config/database_connection.php');

if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {

    ?><script type='text/javascript'> alert('Session time out!');

    window.location.href="../login.php";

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
   //header('Location:../login.php');
   exit;
}

$role_id=$_SESSION['role_id'];

if( $role_id == 1)
{
  $branch= $_SESSION['selbranch'] ;
}
else
{
 $branch=$_SESSION['branch'];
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



$query_user = "SELECT empid,username,phno,mailid,e.emp_id,e.ename AS employee,e.dsgid, d.de_id, d.design AS designation FROM mst_user LEFT JOIN emp e ON mst_user.empid=e.emp_id LEFT JOIN desgin d ON e.dsgid=d.de_id WHERE username='".$_SESSION['username']."'";

        //echo $query_inv;

        $statement_user = $connect->prepare($query_user);

        if($statement_user->execute())

        {

          $row_user = $statement_user->fetch(PDO::FETCH_ASSOC);

      }

date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
$mid= $_POST['mid'];
$query_com = "SELECT * FROM `company` WHERE id='".$_SESSION['company']."'";
$statement_company = $connect->prepare($query_com);
$statement_company->execute();
 $row_com = $statement_company->fetch(PDO::FETCH_ASSOC);

$query_branch = "SELECT * FROM `branch` WHERE id='".$branch."'";
$statement_branch = $connect->prepare($query_branch );
$statement_branch ->execute();
 $row_branch = $statement_branch ->fetch(PDO::FETCH_ASSOC);
 $sql="select Id,edate, entno, etype,salid,paymode,chkno,chkdt,l.name as customer,l1.name as bankid,l.bankbr as bankbr, l.bankbrIFSC as ifsc,l.bankacno as bankacno, narr, ramt, pamt,e.ename as employee from rcppay as s LEFT JOIN accledger l ON s.accid=l.lid LEFT JOIN emp e ON s.empid=e.emp_id LEFT JOIN accledger l1 ON s.bankid=l1.lid WHERE s.brid='$branch' and etype=1 and  Id='$mid'";
$statement = $connect->prepare($sql);

$statement->execute();
$row = $statement->fetchAll();
$date = date('dS M Y',strtotime($row[0]['edate']));
require('../pdf/tcpdf.php');

$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {

    require_once(dirname(__FILE__).'/lang/eng.php');

    $pdf->setLanguageArray($l);

}

$pdf->SetFont('helvetica', '', 9);

$pdf->AddPage();

						$month = date('m');
						$day = date('d');
						$year = date('Y');
						$today = $day . '-' . $month . '-' . $year;
$tbl ='	<div style=" padding-top: 0; border: 1.5px solid;border-radius: 5%;min-height: 500px;width: 100%;" >
<div style="margin-left: 8.33333333%;width: 50.33333333%; float: left;position: relative;min-height: 1px;padding-right: 15px;padding-left: 15px;">
					<h3 style="text-align: center;"><b>Receipt voucher</b></h3></div>

				<table><tr><th><img src="../uploads/logo.png"  width="180px"></th>
					
				<th>'.$row_com['name'].'<br>'. $row_branch['name'].'Branch<br>'.$row_branch['email'].'<br>Mob.No:'.$row_branch['tel'].'</th>
					</tr>
					</table>	
						
				
					<hr style="border: solid 1px;">
				<table><tr><th>	<label style="padding-top: 8px; font-size: 14px;">&nbsp;&nbsp;Entry No&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</label>&nbsp;'.$row[0]['entno'].'
				</th>
					<th>	<label style="padding-top: 8px; font-size: 14px;">Date&nbsp;:</label>
				'.$date.' </th></tr>
				<br>
                    <tr><th colspan="2">
						<label style="padding-top: 8px; font-size: 14px;">&nbsp;&nbsp;Receipt From :</label>
					'.$row[0]['customer'].'		
				</th></tr>
				<br>
<tr><th>
						<label style="padding-top: 8px; font-size: 14px;">&nbsp;&nbsp;Cheque.No&nbsp;&nbsp;&nbsp;&nbsp;:</label>
					'.$row[0]['chkno'].'	</th>
					<th>
						<label style="padding-top: 8px; font-size: 14px;">Bank&nbsp;:</label>
					'.$row[0]['bankid'].'</th></tr>
						<br>
					<tr><th>
						<label style="padding-top: 8px; font-size: 14px;">&nbsp;&nbsp;A/c.No&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</label>'.$row[0]['bankacno'].'
				</th>
				<th>
						<label style="padding-top: 8px; font-size: 14px;">Branch & IFSC&nbsp;:</label>
				
					
			'.$row[0]['bankbr'].","." ".$row[0]['ifsc'].'</th></tr>
				<br>
    <tr><th colspan="2">
    <label style="padding-top: 8px; font-size: 14px;">Narration&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</label>
	'.$row[0]['narr'].'
</th></tr>	
	<br>
	<tr><th align="center"><label style="padding-top: 8px;  font-size: 14px;">Amount&nbsp;:</label>
		Rs.'.$row[0]['ramt'].'<br>('.convertToIndianCurrency($row[0]['ramt']).')</th>
					
					<th align="center"><img src="../uploads/seal.png" width="1000%" height="1000%">	 </th></tr>
						<tr><th></th>
						<th align="center">Approved By</th></tr></table>	</div>';

$pdf->writeHTML($tbl, true, false, false, false, '');
 

$filename= 'Receipt Voucher_e'.$row[0]['entno'].'.pdf';



$filelocation = "uploads/".$filename;


$pdf->Output($filelocation, 'F');

require('../PHPMailer/class.phpmailer.php');
require('../PHPMailer/class.smtp.php');
require('../PHPMailer/PHPMailerAutoload.php');
 $mail = new PHPMailer(true); 
$mail->IsSMTP();
$mail->SMTPOptions = array(
    'ssl' => array(
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true
    )
);
$to1=$_POST['tmail'];
$to2='info@ayjsoft.com';

$subject = "Receipt Voucher From AYJSOFT"; 
$message = '<p>Dear Sir / Madam,</p>
 <p>Thank you for the recent payment that you made on <b>'.$date.'</b> for the 
amount <b><font size="+1"> Rs.'.$row[0]['ramt'].'/- </font><i>(' .convertToIndianCurrency($row[0]['ramt']).')</i></b></p>

<p>This is a confirmation that amount has been successfullly
received.</p>


<p>Thank you for your trust <b>Anikayaj Software Solutions</b>.

<br>Do not hesitate to contact us for any questions / concerns.</p>


<p>We are looking forward to colloborate again in the future</p>

</p>
<p>
Kindly find attached,
</p>
 <p>Thanks</p>
 <p>'.$row_user['employee'].'<br>'.$row_user['designation'].'<br>'.$row_user['phno'].'</p>
<img src="http://erp.anikayaj.com/uploads/email_footer.jpg">'; 

 try {  
    $mail->SetFrom($to2, 'AYJSOFT',0);
    $mail->addAddress($to1);

    $mail->AddReplyTo($to2, 'AYJSOFT');

    $mail->Subject = $subject;

    $mail->MsgHTML($message);
    $mail->AddAttachment($filelocation);

    if($mail->Send()==true){
       echo "Message Sent Successfully.\n";
        
    }

} catch (phpmailerException $e) {

echo $e->errorMessage(); //Pretty error messages from PHPMailer

} catch (Exception $e) {

echo $e->getMessage(); //Boring error messages from anything else!

}


?>