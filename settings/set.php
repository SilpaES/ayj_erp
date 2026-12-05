<?php include('../config/database_connection.php');
session_start();
$branch = $_SESSION['branch'];


if (isset($_POST['transfer'])) 
{
    $customize = $_POST['customize'];
    $ledger1 = $_POST['ledger1'];
    $ledger2 = $_POST['ledger2'];
    if($customize==1)
    {
    	$sel_sql = "select * from accledger WHERE lid='$ledger2";
    	$sel_statement = $connect->prepare($sel_sql);
    	$sel_statement->execute();
    	$sel_row = $sel_statement->fetch(PDO::FETCH_ASSOC);

    $sql="UPDATE `sal` SET  `acid`='$ledger2',acadd='".$sel_row['address']."', acphno='".$sel_row['mobileno']."' WHERE brid='$branch' AND acid='$ledger1'";
  	$connect->exec($sql);
  	$sql="UPDATE `salret` SET  `acid`='$ledger2',acadd='".$sel_row['address']."', acphno='".$sel_row['mobileno']."' WHERE brid='$branch' AND acid='$ledger1'";
  	$connect->exec($sql);
  	$sql="UPDATE `pur` SET  `acid`='$ledger2',acadd='".$sel_row['address']."', acphno='".$sel_row['mobileno']."' WHERE brid='$branch' AND acid='$ledger1'";
  	$connect->exec($sql);
  	$sql="UPDATE `purret` SET  `acid`='$ledger2',acadd='".$sel_row['address']."', acphno='".$sel_row['mobileno']."' WHERE brid='$branch' AND acid='$ledger1'";
  	$connect->exec($sql);
  	$sql="UPDATE `inw` SET  `acid`='$ledger2',acadd='".$sel_row['address']."', acphno='".$sel_row['mobileno']."' WHERE brid='$branch' AND acid='$ledger1'";
  	$connect->exec($sql);
  	$sql="UPDATE `iout` SET  `acid`='$ledger2',acadd='".$sel_row['address']."', acphno='".$sel_row['mobileno']."' WHERE brid='$branch' AND acid='$ledger1'";
  	$connect->exec($sql);
  	?>
  	<script type="text/javascript">
  	alert("Ledger Transfered");
  	window.location.href="index.php";
  </script>
  <?php
  }
  else if($customize==2)
  {
  	    $sel_sql1 = "select * from mst_item WHERE id='$ledger2'";
    	$sel_statement1 = $connect->prepare($sel_sql1);
    	$sel_statement1->execute();
    	$sel_row1 = $sel_statement1->fetch(PDO::FETCH_ASSOC);
    	$sel_sql2 = "select * from mst_item WHERE id='$ledger1'";
    	$sel_statement2 = $connect->prepare($sel_sql2);
    	$sel_statement2->execute();
    	$sel_row2 = $sel_statement2->fetch(PDO::FETCH_ASSOC);
    	if($sel_row1['taxtype']!=$sel_row2['taxtype'])
    	{
    		?>
    		<script type="text/javascript">
    		alert("Tax-Type must be same");
    		window.location.href="index.php";
    	    </script>
    	    <?php
    	}
else
{
  	$sql="UPDATE `saldet` SET  `itemid`='$ledger2',icode='".$sel_row1['code']."',ibarcode='".$sel_row1['barcode']."' WHERE brid='$branch' AND itemid='$ledger1'";
  	$connect->exec($sql);
  	$sql="UPDATE `salretdet` SET  `itemid`='$ledger2'icode='".$sel_row1['code']."',ibarcode='".$sel_row1['barcode']."' WHERE brid='$branch' AND itemid='$ledger1'";
  	$connect->exec($sql);
  	$sql="UPDATE `purdet` SET  `itemid`='$ledger2'icode='".$sel_row1['code']."',ibarcode='".$sel_row1['barcode']."' WHERE brid='$branch' AND itemid='$ledger1'";
  	$connect->exec($sql);
  	$sql="UPDATE `purretdet` SET  `itemid`='$ledger2'icode='".$sel_row1['code']."',ibarcode='".$sel_row1['barcode']."' WHERE brid='$branch' AND itemid='$ledger1'";
  	$connect->exec($sql);
  	$sql="UPDATE `inwdet` SET  `itemid`='$ledger2'icode='".$sel_row1['code']."',ibarcode='".$sel_row1['barcode']."' WHERE brid='$branch' AND itemid='$ledger1'";
  	$connect->exec($sql);
  	$sql="UPDATE `ioutdet` SET  `itemid`='$ledger2'icode='".$sel_row1['code']."',ibarcode='".$sel_row1['barcode']."' WHERE brid='$branch' AND itemid='$ledger1'";
  	$connect->exec($sql);
  	?>
  	<script type="text/javascript">
  	alert("Item Transfered");
  	window.location.href="index.php";
  </script>
  <?php
  }
  }

}