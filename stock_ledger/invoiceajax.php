<?php

  session_start();

  include('../config/database_connection.php');

  date_default_timezone_set('Asia/Kolkata');

  $from=date("Y-m-d",strtotime($_POST['ddfrom']));  

  $to=date("Y-m-d",strtotime($_POST['ddto']));
  $category=$_POST['category'];
$branch=0;
$role_id=$_SESSION['role_id'];

 if( $role_id == 1)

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

    border-bottom: 1px solid black;

    padding: 8px;

    line-height: 0.5;

    font-size: 13px;

  }

  table {

    border-collapse: collapse;

  }



  @media print{@page {size: portrait}}



  </style>

 <span id="no_items1" style="margin-left:-1000px; color:red; font-weight:bold; font-family: Lucida Console, Courier, monospace; font-size: 20px;"></span>

 <center> 
<table style="width:80%;">

    <thead>

      <tr>

        <th colspan="9" style="text-align:center;">';



          $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";

          $statementbrnch = $connect->prepare($sqlbrnch);

          $statementbrnch->execute();

          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);

          $html.='

          <h4> <b>'.

  $rowbrnch['cmpname'].'</h4><h5>'.$rowbrnch['braddress'].'<br>

   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

   '.$rowbrnch['TINNO'].'</b><br>Stock Ledger From '.date("d/m/Y",strtotime($from)).' To '.date("d/m/Y",strtotime($to))	.'</h5>

        </th>

      </tr>';
$html.='<tr class="border">

        <thead><th>Date</th>
        <th>Sal.Qty</th><th>Pur.Qty</th><th>SalRet. Qty</th> <th>PurRet. Qty</th></thead></tr>';
if($category=="")
{
 $sql = "select DISTINCT cat.name as catname,cat.id as cat_id from sal s INNER JOIN saldet sd ON s.id=sd.pid INNER JOIN mst_item item ON sd.itemid= item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE  s.edate>='$from' AND s.edate<='$to'
UNION
select DISTINCT DISTINCT cat.name as catname,cat.id as cat_id from pur p INNER JOIN purdet pd ON p.id=pd.pid INNER JOIN mst_item item ON pd.itemid= item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE p.edate>='$from' AND p.edate<='$to'
UNION
select DISTINCT DISTINCT cat.name as catname,cat.id as cat_id from salret sr INNER JOIN salretdet srd ON sr.id=srd.pid INNER JOIN mst_item item ON srd.itemid=item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE sr.edt>='$from' AND sr.edt<='$to'
UNION
select DISTINCT DISTINCT cat.name as catname,cat.id as cat_id from purret pr INNER JOIN purretdet prd ON pr.id=prd.pid INNER JOIN mst_item item ON prd.itemid= item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE pr.edt>='$from' AND pr.edt<='$to' ORDER BY catname";
}
else
{
	$sql = "select DISTINCT cat.name as catname,cat.id as cat_id from sal s INNER JOIN saldet sd ON s.id=sd.pid INNER JOIN mst_item item ON sd.itemid= item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE  s.edate>='$from' AND s.edate<='$to' AND cat.id='$category'
UNION
select DISTINCT DISTINCT cat.name as catname,cat.id as cat_id from pur p INNER JOIN purdet pd ON p.id=pd.pid INNER JOIN mst_item item ON pd.itemid= item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE p.edate>='$from' AND p.edate<='$to' AND cat.id='$category'
UNION
select DISTINCT DISTINCT cat.name as catname,cat.id as cat_id from salret sr INNER JOIN salretdet srd ON sr.id=srd.pid INNER JOIN mst_item item ON srd.itemid=item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE sr.edt>='$from' AND sr.edt<='$to' AND cat.id='$category'
UNION
select DISTINCT DISTINCT cat.name as catname,cat.id as cat_id from purret pr INNER JOIN purretdet prd ON pr.id=prd.pid INNER JOIN mst_item item ON prd.itemid= item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE pr.edt>='$from' AND pr.edt<='$to' AND cat.id='$category' ORDER BY catname";
}
$statement = $connect->prepare($sql);

$statement->execute();
while($row = $statement->fetch(PDO::FETCH_ASSOC))
{

 $html.='<tr class="border">

        <th colspan="6" style="background-color:orange">Category : '.$row['catname'].'</th> </tr>';
     $sql1="select DISTINCT cat.name as catname ,item.name as name,item.id as id,item.qoh as qoh from sal s INNER JOIN saldet sd ON s.id=sd.pid INNER JOIN mst_item item ON sd.itemid= item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE item.catid='".$row['cat_id']."' AND s.edate>='$from' AND s.edate<='$to'
UNION
select DISTINCT cat.name as catname ,item.name as name ,item.id as id,item.qoh as qoh from pur p INNER JOIN purdet pd ON p.id=pd.pid INNER JOIN mst_item item ON pd.itemid= item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE item.catid='".$row['cat_id']."' AND p.edate>='$from' AND p.edate<='$to'
UNION
select DISTINCT cat.name as catname ,item.name as name,item.id as id,item.qoh as qoh from salret sr INNER JOIN salretdet srd ON sr.id=srd.pid INNER JOIN mst_item item ON srd.itemid=item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE item.catid='".$row['cat_id']."' AND sr.edt>='$from' AND sr.edt<='$to'
UNION
select DISTINCT cat.name as catname,item.name as name,item.id as id,item.qoh as qoh from purret pr INNER JOIN purretdet prd ON pr.id=prd.pid INNER JOIN mst_item item ON prd.itemid= item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE item.catid='".$row['cat_id']."' AND pr.edt>='$from' AND pr.edt<='$to' ORDER BY catname";
$statement1 = $connect->prepare($sql1);

$statement1->execute();
while($row1 = $statement1->fetch(PDO::FETCH_ASSOC))
{
$html.='<tr class="border">

        <th colspan="3" style="background-color:lightblue">Item : '.$row1['name'].'</th> 
        <th style="background-color:lightblue" colspan="2" >Q.O.H :'.$row1['qoh'].'</th></tr>';
 $sql2= "select s.edate as date,sd.itemid, sd.qty as salqty from sal s INNER JOIN saldet sd ON s.id=sd.pid INNER JOIN mst_item item ON sd.itemid= item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE sd.itemid='".$row1['id']."' AND s.edate>='$from' AND s.edate<='$to'
UNION
select p.edate as date,pd.itemid ,pd.qty as purqty from pur p INNER JOIN purdet pd ON p.id=pd.pid INNER JOIN mst_item item ON pd.itemid= item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE  pd.itemid='".$row1['id']."' AND p.edate>='$from' AND p.edate<='$to'
UNION
select sr.edt as date,srd.itemid, srd.qty as salretqty  from salret sr INNER JOIN salretdet srd ON sr.id=srd.pid INNER JOIN mst_item item ON srd.itemid=item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE  srd.itemid='".$row1['id']."' AND sr.edt>='$from' AND sr.edt<='$to'
UNION
select pr.edt as date,prd.itemid ,prd.qty as purretqty  from purret pr INNER JOIN purretdet prd ON pr.id=prd.pid INNER JOIN mst_item item ON prd.itemid= item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE  prd.itemid='".$row1['id']."' AND  pr.edt>='$from' AND pr.edt<='$to'";

$statement2 = $connect->prepare($sql2);

$statement2->execute();
while($row2 = $statement2->fetch(PDO::FETCH_ASSOC))
{
$query1= "select item.qoh as qoh,s.edate as date,sd.itemid, sd.qty as salqty from sal s INNER JOIN saldet sd ON s.id=sd.pid INNER JOIN mst_item item ON sd.itemid= item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE sd.itemid='".$row1['id']."' AND s.edate='".$row2['date']."'";

$query2= "select item.qoh as qoh,p.edate as date,pd.itemid ,pd.qty as purqty from pur p INNER JOIN purdet pd ON p.id=pd.pid INNER JOIN mst_item item ON pd.itemid= item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE  pd.itemid='".$row1['id']."' AND p.edate='".$row2['date']."'";

$query3= "select item.qoh as qoh,sr.edt as date,srd.itemid, srd.qty as salretqty  from salret sr INNER JOIN salretdet srd ON sr.id=srd.pid INNER JOIN mst_item item ON srd.itemid=item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE  srd.itemid='".$row1['id']."' AND sr.edt='".$row2['date']."'";
$query4= "select item.qoh as qoh,pr.edt as date,prd.itemid ,prd.qty as purretqty  from purret pr INNER JOIN purretdet prd ON pr.id=prd.pid INNER JOIN mst_item item ON prd.itemid= item.id INNER JOIN mst_category cat ON item.catid=cat.id WHERE  prd.itemid='".$row1['id']."' AND  pr.edt>='".$row2['date']."'";

$stat1 = $connect->prepare($query1);

$stat1->execute();
$result1 = $stat1->fetch(PDO::FETCH_ASSOC);
$stat2 = $connect->prepare($query2);

$stat2->execute();
$result2 = $stat2->fetch(PDO::FETCH_ASSOC);
$stat3 = $connect->prepare($query3);

$stat3->execute();
$result3 = $stat3->fetch(PDO::FETCH_ASSOC);
$stat4 = $connect->prepare($query4);

$stat4->execute();
$result4 = $stat4->fetch(PDO::FETCH_ASSOC);
if($result1['salqty']=="")
{
	$result1['salqty']="0.00";
}
if($result2['purqty']=="")
{
	$result2['purqty']="0.00";
}
if($result3['salretqty']=="")
{
	$result3['salretqty']="0.00";
}
if($result4['purretqty']=="")
{
	$result4['purretqty']="0.00";
}
	

	$html.='<tr class="border">

        <td>'.date("d-m-Y",strtotime($row2['date'])).'</td>
        <td>'.$result1['salqty'].'</td>
        <td>'.$result2['purqty'].'</td>
        <td>'.$result3['salretqty'].'</td>
        <td>'.$result4['purretqty'].'</td> 
        <td>'.$row2['qoh'].'</td></tr>';

}

    }
}

    	echo $html;
     










      