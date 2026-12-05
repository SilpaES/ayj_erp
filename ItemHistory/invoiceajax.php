<?php
  session_start();
  include('../config/database_connection.php');
 $from=date("Y-m-d",strtotime($_POST['ddfrom']));  
  $to=date("Y-m-d",strtotime($_POST['ddto']));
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
<form id="form1" runat="server">
<div class="text-center"><b>Item History from <?php echo date('d/m/Y',strtotime($_POST['ddfrom']));?> to <?php echo date('d/m/Y',strtotime($_POST['ddto']));?></b></div>
  <table style="width:40%;">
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
        </th>
      </tr>
      <tr>
    <th>&nbsp;Date</th>
    <th class="text-right">QTY</th>
    <th class="text-right">Type</th>
</tr>
    </thead>
<?php
if(isset($_POST['item'])&&($_POST['item']!='')){

$sql="SELECT DISTINCT itemid FROM istock
WHERE istock.sdt>='".$from."' and istock.sdt<='".$to."' AND istock.itemid='".$_POST['item']."'
union
SELECT DISTINCT itemid FROM inw 
INNER JOIN inwdet ON inw.id = inwdet.pid
where inw.edt>='".$from."' and inw.edt <='".$to."' AND inwdet.itemid='".$_POST['item']."'
GROUP BY inw.edt, inwdet.itemid, 'inw'

union
SELECT DISTINCT itemid FROM iout INNER JOIN ioutdet ON iout.id = ioutdet.pid
where iout.edt>='".$from."' and iout.edt <='".$to."' AND ioutdet.itemid='".$_POST['item']."'
GROUP BY iout.edt, ioutdet.itemid, 'out' 

union
SELECT  DISTINCT itemid FROM pur INNER JOIN purdet ON pur.id = purdet.pid
where pur.edate>='".$from."' and pur.edate <='".$to."' AND purdet.itemid='".$_POST['item']."'
GROUP BY pur.edate, purdet.itemid, 'pur'
union
SELECT  DISTINCT itemid FROM purret INNER JOIN purretdet ON purret.id = purretdet.pid
where purret.edt>='".$from."' and purret.edt <='".$to."' AND purretdet.itemid='".$_POST['item']."'
GROUP BY purret.edt, purretdet.itemid, 'purret' 

union
SELECT DISTINCT itemid FROM sal INNER JOIN saldet ON sal.id = saldet.pid
where sal.edate>='".$from."' and sal.edate <='".$to."' AND saldet.itemid='".$_POST['item']."'
GROUP BY sal.edate, saldet.itemid, 'sal'

union
SELECT DISTINCT itemid FROM salret INNER JOIN salretdet ON salret.id = salretdet.pid
where salret.edt>='".$from."' and salret.edt<='".$to."' AND salretdet.itemid='".$_POST['item']."'
GROUP BY salret.edt, salretdet.itemid, 'salret' ORDER BY itemid ASC";
}
else{
//$sql="SELECT DISTINCT itemid FROM vw_ItemHist WHERE edt BETWEEN '".$from."' AND '".$to."' AND itemid!='' ORDER BY itemid ASC"; 
$sql="SELECT DISTINCT itemid FROM istock
WHERE istock.sdt>='".$from."' and istock.sdt<='".$to."'
union
SELECT DISTINCT itemid FROM inw 
INNER JOIN inwdet ON inw.id = inwdet.pid
where inw.edt>='".$from."' and inw.edt <='".$to."'
GROUP BY inw.edt, inwdet.itemid, 'inw'

union
SELECT  DISTINCT itemid FROM iout INNER JOIN ioutdet ON iout.id = ioutdet.pid
where iout.edt>='".$from."' and iout.edt <='".$to."'
GROUP BY iout.edt, ioutdet.itemid, 'out' 

union
SELECT DISTINCT itemid FROM pur INNER JOIN purdet ON pur.id = purdet.pid
where pur.edate>='".$from."' and pur.edate <='".$to."'
GROUP BY pur.edate, purdet.itemid, 'pur'
union
SELECT DISTINCT itemid FROM purret INNER JOIN purretdet ON purret.id = purretdet.pid
where purret.edt>='".$from."' and purret.edt <='".$to."'
GROUP BY purret.edt, purretdet.itemid, 'purret' 

union
SELECT DISTINCT itemid FROM sal INNER JOIN saldet ON sal.id = saldet.pid
where sal.edate>='".$from."' and sal.edate <='".$to."'
GROUP BY sal.edate, saldet.itemid, 'sal'

union
SELECT DISTINCT itemid FROM salret INNER JOIN salretdet ON salret.id = salretdet.pid
where salret.edt>='".$from."' and salret.edt<='".$to."'
GROUP BY salret.edt, salretdet.itemid, 'salret' ORDER BY itemid ASC";

}
//echo $sql;exit;
//echo $_POST['party'];
$statement = $connect->prepare($sql);
if($statement->execute())
{
?>

    <tbody>
      
      <?php 
      $i=0;
      while($row = $statement->fetch(PDO::FETCH_ASSOC))
      {
            $sqlit="SELECT name,barcode,code,qoh FROM mst_item WHERE id='".$row['itemid']."'";
            $statementit = $connect->prepare($sqlit);
            if($statementit->execute())
            {
                $rowit = $statementit->fetch(PDO::FETCH_ASSOC);
                
                
          ?>
          <tr class="border-qty">
              <th>&nbsp;<?php echo $rowit['name']; ?></th>
              <th class="text-left"><?php echo $rowit['code']; ?></th>
              <th class="text-right"><?php echo $rowit['barcode']; ?><span>(<?php echo number_format($rowit['qoh'], 3, '.', ''); ?>)</span></th>
          </tr>
          <?php
           
        if(isset($_POST['item'])&&($_POST['item']!='')){
//$sql_inv="SELECT v.edt, v.itemid, v.qty, v.etype,it.barcode,it.code,it.qoh FROM `vw_ItemHist` v 
//LEFT JOIN mst_item it ON it.id= v.itemid WHERE v.edt BETWEEN '".$from."' AND '".$to."' AND v.itemid='".$_POST['item']."' ORDER BY itemid ASC,etype ASC,edt ASC";         
$sql_inv="SELECT istock.sdt AS edt, istock.itemid as itemid, istock.opqty AS qty, '1opn' AS etype
FROM istock
WHERE istock.sdt>='".$from."' and istock.sdt<='".$to."' AND istock.itemid='".$row['itemid']."'
union
SELECT inw.edt as edt, inwdet.itemid as itemid, Sum(inwdet.qty) AS qty, '2inw' AS etype
FROM inw 
INNER JOIN inwdet ON inw.id = inwdet.pid
where inw.edt>='".$from."' and inw.edt <='".$to."' AND inwdet.itemid='".$row['itemid']."'
GROUP BY inw.edt, inwdet.itemid, 'inw'

union
SELECT iout.edt as edt, ioutdet.itemid as itemid, Sum(ioutdet.qty) AS qty, '3out' AS etype
FROM iout INNER JOIN ioutdet ON iout.id = ioutdet.pid
where iout.edt>='".$from."' and iout.edt <='".$to."' AND ioutdet.itemid='".$row['itemid']."'
GROUP BY iout.edt, ioutdet.itemid, 'out' 

union
SELECT pur.edate AS edt, purdet.itemid as itemid, Sum(purdet.qty) AS qty, '4pur' AS etype
FROM pur INNER JOIN purdet ON pur.id = purdet.pid
where pur.edate>='".$from."' and pur.edate <='".$to."' AND purdet.itemid='".$row['itemid']."'
GROUP BY pur.edate, purdet.itemid, 'pur'
union
SELECT purret.edt  as edt, purretdet.itemid as itemid, Sum(purretdet.qty) AS qty, '5purret' AS etype
FROM purret INNER JOIN purretdet ON purret.id = purretdet.pid
where purret.edt>='".$from."' and purret.edt <='".$to."' AND purretdet.itemid='".$row['itemid']."'
GROUP BY purret.edt, purretdet.itemid, 'purret' 

union
SELECT sal.edate AS edt, saldet.itemid, Sum(saldet.qty) AS qty, '6sal' AS etype
FROM sal INNER JOIN saldet ON sal.id = saldet.pid
where sal.edate>='".$from."' and sal.edate <='".$to."' AND saldet.itemid='".$row['itemid']."'
GROUP BY sal.edate, saldet.itemid, 'sal'

union
SELECT salret.edt as edt , salretdet.itemid as itemid, Sum(salretdet.qty) AS qty, '7salret' AS etype
FROM salret INNER JOIN salretdet ON salret.id = salretdet.pid
where salret.edt>='".$from."' and salret.edt<='".$to."' AND salretdet.itemid='".$row['itemid']."'
GROUP BY salret.edt, salretdet.itemid, 'salret' ORDER BY etype ASC";
}
else{
  //$sql_inv="SELECT v.edt, v.itemid, v.qty, v.etype,it.barcode,it.code,it.qoh FROM `vw_ItemHist` 
 //v LEFT JOIN mst_item it ON it.id= v.itemid WHERE v.edt BETWEEN '".$from."' AND '".$to."' AND v.itemid='".$row['itemid']."' ORDER BY itemid ASC,etype ASC,edt ASC";         
$sql_inv="SELECT istock.sdt AS edt, istock.itemid as itemid, istock.opqty AS qty, '1opn' AS etype
FROM istock
WHERE istock.sdt>='".$from."' and istock.sdt<='".$to."' AND istock.itemid='".$row['itemid']."'
union
SELECT inw.edt as edt, inwdet.itemid as itemid, Sum(inwdet.qty) AS qty, '2inw' AS etype
FROM inw 
INNER JOIN inwdet ON inw.id = inwdet.pid
where inw.edt>='".$from."' and inw.edt <='".$to."' AND inwdet.itemid='".$row['itemid']."'
GROUP BY inw.edt, inwdet.itemid, 'inw'

union
SELECT iout.edt as edt, ioutdet.itemid as itemid, Sum(ioutdet.qty) AS qty, '3out' AS etype
FROM iout INNER JOIN ioutdet ON iout.id = ioutdet.pid
where iout.edt>='".$from."' and iout.edt <='".$to."' AND ioutdet.itemid='".$row['itemid']."'
GROUP BY iout.edt, ioutdet.itemid, 'out' 

union
SELECT pur.edate AS edt, purdet.itemid as itemid, Sum(purdet.qty) AS qty, '4pur' AS etype
FROM pur INNER JOIN purdet ON pur.id = purdet.pid
where pur.edate>='".$from."' and pur.edate <='".$to."' AND purdet.itemid='".$row['itemid']."'
GROUP BY pur.edate, purdet.itemid, 'pur'
union
SELECT purret.edt  as edt, purretdet.itemid as itemid, Sum(purretdet.qty) AS qty, '5purret' AS etype
FROM purret INNER JOIN purretdet ON purret.id = purretdet.pid
where purret.edt>='".$from."' and purret.edt <='".$to."' AND purretdet.itemid='".$row['itemid']."'
GROUP BY purret.edt, purretdet.itemid, 'purret' 

union
SELECT sal.edate AS edt, saldet.itemid, Sum(saldet.qty) AS qty, '6sal' AS etype
FROM sal INNER JOIN saldet ON sal.id = saldet.pid
where sal.edate>='".$from."' and sal.edate <='".$to."' AND saldet.itemid='".$row['itemid']."'
GROUP BY sal.edate, saldet.itemid, 'sal'

union
SELECT salret.edt as edt , salretdet.itemid as itemid, Sum(salretdet.qty) AS qty, '7salret' AS etype
FROM salret INNER JOIN salretdet ON salret.id = salretdet.pid
where salret.edt>='".$from."' and salret.edt<='".$to."' AND salretdet.itemid='".$row['itemid']."'
GROUP BY salret.edt, salretdet.itemid, 'salret'";
}
//echo $sql_inv;
$statement_inv = $connect->prepare($sql_inv);
if($statement_inv->execute())
{
  while($row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC))
      {
        $i++;
         
        ?>
        <tr>
          <td><?php echo date('d/m/Y',strtotime($row_inv['edt']));?></td>
          <td class="text-right"><?php echo number_format($row_inv['qty'], 3, '.', ''); ?></td>
          
          <td class="text-right"><?php  $str = substr($row_inv['etype'], 1); echo $str; ?></td>
          </tr>
        <?php
      }
   
}
?>

<?php

  }
}
    ?>
    
   
      <?php
}
?>
    </tbody>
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
        

