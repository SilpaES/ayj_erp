<?php 
// Include the database config file 
  session_start();
  include('../config/database_connection.php');
 $val = $_POST['val'];
 $customize = $_POST['customize'];
 if($customize==1)
 {
    // Fetch state data based on the specific country 
    $sql = "SELECT * FROM accledger WHERE lid!='$val' ORDER BY name ASC"; 
    $statement = $connect->prepare($sql);
     
    // Generate HTML of state options list 
   if($statement->execute())
                  {
        echo '<option value="">Select Customer</option>'; 
         while($row = $statement->fetch(PDO::FETCH_ASSOC))
                    { 
            echo '<option value="'.$row['lid'].'">'.$row['name'].'</option>'; 
        } 
    }else{ 
        echo '<option value=""> Not available</option>'; 
    } 
  }


  else if($customize==2)
  {
        // Fetch state data based on the specific country 
    $sql = "SELECT * FROM mst_item WHERE id!='$val' ORDER BY name ASC"; 
  $statement = $connect->prepare($sql);
     
    // Generate HTML of state options list 
   if($statement->execute())
                  {
        echo '<option value="">Select Item</option>'; 
         while($row = $statement->fetch(PDO::FETCH_ASSOC))
                    { 
            echo '<option value="'.$row['id'].'">'.$row['name'].'</option>'; 
        } 
    }else{ 
        echo '<option value=""> Not available</option>'; 
    } 
  }
