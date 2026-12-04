<?php
include "config.php";

$request = $_POST['request'];   // request

// Get username list
if($request == 1){
    $search = $_POST['search'];

    $query = "SELECT * FROM acc_tb_ledger WHERE name like'%".$search."%' and accgroupid=1001 ";
    $result = mysqli_query($con,$query);
    
    while($row = mysqli_fetch_array($result)){
        $response[] = array("value"=>$row['lid'],"label"=>$row['name']);
    }
    // encoding array to json format
    echo json_encode($response);
    exit;
}

// Get details
if($request == 2){
    $userid = $_POST['userid'];
    $sql = "SELECT * FROM acc_tb_ledger WHERE lid=".$userid ;
    $result = mysqli_query($con,$sql);
    $users_arr = array();
    while( $row = mysqli_fetch_array($result) ){
        $lid = $row['lid'];
      // $name = $row['name']; 
        $mobileno = $row['mobileno'];
         $address = $row['address'];
   
        $users_arr[] = array("id" => $lid, "address" => $address,"mobileno" => $mobileno,);
    }
    // encoding array to json format
    echo json_encode($users_arr);
    exit;
}
