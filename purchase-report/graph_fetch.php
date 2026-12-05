  <?php
  session_start();
  include('../config/database_connection.php');
  date_default_timezone_set('Asia/Kolkata');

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
$type_rpt = $_POST['type_rpt'];
$report = $_POST['report'];
$r="";
$table="";
if($report==13)
{
  $r = "Sales";
  $table = "sal";
}
else if($report==14)
{
  $r = "Purchase";
  $table = "pur";
}
if($type_rpt==3)
{
   if($_POST['year']=="")
  {
    if(date("m")<4)
    {
    $f_year = date("Y")-1;
    $l_year = date("Y");
    }
    else
    {
    $f_year = date("Y");
    $l_year = date("Y")+1;
    }
  }
  else
  {
    $year = explode("-",$_POST['year']);
    $f_year = $year[0];
    $l_year = $year[1];
  }

  $sql_inv="SELECT IFNULL(SUM(netamt),0.00) as netamt,DATE_FORMAT(edate, '%Y-%b') as d FROM ".$table." WHERE edate BETWEEN '$f_year-04-01' AND '$l_year-03-31' AND brid='$branch' AND etype!=553 GROUP BY DATE_FORMAT(edate, '%Y-%b') ORDER BY edate ASC";
    
   $statement_inv = $connect->prepare($sql_inv);
   $statement_inv->execute(); 
   $result = $statement_inv->fetchAll();
foreach($result as $row_inv)
    {
  $output[] = array(
   'name'   => $row_inv['d'],
   'marks'  => floatval($row_inv['netamt'])
  );  
}
 echo json_encode($output); 
}
if($type_rpt==4)
{


  $sql_inv="SELECT
   CASE WHEN MONTH(edate)>=4 THEN
          concat(YEAR(edate), '-',YEAR(edate)+1)
   ELSE concat(YEAR(edate)-1,'-', YEAR(edate)) END AS financial_year,
   SUM(netamt) as netamt
FROM sal WHERE etype!=553
GROUP BY financial_year";
    
   $statement_inv = $connect->prepare($sql_inv);
   $statement_inv->execute(); 
   $result = $statement_inv->fetchAll();
foreach($result as $row_inv)
    {
  $output[] = array(
   'name'   => $row_inv['financial_year'],
   'marks'  => floatval($row_inv['netamt'])
  );  
}
 echo json_encode($output); 
}
  






  


