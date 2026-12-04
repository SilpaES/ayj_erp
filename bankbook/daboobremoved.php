<?php
 //}
else if($_POST['acc']==3469)
{
    $tot_dr=0; 
    $tot_cr=0;
     $sqlsal = "select opbal from accledger where lid='$_POST[acc]'";
        $statementsal = $connect->prepare($sqlsal);
        $statementsal->execute();
        $rowsal123 = $statementsal->fetch(PDO::FETCH_ASSOC); 
     
        $sqlsal = "select SUM(netamt) as tot_sale from sal where edate<'$convdate' AND brid='$branch' AND paymode!=55 AND paymode!=58";
        $statementsal = $connect->prepare($sqlsal);
        $statementsal->execute();
        $rowsal = $statementsal->fetch(PDO::FETCH_ASSOC);   
        $tot_dr = $tot_dr+$rowsal['tot_sale'];
        $grand_cr = $grand_cr+$rowsal['tot_sale'];
        if($rowsal['tot_sale']!=''){ 
          $rowsal['tot_sale']= $rowsal['tot_sale']; 
        } else 
        {
        $rowsal['tot_sale'] = 0; 
      }
    

        // echo  $tot_dr;
         $sqlrcvamt = "select SUM(ramt) as ramt from rcppay where edate<'$convdate' AND brid='$branch' AND etype=3 AND laccid='$_POST[acc]'";
        $statementrcvamt = $connect->prepare($sqlrcvamt);
        $statementrcvamt->execute();
        $rowrcvamt = $statementrcvamt->fetch(PDO::FETCH_ASSOC);
        
        $tot_dr = $tot_dr+$rowrcvamt['ramt']; 
        if($tot_dr!=''){ 
          $tot_dr= $tot_dr; 
        } else 
        {
        $tot_dr = 0; 
      }
       // echo  $tot_dr; 
$sqlrcvamt = "select SUM(pamt) as pamt from rcppay where edate<'$convdate' AND brid='$branch' AND etype=4 AND laccid='$_POST[acc]'";
        $statementrcvamt = $connect->prepare($sqlrcvamt);
        $statementrcvamt->execute();
        $rowrcvamt = $statementrcvamt->fetch(PDO::FETCH_ASSOC);
       
         $tot_cr = $tot_cr+$rowrcvamt['pamt'];
       if($tot_cr!=''){ 
          $tot_cr= $tot_cr; 
        } else 
        {
        $tot_cr = 0; 
      }
       $sqlrcvamt = "select SUM(ramt) as ramt from rcppay where edate<'$convdate' AND brid='$branch' AND etype=1 AND accid='$_POST[acc]'";
        $statementrcvamt = $connect->prepare($sqlrcvamt);
        $statementrcvamt->execute();
        $rowrcvamt = $statementrcvamt->fetch(PDO::FETCH_ASSOC);
        
        $tot_dr = $tot_dr+$rowrcvamt['ramt']; 
        if($tot_dr!=''){ 
          $tot_dr= $tot_dr; 
        } else 
        {
        $tot_dr = 0; 
      }
        
$sqlrcvamt = "select SUM(pamt) as pamt from rcppay where edate<'$convdate' AND brid='$branch' AND etype=2 AND accid='$_POST[acc]'";
        $statementrcvamt = $connect->prepare($sqlrcvamt);
        $statementrcvamt->execute();
        $rowrcvamt = $statementrcvamt->fetch(PDO::FETCH_ASSOC);
       
         $tot_dr = $tot_dr+$rowrcvamt['pamt'];
       if($tot_dr!=''){ 
          $tot_dr= $tot_dr; 
        } else 
        {
        $tot_dr = 0; 
      }

      // ---------------------------
      $sqlrcvtra = "select SUM(ramt) as ramt_transfer from rcppay where edate<'$convdate' AND brid='$branch' AND etype=3 AND accid='$_POST[acc]'";
        $statementrcvtra = $connect->prepare($sqlrcvtra);
        $statementrcvtra->execute();
        $rowrcvtra = $statementrcvtra->fetch(PDO::FETCH_ASSOC);
       
         $tot_cr = $tot_cr+$rowrcvtra['ramt_transfer'];
       if($tot_cr!=''){ 
          $tot_cr= $tot_cr; 
        } 
        else 
        {
        $tot_cr = 0; 
        }
      // ---------------------------

      $opening=0;
      $opening=  $opening+($rowsal123['opbal']+$tot_dr)-$tot_cr;
       // $opening=  $opening+($rowsal123['opbal']+$tot_dr)-$tot_cr;
       




    ?>
    <hr>
    <div class="center">       
        <table border="1">
             <tr>
        <tr> <th colspan="3">Opening Balance </th> <th colspan="2"> <?php echo number_format($opening,2); ?> </th> </th></tr>
         <tr>
         <th>Voucher No</th>
         <th>Account Name</th>
         <th>Narration</th>
         <th>Debit</th>
         <th>Credit</th>
         </tr>

        <?php
        $total =0;
        $grand=0;
         $sqlrcvamt = "select rcppay.*,a1.name as name1, a2.name as name2 from accledger as a1 LEFT JOIN rcppay ON rcppay.laccid =
a1.lid  LEFT JOIN accledger as a2 ON rcppay.accid = a2.lid where edate='$convdate' AND brid='$branch' AND (etype=3 AND  laccid='$_POST[acc]' OR etype=1 AND  accid='$_POST[acc]')";
        $statementrcvamt = $connect->prepare($sqlrcvamt);
        $statementrcvamt->execute();
        while($rowrcvamt = $statementrcvamt->fetch(PDO::FETCH_ASSOC))
            {
                $total =$total+$rowrcvamt['ramt'];
              
            ?>
              <tr> <th colspan="4">Deposit/Receipt </th> </tr>
         <tr>
            <tr>
         <td><?php echo $rowrcvamt['entno']; ?></td>
         <td><?php echo $rowrcvamt['name1']; ?></td>
         <td><?php echo $rowrcvamt['narr']; ?></td>
         <td><?php echo $rowrcvamt['ramt']; ?></td>
         <td>0.00</td>
         </tr>
         
          <tr>
         <td><?php echo $rowrcvamt['entno']; ?></td>
         <td><?php echo $rowrcvamt['name2']; ?></td>
         <td><?php echo $rowrcvamt['narr']; ?></td>
         <td>0.00</td>
         <td><?php echo $rowrcvamt['ramt']; ?></td>
         
         </tr>
 <!--  <tr> <th> </th><th> </th><th>Sub Total</th> <th> <?php echo number_format($total,2); ?> </th> <th>
          <?php echo number_format($total,2); ?></th></tr> -->


        <?php
         
        }
      $opening = $opening+$total.'<br>';
        $total1 =0;
         $sqlrcvamt = "select rcppay.*,a1.name as name1, a2.name as name2 from accledger as a1 LEFT JOIN rcppay ON rcppay.laccid =
a1.lid  LEFT JOIN accledger as a2 ON rcppay.accid = a2.lid where edate='$convdate' AND brid='$branch' AND (etype=4 AND laccid='$_POST[acc]' OR etype=2 AND accid='$_POST[acc]')";
        $statementrcvamt = $connect->prepare($sqlrcvamt);
        $statementrcvamt->execute();
        while($rowrcvamt = $statementrcvamt->fetch(PDO::FETCH_ASSOC))
            {
                $total1 =$total1+$rowrcvamt['pamt'];
                
            ?>
             <tr> <th colspan="4">Withdrawal/Payment </th> </tr>
            <tr>
         <td><?php echo $rowrcvamt['entno']; ?></td>
         <td><?php echo $rowrcvamt['name1']; ?></td>
         <td><?php echo $rowrcvamt['narr']; ?></td><td>0.00</td>
         <td><?php echo $rowrcvamt['pamt']; ?></td>
         </tr>
         
          <tr>
         <td><?php echo $rowrcvamt['entno']; ?></td>
         <td><?php echo $rowrcvamt['name2']; ?></td>
         <td><?php echo $rowrcvamt['narr']; ?></td>
          <td><?php echo $rowrcvamt['pamt']; ?></td>
         <td>0.00</td>
         
         </tr>

  <!-- <tr> <th> </th><th> </th><th>Sub Total</th> <th> <?php echo number_format($total,2); ?> </th> <th>
         <?php echo number_format($total,2); ?></th></tr> -->  
        <?php
       
        }

          $opening = $opening+$total1;
        $total2 =0;
        $sqlsal = "select entno,netamt as tot_sale, genopt.gcap as mode from sal LEFT JOIN genopt ON sal.paymode=genopt.id where edate='$convdate' AND brid='".$_SESSION['branch']."'  AND paymode!=55 AND paymode!=58";
        $statementsal = $connect->prepare($sqlsal);
        $statementsal->execute();
        while($rowsal = $statementsal->fetch(PDO::FETCH_ASSOC))
        {
         $total2 =$total2+$rowsal['tot_sale'];
        
        ?>
         <tr> <th colspan="4">Sales <?php echo "( ".$rowsal['mode']." )"; ?></th> </tr>
         <tr>
         <td><?php echo $rowsal['entno']; ?></td>
         <td>Bank Card A/C (299.53.15817)</td>
         <td>Bank Card A/C (299.53.15817)</td>
         <td><?php if($rowsal['tot_sale']!=''){ echo $rowsal['tot_sale']; } else echo "0.00"; ?></td>
         <td>0.00</td>
         </tr>
          <tr>
         <td><?php echo $rowsal['entno']; ?></td>
         <td>Sales</td>
         <td>By Sales</td>
         <td>0.00</td>
          <td><?php if($rowsal['tot_sale']!=''){ echo $rowsal['tot_sale']; } else echo "0.00"; ?></td>
         </tr>
          <!-- <tr> <th> </th><th> </th><th>Sub Total</th> <th> <?php echo number_format($total,2); ?> </th> <th>
         <?php echo number_format($total,2); ?></th></tr> --> 
           <?php
           
            }
            $opening = $opening+$total2;
           ?> 
           <!-- ------------------------------------------ -->
           <?php
           $total3 =0;
         $sqlrcvtran = "select rcppay.*,a1.name as name1, a2.name as name2 from accledger as a1 LEFT JOIN rcppay ON rcppay.laccid =
a1.lid  LEFT JOIN accledger as a2 ON rcppay.accid = a2.lid where edate='$convdate' AND brid='$branch' AND etype=3 AND accid='$_POST[acc]'";
        $statementrcvtran = $connect->prepare($sqlrcvtran );
        $statementrcvtran->execute();
        while($rowrcvtran = $statementrcvtran->fetch(PDO::FETCH_ASSOC))
            {
                $total3 =$total3+$rowrcvtran['ramt'];
                
            ?>
             <tr> <th colspan="4">Withdrawal </th> </tr>
            <tr>
         <td><?php echo $rowrcvtran['entno']; ?></td>
         <td><?php echo $rowrcvtran['name1']; ?></td>
         <td><?php echo $rowrcvtran['narr']; ?></td><td>0.00</td>
         <td><?php echo $rowrcvtran['ramt']; ?></td>
         </tr>
         
          <tr>
         <td><?php echo $rowrcvtran['entno']; ?></td>
         <td><?php echo $rowrcvtran['name2']; ?></td>
         <td><?php echo $rowrcvtran['narr']; ?></td>
          <td><?php echo $rowrcvtran['ramt']; ?></td>
         <td>0.00</td>
         
         </tr>

  <!-- <tr> <th> </th><th> </th><th>Sub Total</th> <th> <?php echo number_format($total,2); ?> </th> <th>
         <?php echo number_format($total,2); ?></th></tr> -->  
        <?php
       
        }

          $opening = $opening-$total3;
          ?>
           <!-- ----------------------------------------------------- -->
           <tr> <th colspan="3">Closing Balance</th> <th> <?php echo number_format($opening,2); ?> </th> <th>
      </th></tr>   
     </table>  
    </div> 
    <?php
}
else if($_POST['acc']==3843)
{
    $tot_dr=0; 
    $tot_cr=0;
     $sqlsal = "select opbal from accledger where lid='$_POST[acc]'";
        $statementsal = $connect->prepare($sqlsal);
        $statementsal->execute();
        $rowsal123 = $statementsal->fetch(PDO::FETCH_ASSOC); 
     
        $sqlsal = "select SUM(netamt) as tot_sale from sallite where edate<'$convdate' AND brid='$branch' AND paymode!=55 AND paymode!=58";
        $statementsal = $connect->prepare($sqlsal);
        $statementsal->execute();
        $rowsal = $statementsal->fetch(PDO::FETCH_ASSOC);   
        $tot_cr = $tot_cr+$rowsal['tot_sale'];
        $grand_cr = $grand_cr+$rowsal['tot_sale'];
        if($rowsal['tot_sale']!=''){ 
          $rowsal['tot_sale']= $rowsal['tot_sale']; 
        } else 
        {
        $rowsal['tot_sale'] = 0; 
      }
    

        // echo  $tot_dr;
         $sqlrcvamt = "select SUM(ramt) as ramt from rcppay where edate<'$convdate' AND brid='$branch' AND etype=3 AND laccid='$_POST[acc]'";
        $statementrcvamt = $connect->prepare($sqlrcvamt);
        $statementrcvamt->execute();
        $rowrcvamt = $statementrcvamt->fetch(PDO::FETCH_ASSOC);
        
        $tot_dr = $tot_dr+$rowrcvamt['ramt']; 
        if($tot_dr!=''){ 
          $tot_dr= $tot_dr; 
        } else 
        {
        $tot_dr = 0; 
      }
       // echo  $tot_dr; 
$sqlrcvamt = "select SUM(pamt) as pamt from rcppay where edate<'$convdate' AND brid='$branch' AND etype=4 AND laccid='$_POST[acc]'";
        $statementrcvamt = $connect->prepare($sqlrcvamt);
        $statementrcvamt->execute();
        $rowrcvamt = $statementrcvamt->fetch(PDO::FETCH_ASSOC);
       
         $tot_cr = $tot_cr+$rowrcvamt['pamt'];
       if($tot_cr!=''){ 
          $tot_cr= $tot_cr; 
        } else 
        {
        $tot_cr = 0; 
      }
       $sqlrcvamt = "select SUM(ramt) as ramt from rcppay where edate<'$convdate' AND brid='$branch' AND etype=1 AND accid='$_POST[acc]'";
        $statementrcvamt = $connect->prepare($sqlrcvamt);
        $statementrcvamt->execute();
        $rowrcvamt = $statementrcvamt->fetch(PDO::FETCH_ASSOC);
        
        $tot_dr = $tot_dr+$rowrcvamt['ramt']; 
        if($tot_dr!=''){ 
          $tot_dr= $tot_dr; 
        } else 
        {
        $tot_dr = 0; 
      }
        
$sqlrcvamt = "select SUM(pamt) as pamt from rcppay where edate<'$convdate' AND brid='$branch' AND etype=2 AND accid='$_POST[acc]'";
        $statementrcvamt = $connect->prepare($sqlrcvamt);
        $statementrcvamt->execute();
        $rowrcvamt = $statementrcvamt->fetch(PDO::FETCH_ASSOC);
       
         $tot_cr = $tot_cr+$rowrcvamt['pamt'];
       if($tot_cr!=''){ 
          $tot_cr= $tot_cr; 
        } else 
        {
        $tot_cr = 0; 
      }

      $opening=0;

       $opening=  $opening+($rowsal123['opbal']+$tot_dr)-$tot_cr;
       




    ?>
    <hr>
    <div class="center">       
        <table border="1">
             <tr>
        <tr> <th colspan="3">Opening Balance </th> <th colspan="2"> <?php echo number_format($opening,2); ?> </th> </th></tr>
         <tr>
         <th>Voucher No</th>
         <th>Account Name</th>
         <th>Narration</th>
         <th>Debit</th>
         <th>Credit</th>
         </tr>

        <?php
        $total =0;
        $grand=0;
         $sqlrcvamt = "select rcppay.*,a1.name as name1, a2.name as name2 from accledger as a1 LEFT JOIN rcppay ON rcppay.laccid =
a1.lid  LEFT JOIN accledger as a2 ON rcppay.accid = a2.lid where edate='$convdate' AND brid='$branch' AND (etype=3 AND  laccid='$_POST[acc]' OR etype=1 AND  accid='$_POST[acc]')";
        $statementrcvamt = $connect->prepare($sqlrcvamt);
        $statementrcvamt->execute();
        while($rowrcvamt = $statementrcvamt->fetch(PDO::FETCH_ASSOC))
            {
                $total =$total+$rowrcvamt['ramt'];
              
            ?>
              <tr> <th colspan="4">Deposit/Receipt </th> </tr>
         <tr>
            <tr>
         <td><?php echo $rowrcvamt['entno']; ?></td>
         <td><?php echo $rowrcvamt['name1']; ?></td>
         <td><?php echo $rowrcvamt['narr']; ?></td>
         <td><?php echo $rowrcvamt['ramt']; ?></td>
         <td>0.00</td>
         </tr>
         
          <tr>
         <td><?php echo $rowrcvamt['entno']; ?></td>
         <td><?php echo $rowrcvamt['name2']; ?></td>
         <td><?php echo $rowrcvamt['narr']; ?></td>
         <td>0.00</td>
         <td><?php echo $rowrcvamt['ramt']; ?></td>
         
         </tr>
 <!--  <tr> <th> </th><th> </th><th>Sub Total</th> <th> <?php echo number_format($total,2); ?> </th> <th>
          <?php echo number_format($total,2); ?></th></tr> -->


        <?php
         
        }
        $opening = $opening+$total;
        $total =0;
         $sqlrcvamt = "select rcppay.*,a1.name as name1, a2.name as name2 from accledger as a1 LEFT JOIN rcppay ON rcppay.laccid =
a1.lid  LEFT JOIN accledger as a2 ON rcppay.accid = a2.lid where edate='$convdate' AND brid='$branch' AND (etype=4 AND laccid='$_POST[acc]' OR etype=2 AND accid='$_POST[acc]')";
        $statementrcvamt = $connect->prepare($sqlrcvamt);
        $statementrcvamt->execute();
        while($rowrcvamt = $statementrcvamt->fetch(PDO::FETCH_ASSOC))
            {
                $total =$total+$rowrcvamt['pamt'];
                
            ?>
             <tr> <th colspan="4">Withdrawal/Payment </th> </tr>
            <tr>
         <td><?php echo $rowrcvamt['entno']; ?></td>
         <td><?php echo $rowrcvamt['name1']; ?></td>
         <td><?php echo $rowrcvamt['narr']; ?></td><td>0.00</td>
         <td><?php echo $rowrcvamt['pamt']; ?></td>
         </tr>
         
          <tr>
         <td><?php echo $rowrcvamt['entno']; ?></td>
         <td><?php echo $rowrcvamt['name2']; ?></td>
         <td><?php echo $rowrcvamt['narr']; ?></td>
          <td><?php echo $rowrcvamt['pamt']; ?></td>
         <td>0.00</td>
         
         </tr>

  <!-- <tr> <th> </th><th> </th><th>Sub Total</th> <th> <?php echo number_format($total,2); ?> </th> <th>
         <?php echo number_format($total,2); ?></th></tr> -->  
        <?php
       
        }
          $opening = $opening-$total;
        $total =0;
        $sqlsal = "select entno,netamt as tot_sale, genopt.gcap as mode from sal LEFT JOIN genopt ON sal.paymode=genopt.id where edate='$convdate' AND brid='".$_SESSION['branch']."'  AND paymode!=55 AND paymode!=58";
        $statementsal = $connect->prepare($sqlsal);
        $statementsal->execute();
        while($rowsal = $statementsal->fetch(PDO::FETCH_ASSOC))
        {
         $total =$total+$rowsal['tot_sale'];
        
        ?>
         <tr> <th colspan="4">Sales <?php echo "( ".$rowsal['mode']." )"; ?></th> </tr>
         <tr>
         <td><?php echo $rowsal['entno']; ?></td>
         <td>Bank Card A/C (299.53.15817)</td>
         <td>Bank Card A/C (299.53.15817)</td>
         <td><?php if($rowsal['tot_sale']!=''){ echo $rowsal['tot_sale']; } else echo "0.00"; ?></td>
         <td>0.00</td>
         </tr>
          <tr>
         <td><?php echo $rowsal['entno']; ?></td>
         <td>Sales</td>
         <td>By Sales</td>
         <td>0.00</td>
          <td><?php if($rowsal['tot_sale']!=''){ echo $rowsal['tot_sale']; } else echo "0.00"; ?></td>
         </tr>
          <!-- <tr> <th> </th><th> </th><th>Sub Total</th> <th> <?php echo number_format($total,2); ?> </th> <th>
         <?php echo number_format($total,2); ?></th></tr> --> 
           <?php
           
            }
            $opening = $opening-$total;
           ?> 
           <tr> <th colspan="3">Closing Balance</th> <th> <?php echo number_format($opening,2); ?> </th> <th>
      </th></tr>   
     </table>  
    </div> 
    <?php
}
else
{
    echo "No data Found";
}
    ?>