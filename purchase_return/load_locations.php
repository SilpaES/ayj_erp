 <?php  
 //load_country.php  
 $connect = mysqli_connect("localhost", "root", "", "erp");  
 $output = array();  
 $query = "SELECT * FROM mst_loc";  
 $result = mysqli_query($connect, $query);  
 while($row = mysqli_fetch_array($result))  
 {  
      $output[] = $row;  
 }  
 echo json_encode($output);  
 ?>  