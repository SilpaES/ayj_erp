<?php
    $fileTmpPath = $_FILES['file']['tmp_name']; 
    $fileName = $_FILES['file']['name'];
    $fileSize = $_FILES['file']['size'];
    $fileType = $_FILES['file']['type'];
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));
    $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
    $uploadFileDir = './uploads/';
    $dest_path = $uploadFileDir . $newFileName;
   
    if(move_uploaded_file($fileTmpPath, $dest_path))
    {
      unlink( "uploads/".$_POST['filename'] );
    }
    else{
        $newFileName=$_POST['filename'];
    }

echo $newFileName;
?>