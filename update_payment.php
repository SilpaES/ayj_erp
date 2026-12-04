

<?php  


$val=$_POST['val'];
$id=$_POST['id'];
  include('config/database_connection.php');

                    $stmts = $connect->prepare("UPDATE cpo SET payment_status='$val' WHERE id='$id'");
                    $stmts->execute();
                    $stmts = $connect->prepare("UPDATE salesinvoice SET payment_status='$val' WHERE ordtype='cpo' AND ordid='$id'");
                    $stmts->execute();
                    echo 1;
   
?>