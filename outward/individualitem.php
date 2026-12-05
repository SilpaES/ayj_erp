<?php
if(isset($_GET['id'])){
session_start();
if(empty($_SESSION['username'])) {
   header('Location:../login.php');
    }
include('../config/database_connection.php');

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
?>
<!DOCTYPE html>
<html lang="en">
    <head>
      <title>Multiple Item</title>
      <script>
        window.onload = function() {
            window.print();
        };
      </script>
      <style>
      .del{
          width:100%;
          text-align: center;
          text-decoration: underline;
      }
      .bold{
          font-weight:bold;
      }
      .logo{
        float:left;
        text-align: left;
        width:30%;
      }
      .address{
        float:right;
        text-align: right;
        width:60%;
        font-size: 10px;
      }
      div{
          padding-top:3px;
          padding-bottom:4px;
          font-size:15px;
      }
      .underline{
          text-decoration: underline;
      }
      .company{
          text-transform: uppercase;
      }
      .square {
          background-color: #fff;
          border:1px solid;
          padding: 2px 16px;
      }
      .left{
         float:left;
         width:50%;
      }
      .right{
         float:right;
         width:49%;
      }
       .right1{
         float:right;
         width:50%;
      }
      .text-right{
          text-align: right;
      }
      .text-left{
          text-align: left;
      }
      .no{
          padding-left: 111px;
          clear:both;
      }
      .clear{
          clear:both;
      }
      .invno{
          padding-left: 67px;
      }
      .line{
            width: 35%;
            height: 15px;
            border-bottom: 1px solid black;
            position: absolute;
        }

        .line1{
            width: 25%;
            height: 15px;
            border-bottom: 1px solid black;
            position: absolute;
        }

        .dline{
            width: 35%;
            height: 15px;
            border-bottom: 1px solid black;
        }
        .companyadd{
          font-size:12px;
      }
      </style>
      </head>
    <body>
        <?php
    //print_r($_SESSION);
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
          $sprfx=$row_branch['sprfx']; 
             
        }
        $id=$_GET['id'];
        $query_inv = "SELECT * FROM `iout` WHERE id='".$id."'";
        //echo $query_inv;
        $statement_inv = $connect->prepare($query_inv);
        if($statement_inv->execute())
        {
          $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
          //print_r($row_inv);
          ?>
          <div class="logo">
                    <img src="../uploads/logo.png" width="180px">
                </div>
                <div class="address companyadd">
                    <label><b style="font-size: 14px;"><?php echo $row_com['name']; ?></b></label>
                    <label><b style="font-size: 14px;">[<?php echo $row_branch['name'];?>]</b></label><br>
                    <span class="companyadd"><?php echo $row_branch['address'];?></span><br>
                    <span class="companyadd">Email : <?php echo $row_branch['email'];?></span>
                    <span class="companyadd">Web : <?php echo $row_branch['website'];?></span><br>
                    <span class="companyadd">Tel(Off) : <?php echo $row_branch['tel'];?></span>
                    <span class="companyadd">Mob : <?php echo $row_branch['mobile'];?></span>
                    <span class="companyadd"><?php echo "<br>GST No :". $row_branch['GSTNO']; ?></span>
                </div>
        <h3 class="clear del" style="text-align: center;"><br>DECLARATION FORM</h3>
        <div class="bold">Consignment No : <?php  echo $sprfx.'/'.str_pad($row_inv['entno'], 4, '0', STR_PAD_LEFT); ?></div>
        <div class="bold">Date : <?php echo date('d/m/Y',strtotime($row_inv['edate'])); ?></div>
     <div class="underline clear bold">Consignee Details:</div>
      <div class="left bold">Name : <span class="underline company">
        <?php 
        $acid= $row_inv['acid'];
        $sql4 ="SELECT * FROM `accledger` WHERE lid='".$acid."'";
        //echo $sql4;
        $statement4 = $connect->prepare($sql4);
        $statement4->execute();
        $row4 = $statement4->fetch(PDO::FETCH_ASSOC);
        echo $row4['name'];
        ?></span></div>
        
      <div class="left" style="margin-left:-5px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;GST No : <span class="line1" style="text-align: center;">&nbsp;<?php  echo $row4['GSTno']; ?></span>
        </div>
        
        <!-- <div class="left"><span class="text-left">GST Registered : </span>
      <span class="text-right"> Yes <span class="square">&nbsp;</span></span>
        </div> -->

    
    <!--   <div class="left"><span class="text-right no clear"> No <span class="square">&nbsp;</span></div> -->
        <div class="left">Place of Delivery : <span class="line" style="font-size:15px;">&nbsp;<?php  echo $row4['address']; ?></span></div>
        <br>
      
      <table class="inv" style="width:100%; font-size: 14px; border:1px solid #b7bdc1; border-collapse: collapse;margin-top:55px;">
          <tr>
            <th style="border:1px  solid #b7bdc1; border-collapse: collapse; width:6%;">S.No.</th>
            <th style="border:1px  solid #b7bdc1; border-collapse: collapse;">Description of goods</th>
            <th style="border:1px  solid #b7bdc1; border-collapse: collapse; ">HSN/SAC</th>
            <th style="border:1px  solid #b7bdc1; border-collapse: collapse; text-align:right;">QUANTITY</th>
          </tr>
          <?php
          $pidorg= $row_inv['id'];
          $query_itm = "SELECT * FROM `ioutdet` WHERE pid='".$pidorg."'";
          //echo $query_itm;
          $statement_itm = $connect->prepare($query_itm);
          if($statement_itm->execute())
          {
            $n=1;
            while( $row_itm = $statement_itm->fetch(PDO::FETCH_ASSOC))
            { //print_r($row_inv);
              ?>
            <tr>
              <td style="border-right:1px solid #b7bdc1; text-align:center; border-left:1px solid #b7bdc1;"><?php echo $n++; ?></td>
              <td style="border-right:1px  solid #b7bdc1;">
                    <?php
                    $query_itmn = "SELECT * FROM `mst_item` WHERE barcode='".$row_itm['ibarcode']."'";
                    $statement_itmn = $connect->prepare($query_itmn);
                    if($statement_itmn->execute())
                    {
                      $row_itmn = $statement_itmn->fetch(PDO::FETCH_ASSOC);
                      echo $row_itmn['name'].'<br>';
                      //echo $row_itmn['barcode'];
                    }
                     ?>
                    </td>
                    <td style="border-right:1px  solid #b7bdc1; text-align:center;"><?php echo $row_itmn['hsncode']; ?></td>
                    <td  style="border-right:1px  solid #b7bdc1; text-align: right;">
                    <?php echo $row_itm['qty']; ?>
                    </td>
                    </tr>

                    <?php
            }
          }
          ?>
          </table>
            <div class="clear bold">Reason for Transportation : <span class="line company">&nbsp;<?php echo " ".$row_inv['lnotes']; ?></span></div>
            <div>If this consignment is of commercial value : Yes <span class="square">&nbsp;</span>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; No <span class="square">&nbsp;</span></div>
             <div>Value of Consignment : (Irrespective of commercial/Non-commercial nature of consignment)</div>
             <div>Rs. <span class="square">&#x20b9;<?php  echo round($row_inv['netamt']); ?>/-</span>
             
             Inwords:&nbsp;( Rupees <span class="underline company"><?php echo convertToIndianCurrency(round($row_inv['netamt'])); ?></span> )</div>
             <br/>
             
             <!-- <div class="left" style="padding-left: 2px;"><span class="text-left">Invoice : </span>
                <span class="text-right" style="padding-left: 2px;"> &nbsp;Yes <span class="square">&nbsp;</span></span></div> -->

                <div class="left">Invoice No : <span class="line bold" style="text-align: center">&nbsp;<?php  echo $sprfx.'/'.str_pad($row_inv['entno'], 4, '0', STR_PAD_LEFT); ?></span></div>

                <!-- <div class="left" style="padding-left: 0px;"><span class="text-right no clear invno"> No <span class="square">&nbsp;</span></div> -->
                
                <!-- <div class="left clear" ><span class="text-left" style="padding-left: 2px;">Challan : </span>
                <span class="text-right"> &nbsp;Yes <span class="square" >&nbsp;</span></span></div> -->

                <div class="left">Challan No : <span class="line"></span></div>
                <!-- <div class="left" style="padding-left: 0px;"><span class="text-right no clear invno"> No <span class="square">&nbsp;</span></div> -->
                
                <div class="clear"><p style="margin-top: 2px;">The above is tue to the best of my knowledge and if found false, I/we will only be responsible for all cost
                and cosequences arising out of this declaration.
                </p></div>
                <div style="width:40%;" class="left text-left dline"></div>
                <div style="width:40%;" class="right text-right dline">&nbsp;</div><br>
                <div class="left clear">Date &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo date('d/m/Y'); ?><br>
                Address : <br><br><br></div>
                <div style="text-align:center;" class="right">Signature of the Consignor</div>
                
                
                
                <table style="width:100%; border-left:1px solid #b7bdc1; border-top:1px solid #b7bdc1; border-right:1px solid #b7bdc1;border-bottom:1px solid #b7bdc1; clear: both; margin-top:2%;">
<tr><td>
    <span style="text-align: center; font-size:14px; font-weight: bold; padding: 4px;"><u>Terms and Conditions</u></span><br>
<span style="color:#f00;">*</span> <span style="font-size: 15px;">Subject to Thrissur Jurisdiction</span><br>
    <span style="font-size: 13px;"><?php echo $row_inv['tcond']; ?></span></td></tr>

</table>
<br>
<div class="clear bold">DTDC Courier</div>

<div class="right" style="margin-top:-23px;">GSTIN : <span>&nbsp;32AAACD8017HIZI</span>

</div>

 <div class="left bold">Franchisee : <span class="bold">ABAY MEDIA</span></div>


<div class="right">GSTIN :<span>&nbsp;32DEXPS0554BIZF</span>
</div>

<div>Lakshmi Tower,Poothole&nbsp;Thrissur,Pin 680004.Ph:9387906872</div>
<center><div><U>MODE OF COURIER</U></div></center></br>

 <div>SURFACE:&nbsp;<input type="text" value="YES">&nbsp;</span>&nbsp;&nbsp;&nbsp;&nbsp;
            DTDC Plus:&nbsp;<input type="text">&nbsp;</span></div>

<div class="right1" style="margin-right:-25px;width:30%;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Signature Of The Agent</div>


</div>

<br>
<div  id="footer">
    <div style="color: blue; font-size:19px;">&nbsp;&nbsp;</div>
    <img src="../uploads/a4.png"></div>
            <?php
            }
        }
    }
    ?>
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
    
        
    
 <style type="text/css" media="print">

#footer {
    display: table-footer-group;
    position: fixed;
    bottom: 0;
    width: 100%;
}
    </style>   
    </body>
</html>