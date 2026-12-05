<?php 
// Include the database config file 
  session_start();
  include('../config/database_connection.php');
 if($_POST['val']==1)
 {
    // Fetch state data based on the specific country 
    $sql = "SELECT * FROM accledger ORDER BY name ASC"; 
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


  else if($_POST['val']==2)
  {
        // Fetch state data based on the specific country 
    $sql = "SELECT * FROM mst_item ORDER BY name ASC"; 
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
