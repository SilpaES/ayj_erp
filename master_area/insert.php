<?php  

//insert.php

            include('../config/database_connection.php');
            $form_data = json_decode(file_get_contents("php://input"));
            $data = array(
            ':name'  => $form_data->name
            );
        //checking for duplicate entry starts here
            $sql = "SELECT count(*) FROM `mst_area` WHERE name = :name"; 
            $result = $connect->prepare($sql); 
            $result->execute($data); 
            $number_of_rows = $result->fetchColumn(); 
            if($number_of_rows==0)
                {
                    $query = "
                    INSERT INTO mst_area 
                    (name) VALUES 
                    (:name)
                    ";
                    $statement = $connect->prepare($query);
                    if($statement->execute($data))
                    {
                    $message = 'Area Name Added Successfully';
                    }
                }
            else{
                $message = 'Area Name Already exists';
                }
                    $output = array(
                          'message' => $message
                               );
                
                         echo json_encode($output);

           
?>