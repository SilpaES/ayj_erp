<?php
session_start();
    if(empty($_SESSION['username'])) {
   header('Location:../login.php');
    }
    ?>
    <?php
$roleid=$_SESSION['role_id'];
if( $roleid == 1)
{
    $branch= $_SESSION['selbranch'] ;
}
else
{
    $branch=$_SESSION['branch'];
}

if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {
    ?><script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
   //header('Location:../login.php');
   exit;
}


?>
<?php 
include('../config/database_connection.php');
include('../config/functions.php');
  $cust="";
  $cid="";
  $dfrom=$_POST['dfrom'];
  $dto=$_POST['dto'];
 
 
  ?>
<html>
    <head>
    <title>Bank Book</title>
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
    <script src="../dist/datatable/jquery.min.js"></script>
    <script src="../dist/datatable/bootstrap.min.js"></script>
    <link rel="stylesheet" href="../dist/datatable/bootstrap.min.css">
    <style>
        
        .center{
           margin-left: 10%;  
        }
        tr{
            border:1px solid;
            
        }
        td,th{
            padding:4px;
        }
        .right{
            text-align : right;
        }
    </style>
<script>
   
    $(document).keydown(function(e) {
if (e.keyCode == 27) {
    var ok = confirm("Close the current tab ?");
    if(ok==true)
    {
        window.location.href="index.php";
    }
         }
		});
</script>
</head>
<body style="font-size: 11px;">
    <h3 style="text-align: center;">Bank Book on- <?php echo date('d/m/Y',strtotime($dfrom)); ?>- <?php echo date('d/m/Y',strtotime($dto)); ?></h3>
    <?php
    $convdate=date('Y-m-d',strtotime($dfrom));

    $convdate1=date('Y-m-d',strtotime($dto));
  
        $sqlsal = "select opbal from accledger where lid='$_POST[acc]'";
        $statementsal = $connect->prepare($sqlsal);
        $statementsal->execute();
        $rowsal123 = $statementsal->fetch(PDO::FETCH_ASSOC); 
        
        $tot_dr=0;
        $tot_cr=0;
         $sqlrcvamt = "select SUM(ramt) as ramt from rcppay where edate>='$convdate' AND edate<='$convdate1' AND brid='$branch' AND etype=3 AND accid='$_POST[acc]'";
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
      // echo $tot_dr;
        $sqlrcvamt = "select SUM(pamt) as pamt from rcppay where edate>='$convdate' AND edate<='$convdate1' AND brid='$branch' AND etype=4 AND accid='$_POST[acc]'";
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
       // echo $tot_cr;
         $sqlrcvamt = "select SUM(ramt) as ramt from rcppay where edate>='$convdate' AND edate<='$convdate1' AND brid='$branch' AND etype=1 AND accid='$_POST[acc]'";
        $statementrcvamt = $connect->prepare($sqlrcvamt);
        $statementrcvamt->execute();
        $rowrcvamt = $statementrcvamt->fetch(PDO::FETCH_ASSOC);
        $tot_cr = $tot_cr+$rowrcvamt['ramt']; 
        if($tot_cr!=''){ 
          $tot_cr= $tot_cr; 
        } else 
        {
        $tot_cr = 0; 
        }
        
     $sqlrcvamt = "select SUM(pamt) as pamt from rcppay where edate>='$convdate' AND edate<='$convdate1' AND brid='$branch' AND etype=2 AND accid='$_POST[acc]'";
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

      $opening=0;
      $opening1=0;

      // echo $rowsal123['opbal'];
      // echo $tot_dr; 
      // echo $tot_cr;
       $opening=  $opening+($rowsal123['opbal']+$tot_dr)-$tot_cr;
       $opening1=$opening;




    ?>
    <hr>
    <div class="">       
        <table border="1" style="width: 100%;">
             <tr>
        <tr> <th colspan="4">Opening Balance </th> <th> <?php echo number_format($opening,2); ?> </th> <th></th></tr>
         <tr>
            <th>Date</th>
         <th>Voucher No</th>
         <th>Account Name</th>
         <th>Narration</th>
         <th>Debit</th>
         <th>Credit</th>
         </tr>

        <?php
        $total =0;
        
            $sqlrcvamt = "select rcppay.*,a1.name as name1, a2.name as name2 from accledger as a1 LEFT JOIN rcppay ON rcppay.accid =
a1.lid  LEFT JOIN accledger as a2 ON rcppay.laccid = a2.lid where edate>='$convdate' AND edate<='$convdate1' AND brid='$branch' AND (etype=3 AND  accid='$_POST[acc]' OR etype=2 AND  accid='$_POST[acc]')";
        $statementrcvamt = $connect->prepare($sqlrcvamt);
        $statementrcvamt->execute();
        while($rowrcvamt = $statementrcvamt->fetch(PDO::FETCH_ASSOC))
            {
              $total =$total+$rowrcvamt['ramt']+$rowrcvamt['pamt'];
               
            ?>
             
         <tr>
            <tr>
         <td><?php echo " Deposit "."<br>".date("d-m-Y", strtotime($rowrcvamt['edate'])); ?></td> 
         <td><?php echo $rowrcvamt['entno']; ?></td>
         <td><?php echo $rowrcvamt['name1']; ?></td>
         <td><?php echo $rowrcvamt['narr']; ?></td>
         <td><?php  if($rowrcvamt['ramt']==0) { echo $rowrcvamt['pamt']; } else { echo $rowrcvamt['ramt']; } ?></td>
         <td>0.00</td>
         </tr>
         
          
 <!--  <tr> <th> </th><th> </th><th>Sub Total</th> <th> <?php echo number_format($total,2); ?> </th> <th>
          <?php echo number_format($total,2); ?></th></tr> -->


        <?php
         // $opening = $opening+$total;
        }
        $total1 =0;
           $sqlrcvamt = "select rcppay.*,a1.name as name1, a2.name as name2 from accledger as a1 LEFT JOIN rcppay ON rcppay.accid =
a1.lid  LEFT JOIN accledger as a2 ON rcppay.laccid = a2.lid where edate>='$convdate' AND edate<='$convdate1' AND brid='$branch' AND (etype=4 AND laccid='$_POST[acc]' OR etype=1 AND laccid='$_POST[acc]')";
        $statementrcvamt = $connect->prepare($sqlrcvamt);
        $statementrcvamt->execute();
        while($rowrcvamt = $statementrcvamt->fetch(PDO::FETCH_ASSOC))
            {
                $total1 =$total1+$rowrcvamt['pamt']+$rowrcvamt['ramt'];
               
            ?>
           
            <tr>
                <td><?php echo "Withdrawals "."<br>".date("d-m-Y", strtotime($rowrcvamt['edate'])); ?></td>
         <td><?php echo $rowrcvamt['entno']; ?></td>
         <td><?php echo $rowrcvamt['name1']; ?></td>
         <td><?php echo $rowrcvamt['narr']; ?></td><td>0.00</td>
         <td><?php  if($rowrcvamt['ramt']==0) { echo $rowrcvamt['pamt']; } else { echo $rowrcvamt['ramt']; } ?></td>
         </tr>
         
 <!--  <tr> <th> </th><th> </th><th>Sub Total</th> <th> <?php echo number_format($total,2); ?> </th> <th>
         <?php echo number_format($total,2); ?></th></tr>  --> 
        <?php
         
        }
        $opening1 = ($opening1+$total)-$total1;
       ?>
           <tr> <th colspan="3">Closing Balance</th> <th> <?php echo number_format($opening1,2); ?> </th> <th>
      </th></tr>   
     </table>  
    </div> 

    <?php include("../footer.php"); ?>
       </body>
</html>
