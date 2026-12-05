  <?php
  session_start();
  include('../config/database_connection.php');
 date_default_timezone_set('Asia/Kolkata');
   $from=date("Y-m-d",strtotime($_POST['ddfrom']));  
   $to=date("Y-m-d",strtotime($_POST['ddto']));
   $etype=$_POST['etype'];
   
   $searchby=$_POST['searchby'];
   $searchby_value=$_POST['searchby_value'];
   if($searchby=='1')
   {
   $search='entno'; //Entry No
   }
   if($searchby=='2')
   {
   $search='l1.name'; //Party
   }
   if($searchby=='3')
   {
   $search='gcap'; //Paymode
   }
   if($searchby=='4')
   {
   $search='l2.name'; //ledger
   }
  if($searchby=='5')
   {
    if($etype=='1')
    {
   $search='salid'; //Doc No
    }
    if($etype=='2')
    {
   $search='purid'; //Doc No
    }
   }
   if($searchby=='6')
   {
   $search='l3.name'; //Bank Name
   }
   if($searchby=='7')
   {
   $search='rcppay.bankacno'; //A/c No
   }
   if($searchby=='8')
   {
   $search='rcppay.chkno'; //Cheque No
   }
   if($searchby=='9')
   {
   $search='rcppay.chkdt'; //Cheque No
   }
   if(!empty($searchby_value))
   {
    if($searchby=='9')
    {
      $searchby_value= date('Y-m-d',strtotime($searchby_value));

       $con=" AND($search LIKE '%$searchby_value%')";
    }
    else
    {
   $con=" AND($search LIKE '%$searchby_value%')";
   } 
   }
   else if(empty($searchby_value))
   {
   $con=" ";
   }
$role_id=$_SESSION['role_id'];
if($role_id == 1)
{
 $branch= $_SESSION['selbranch'] ;
}
else
{
  $branch=$_SESSION['branch'];
}
$html='
<style type="text/css">
  table, th, td {
    border: 1px solid black;
    padding: 8px;
    line-height: 1.42857143;
    font-size: 13px;
    font-family: "Times New Roman", Times, serif;
  }
  table {
    border-collapse: collapse;
  }

  @media print{@page {size: portrait}}

  </style>
  <table style="width:100%;" border="1">
    <thead>
      <tr>
        <th colspan="10" style="text-align: center;">';
          
         $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
          if($etype=='1')
           {
            $caption = "Receipt";
          }
          if($etype=='2')
          {
            $caption = "Payment";
          }

          $html.='
          <h4><b>'.
  $rowbrnch['cmpname'].'<br></h4><h5>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
  '.$rowbrnch['TINNO'].'</b><br>'.$caption.' Vouchers from '. date('d/m/Y',strtotime($_POST['ddfrom'])).' to '. date('d/m/Y',strtotime($_POST['ddto'])).' - '.$rowbrnch['brname'].'</h5>
        </th>
      </tr>
      <tr class="border">
        <th style="text-align: center;">Date</th>
         <th style="text-align: center;">VoucherNo</th>
        <th style="text-align: center;"> Customer</th>
         <th style="text-align: center;"> Ledger</th>
        <th style="text-align: center;">Ref.No</th>


        <th style="text-align: right;">'.$caption.' Amount</th>
        <th style="text-align: center;">Paymode</th>
        <th style="text-align: center;">Bank Details</th>
        <th style="text-align: center;">Narration</th>
      </tr>
    </thead><tbody>';

  $sql="SELECT rcppay.*,l1.name as customer,l2.name as ledger,l3.name as bank,gcap as paymode FROM `rcppay` LEFT JOIN accledger l1 ON rcppay.accid=l1.lid LEFT JOIN accledger l2 ON rcppay.lid=l2.lid LEFT JOIN accledger l3 ON rcppay.bankid=l3.lid LEFT JOIN genopt ON rcppay.paymode=genopt.id WHERE edate BETWEEN '".$from."' AND '".$to."' AND brid='".$branch."' AND etype='$etype' ". $con." ORDER BY edate DESC ";
$statement = $connect->prepare($sql);
$Grandamt1=0;
$Grandamt2=0;
if($statement->execute())
{
      while($row_inv= $statement->fetch(PDO::FETCH_ASSOC))
      {
        if($row_inv['salid']==0)
        {
          $docno = $row_inv['purid'];
        }
        else
        {
          $docno = $row_inv['salid'];
        }
        $chkdt = date('d/m/Y',strtotime($row_inv['chkdt']));
        if($row_inv['bank']=="")
        {
          $row_inv['bank']="";
          $row_inv['bankacno']="";
          $chkdt="";
          $row_inv['chkno']="";
        }
        if($etype=='1')
           {
            $amt = $row_inv['ramt'];
          }
          if($etype=='2')
          {
            $amt = $row_inv['pamt'];
          }
        $html.='
          <tr>
          <td style="text-align: center;">'. date('d/m/Y',strtotime($row_inv['edate'])).'</td>
          <td style="text-align: center;">'. $row_inv['entno'] .'</td>
          <td style="text-align: center;">'. $row_inv['customer'] .'</td>
          <td style="text-align: center;">'. $row_inv['ledger'].'</td>
         
          <td style="text-align: center;">'. $docno.'</td>
          <td style="text-align: right;">'. $amt.'</td>
          <td style="text-align: center">'. $row_inv['paymode'].'</td>
          <td style="text-align: center;">'. $row_inv['bank']."<br>".$row_inv['bankacno']."<br>".$chkdt."<br>".$row_inv['chkno'].'</td>
           <td style="text-align: center; text-transform:capitalize">'. $row_inv['narr'].'</td>

        </tr>';

   // $Grandamt1=$Grandamt1+$row_inv['docamt']; 
         if($etype=='1')
           {
   $Grandamt2=$Grandamt2+$row_inv['ramt']; 
 }
  if($etype=='2')
           {
  $Grandamt2=$Grandamt2+$row_inv['pamt']; 
 }
  }
}
    $html.='
    <tr><td colspan="5" style="text-align: left;"><b>Grand Total</b></td>   <td style="text-align: right;"><b> '. number_format($Grandamt2, 2, '.', '').'</b></td>
      <td style="text-align: right;"> <b> </b></td>
   
      <td colspan="4">&nbsp;</td></tr>
    </tbody>
      <tfoot>
                <tr>
                    <td colspan="10">'.date("d-m-Y h:i:sa").'</td>
                </tr>
            </tfoot>
  </table>';

if (isset($_POST['export'])) 
{
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Disposition: attachment;filename="'.$rowbrnch['name'].'-Voucher-Report.xls"');
}
if($Grandamt2==0 AND $Grandamt1=0)
{
  echo "<span style='color:red;'><center>No Data Found</center></span>";
}
else
{
echo $html;
}