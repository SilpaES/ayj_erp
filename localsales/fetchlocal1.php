 <?php  

include('../config/database_connection.php');

 $output = array();  
 $entno=$_POST['entno'];

 $sql= "SELECT * FROM saldet WHERE pid=$entno";  
$sql1 = $connect->prepare($sql);
$sql1->execute();

$result = $sql1->fetchAll();
//print_r($result);
//echo json_encode($result);
 
 ?>  


