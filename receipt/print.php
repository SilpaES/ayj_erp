<!-- print -->
   <?php
session_start();
if(!isset($_SESSION['username'])) 
{
 header('Location:../login.php');
 die();
}
include('../config/database_connection.php');
$roleid =$_SESSION['role_id'];
$finyr =$_SESSION['finyr'];

if( $roleid == 1)
{
  $branch= $_SESSION['selbranch'] ;
}
else
{
  $branch=$_SESSION['branch'];
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Print Voucher</title>
  

<?php
$id=$_GET['id'];
$query_com = "SELECT * FROM `company` WHERE id='".$_SESSION['company']."'";
$statement_company = $connect->prepare($query_com);
$statement_company->execute();
 $row_com = $statement_company->fetch(PDO::FETCH_ASSOC);

$query_branch = "SELECT * FROM `branch` WHERE id='".$branch."'";
$statement_branch = $connect->prepare($query_branch );
$statement_branch ->execute();
 $row_branch = $statement_branch->fetch(PDO::FETCH_ASSOC);

 $sql="select Id,edate, entno, etype, l.name as customer, narr, ramt, pamt,e.ename as employee from rcppay as s LEFT JOIN accledger l ON s.accid=l.lid LEFT JOIN emp e ON s.empid=e.emp_id WHERE s.brid='$branch' and etype=1 and  Id='$id'";
$statement = $connect->prepare($sql);
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
?> 
  
 <div id="divToPrint">
  <style type="text/css">
    .text-line{
      border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;
      width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;padding: 3px 10px;
    }
    div{
      font-weight: 600;
    }
    body{
      font-family: Arial, Helvetica, sans-serif;
    }
    @page{
      margin-left: 1px;
      margin-right: 1px;
      margin-top: 1px;
      margin-bottom: 1px;
    }
   /* input{
      font-family: cursive;
    }*/

  </style>
   <div  style="margin-right: -15px; padding-top: 20px; border: 0.5px solid;border-radius: 5%;min-height: 420px;width: 100%" >
      <div style="margin-left: 8.33333333%;width: 83.33333333%; float: left;position: relative;min-height: 1px;padding-right: 15px;padding-left: 15px;">
         <h3 style="text-align: center;"><b>Receipt voucher</b></h3>
         <div style="margin-right: -15px;margin-left: -15px;">
            <div style="width: 50.33333333%;text-align: justify;display: inline-block;"><?php echo $row_com['name']; echo "<br>"; echo $row_branch['name']." Branch"; echo "<br>"; echo $row_branch['email']; echo "<br>"; echo "Ph.No:".$row_branch['tel'];?> </div>
            <div style="width: 5%;text-align: right;display: inline-block;top: 6px;    margin-left: 5%;"><b></b></div>
            <div style="width: 25%;text-align: center;display: inline-block;"><img src="../assets/images/logo.png"> </div>
         </div>
         <hr style="border: solid 1px;">
         <div style="margin-right: -15px;padding-top: 14px">
            <div style="width: 11.33333333%;text-align: left;display: inline-block;">
               <label style="padding-top: 8px">Entry No&nbsp;:</label>
            </div>
            <div style="width: 33.33333333%;text-align: left;display: inline-block;">
               <input type="text" name="recno" id="recno" class="text-line" value="<?php echo $row['entno']?>" readonly style="font-size:16px">
            </div>
            <div style="width: 8.33333333%;text-align: right;display: inline-block;margin-left: 16.66666667%;">
               <label style="padding-top: 8px">Date&nbsp;:</label>
            </div>
            <div style="width:25%;display: inline-block;">
               <input type="text" name="date" id="date" class="text-line" value="<?php echo date('d/m/Y',strtotime($row['edate'])); ?>" readonly style="font-size:16px">
            </div>
         </div>
         <br>
         <div style="margin-right: -15px;padding-top: 5px;">
            <div style="width: 11.66666667%;text-align: left;display: inline-block;">
               <label style="padding-top: 8px">Received From :</label>
            </div>
            <div style="width: 84%;text-align: left;display: inline-block;">
               <input type="text" class="text-line" value="<?php echo $row['customer'];echo $row['employee'];?>" readonly style="font-size:16px">
            </div>
            <div style="width: 16.66666667%;text-align: right;display: inline-block;">
            </div>
            <div style="width: 41.66666667%;text-align: left;display: inline-block;">
            </div>
         </div>
          <div style="margin-right: -15px;padding-top: 5px;">
            <div style="width: 11.66666667%;text-align: left;display: inline-block;">
               <label style="padding-top: 8px">Narration</label>
            </div>
            <div style="width: 84%;text-align: left;display: inline-block;">
               <input type="text" class="text-line" value="<?php echo $row['narr']?>" readonly>
            </div>
            <div style="width: 16.66666667%;text-align: right;display: inline-block;">
            </div>
            <div style="width: 41.66666667%;text-align: left;display: inline-block;">
            </div>
         </div>


         <div style="margin-right: -15px;min-height:39px;width: 100%;margin-top: -24px;">
            <div style="width: 10.66666667%;text-align: left;display: inline-block;">
               <label style="padding-top: 8px">Amount</label>
            </div>
            <div style="width: 63%;text-align: left;display: inline-block;">
               <input type="text" class="text-line" value="<?php echo convertToIndianCurrency($row['ramt']); ?>" readonly style="font-size:16px">
            </div>
           
            <div style="width: 4.66666667%;text-align: right;display: inline-block;">
               <p style="font-size:25px">&#8377;</p>
            </div>
            <div style="width: 16.66666667%;text-align: left;display: inline-block;">
               <input type="text" name="amt" id="amt" class="form-control" readonly value="<?php echo $row['ramt']?>" style="display: block;width: 100%;height: 34px;padding: 6px 12px;font-size: 14px;line-height: 1.42857143;background-color: #fff;background-image: none;border: 1px solid #ccc;border-radius: 4px;  text-align:right;">
            </div>
         </div>
         <br><br> <br><br>
         <div style="margin-right: -15px;margin-left: -15px;">
            <br>
            <div style="width: 33.33333333%;text-align: justify;display: inline-block;">Approved By</div>
            <div style="width: 25%;text-align: right;display: inline-block;top: 6px;    margin-left: 15%;"></div>
            <div style="width: 25%;text-align: center;display: inline-block;">Received By</div>
         </div>
      </div>
   </div>
</div>

<script>

  window.onload = function()
   {
     window.print();
  };

  </script>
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