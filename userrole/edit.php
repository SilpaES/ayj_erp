<?php  

//edit.php

include('../config/database_connection.php');

$message = '';

$form_data = json_decode(file_get_contents("php://input"));

$data = array(
 ':name'  => $form_data->name,
 ':id'    => $form_data->id
);

$query = "
 UPDATE mst_role 
 SET name = :name
 WHERE id = :id
";

$statement = $connect->prepare($query);
if($statement->execute($data))
{
 $message = 'Data Edited';
}

$output = array(
 'message' => $message
);

echo json_encode($output);

?>
