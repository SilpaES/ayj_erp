<?php

session_start();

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

        $id=$_POST['mid'];

        $query_inv = "SELECT * FROM `sal` WHERE id='".$id."'";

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


    if($row_inv['ordtype']=='cpo'){
    $cpoid= $row_inv['ordid'];
    $sqlqtn ="SELECT * FROM `cpo` WHERE id='".$cpoid."'";
   
    }
    if($row_inv['ordtype']=='dpo'){
    $cpoid= $row_inv['ordid'];
    $sqlqtn ="SELECT * FROM `dpo` WHERE id='".$cpoid."'";
   
    }
    $statementqtn = $connect->prepare($sqlqtn);
    $statementqtn->execute();
    $rowqtn = $statementqtn->fetch(PDO::FETCH_ASSOC);
    $cpoDate = $rowqtn['edt'];
    $cpodate = date("d-m-Y", strtotime($cpoDate));

    if(isset($rowqtn['qid'])){
  	$qid= $rowqtn['qid'];
		}
		if(isset($rowqtn['qtnid'])){
  	$qid= $rowqtn['qtnid'];
		}
            $sql6 ="SELECT * FROM `quot` WHERE id='".$qid."'";
		    $statement6 = $connect->prepare($sql6);
		    $statement6->execute();
		    $row6 = $statement6->fetch(PDO::FETCH_ASSOC);
		    $qdt=date("d-m-Y", strtotime($row6['edt']));
    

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
$tbl ='
<table style="border:1px solid #b7bdc1; font-size: 12px; border-collapse: collapse; width:100%;">
<thead>
 <tr>
  <td colspan="6" align="center" style="color:#000000; font-size:16px; border:1px solid #b7bdc1; padding:15px;">
  <b>Tax Invoice</b></td>
  </tr>
  <tr>
  <td rowspan="2" align="center" style="width:10%;"><b><br><img src="../uploads/logo1.png"  width="50"></b></td>
  <td rowspan="3" style="width:40%;"><b><span style="font-size:14px;">'.$row_com['name'].'

    </span>

    <span style="font-size:14px;">['.$row_branch ['name'].']

    </span></b><br><span style="">'.$row_branch['address'].'</span><br>
    <span style="text-align:left">'.$branch_details.'</span>
    </td>
  <td colspan="2" style="border:1px solid #b7bdc1; font-size: 14px; border-collapse: collapse; width:25%;">Invoice No.<br>
  <b>&nbsp;'.$row_inv['entno'].'</b></td>
  <td colspan="2" style="border:1px solid #b7bdc1; border-collapse: collapse; font-size: 14px; width:25%;">Dated : <br><b class="left_padding">&nbsp;'.$newDate.'</b></td>
 </tr> 
 <tr>
  <td colspan="2" style="border:1px solid #b7bdc1; font-size: 14px; border-collapse: collapse; width:25%;">Mode/Terms of Payment</td>
  <td colspan="2" style="border:1px solid #b7bdc1; border-collapse: collapse; font-size: 14px; width:25%;"><b>'.$row3['gcap '].'</b></td>
 </tr>


 <tr>
  <td colspan="2">&nbsp;<br><br><br><b>GSTNo.&nbsp;&nbsp;'.$row_branch['GSTNO'].'</b></td>
  <td colspan="2" style="border:1px solid #b7bdc1; font-size: 14px; border-collapse: collapse;">&nbsp;<br>Other Reference(s)</td>
  <td colspan="2" style="border:1px solid #b7bdc1; border-collapse: collapse; font-size: 14px; ">&nbsp;<br><b>'.$row3['gcap '].'</b></td>
 </tr>
 <tr>
  <td colspan="2" rowspan="3" style="border:1px solid #b7bdc1; font-size: 14px; border-collapse: collapse;">
  To&nbsp;&nbsp;:&nbsp;<b style="font-size: 14px;">'.$row4['name'].'</b><br>
  '.$custdet.'
  </td>
  
  <td style="border:1px solid #b7bdc1; font-size: 14px; border-collapse: collapse;">Qtn.No.<br>&nbsp;<b>'.$row6['entno'].'</b></td>
  <td style="border:1px solid #b7bdc1; border-collapse: collapse; font-size: 14px; ">Dated : <br>&nbsp;<b>'.$qdt.'</b></td>

  <td style="border:1px solid #b7bdc1; font-size: 14px; border-collapse: collapse;">Order No.<br>&nbsp;<b>'.$rowqtn['entno'].'</b></td>
  <td style="border:1px solid #b7bdc1; border-collapse: collapse; font-size: 14px; ">Dated : <br>&nbsp;<b>'.$cpodate.'</b></td>

 </tr>
 <tr>

    <td colspan="2" style="border:1px solid #b7bdc1; font-size: 14px; border-collapse: collapse;"><br>Credit days</td>
    <td colspan="2" style="border:1px solid #b7bdc1; border-collapse: collapse; font-size: 14px; ">Due Date : <br>&nbsp;<b>'.$tdate.'</b></td>

 
 </tr>
 <tr>
 <td colspan="4" style="font-size: 14px; border-collapse: collapse; width: 20%;"><br>Terms:<br>
 &nbsp;'.$row_inv['sterms'].'</td>
 </tr>
</thead>
</table>';
//echo $tbl;
//exit;

$pdf->writeHTML($tbl, true, false, false, false, '');




$tbl1='<table style="width : 100%;">

    <tr>

        <td style="border:1px  solid #b7bdc1; border-collapse: collapse; width:6%;"><b>Sr.No.</b></td>

        <td width="16.2%" style="border:1px  solid #b7bdc1; border-collapse: collapse;"><b>Description of goods</b></td>

        <td align="center" style="border:1px  solid #b7bdc1; border-collapse: collapse;"><b>HSN/SAC</b></td>

        <td align="right" style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align : right;"><b>Qty</b></td>

        <td style="border:1px  solid #b7bdc1; border-collapse: collapse; padding-left : 8px;"><b>Unit</b></td>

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
        $namt=convertToIndianCurrency($row_inv['netamt']); 
$tbl1.='<tr>

            <td style="border-right:1px  solid #b7bdc1;border-left:1px  solid #b7bdc1;">'.$n++.'</td>

            <td style="border-right:1px  solid #b7bdc1;">'.$row_itmn['name'].'</td>

            <td style="border-right:1px  solid #b7bdc1; text-align: center;">'.$row_itmn['hsncode'].'</td>

            <td  style="border-right:1px  solid #b7bdc1; text-align: right;">'.$row_itm['qty'].'</td>

            <td style="border-right:1px  solid #b7bdc1; padding-left : 8px;">'.$row_unit['name'].'</td>

            <td style="border-right:1px  solid #b7bdc1; text-align: right;">'.$row_itm['quotrate'].'</td>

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

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1; border-top: 1px  solid #b7bdc1; text-align: right;">

            '.$row_inv['tgamt'].'</td>

    </tr>';

for($i=$n;$i<4;$i++){ 



$tbl1.='<tr>

        <td style="border-right:1px  solid #b7bdc1; border-left:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

    </tr>';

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

    </tr>';

    for($i=$n;$i<12;$i++){ 

    $tbl1.='<tr>

        <td style="border-right:1px  solid #b7bdc1; border-left:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

        <td style="border-right:1px  solid #b7bdc1;">&nbsp;</td>

    </tr>';

    }

    

    $tbl1.='<tr style="border:1px  solid #b7bdc1; ">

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



$tbl4='<table style="width : 100%; border:1px solid #b7bdc1; border-collapse: collapse;">
		<tr>
		<td style="border:1px solid #b7bdc1; border-collapse: collapse;" rowspan="2"><b>HSN/SAC</b></td>
		<td style="border:1px solid #b7bdc1; border-collapse: collapse; text-align:right;" rowspan="2"><b>Taxable Value</b></td>
		<td style="border:1px solid #b7bdc1; border-collapse: collapse; text-align:center;" colspan="2"><b>Central Tax</b></td>
		<td style="border:1px solid #b7bdc1; border-collapse: collapse; text-align:center;" colspan="2"><b>State Tax</b></td>
		<td style="border:1px solid #b7bdc1; border-collapse: collapse; text-align:right;" rowspan="2"><b>Total Tax Amount</b></td>
	</tr>
		<tr>
		
		<th style="border:1px solid #b7bdc1; text-align:right;">Rate</th>
		<th style="border:1px solid #b7bdc1; text-align:right;">Amount</th>
		<th style="border:1px solid #b7bdc1; text-align:right;">Rate</th>
		<th style="border:1px solid #b7bdc1; text-align:right;">Amount</th>
	</tr>';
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

$tbl4.='
<tr>
	<td style="border:1px  solid #b7bdc1;">'.$row_itmn['hsncode'].'</td>
	<td style="border:1px  solid #b7bdc1; text-align: right;">'.$row_itm['tamt'].'</td>
	<td style="border:1px  solid #b7bdc1; text-align: right;">'.$row_itmn['sgstper'].'%</td>
	<td style="border:1px  solid #b7bdc1; text-align: right;">'.$row_itm['sgstamt'].'</td>
	
	<td style="border:1px  solid #b7bdc1; text-align: right;">'.$row_itmn['cgstper'].'%</td>
	<td style="border:1px  solid #b7bdc1; text-align: right;">'.$row_itm['cgstamt'].'</td>
	<td style="border:1px  solid #b7bdc1; text-align: right;">'.$row_itm['igstamt'].'</td>
</tr>';
$tamt=$tamt+$row_itm['tamt'];
	$sgstamt=$sgstamt+$row_itm['sgstamt'];
	$cgstamt=$cgstamt+$row_itm['cgstamt'];
	$igstamt=$igstamt+$row_itm['igstamt'];
}
}
$netamt1=convertToIndianCurrency($row_inv['netamt']);
$tbl4.='<tr>
	  	<td style="border-left: 1px  solid #b7bdc1; border-right: 1px  solid #b7bdc1; text-align: right;"><b>Total</b></td>
	  	<td style="border-right: 1px  solid #b7bdc1; text-align: right;"><b>'.$tamt.'</b></td>
	  	<td style="border-right: 1px  solid #b7bdc1;"></td>
	  	<td style="text-align: right; border-right: 1px  solid #b7bdc1;"><b>'.$cgstamt.'</b></td>
	  	<td style="border-right: 1px  solid #b7bdc1;"></td>
	  	<td style="text-align: right; border-right: 1px  solid #b7bdc1;"><b>'.$sgstamt.'</b></td>
	  	<td style="text-align: right; border-right: 1px  solid #b7bdc1;"><b>'.$igstamt.'</b></td>
	  </tr>';
}
$tbl4.='<tr>
		<td colspan="6" style="border-left:1px solid #b7bdc1; border-top:1px  solid #b7bdc1;">
			<span style="font-size: 8px;">Amount in words</span>
			<br>
			<span style="font-size: 14px; font-weight: bold;">INR '.$netamt1.'</span></td>
			<td style="border-right:1px solid #b7bdc1;border-bottom:1px  solid #b7bdc1;border-top:1px  solid #b7bdc1;">
            <span style="float:right; text-align: right; font-style: italic; width:100%;">E & O.E</span>

           
        </td>
	</tr>
</table>';

$pdf->writeHTML($tbl4, true, false, false, false, '');

$query_cl = "SELECT * FROM `accledger` WHERE lid='".$row_com['compbankaccid']."'";
$statement_cl = $connect->prepare($query_cl);
if($statement_cl->execute())
{
	$row_cl = $statement_cl->fetch(PDO::FETCH_ASSOC);

$tbl2='<table style="width: 100%; font-size: 12px; border: 1px  solid #b7bdc1;">
    <tr>

        <td style="width:50%">
			<span style="font-weight: bold;">Company Bank Details:</span><br>
			<span>Account Number&nbsp;:&nbsp;<span style="font-weight: bold;">'.$row_cl['bankacno'].'</span></span><br>
			<span>Bank Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<span style="font-weight: bold;">'.$row_cl['name'].'</span></span><br>
			<span>Branch Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<span style="font-weight: bold;">'.$row_cl['bankbr'].'</span></span><br>
			<span>IFSC Code&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:&nbsp;<span style="font-weight: bold;">'.$row_cl['bankbrIFSC'].'</span></span><br>
            <span style="text-decoration: underline; text-decoration-color: #b7bdc1;">Declaration</span><br>

    We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct. </td>

        <td style="border-top: 1px  solid #b7bdc1; border-left: 1px  solid #b7bdc1; text-align: right;">

            For <span style="font-size: 14px; font-weight: bold;">'.$row_com['name'].'</span>

            <div id="companyseal"><img src="../uploads/seal.jpg" width="120px"></div>

        <br><span style="">Authorised Signatory</span></td>

    </tr>

 </table>';

 }

$tbl3='<table style="width:100%; border-left:1px  solid #b7bdc1;border-right:1px  solid #b7bdc1;border-bottom:1px  solid #b7bdc1;">

<tr><td style="text-align: center; font-size: 12px;">This is a Computer Generated Document</td></tr>







</table>    

</div>


<table style="width:100%; border-left:1px solid #b7bdc1; border-top:1px solid #b7bdc1; border-right:1px solid #b7bdc1;border-bottom:1px solid #b7bdc1; clear: both;">

<tr><td style=" font-size: 12px; margin-bottom:20px;">

    <span style="text-align: center; font-size:16px; font-weight: bold; padding: 4px;"><u>Terms and Conditions</u></span><br>

    '.$row_inv['tcond'].'</td></tr>



</table>
<br><br>
&nbsp;<span style="color:#f00;">*</span> Subject to Thrissur Jurisdiction
<br>
<div style="border-top: 2px solid #08c;">
<img src="../uploads/a4.png">
    </div>';
            }

}

//echo $html;





$pdf->writeHTML($tbl2, true, false, false, false, '');

$pdf->writeHTML($tbl3, true, false, false, false, '');



$pdf->lastPage();

$filename= 'Invoice No.'.$row_inv['entno'].'-'.time().'.pdf';



$filelocation = "uploads/".$filename;



//$pdf->Output($filelocation,'D');


//ob_end_clean();
//$pdf->Output($filename, 'I');

$pdf->Output($filelocation, 'F');

//$pdf->Output('htmlout.pdf', 'I');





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

 $subject = "Invoice No.".$row_inv['entno']; 

 $message = '<p>Dear Sir/Madam,</p>
 <p>'.$row4['name'].'</p>

 <p>'.$row4['address'].'</p>

 <p>'.$row4['phoneno'].'</p>

 <p>'.date('d/m/Y',strtotime($row_inv['edt'])).'</p>

 

 <p>As Per your Tax Invoice please find the attached file.</p>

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
    	$emailed="Inv no. ".$row_inv['entno'].", Name : ".$row4['name'].", Ph.no. ".$row4['phoneno'];
    	$sql="INSERT INTO `emailhist`(`edt`, `emailto`, `emailed`) VALUES ('".$servertime."', '".$to."', '".$emailed."')";
    	$statement = $connect->prepare($sql);
		$statement->execute();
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