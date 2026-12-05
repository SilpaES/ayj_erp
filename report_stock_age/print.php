
<?php
  session_start();
  include('../config/database_connection.php');
  date_default_timezone_set('Asia/Kolkata'); 
  if($_POST['days']!="")
  {
  $days=$_POST['days'];
  $category_id= $_POST['category'];
 $to=date("Y-m-d");
 $from=date("Y-m-d",strtotime('-'.$days.'days')); 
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
    border-bottom-style : double;
    padding: 8px;
    line-height: 1;
    font-size: 13px;
  }
  table {
    border-collapse: collapse;
  }


  </style>
  <table style="width:100%;">
    
      <tr>
        <th colspan="11" style="text-align:center;">';

          $sqlbrnch = "select branch.name as brname, company.name as cmpname, branch.address as braddress, branch.GSTNO as GSTNO,  branch.TINno as TINNO from branch LEFT JOIN company ON company.id=branch.company_id where branch.id ='$branch'";
          $statementbrnch = $connect->prepare($sqlbrnch);
          $statementbrnch->execute();
          $rowbrnch = $statementbrnch->fetch(PDO::FETCH_ASSOC);
          $html.='
          <h4> <b>'.
  $rowbrnch['cmpname'].'</h4><h5>'.$rowbrnch['braddress'].'<br>
   GST NO : '.$rowbrnch['GSTNO'].'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
   '.$rowbrnch['TINNO'].'</b></th></tr></table>
   <table style="width:100%;">
   <thead>
   <tr><th colspan="11" style="text-align:center;">Dead Stock Under '.$days.' Days </h5>
        </th>
      </tr>
      <tr class="border">
      <th>Sl.No</th>
        <th>Code/Barcode</th> 
     
        <th> Name</th>
        <th> Unit </th>
        <th> Category </th>
        <th> Last Saled </th>
        <th class="text-right">Pur.Rate </th>
        <th class="text-right">Sale.Rate </th>
        <th class="text-right">MRP</th>
		<th class="text-right"> R.O.L</th>
        <th style="text-align:right">Q.O.H</th>
      
      </tr>
    </thead>
    <tbody>';
    
if($category_id==0)
{

   $query_catg = "SELECT distinct h.name as category,s.branch_id,h.id as category_id  FROM mst_item s LEFT JOIN mst_category h on s.catid = h.id WHERE s.branch_id='$branch'  ORDER BY h.name ASC";
}
else
{
   $query_catg = "SELECT distinct h.name as category,s.branch_id,h.id as category_id  FROM mst_item s LEFT JOIN mst_category h on s.catid = h.id WHERE s.branch_id='$branch' && h.id='$category_id'";
}
$statement_catg = $connect->prepare($query_catg);

            $statement_catg->execute();

            $result_catg = $statement_catg->fetchAll();
              foreach($result_catg as $row_catg){
                $i=1;
            $tot_qty=0;
                $category_id=$row_catg['category_id'];
                $category=$row_catg['category'];

 $sql="SELECT i.id as id,i.code,i.barcode,i.name as name,i.catid,i.rol,i.qoh,i.prate,i.srate,i.mrp, u.name as unit FROM mst_item i LEFT JOIN mst_unit u ON i.mainunit=u.id LEFT JOIN mst_category h on i.catid = h.id WHERE i.branch_id='$branch' AND i.qoh>0 AND i.catid='$category_id' ORDER BY i.qoh DESC";
$statement = $connect->prepare($sql);
$statement->execute(); 
// $html.='
//         <tr colspan="10">
//         <th>'.$category.'</th>
//         </tr>';
while($row = $statement->fetch(PDO::FETCH_ASSOC))
{
  $flag=0;
$query = "select sd.itemid as itemid from sal LEFT JOIN saldet sd ON sal.id=sd.pid WHERE sal.brid='$branch' AND (sal.edate BETWEEN '".$from."' AND '".$to."')  ORDER BY sal.edate ASC";

$stmt = $connect->prepare($query);
$stmt->execute();

while($result = $stmt->fetch(PDO::FETCH_ASSOC))
      {
if (in_array($row['id'], $result))
{
  $flag=1;
}

}
if($flag==0)
{
  $query_getDate = "select sal.edate as date from sal LEFT JOIN saldet sd ON sal.id=sd.pid WHERE sal.brid='$branch' AND sd.itemid= '".$row['id']."' ORDER BY sal.edate DESC";

$stmt_getDate = $connect->prepare($query_getDate);
$stmt_getDate->execute();

$result_getDate = $stmt_getDate->fetch(PDO::FETCH_ASSOC);
// To calculate LAst Saled date Differenece
$date=date("Y-m-d");
$date1=date_create($result_getDate['date']);
$date2=date_create($date);
$diff=date_diff($date1,$date2);
        $html.='
        
        <tr>
        <td>'. $i.'</td>
         <td>'. $row['code'].'/'. $row['barcode'].'</td>
       
         <td>'. $row['name'].'</td>
         <td>'. $row['unit'].'</td>
        
        <td>'. $category .'</td>';
       
        if($result_getDate['date']=="")
        {
            $html.='<td><b>' ."Not Sold Yet".'</b></td>';
        }
        else
        {
          $html.='<td>' . $diff->format("%a Days Ago").'</td>';
        }
       
         $html.='<td class="text-right">'. $row['prate'].'</td>
         <td class="text-right">'. $row['srate'].'</td>
         <td class="text-right">'. $row['mrp'].'</td>
         <td class="text-right">'. $row['rol'].'</td>
         <td class="text-right">'. $row['qoh'].'</td></tr>';
         $tot_qty=$tot_qty+$row['qoh'];
         $i++;
}  

}
if($tot_qty!=0)
{
$html.='
  
                <tr>
                  <td colspan="10" align="right"><b>Total QOH</b></td>
                    <td align="right"><b>'.$tot_qty.'</b></td>
                </tr>
            ';
          }
}
    $html.='
    </tbody>
      <tfoot>
                <tr>
                    <td colspan="11" align="right">'.date("d-m-Y h:i:sa").'</td>
                </tr>
            </tfoot>
  </table>';



if(isset($_POST['export'])) 
{
  header('Content-Type: application/xls');
  header('Content-Disposition: attachment;filename="Dead-Stock-Report Under '.$days.' Days.xls"');
}
echo $html;
}
