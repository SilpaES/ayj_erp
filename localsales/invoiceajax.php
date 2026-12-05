    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>
<link rel="stylesheet" href="bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="custom-style.css"> 
<!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">-->
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
<script src="../dist/datatable/jquery.dataTables.min.js"></script>
    <script src="../dist/datatable/angular-datatables.min.js"></script>
    <script src="../dist/datatable/bootstrap.min.js"></script>
    <link rel="stylesheet" href="../dist/datatable/bootstrap.min.css">
    <link rel="stylesheet" href="../dist/datatable/datatables.bootstrap.css">
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
     <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
 
  <?php
  session_start();
  
include('../config/database_connection.php');
$ddfrom = $_POST['ddfrom'];
$ddto = $_POST['ddto'];
$searchby=$_POST['searchby'];
$searchby_value=$_POST['searchby_value'];
if($searchby=='1')
{
$search='gcap'; //bill type
}
if($searchby=='2')
{
$search='entno'; //Invoice Number
}if($searchby=='3')
{
$search='l.name'; //Customer Name
}
if($searchby=='4')
{
$search='e.ename'; //Employee Name
}

if(!empty($searchby_value))
{
$con=" AND($search LIKE '%$searchby_value%')";
}
else if(empty($searchby_value))
{
$con=" ";

}

$td= date("m/d/Y");

?>
                             
                             <script>


$(document).ready(function() {
    $('#dataTable').DataTable();
} );

</script>
<?php



$sql="SELECT a2.gcap,etype,edate,entno,l.name as customer ,netamt,tqty,docdiscamt,tamt,rcvamt,balamt,e.ename as employee from sal s LEFT JOIN accledger l ON s.acid=l.lid LEFT JOIN emp e ON s.empid=e.emp_id LEFT join (select gcap,glist,gid from genopt where glist='etype') a2 ON s.etype=a2.gid WHERE doctype='1' and edate BETWEEN '$ddfrom' AND '$ddto' ". $con;


$statement = $connect->prepare($sql);

if($statement->execute())
{
 $count = $statement->rowCount();



?>   

<br><div class="table-responsive container" style="overflow-x: unset;" >
     
        <table datatable="ng" dt-options="vm.dtOptions" class="table table-bordered table-striped" >
          <thead>
          <tr>
              <th style="font-size: 11px">Sl.No</th>
               <th style="font-size: 11px;width:100px;text-align:center;">Date</th>
              <th style="font-size: 11px"> Type</th>
              <th style="font-size: 11px"> Invoice No.</th>
              <th style="font-size: 11px"> Customer </th>
              <th style="text-align:right;font-size: 11px"> Net Amount</th>
              <th style="text-align:right;font-size: 11px">Qty</th>
              <th   style="text-align:right;font-size: 11px">Taxable</th>
              <th  style="text-align:right;font-size: 11px">Discount</th>
            
              <th style="text-align:right;font-size: 11px">Total Amount</th>
                <th style="text-align:right;font-size: 11px">Cash Received</th>
              
              <th style="text-align:right;font-size: 11px">Balance</th>
                <th style="font-size: 11px" >Employee</th>
                  <th style="font-size: 11px">Action</th>

            </tr>
          </thead>
          <tbody>

            <?php 
if($count>0){
$i=0;
            while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {
    $i++;
    ?>
           <tr>
                <td><?php echo $i ?></td>
                <td><?php echo $row['edate'] ?></td>
              <td><?php echo $row['gcap']?></td>
              <td><?php echo $row['entno']?></td>
              <td><?php echo $row['customer']?></td>
              <td style="text-align:right;"><?php echo $row['netamt']?></td>
              <td style="text-align:right;"><?php echo $row['tqty']?></td>
                <td style="text-align:right;"><?php echo $row['tigst']?></td>
              <td style="text-align:right;"><?php echo $row['tdamt']?></td>
               
              <td style="text-align:right;"><?php echo $row['tamt']?></td>
             <td style="text-align:right;"><?php echo $row['rcvamt']?></td>
             <td style="text-align:right;"><?php echo $row['balamt']?></td>
           
             <td><?php echo $row['employee']?></td>

               <td  style="text-align:center"><a title="Edit sales invoice?" href="editlocalsales.php?entno=<?php echo $row['entno']?>"><button type="button" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button></a>
               
            </tr>
          </tbody>
          <?php
        }
      }}
if($count==0) 
{
echo '<tr><td colspan="14" style="text-align:center">No Data Found..</td></tr>';
}
      ?>
          </tbody>
        </table>
      </div>


       