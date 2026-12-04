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
  $dfrom=$_POST['ddfrom'];
  $dto=$_POST['ddto'];
  ?>
<html>
    <head>
    <title>CashBook</title>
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
    // window.print();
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
   <center>  <h3>Cashbook on- <?php echo date('d/m/Y',strtotime($dfrom)); ?> - <?php echo date('d/m/Y',strtotime($dto)); ?></h3>
    <?php
    $convdate=date('Y-m-d',strtotime($dfrom));
    $convdate1=date('Y-m-d',strtotime($dto));
    $date=date('d-m-Y',strtotime($dfrom));
    $date1=date('d-m-Y',strtotime($dto));
    ?>
    <hr>
    <div class="center">       
       <table border="1">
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
        $sqlrcvamt = "select edate,ramt,entno,narr from rcppay where (edate>='$convdate' AND edate<='$convdate1') AND brid='$branch' AND etype=1";
        $statementrcvamt = $connect->prepare($sqlrcvamt);
        $statementrcvamt->execute();
        while($rowrcvamt = $statementrcvamt->fetch(PDO::FETCH_ASSOC))
            {
                $total =$total+$rowrcvamt['ramt'];
            ?>
            <tr>
         <td><?php echo $rowrcvamt['edate']; ?></td>       
         <td><?php echo $rowrcvamt['entno']; ?></td>
         <td>Cash</td>
         <td>Receipt - CASH</td>
         <td><?php echo $rowrcvamt['ramt']; ?></td>
         <td>0.00</td>
         </tr>



        <?php
        }
        $sqlsal = "select edate,entno,netamt as tot_sale from sal where (edate>='$convdate' AND edate<='$convdate1') AND brid='".$_SESSION['branch']."'  AND paymode=55";
        $statementsal = $connect->prepare($sqlsal);
        $statementsal->execute();
        while($rowsal = $statementsal->fetch(PDO::FETCH_ASSOC))
        {
         $total =$total+$rowsal['tot_sale'];
        ?>
         <tr>
            <td><?php echo $rowsal['edate']; ?></td>
         <td><?php echo $rowsal['entno']; ?></td>
         <td>Cash</td>
         <td><?php echo "Being Cash Sales, Bill No: ".$rowsal['entno']; ?></td>
         <td><?php if($rowsal['tot_sale']!=''){ echo $rowsal['tot_sale']; } else echo "0.00"; ?></td>
         <td>0.00</td>
         </tr>
           <?php
            }
           ?> 
             <tr> <th> </th><th> </th><th> </th><th>Sub Total</th> <th> <?php echo number_format($total,2); ?> </th> <th>
           0.00 </th></tr>   
     </table>  
    </div> 
    <?php include '../footer.php'; ?>
       </body>
</html>
