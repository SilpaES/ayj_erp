 <?php 





 session_start();



include('../config/database_connection.php');



if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {



    ?><script type='text/javascript'> alert('Session time out!');



    window.location.href="../login.php";



    </script>

<style>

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

    padding-left: 4px !important;

    padding-right: 4px !important;

    border: 2px !important;

}

th{

    padding-left: 4px !important;

    padding-right: 4px !important;

}

.left_padding{

        padding-left: 8px !important;

}

span{

    padding: 4px !important;

}

</style>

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



     

date_default_timezone_set('Asia/Kolkata');

$servertime = date("Y-m-d h:i:s"); 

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

    



        $id= 1;



        $query_inv = "SELECT * FROM `sal` WHERE id='".$id."'";



        //echo $query_inv;



        $statement_inv = $connect->prepare($query_inv);



        if($statement_inv->execute())



        {



          $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);



          //print_r($row_inv);

      }



 $originalDate = $row_inv['edate'];



        $newDate = date("d-m-Y", strtotime($originalDate));





$etype= $row_inv['paymode'];



    $sql3 = "select gcap from genopt where glist='PAYMODE' AND id ='$etype'";



    $statement3 = $connect->prepare($sql3);



    $statement3->execute();



    $row3 = $statement3->fetch(PDO::FETCH_ASSOC);

$branch_details='';



if($row_branch['email']!=''){ $branch_details.=$row_branch['email'].','; }

if($row_branch['tel']!=''){ $branch_details.='<br>Phone:<span  style="font-weight: bold;">'.$row_branch['tel'].'</span>'; }

if($row_branch['mobile']!=''){ $branch_details.=',Mobile:<span  style="font-weight: bold;">'.$row_branch['mobile'].'</span>'; }



$acid= $row_inv['acid'];



$sql4 ="SELECT * FROM `accledger` WHERE lid='".$acid."'";



//echo $sql4;



$statement4 = $connect->prepare($sql4);



$statement4->execute();



$row4 = $statement4->fetch(PDO::FETCH_ASSOC);

$tdate=date("d-m-Y");



$custdet='';

if($row4['address']!=''){

    $custdet.=$row4['address'].'<br>';

}

if($row4['phoneno']!=''){

    $custdet.=$row4['phoneno'].'<br>';

}



$tbl ='

<table style="border:1px solid #b7bdc1; font-size: 12px; border-collapse: collapse; width:100%;">

<thead>

 <tr>

  <td colspan="3" align="center" style="color:#000000; font-size:16px; border:1px solid #b7bdc1; padding:15px;">

  <b>Sales Invoice Bill</b></td>

  </tr>

  <tr>

  <td rowspan="2" width="90" align="center"><b><br><img src="../uploads/logo1.png"  width="150"></b></td>

  <td width="250" rowspan="3"><b><span style="font-size:14px;">'.$row_com['name'].'



    </span>



    </b><br><span style="">'.$row_branch['address'].'</span>

    <span style="text-align:left">'.$branch_details.'</span>

    </td>

  <td style="border:1px solid #b7bdc1; font-size: 14px; border-collapse: collapse; width: 20%;">Inv.No.<br>

  <b>&nbsp;'.$row_inv['entno'].'</b></td>

  <td style="border:1px solid #b7bdc1; border-collapse: collapse; font-size: 14px; ">Dated : <br><b class="left_padding">&nbsp;'.$newDate.'</b></td>

 </tr>

 <tr>

  <td style="border:1px solid #b7bdc1; font-size: 14px; border-collapse: collapse; width: 20%;">MOP :'.$row3['gcap'].'</td>

  <td style="border:1px solid #b7bdc1; border-collapse: collapse; font-size: 14px; "><b>Buyer :'.$row4['name'].'</b></td>

 </tr>



 



</thead>

</table>';



$pdf->writeHTML($tbl, true, false, false, false, '');

$tbl1='<table style="width : 100%; border:1px  solid #b7bdc1;">



    <tr>



        <td style="border:1px  solid #b7bdc1; border-collapse: collapse; width:6%;"><b>Sr.No.</b></td>



        <td width="23%" style="border:1px  solid #b7bdc1; border-collapse: collapse;"><b>Description of goods</b></td>



        <td align="center" style="border:1px  solid #b7bdc1; border-collapse: collapse;"><b>HSN/SAC</b></td>



        <td align="right" style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;"><b>Qty</b></td>



        <td width="5%"style="border:1px  solid #b7bdc1; border-collapse: collapse; padding-left : 8px;"><b>Unit</b></td>



        <td align="right" style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;"><b>Rate</b></td>



        <td align="right" style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;"><b>Amount</b></td>



        <td align="right" style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;"><b>Disc. | Amt</b></td>



        <td align="right" style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;"><b>Tot.Amt</b></td>

    </tr>';



$pidorg= $row_inv['id'];



    $query_itm = "SELECT * FROM `saldet` WHERE pid='".$pidorg."'";

    //echo $query_itm;



    $statement_itm = $connect->prepare($query_itm);



    if($statement_itm->execute())



    {



        $n=1;



        while( $row_itm = $statement_itm->fetch(PDO::FETCH_ASSOC))



        { //print_r($row_inv);







$query_itmn = "SELECT * FROM `mst_item` WHERE id='".$row_itm['itemid']."'";



            $statement_itmn = $connect->prepare($query_itmn);



            if($statement_itmn->execute())



            {



              $row_itmn = $statement_itmn->fetch(PDO::FETCH_ASSOC);



             



              //echo $row_itmn['barcode'];



            }

$query_unit = "SELECT * FROM `mst_unit` WHERE id='".$row_itmn['mainunit']."'";



            $statement_unit = $connect->prepare($query_unit);



            if($statement_unit->execute())



            {



              $row_unit = $statement_unit->fetch(PDO::FETCH_ASSOC);



              $unit=$row_unit['name'];



            }





        if($row_inv['tcgst']=='') { $tcgst=0.00;  } else { $tcgst= $row_inv['tcgst']; } 

        if($row_inv['tsgst']=='') { $tsgst=0.00; } else { $tsgst= $row_inv['tsgst']; }

         if($row_inv['totcess']=='') { $tsgst=0.00; } else { $totcess= $row_inv['totcess']; }

        $namt=convertToIndianCurrency($row_inv['netamt']); 

$tbl1.='<tr>



            <td style="border-right:1px  solid #b7bdc1;border-left:1px  solid #b7bdc1;">'.$n++.'</td>



            <td style="border-right:1px  solid #b7bdc1;">'.$row_itmn['name'].

            '<br>'.'&nbsp;&nbsp;&nbsp;<font size="7">'.$row_itm['lnotes'].'</font></td>



            <td style="border-right:1px  solid #b7bdc1; text-align: center;">'.$row_itmn['hsncode'].'</td>



            <td  style="border-right:1px  solid #b7bdc1; text-align: right;">'.$row_itm['qty'].'</td>



            <td style="border-right:1px  solid #b7bdc1; padding-left : 8px;">'.$row_unit['name'].'</td>



            <td style="border-right:1px  solid #b7bdc1; text-align: right;">'.$row_itm['irate'].'</td>



            <td style="border-right:1px  solid #b7bdc1; text-align: right;">'.$row_itm['amt'].'</td>



            <td style="border-right:1px  solid #b7bdc1; text-align: right;">'.$row_itm['discper'].'% | '.$row_itm['discamt'].'</td>



            <td style="border-right:1px  solid #b7bdc1; text-align: right;">'.$row_itm['netamt'].'</td>



        </tr>';

}

}

$tbl1.='<tr>



        <td style="border-right:1px  solid #b7bdc1; border-left:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1; text-align: right;">CGST</td>



        <td style="border-right:1px  solid #b7bdc1; text-align: right;">'.$tcgst.'</td>



    </tr>



    <tr>



        <td style="border-right:1px  solid #b7bdc1; border-left:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1; text-align: right;">SGST</td>



        <td style="border-right:1px  solid #b7bdc1; text-align: right;">'.$tsgst.'</td>



    </tr>

     <tr>



        <td style="border-right:1px  solid #b7bdc1; border-left:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1; text-align: right;">CESS</td>



        <td style="border-right:1px  solid #b7bdc1; text-align: right;">'.$totcess.'</td>



    </tr>';



   

$tbl1.='<tr style="border-top:1px solid #b7bdc1; ">



        <td style="border-right:1px  solid #b7bdc1; border-left:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1; text-align: right;">Total</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1; text-align: right;">'.$row_inv['tqty'].'</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>



        <td style="border-right:1px  solid #b7bdc1; text-align: right;">'.$row_inv['netamt'].'</td>



    </tr>



    <tr>



        <td colspan="8" style="border-left:1px  solid #b7bdc1;border-bottom:1px  solid #b7bdc1;border-top:1px  solid #b7bdc1;">



            <span style="font-size: 8px;">Amount in words </span>

             <br>



            <span style="font-size: 14px; font-weight: bold;" class="left_padding">INR '.$namt.'</span>

            </td>

<td style="border-right:1px solid #b7bdc1;border-bottom:1px  solid #b7bdc1;border-top:1px  solid #b7bdc1;">

            <span style="float:right; text-align: right; font-style: italic; width:100%;">E & O.E</span>



           

        </td>



    </tr>



</table>';



$pdf->writeHTML($tbl1, true, false, false, false, '');





$tbl2='<table style="width: 100%; font-size: 12px; border: 1px  solid #b7bdc1;">

    <tr>



        <td style="width:50%">

<span style="font-weight: bold;">Company Bank Details:</span><br>

            <span>Account Number&nbsp;:&nbsp;<span style="font-weight: bold;">'.$row_cl['bankacno'].'</span></span><br>

            <span>Bank Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<span style="font-weight: bold;">'.$row_cl['name'].'</span></span><br>

            <span>Branch Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<span style="font-weight: bold;">'.$row_cl['bankbr'].'</span></span><br>

            <span>IFSC Code&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<span style="font-weight: bold;">'.$row_cl['bankbrIFSC'].'</span></span>

            <br>

            <span style="text-decoration: underline; text-decoration-color: #b7bdc1;">Declaration</span><br>



    We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct. </td>



        <td style="border-top: 1px  solid #b7bdc1; border-left: 1px  solid #b7bdc1; text-align: right;">



            For <span style="font-size: 14px; font-weight: bold;">'.$row_com['name'].'</span>





        <br><span style="">Authorised Signatory</span></td>



    </tr>



 </table>';

 

$tbl2.='<table style="width:100%; border-left:1px  solid #b7bdc1;border-right:1px solid #b7bdc1;border-bottom:1px  solid #b7bdc1;">



<tr><td style="text-align: center; font-size: 12px; padding: 4px;">This is a Computer Generated Document</td></tr>



</table>';



$tbl3='<table style="width:100%; border-left:1px solid #b7bdc1; border-top:1px solid #b7bdc1; border-right:1px solid #b7bdc1;border-bottom:1px solid #b7bdc1; clear: both; margin-bottom:20px;">

<tr><td style=" font-size: 12px; margin-bottom:20px; margin-top: -20px;">

    <span style="text-align: center; font-size:16px; font-weight: bold; padding: 4px;"><u>Terms and Conditions</u></span><br>

    <span style="color:#f00;">*</span> Subject to Thrissur Jurisdiction<br>'.$row_inv['tcond'].'</td></tr>



</table>';

            

}

$pdf->writeHTML($tbl2, true, false, false, false, '');

 // $pdf->AddPage();

$pdf->writeHTML($tbl3, true, false, false, false, '');



$filename= 'Sales_No.'.$row_inv['id'].'.pdf';







$filelocation = "uploads/".$filename;



//$pdf->Output($filelocation,'D');





//ob_end_clean();

//$pdf->Output($filename, 'I');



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

// echo $filename;

// die();

$from='silpa.anikayaj@gmail.com';





 

//$to1=$_POST['tmail'];

$to1='silpaes93@gmail.com';

$to2=$from;



$subject = "Sales No.".$row_inv['id']; 

 $message = '<p>Dear Sir/Madam,</p>

 <p>I would like to introduce our Society <b>SIB</b></p>



 <p>The information contained in this e-mail may contain confidential or privileged material and is intended only for the stated addressee/s. If you are not the intended recipient, the use, disclosure, copying or distribution of this information is prohibited and may be unlawful. If you have received this message in error, please notify the sender immediately and delete all copies of the message from your computer.Although this e-mail is believed to be free of any virus or other defect that might affect any computer system in which it is received, it is the responsibility of the recipient to ensure that it is virus free; SIB accepts no responsibility for any loss or damage arising in any way from its use.

 Please consider the environment before printing this email.*</p>

<p>

We thank you for the opportunity that you had given to us to offer our support to your company and its business solutions, we assure you the best quality products, best service and support in all the time.

</p>

<br>

<p>

Kindly find attached Sales for your requirements,

</p>

<br>

<p>Please feel free to contact us for any quires.</p>

<p>As Per your Sales please find the attached file.</p>



 <p>Thanks</p>

';



// Import PHPMailer classes into the global namespace 

use PHPMailer\PHPMailer\PHPMailer; 

use PHPMailer\PHPMailer\Exception; 

 

// Include PHPMailer library files 

require 'PHPMailer/Exception.php'; 

require 'PHPMailer/PHPMailer.php'; 

require 'PHPMailer/SMTP.php'; 

 

// Create an instance of PHPMailer class 

$mail = new PHPMailer;

// SMTP configuration



$mail->SMTPDebug = 2;

$mail->isSMTP();

// $mail->Mailer = 'smtp';

$mail->Host = 'smtp.gmail.com'; 

$mail->SMTPAuth = true;

$mail->Port= 587;

$mail->SMTPSecure = 'tls';            

$mail->Username = 'silpa.anikayaj@gmail.com';

$mail->Password = 'aplis@123';





 

?> 





<?php 

 mailing($to1,$from,$subject,$message,$filelocation);





function mailing($to,$from,$subject,$message,$filelocation)

{



   require('PHPMailer/class.phpmailer.php');

   require('PHPMailer/class.smtp.php');

   $mail = new PHPMailer(true);

      try 

      {  

         $mail->isSMTP();

         // $mail->Mailer = "smtp";

         // $mail->Host     = 'smtpout.asia.secureserver.net';

         // $mail->SMTPAuth = true;

         // $mail->Username = 'richard@ayjsoft.com';

         // $mail->Password = 'Richard@2020';

         // $mail->SMTPSecure = 'tls'; // tls

         // $mail->Port     = 80;

         $mail->AddAddress($to, 'SIB');

         $mail->SetFrom($from, 'SIB');

         $mail->AddReplyTo($from, 'SIB');

         $mail->Subject = $subject;

         $mail->MsgHTML($message); //subject

         $mail->AddAttachment($filelocation);

         if($mail->Send()==true)

         {

           echo "Message Has Been Sent";

            return 1;

            

         }

         else

         {

            

            return 0;

         }



      }

      catch (phpmailerException $e) 

      {

         echo $e->errorMessage(); //Pretty error messages from PHPMailer

      } 

      catch (Exception $e) 

      {

          echo $e->getMessage(); //Boring error messages from anything else!

      }

      

         return 0;

      

}





// function sendMessage($mobilenumbers,$message)

// {

//    $user="ANIKAYAJ";

//    $password="123456";

//    $senderid="AYJSFT";

   

//    $url="http://sms.ayjsoft.com/api/sendmsg.php"; 

//    $string="user=".$user."&pass=".$password."&sender=".$senderid."&phone=".$mobilenumbers."&text=".$message."&priority=ndnd&stype=normal";

//    $message = urlencode($message); 

//    $ch = curl_init(); 

//    if (!$ch) 

//    { 

//       die("Couldn't initialize a cURL handle"); 

//    } 



//    $ret = curl_setopt($ch, CURLOPT_URL,$url); 

//    curl_setopt ($ch, CURLOPT_POST, 1);    

//    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);   

//    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2); 

//    curl_setopt ($ch, CURLOPT_POSTFIELDS,$string); 

//    $ret = curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 

//    if(curl_errno($ch)) echo 'curl error : '. curl_error($ch); 

//    if (empty($ret)) 

//    { 

//       curl_close($ch); 

//    } 

//    else 

//    { 

//       $info = curl_getinfo($ch); 

//       $curlresponse = curl_exec ($ch); 

//       curl_close($ch); 

//       return $curlresponse; 

//    } 

// }

?>