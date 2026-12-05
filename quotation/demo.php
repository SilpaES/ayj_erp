<?php

session_start();
ob_start();
include('../config/database_connection.php');

if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {

    ?><script type='text/javascript'> alert('Session time out!');

    window.location.href="../login.php";

    </script>
<style>
    td,th{
        padding:4px;
    }
</style>
    <?php

   //header('Location:../login.php');

   exit;

}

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
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
require_once('../pdf/tcpdf.php');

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

        $id=$_POST['mid']; //1;

        $query_inv = "SELECT * FROM `quot` WHERE id='".$id."'";

        //echo $query_inv;

        $statement_inv = $connect->prepare($query_inv);

        if($statement_inv->execute())

        {

          $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);

          //print_r($row_inv);

 $originalDate = $row_inv['edt'];

        $newDate = date("d-m-Y", strtotime($originalDate));


$etype= $row_inv['paymode'];

    $sql3 = "select gcap from genopt where glist='PAYMODE' AND id ='$etype'";

    $statement3 = $connect->prepare($sql3);

    $statement3->execute();

    $row3 = $statement3->fetch(PDO::FETCH_ASSOC);
$branch_details='';
if($row_branch['email']!=''){
    $branch_details.=$row_branch['email'].',<br>' ;
}
if($row_branch['website']!=''){ $branch_details.=$row_branch['website'].','; }
if($row_branch['tel']!=''){ $branch_details.='Phone:<span  style="font-weight: bold;">'.$row_branch['tel'].'</span>'; }

$acid= $row_inv['acid'];

$sql4 ="SELECT * FROM `accledger` WHERE lid='".$acid."'";

//echo $sql4;

$statement4 = $connect->prepare($sql4);

$statement4->execute();

$row4 = $statement4->fetch(PDO::FETCH_ASSOC);
$tdate=date("d-m-Y");


    $enqid= $row_inv['enqid'];
    $sql5 ="SELECT * FROM `enq` WHERE id='".$enqid."'";
    //echo $sql4;
    $statement5 = $connect->prepare($sql5);
    $statement5->execute();
    $row5 = $statement5->fetch(PDO::FETCH_ASSOC);
    $enqdt=date("d-m-Y", strtotime($row5['enqdt']));

$custdet='';
if($row4['address']!=''){
    $custdet.='&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$row4['address'].'<br>';
}
if($row4['phoneno']!=''){
    $custdet.='&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Phone : '.$row4['phoneno'].'<br>';
}
if($row4['GSTno']!=''){
    $custdet.='&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;GSTNO. : '.$row4['GSTno'].'<br>';
}
include '../print/print_qtn_a4.php?id=$id';
$html= "../print/print_qtn_a4.php?id=$id";
$content = ob_getContents($html); // get content of the buffer and clean the buffer 
$pdf->SetDisplayMode('fullpage');
$pdf->WriteHTML($content);

$pdf->lastPage();



$filename= 'QTN No.'.$row_inv['entno'].'-'.time().'.pdf';



$filelocation = "uploads/".$filename;
$pdf->Output($filelocation, 'F');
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
//echo $filename;
$from=$row_branch['email'];
require('../PHPMailer/class.phpmailer.php');

 $mail = new PHPMailer(true); 

 $to=$_POST['tmail'];

 $subject = "QTN No.".$row_inv['entno']; 

 $message = '<p>Dear Sir/Madam,</p>
 <p>I would like to introduce our company ANIKAYAJ SOFTWARE SOLUTIONS PVT LTD</p>

 <p>* We are the distributers of blank PVC cards and supply all types plastic and PVC cards including ID cards ,</p>

 <p>* Debit cards,</p>

 <p>* Game Cards,</p>
 <p>* Gift cards,</p>
 <p>* Game Cards,</p>
 <p>* Photo id Cards,</p>
 <p>* Discount Cards,</p>
 <p>* Scratch cards,</p>
 <p>* Digital cards,</p>
 <p>* Smart cards,</p>
 <p>* RFID Cards,</p>
 <p>* Proximity Cards,</p>
 <p>* Membership cards,</p>
 <p>* Health Cards,</p>
 <p>* Attendance cards</p>
 <p>* Barcode cards</p>
 <p>* Golden Cards with photo space,</p>
 <p>* Silver cards with photo space.</p>
 <br>
 <br><p>We are regional distributer for DATA CARD  IDCARD PRINTERS AND HID FARGO ID card printers and its accessories in KERALA, and its consumables,
We do supply Lanyards with printing your logo .we are dedicated for software solutions and entire card printing solutions.
We are the authorised seller for (from Intercard, Inc-USA) Debit Card solution for FEC management , Cash management , redemption management and loyalty programs an all in one card solution for the Amusement Parks with multi location support .We also support with gaming solutions to the Restaurants, Malls, and for the amusements parks. We are also an authorised Reseller for POS hardware (from ESSAE POS) and its accessories in India.</p>
<p>We have qualified Engineers and Technicians to provide  prompt support to you any time during the working days and also support available on emergency on 24xhours (365 days) with our support line.
</p>
<p>
We thank you for the opportunity that you had given to us to offer our support to your company and its business solutions, we assure you the best quality products, best service and support in all the time.
</p>
<br>
<p>
Kindly find attached quote for your requirements,
</p>
<br>
<p>Please feel free to contact us for any quires.</p>
<p>As Per your quotation please find the attached file.</p>

 <p>Thanks</p>
<div style="color: rgb(0, 0, 0); font-family: Arial, verdana, Helvetica, sans-serif; font-size: 12px; font-weight: 400;">&nbsp;</div><table border="0" cellspacing="0" cellpadding="0" data-mce-style="box-sizing: border-box; border-collapse: collapse; border-spacing: 0px; max-width: 100%; background: white; color: #000000; font-size: 12px;" class="mceItemTable" style="font-family: Arial, verdana, Helvetica, sans-serif; max-width: 100%; background: white; color: rgb(0, 0, 0); font-size: 12px;"><tbody data-mce-style="box-sizing: border-box;"><tr data-mce-style="box-sizing: border-box; height: 71.6pt;" style="height: 71.6pt;"><td xml="lang" valign="top" width="121" data-mce-style="box-sizing: border-box; font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 10px; width: 90.65pt; padding: 0in 6pt 0in 0in; height: 71.6pt;" style="font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 10px; width: 90.65pt; padding: 0in 6pt 0in 0in; height: 71.6pt;"><p data-mce-style="box-sizing: border-box; margin: 0in 0in 0.0001pt; font-size: 11pt; font-family: Calibri, sans-serif; line-height: 10.8pt;" style="margin: 0in 0in 0.0001pt; font-size: 11pt; font-family: Calibri, sans-serif; line-height: 10.8pt;"><span data-mce-style="box-sizing: border-box; font-size: 8pt; font-family: Roboto; color: #333333;" style="font-size: 8pt; font-family: Roboto; color: rgb(51, 51, 51);">&nbsp;</span></p><p data-mce-style="box-sizing: border-box; margin: 0in 0in 0.0001pt; font-size: 11pt; font-family: Calibri, sans-serif; line-height: 10.8pt;" style="margin: 0in 0in 0.0001pt; font-size: 11pt; font-family: Calibri, sans-serif; line-height: 10.8pt;"><span data-mce-style="box-sizing: border-box; font-size: 8pt; font-family: Roboto; color: #333333;" style="font-size: 8pt; font-family: Roboto; color: rgb(51, 51, 51);"><img id="Picture_x0020_4" src="http://erp.ayjsoft.com/uploads/logo1.png" alt="111" width="122" height="72" border="0" data-mce-src="http://erp.ayjsoft.com/uploads/logo1.png" data-mce-style="box-sizing: border-box; border: 0px; vertical-align: middle; width: 1.2708in; height: 0.75in;" style="width: 1.2708in; height: 0.75in;"></span></p></td><td xml="lang" valign="top" width="537" data-mce-style="box-sizing: border-box; font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 10px; width: 403pt; border-top: none; border-right: none; border-bottom: none; border-image: initial; border-left: 2.25pt solid #f8941c; padding: 0in 0in 0in 6pt; height: 71.6pt;" style="font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 10px; width: 403pt; border-top: none; border-right: none; border-bottom: none; border-image: initial; border-left: 2.25pt solid rgb(248, 148, 28); padding: 0in 0in 0in 6pt; height: 71.6pt;"><p class="MsoNormal" data-mce-style="line-height: 10.8pt;" style="text-align: justify; line-height: 10.8pt;"><strong style="text-align: left;"><span data-mce-style="font-size: 10.0pt; font-family: "Bookman Old Style",serif; color: #0070c0; mso-no-proof: yes;" style="font-size: 10pt; font-family: &quot;Bookman Old Style&quot;, serif; color: rgb(0, 112, 192);">Anikayaj Software Solutions Pvt Ltd.</span></strong></p><p class="MsoNormal" data-mce-style="line-height: 10.8pt;" style="text-align: left; line-height: 10.8pt;"><span data-mce-style="font-size: 10.0pt; color: #ababab; mso-no-proof: yes;" style="font-size: 10pt; color: rgb(171, 171, 171);">phone:</span><span data-mce-style="font-size: 10.0pt; color: #333333; mso-no-proof: yes;" style="font-size: 10pt; color: rgb(51, 51, 51);">&nbsp;0487 2388788 |0487 2382650 :&nbsp;</span><span data-mce-style="font-size: 10.0pt; color: #ababab; mso-no-proof: yes;" style="font-size: 10pt; color: rgb(171, 171, 171);">Mobile</span><span data-mce-style="font-size: 10pt;" style="font-size: 10pt;">: 919747397250</span></p><p class="MsoNormal" data-mce-style="line-height: 10.8pt;" style="text-align: left; line-height: 10.8pt;"><span data-mce-style="font-size: 8.0pt; font-family: "Arial",sans-serif; color: #333333; mso-no-proof: yes;" style="font-size: 8pt; font-family: Arial, sans-serif; color: rgb(51, 51, 51);">Salpa Complex, 21/582/10,5th Floor, West Fort, M.G.Road ,Thrissur, Kerala-680004</span></p><p data-mce-style="box-sizing: border-box; margin: 0in 0in 0.0001pt; font-size: 11pt; font-family: Calibri, sans-serif; line-height: 10.8pt;" style="text-align: left; margin: 0in 0in 0.0001pt; font-size: 11pt; font-family: Calibri, sans-serif; line-height: 10.8pt;"><span data-mce-style="font-size: 10.0pt; mso-bidi-font-size: 11.0pt; font-family: Roboto; mso-fareast-font-family: "Times New Roman"; mso-fareast-theme-font: minor-fareast; mso-bidi-font-family: "Times New Roman"; mso-bidi-theme-font: minor-bidi; color: #333333; mso-ansi-language: EN-US; mso-fareast-language: EN-US; mso-bidi-language: AR-SA; mso-no-proof: yes;" style="font-size: 10pt; font-family: Roboto; color: rgb(51, 51, 51);">Web site : www.ayjsoft.com |</span><span data-mce-style="font-size: 10.0pt; mso-bidi-font-size: 11.0pt; font-family: Roboto; mso-fareast-font-family: "Times New Roman"; mso-fareast-theme-font: minor-fareast; mso-bidi-font-family: "Times New Roman"; mso-bidi-theme-font: minor-bidi; color: #333333; mso-ansi-language: EN-US; mso-fareast-language: EN-US; mso-bidi-language: AR-SA;" style="font-size: 10pt; font-family: Roboto; color: rgb(51, 51, 51);">&nbsp;Email: info@ayjsoft.com</span></p></td></tr></tbody></table><p data-mce-style="box-sizing: border-box; margin: 0in 0in 0.0001pt; font-size: 11pt; font-family: Calibri, sans-serif; background: white;" style="color: rgb(0, 0, 0); font-weight: 400; margin: 0in 0in 0.0001pt; font-size: 11pt; font-family: Calibri, sans-serif; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span data-mce-style="box-sizing: border-box; position: relative; z-index: 251659264; margin-left: -9px; margin-top: 1px; width: 669px; height: 5px;" style="position: relative; z-index: 251659264; margin-left: -9px; margin-top: 1px; width: 669px; height: 5px;"><img src="http://erp.ayjsoft.com/uploads/line_draw.png" alt="" width="669" height="5" data-mce-src="http://erp.ayjsoft.com/uploads/line_draw.png" data-mce-style="box-sizing: border-box; border: 0px; vertical-align: middle; width: 6.9687in; height: 0.052in;" style="width: 6.9687in; height: 0.052in;"></span><span data-mce-style="box-sizing: border-box; position: relative; z-index: 251660288; margin-left: -13px; margin-top: 2px; width: 549px; height: 3px;" style="position: relative; z-index: 251660288; margin-left: -13px; margin-top: 2px; width: 549px; height: 3px;"><img src="https://email19.asia.godaddy.com/download.php?key=5c8f3fe311523&amp;inline=1&amp;source=signature" alt="" width="549" height="3" data-mce-src="https://email19.asia.godaddy.com/download.php?key=5c8f3fe311523&amp;inline=1&amp;source=signature" data-mce-style="box-sizing: border-box; border: 0px; vertical-align: middle; width: 5.7187in; height: 0.0312in;" style="width: 5.7187in; height: 0.0312in;"></span></p><p data-mce-style="box-sizing: border-box; margin: 0in 0in 0.0001pt; font-size: 11pt; font-family: Calibri, sans-serif; background: white;" style="color: rgb(0, 0, 0); font-weight: 400; margin: 0in 0in 0.0001pt; font-size: 11pt; font-family: Calibri, sans-serif; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span data-mce-style="box-sizing: border-box; font-size: 8pt; color: #1f497d;" style="font-size: 8pt; color: rgb(31, 73, 125);"><img id="Picture_x0020_8" src="http://erp.ayjsoft.com/uploads/email.jpg" alt="" width="562" height="66" border="0" data-mce-src="http://erp.ayjsoft.com/uploads/email.jpg" data-mce-style="box-sizing: border-box; border: 0px; vertical-align: middle; width: 5.8541in; height: 0.6875in;" style="width: 5.8541in; height: 0.6875in;"></span></p><p data-mce-style="box-sizing: border-box; margin: 0in 0in 0.0001pt; font-size: 11pt; font-family: Calibri, sans-serif; background: white;" style="color: rgb(0, 0, 0); font-weight: 400; margin: 0in 0in 0.0001pt; font-size: 11pt; font-family: Calibri, sans-serif; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span data-mce-style="box-sizing: border-box; font-size: 8pt; color: #1f497d;" style="font-size: 8pt; color: rgb(31, 73, 125);">Disclaimer*</span></p><p data-mce-style="box-sizing: border-box; margin: 0in 0in 0.0001pt; font-size: 11pt; font-family: Calibri, sans-serif; background: white;" style="color: rgb(0, 0, 0); font-weight: 400; margin: 0in 0in 0.0001pt; font-size: 11pt; font-family: Calibri, sans-serif; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span data-mce-style="box-sizing: border-box; font-size: 8pt; color: #1f497d;" style="font-size: 8pt; color: rgb(31, 73, 125);">The information contained in this e-mail may contain confidential or privileged material and is intended only for the stated addressee/s. If you are not the intended recipient, the use, disclosure, copying or distribution of this information is prohibited and may be unlawful. If you have received this message in error, please notify the sender immediately and delete all copies of the message from your computer.Although this e-mail is believed to be free of any virus or other defect that might affect any computer system in which it is received, it is the responsibility of the recipient to ensure that it is virus free; IAPSIT accepts no responsibility for any loss or damage arising in any way from its use.</span></p><p data-mce-style="box-sizing: border-box; margin: 0in 0in 0.0001pt; font-size: 11pt; font-family: Calibri, sans-serif; background: white;" style="color: rgb(0, 0, 0); font-weight: 400; margin: 0in 0in 0.0001pt; font-size: 11pt; font-family: Calibri, sans-serif; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;"><span data-mce-style="box-sizing: border-box; font-size: 8pt;" style="font-size: 8pt;">&nbsp;</span><span data-mce-style="box-sizing: border-box; font-weight: bold;" style="font-weight: bold;"><span data-mce-style="box-sizing: border-box; font-size: 8pt; font-family: Webdings; color: green; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;" style="font-size: 8pt; font-family: Webdings; color: green; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;">P</span></span><span data-mce-style="box-sizing: border-box; font-weight: bold;" style="font-weight: bold;"><span data-mce-style="box-sizing: border-box; font-size: 8pt; font-family: "Trebuchet MS", sans-serif; color: green; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;" style="font-size: 8pt; font-family: &quot;Trebuchet MS&quot;, sans-serif; color: green; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;">&nbsp;Please consider the environment before printing this email.*</span></span></p>		
 '; 

 try {  
    $mail->AddAddress($to, 'AYJSOFT');

    $mail->SetFrom($from, 'AYJSOFT');

    $mail->AddReplyTo($from, 'AYJSOFT');

    $mail->Subject = $subject;

    $mail->MsgHTML($message);

    $mail->AddAttachment($filelocation);

    if($mail->Send()==true){
    	$emailed="QTN no. ".$row_inv['entno'].", Name : ".$row4['name'].", Ph.no. ".$row4['phoneno'];
    	// $sql="INSERT INTO `emailhist`(`edt`, `emailto`, `emailed`) VALUES ('".$servertime."', '".$to."', '".$emailed."')";
    	// $statement = $connect->prepare($sql);
		// $statement->execute();
        sleep(3);
        echo "Message Sent Successfully.\n";
    }

} catch (phpmailerException $e) {

echo $e->errorMessage(); //Pretty error messages from PHPMailer

} catch (Exception $e) {

echo $e->getMessage(); //Boring error messages from anything else!

}

//unlink($filelocation);

?>