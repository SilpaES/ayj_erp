<?php
session_start();
  $role_id=$_SESSION['role_id'];
include('../config/database_connection.php');
$ddfrom1 = $_POST['ddfrom'];
$branch=$_SESSION['branch'];

 if( $role_id == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}

$type=$_REQUEST['order_type'];
if($type=='cpo')
{
	  $sqlqtn="SELECT id,entno FROM cpo where brid=$branch ORDER BY id DESC";
}
else if($type=='dpo')
{
	 $sqlqtn="SELECT id,entno FROM dpo where brid=$branch ORDER BY id DESC";
}
 $statementqtn = $connect->prepare($sqlqtn);

                if($statementqtn->execute())
                {
                	
        			
                    while($rowqtn = $statementqtn->fetch(PDO::FETCH_ASSOC))
                    {
                    echo '<option value="'.$rowqtn['id'].'">'.$rowqtn['entno'].'</option>';

                    }
                 
              }
               ?>

?>