<?php
  session_start();
  include('../config/database_connection.php');
 $from=date("Y-m-d",strtotime($_POST['ddfrom']));  
 $item = $_POST['item'];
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
if($_POST['item']!="")
{
?>
<form id="form1" runat="server">
<div class="text-center"><b>Item Stock from <?php echo date('d-m-Y',strtotime($_POST['ddfrom']));?> </b></div>
  <table style="width:50%;">
    <thead>
      <tr class="border-tot ">
        <th colspan="4" class="text-right">
          <?php
          //$branch= $_SESSION['branch'];
          $sqlbrnch = "select name from branch where id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);

          $sql_item = "select name from mst_item where code ='$item'";
          $stmt_item = $connect->prepare($sql_item);
          $stmt_item->execute();
          $row_item = $stmt_item->fetch(PDO::FETCH_ASSOC);

          echo $rowbrnch['name'];
          $sql = "CALL Get_BalQOH('$from','$item')";
          $stmt = mysqli_query($con,$sql);
          $row = mysqli_fetch_array($stmt);
          ?>
        </th>
      </tr>
      <tr><td colspan="2" style="text-align: center; font-weight: bold;">Item : <?php echo $item."(".$row_item['name'].")" ?></td>
      <tr>
    <th>Date</th>
    <th class="text-right">QTY</th>
    <th class="text-right">QOH</th>

</tr>
    </thead>
<tbody>
  <tr>
<td><?php echo date("d-m-Y",strtotime($from)); ?></td>
<th class="text-right"><?php if($row['qoh']=="") { $row['qoh']=0; } echo "Op.Bal : ". $row['qoh'] ?></th></tr>
<tr><td></td>
  <td></td></tr>
<?php
$sql1= "
SELECT pur.edate AS edt, purdet.itemid as itemid, Sum(purdet.qty) AS qty, 'pur' AS etype
FROM pur INNER JOIN purdet ON pur.id = purdet.pid
where pur.edate>='$from' AND purdet.icode='$item'
GROUP BY pur.edate, 'pur'
union
SELECT purret.edt  as edt, purretdet.itemid as itemid, Sum(purretdet.qty) AS qty, 'purret' AS etype
FROM purret INNER JOIN purretdet ON purret.id = purretdet.pid
where purret.edt>='$from' AND purretdet.icode='$item'
GROUP BY purret.edt, 'purret' 

union
SELECT sal.edate AS edt, saldet.itemid, Sum(saldet.qty) AS qty, 'sal' AS etype
FROM sal INNER JOIN saldet ON sal.id = saldet.pid
where sal.edate>='$from' AND saldet.icode='$item'
GROUP BY sal.edate, 'sal'
union
SELECT salret.edt as edt , salretdet.itemid as itemid, Sum(salretdet.qty) AS qty, 'salret' AS etype
FROM salret INNER JOIN salretdet ON salret.id = salretdet.pid
where salret.edt>='$from' AND salretdet.icode='$item'
GROUP BY salret.edt, 'salret' ORDER BY edt ASC";
$stmt1 = $connect->prepare($sql1);
$stmt1->execute();
$qty = $row['qoh'];
while($row1 = $stmt1->fetch(PDO::FETCH_ASSOC))
  {
    ?>
    <tr>
<td><?php echo date('d-m-Y',strtotime($row1['edt'])); ?></td>
<td class="text-right"><?php echo $row1['etype']." : " .$row1['qty']; ?></td>

<?php
if($row1['etype']=='sal') { $qty = $qty-$row1['qty']; }
if($row1['etype']=='pur') { $qty = $qty+$row1['qty']; }
if($row1['etype']=='salret') { $qty = $qty+$row1['qty']; }
if($row1['etype']=='purret') { $qty = $qty-$row1['qty']; }
?>
<td class="text-right"><?php echo $qty; ?></td></tr>  
    <?php
  }
?>
  <tr class="border-qty">
    <td></td><th class="text-right"><!-- <?php echo "<b>Close.Bal : </b>".$qty; ?> --></th>
  </tr>
    </tbody>
<?php 
}
else
{
 ?>

<form id="form1" runat="server">
<div class="text-center"><b>Item Stock As On <?php echo date('d-m-Y',strtotime($_POST['ddfrom']));?> </b></div>
  <table style="width:50%;">
    <thead>
      <tr class="border-tot ">
        <th colspan="4" class="text-right">
          <?php
          //$branch= $_SESSION['branch'];
          $sqlbrnch = "select name from branch where id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
          echo $rowbrnch['name'];
          ?>
 <tr>
    <th>Date</th>
    <th class="text-right">QTY</th>
    <th class="text-right">QOH</th>

</tr>
<?php
$qry = "SELECT pur.edate AS edt, purdet.icode as itemid, Sum(purdet.qty) AS qty, 'pur' AS etype
FROM pur INNER JOIN purdet ON pur.id = purdet.pid
where pur.edate>='$from'
GROUP BY pur.edate, 'pur'
union
SELECT purret.edt  as edt, purretdet.icode as itemid, Sum(purretdet.qty) AS qty, 'purret' AS etype
FROM purret INNER JOIN purretdet ON purret.id = purretdet.pid
where purret.edt>='$from' 
GROUP BY purret.edt, 'purret' 

union
SELECT sal.edate AS edt, saldet.icode as itemid, Sum(saldet.qty) AS qty, 'sal' AS etype
FROM sal INNER JOIN saldet ON sal.id = saldet.pid
where sal.edate>='$from' 
GROUP BY sal.edate, 'sal'
union
SELECT salret.edt as edt , salretdet.icode as itemid, Sum(salretdet.qty) AS qty, 'salret' AS etype
FROM salret INNER JOIN salretdet ON salret.id = salretdet.pid
where salret.edt>='$from' 
GROUP BY salret.edt, 'salret' ORDER BY edt ASC";
$sqry = $connect->prepare($qry);
          $sqry->execute();
          while($qry_row = $sqry->fetch(PDO::FETCH_ASSOC))
            {
              $item = $qry_row['itemid'];
              $sql_item = "select name from mst_item where code ='$item'";
          $stmt_item = $connect->prepare($sql_item);
          $stmt_item->execute();
          $row_item = $stmt_item->fetch(PDO::FETCH_ASSOC);
          $sql = "select a2.icode,IFNULL(a1.tsqty,0) as tsqty,IFNULL(a2.tpqty,0) as tpqty, IFNULL(a3.tsrqty,0) as tsrqty, IFNULL(a4.tprqty,0) as tprqty,IFNULL(a2.tpqty,0)-IFNULL(a1.tsqty,0)+IFNULL(a3.tsrqty,0)-IFNULL(a4.tprqty,0) as qoh from 
(select pd.icode, SUM(pd.qty) as tpqty from pur p INNER JOIN purdet pd ON p.id=pd.pid WHERE p.edate<='$from' AND pd.icode='$item' GROUP BY pd.icode 
 ORDER BY p.edate DESC) as a2 LEFT JOIN (select sd.icode,SUM(sd.qty) as tsqty from sal s INNER JOIN saldet sd ON s.id=sd.pid WHERE s.edate<='$from' AND sd.icode='$item' GROUP BY sd.icode ORDER BY s.edate DESC)
 as a1 ON a1.icode=a2.icode
 LEFT JOIN (select srd.icode, SUM(srd.qty) as tsrqty from salret sr INNER JOIN salretdet srd ON sr.id=srd.pid WHERE sr.edt<='$from' AND srd.icode='$item' 
 GROUP BY srd.icode  ORDER BY sr.edt DESC) as a3 ON a2.icode=a3.icode 
 LEFT JOIN (select prd.icode, SUM(prd.qty) as tprqty from purret pr INNER JOIN purretdet prd ON pr.id=prd.pid WHERE pr.edt<='$from' AND prd.icode='$item' 
 GROUP BY prd.icode  ORDER BY pr.edt DESC) as a4 
 ON a3.icode=a4.icode";
          $stmt = mysqli_query($con,$sql);
          $row = mysqli_fetch_array($stmt);
          ?>
        </th>
      </tr>
      <tr><td colspan="2" style="text-align: center; font-weight: bold;">Item : <?php echo $item." (".$row_item['name'].") " ?></td>
     
    </thead>
<tbody>
  <tr>
<td><?php echo date("d-m-Y",strtotime($from)); ?></td>
<th class="text-right"><?php if($row['qoh']=="") { $row['qoh']=0; } echo "Op.Bal : ". $row['qoh'] ?></th></tr>
<tr><td></td>
  <td></td></tr>
<?php
$sql1= "
SELECT pur.edate AS edt, purdet.itemid as itemid, Sum(purdet.qty) AS qty, 'pur' AS etype
FROM pur INNER JOIN purdet ON pur.id = purdet.pid
where pur.edate>='$from' AND purdet.icode='$item'
GROUP BY pur.edate, 'pur'
union
SELECT purret.edt  as edt, purretdet.itemid as itemid, Sum(purretdet.qty) AS qty, 'purret' AS etype
FROM purret INNER JOIN purretdet ON purret.id = purretdet.pid
where purret.edt>='$from' AND purretdet.icode='$item'
GROUP BY purret.edt, 'purret' 

union
SELECT sal.edate AS edt, saldet.itemid, Sum(saldet.qty) AS qty, 'sal' AS etype
FROM sal INNER JOIN saldet ON sal.id = saldet.pid
where sal.edate>='$from' AND saldet.icode='$item'
GROUP BY sal.edate, 'sal'
union
SELECT salret.edt as edt , salretdet.itemid as itemid, Sum(salretdet.qty) AS qty, 'salret' AS etype
FROM salret INNER JOIN salretdet ON salret.id = salretdet.pid
where salret.edt>='$from' AND salretdet.icode='$item'
GROUP BY salret.edt, 'salret' ORDER BY edt ASC";
$stmt1 = $connect->prepare($sql1);
$stmt1->execute();
$qty = $row['qoh'];
while($row1 = $stmt1->fetch(PDO::FETCH_ASSOC))
  {
    ?>
    <tr>
<td><?php echo date('d-m-Y',strtotime($row1['edt'])); ?></td>
<td class="text-right"><?php echo $row1['etype']." : " .$row1['qty']; ?></td>

<?php
if($row1['etype']=='sal') { $qty = $qty-$row1['qty']; }
if($row1['etype']=='pur') { $qty = $qty+$row1['qty']; }
if($row1['etype']=='salret') { $qty = $qty+$row1['qty']; }
if($row1['etype']=='purret') { $qty = $qty-$row1['qty']; }
?>
<td class="text-right"><?php echo $qty; ?></td></tr>  
    <?php
  }
?>
  <tr class="border-qty">
     <td></td><th class="text-right"><!-- <?php echo "<b>Close.Bal : </b>".number_format($qty,3); ?> --></th> 
  </tr>
    </tbody>
    <?php
  }
}
  ?>
      <tfoot>
                <tr class="border-qty ">
                    <td colspan="16">
                        <?php 
                        date_default_timezone_set('Asia/Kolkata');
                        echo date("d-m-Y h:i:sa"); ?>
                    </td>
                </tr>
                
            </tfoot>
  </table>
</form>

<style>
.border{
  border-top:1px solid #848484;
  border-bottom:1px solid #848484;
}
.border-qty{
     border-top:1px solid #848484;
  }
  .border-tot{
     border-bottom:1px solid #848484;
  }
.total{
    text-align: right;
  }
  th,div{
    font-size: 10px;
  }
  td{
    font-size: 9px;
  }

  </style>
<style type="text/css" media="print">
        
        thead
        {
            display: table-header-group;

        }
        tfoot
        {
            display: table-footer-group;
        }
    </style>
        
        
        
     
  <style>
.border{
  border-top:1px solid #848484;
  border-bottom:1px solid #848484;
}
.border-qty{
     border-top:1px solid #848484;
  }
  .border-tot{
     border-bottom:1px solid #848484;
  }
.total{
    text-align: right;
  }
  th,div{
    font-size: 10px;
  }
  td{
    font-size: 9px;
  }

  </style>
<style type="text/css" media="print">
        
        thead
        {
            display: table-header-group;

        }
        tfoot
        {
            display: table-footer-group;
        }
    </style>
        

