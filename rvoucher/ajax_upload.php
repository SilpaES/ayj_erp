<?php 
$id = $_GET['id'];
 include('../config/database_connection.php');
 $query = "SELECT * FROM rcppay where Id='$id'";
  $result = $connect->prepare($query);
  $result->execute();
  $row= $result ->fetch(PDO::FETCH_ASSOC);
?>

 <!DOCTYPE html>  
<html>  
 <head>  
  <title>Attachments</title>  
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>  
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />  
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>  
 </head>  
 <body>  
  <br /><br />  
  <div class="container" style="width:900px;">  
   <h3 align="center">Attachments List</h3> 
  <h3 style="color:red"> Receipt No:<?php echo $row['entno']?>&nbsp;</h3> 
   <br />
   <div align="right">
    <button type="button" name="add" id="add" class="btn btn-success">Add</button>
     <input type="hidden" name="id_no" id="id_no" value="<?php echo $id ?>">
   </div>
   <br />
   <div id="image_data">

   </div>
  </div>  
 </body>  
</html>

<div id="imageModal" class="modal fade" role="dialog">
 <div class="modal-dialog">
  <div class="modal-content">
   <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal">&times;</button>
    <h4 class="modal-title">Attach Image</h4>
   </div>
   <div class="modal-body">
    <form id="image_form" method="post" enctype="multipart/form-data">
     <p><label>Select Image</label>
     <input type="file" name="image" id="image" /></p><br />
     <input type="hidden" name="action" id="action" value="insert" />
     <input type="hidden" name="image_id" id="image_id"/>
     <input type="submit" name="insert" id="insert" value="Attach" class="btn btn-info" />
      
    </form>
   </div>
   <div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
   </div>
  </div>
 </div>
</div>
 
<script>  
$(document).ready(function(){
 
 fetch_data();

 function fetch_data()
 {
  var id_no = document.getElementById("id_no").value;
  var action = "fetch";
  $.ajax({
   url:"action.php",
   method:"POST",
   data:{action:action,id_no:id_no},
   success:function(data)
   {
    $('#image_data').html(data);
   }
  })
 }
 $('#add').click(function(){
  $('#imageModal').modal('show');
  $('#image_form')[0].reset();
  $('.modal-title').text("Add Image");
  $('#image_id').val('<?php echo $id ?>');
  $('#action').val('insert');
  $('#insert').val("Attach");
 });
 $('#image_form').submit(function(event){
  event.preventDefault();
  var image_name = $('#image').val();
  if(image_name == '')
  {
   alert("Please Select Image");
   return false;
  }
  else
  {
   var extension = $('#image').val().split('.').pop().toLowerCase();
   if(jQuery.inArray(extension, ['gif','png','jpg','jpeg']) == -1)
   {
    alert("Invalid Image File");
    $('#image').val('');
    return false;
   }
   else
   {
    $.ajax({
     url:"action.php",
     method:"POST",
     data:new FormData(this),
     contentType:false,
     processData:false,
     success:function(data)
     {
      alert(data);
      fetch_data();
      $('#image_form')[0].reset();
      $('#imageModal').modal('hide');
     }
    });
   }
  }
 });
 $(document).on('click', '.delete1', function(){
   var id_no = document.getElementById("id_no").value;
  var action = "delete1";
  if(confirm("Are you sure you want to remove this image from database?"))
  {
   $.ajax({
    url:"action.php",
    method:"POST",
    data:{id_no:id_no, action:action},
    success:function(data)
    {
     alert(data);
     fetch_data();
    }
   })
  }
  else
  {
   return false;
  }
 });

 $(document).on('click', '.delete2', function(){
  var id_no = document.getElementById("id_no").value;
  var action = "delete2";
  if(confirm("Are you sure you want to remove this image from database?"))
  {
   $.ajax({
    url:"action.php",
    method:"POST",
    data:{id_no:id_no, action:action},
    success:function(data)
    {
     alert(data);
     fetch_data();
    }
   })
  }
  else
  {
   return false;
  }
 });
 $(document).on('click', '.delete3', function(){
  var id_no = document.getElementById("id_no").value;
  var action = "delete3";
  if(confirm("Are you sure you want to remove this image from database?"))
  {
   $.ajax({
    url:"action.php",
    method:"POST",
    data:{id_no:id_no, action:action},
    success:function(data)
    {
     alert(data);
     fetch_data();
    }
   })
  }
  else
  {
   return false;
  }
 });
 });
function view_image_large(value)
{
  if(value==1)
  {
    document.getElementById("view1").style.display="block";
    document.getElementById("view2").style.display="none";
    document.getElementById("view3").style.display="none";
    document.getElementById("view").style.display="none";
  }
  if(value==2)
  {
    document.getElementById("view2").style.display="block";
    document.getElementById("view1").style.display="none";
    document.getElementById("view3").style.display="none";
    document.getElementById("view").style.display="none";
  }
  if(value==3)
  {
    document.getElementById("view3").style.display="block";
    document.getElementById("view1").style.display="none";
    document.getElementById("view2").style.display="none";
    document.getElementById("view").style.display="none";
  }
}
  
</script>
