<?php
session_start();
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

<?php
include('../config/database_connection.php');
$ddfrom1 = $_POST['ddfrom'];
$ddfrom2=explode("-",$ddfrom1);
$ddfrom=$ddfrom2[2].'-'.$ddfrom2[1].'-'.$ddfrom2[0];
$ddto1 = $_POST['ddto'];
$ddto2=explode("-",$ddto1 );
$ddto=$ddto2[2].'-'.$ddto2[1].'-'.$ddto2[0];
$cust=$_POST['cust'];

$td= date("m/d/Y");

?>
<?php
if($cust==''){
    $sql="SELECT s.`id`, s.`edt`, s.`cmplby`, s.`customer`, s.`phno1`, s.`cmpl`, s.`emplid`, s.`sols`, s.`etype`, s.`solsdt`, s.`intialdt`, s.`lnotes`, c.name
    FROM `cmpl` s LEFT JOIN accledger c ON s.customer=c.lid WHERE edt BETWEEN '$ddfrom' AND '$ddto' 
     ORDER BY id DESC";
}
else{
    $sql="SELECT s.`id`, s.`edt`, s.`cmplby`, s.`customer`, s.`phno1`, s.`cmpl`, s.`emplid`, s.`sols`, s.`etype`, s.`solsdt`, s.`intialdt`, s.`lnotes`, c.name
    FROM `cmpl` s LEFT JOIN accledger c ON s.customer=c.lid WHERE edt BETWEEN '$ddfrom' AND '$ddto' 
     AND s.customer= '$cust' ORDER BY id DESC";
}
//echo $sql;
//die();

$statement = $connect->prepare($sql);

if($statement->execute())
{
 $count = $statement->rowCount();



?>   

     
        

            <?php 
if($count>0){
$i=0;
            while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {
    $i++;
    ?>
           <tr>
                <td><?php echo $row['id'] ?></td>
                <td><?php echo date('d-m-Y', strtotime($row['edt'])); ?></td>
                <td><?php echo $row['cmplby'] ?></td>
                <td><?php echo $row['name'] ?></td>
                <td><?php echo $row['phno1'] ?></td>
                <td><?php echo $row['cmpl']?></td>
                <td><?php echo $row['emplid']?></td>
                <td><?php echo $row['sols']?></td>
                <td style="text-align:right;"><?php if($row['etype']=='0') { echo "Case"; } if($row['etype']=='1') { echo "Close";  } ?></td>
                <td><?php echo date('d-m-Y', strtotime($row['solsdt'])); ?></td>
                <td style="text-align:right;"><?php echo $row['lnotes']?></td>
	            <<td  style="text-align:center; width: 8%;">
                   <a title="Edit Compliant?"><button type="button" onclick="edit(<?php echo $row['id']?>);" class="btn btn-warning btn-xs">
                       <i class="glyphicon glyphicon-pencil" aria-hidden="true"></i></button>
                    </a><a title="Delete Compliant?">
                    <button type="button" onclick="delete(<?php echo $row['id']?>);" class="btn btn-danger btn-xs">
                        <i class="glyphicon glyphicon-remove" aria-hidden="true"></i></button>
                    </a>
                </td>
							
            </tr>
            <!--onclick="sprint(<?php //echo $row['id']?>);">-->
          
          <!-- The Modal -->

          <?php
        }
      }}
if($count==0) 
{
echo '<tr><td colspan="14" style="text-align:center">No Data Found..</td></tr>';
}
?>

