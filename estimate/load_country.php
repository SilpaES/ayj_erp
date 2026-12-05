 <?php  
 //load_country.php  
 $connect = mysqli_connect("localhost", "ayj_admin", "X+vdPX$7c,6T", "ayj_erp");  
 $output = array();  
 $query = "SELECT * FROM employee WHERE user_type=4";  
 $result = mysqli_query($connect, $query);  
 while($row = mysqli_fetch_array($result))  
 {  
      $output[] = $row;  
 }  
 echo json_encode($output);  
 ?>  