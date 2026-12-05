<?php
//action.php
if(isset($_POST["action"]))
{
 include('../config/database_connection.php');
 $id=$_POST['id_no'];
 if($_POST["action"] == "fetch")
 {
  $query = "SELECT * FROM rcppay where Id='$id'";
  $result = $connect->prepare($query);
  $result->execute();
  $row= $result ->fetch(PDO::FETCH_ASSOC);
  $output = '
   <table class="table table-bordered table-striped">  
    <tr>
     <th width="30%">Image</th>
     <th width="10%">Action</th>
     <th width="50%">View Image</th>
     <input type="hidden" name="id_no" id="id_no" value="'.$id.'">
    </tr>
  ';
  if($row['attachment1']!='')
 {
   $output .= '

    <tr>
     <td>
     <img src="../uploads/'.$row['attachment1'].'" height="75" width="75" class="img-thumbnail" onclick="view_image_large(1)"/>
     </td>
     
     <td><button type="button" name="delete" class="btn btn-danger bt-xs delete1" id="a1">Remove</button></td>

     <td rowspan="3">
     <center><span id="view">Click on the Image to View</span>
     <span id="view1" style="display:none"><a href="../uploads/'.$row['attachment1'].'" target="_blank"><img src="../uploads/'.$row['attachment1'].'" height="400" width="400" class="img-thumbnail" /></a></span>
     <span id="view2" style="display:none"><a href="../uploads/'.$row['attachment2'].'" target="_blank"> <img src="../uploads/'.$row['attachment2'].'"height="400" width="400" class="img-thumbnail" /></a></span>
     <span id="view3" style="display:none"> <a href="../uploads/'.$row['attachment3'].'" target="_blank"> <img src="../uploads/'.$row['attachment3'].'" height="400" width="400"class="img-thumbnail" /></a></span>
     </td>
    </tr>
   ';
  }
  else
  {
   $output .= '<tr><td colspan="2">No Attachment Found..</td></tr>';
  }
  if($row['attachment2']!='')
 {
   $output .= '

    <tr>
     <td>
      <img src="../uploads/'.$row['attachment2'].'"height="75" width="75" class="img-thumbnail" onclick="view_image_large(2)"/>
     </td>
     
     <td><button type="button" name="delete" class="btn btn-danger bt-xs delete2" id="a2">Remove</button></td>
    </tr>
   ';
  }
  else
  {
     $output .='<tr><td colspan="2">No Attachment Found..</td></tr>';
  }
  if($row['attachment3']!='')
 {
   $output .= '

    <tr>
     <td>
     <img src="../uploads/'.$row['attachment3'].'" height="75" width="75" class="img-thumbnail" onclick="view_image_large(3)" />
     </td>
     
     <td><button type="button" name="delete" class="btn btn-danger bt-xs delete3" id="a3">Remove</button></td>
    </tr>
   ';
  }
  else
  {
     $output .= '<tr><td colspan="2">No Attachment Found..</td></tr>';
  }
  $output .= '</table>';
  echo $output;
 }

 if($_POST["action"] == "insert")
 {
  $query1 = "SELECT * FROM rcppay where Id='".$_POST['image_id']."'";
  $result1 = $connect->prepare($query1);
  $result1->execute();
  $row1= $result1 ->fetch(PDO::FETCH_ASSOC);
   if($row1['attachment1']=='')
 {
  $file = $_FILES["image"]["name"];
  move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/".$file);
  $query = "update rcppay SET attachment1='$file' WHERE id = '".$_POST['image_id']."'";
  $exe=$connect->prepare($query);
  if($exe->execute())
  {
   echo 'File Attached Successfully';
  }
}
else if($row1['attachment2']=='')
 {
  $file = $_FILES["image"]["name"];
  move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/".$file);
  $query = "update rcppay SET attachment2='$file' WHERE id = '".$_POST['image_id']."'";
  $exe=$connect->prepare($query);
  if($exe->execute())
  {
   echo 'File Attached Successfully';
  }
}
else if($row1['attachment3']=='')
 {
  $file = $_FILES["image"]["name"];
  move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/".$file);
  $query = "update rcppay SET attachment3='$file' WHERE id = '".$_POST['image_id']."'";
  $exe=$connect->prepare($query);
  if($exe->execute())
  {
   echo 'File Attached Successfully';
  }
}
else
{
 echo 'Maximum 3 Attachments possible';
}
 }
 if($_POST["action"] == "delete1")
 {
   $query = "update rcppay SET attachment1='' WHERE id = '".$id."'";
  $exe=$connect->prepare($query);
  if($exe->execute())
  {
   echo 'Image Deleted from Database';
  }
 }
 if($_POST["action"] == "delete2")
 {
   $query = "update rcppay SET attachment2='' WHERE id = '".$id."'";
  $exe=$connect->prepare($query);
  if($exe->execute())
  {
   echo 'Image Deleted from Database';
  }
 }
 if($_POST["action"] == "delete3")
 {
   $query = "update rcppay SET attachment3='' WHERE id = '".$id."'";
  $exe=$connect->prepare($query);
  if($exe->execute())
  {
   echo 'Image Deleted from Database';
  }
 }

}
?>

