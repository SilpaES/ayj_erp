<?php
include('config/database_connection.php');
require('PHPMailer/class.phpmailer.php');
require('PHPMailer/class.smtp.php');
require('PHPMailer/PHPMailerAutoload.php');
$mail = new PHPMailer(true); 
$mail->IsSMTP();
$mail->SMTPOptions = array(
    'ssl' => array(
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true
    )
);
require('pdf/tcpdf.php');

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
  $date = date('Y-m-d',strtotime('-3 days'));
   $sql="select genopt.gcap,accledger.name,sal.netamt,sal.entno from sal LEFT JOIN accledger ON sal.acid=accledger.lid LEFT JOIN genopt ON sal.etype=genopt.id WHERE edate = '$date'";

  $statement = $connect->prepare($sql);
   
  if($statement->execute())
  {
    $count = $statement->rowCount();
        $i=0;
        $subject = date('d-m-Y',strtotime('-1 days'))." - Sales Report\n\n";
            if($count>0)
            {
             while($row = $statement->fetch(PDO::FETCH_ASSOC))
              {
                  $i++;
               echo $message =  $i.")  ".$row['gcap']." -> ".$row['entno']." -> ".$row['name']." ->  ".$row['netamt'];  
                $pdf->writeHTML($message, true, false, false, false, '');
              }
            }
$filename = 'sales_report.pdf';
$filelocation = "uploads/".$filename;

$pdf->Output($filelocation, 'F');

 $mail->SetFrom('silpa.py3@gmail.com', 'AYJSOFT',0);
  $mail->addAddress('silpa.anikayaj@gmail.com');
  $mail->Subject = $subject;
$mail->AddAttachment($filelocation);
$mail->MsgHTML("Good Morning Sir, <br> Please find Attached Sales Report Here.<br> Thank You. ");
$mail->Send();
if($mail->Send())
{
  echo "send";
  }
}

