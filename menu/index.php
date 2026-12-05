<?php
session_start();
    if(empty($_SESSION['username'])) {
   header('Location:../login.php');
    }
    ?>
    <?php
$roleid=$_SESSION['role_id'];
 

if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {
    ?><script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
   //header('Location:../login.php');
   exit;
}


?>
<head>
  <title>Menu Management</title>
 <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
    <link rel="stylesheet" href="../dist/datatable/bootstrap.min.css">
    <!-- <link rel="stylesheet" href="../dist/datatable/datatables.bootstrap.css"> -->
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
      <script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
  <script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <!-- <link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css"> -->

<?php 
include('../config/database_connection.php');
$company_id= $_SESSION['company_id'] ;
$users_all = $connect->query("SELECT * FROM mst_user where roleid!=1 AND uactive=1 AND branchid='$branch' ORDER BY username ASC");
?>
<style type="text/css">

  .test:hover
  {
    background-color: #e6e6e6;
  }
</style>
<style>
.zoom {
  transition: transform .2s; /* Animation */
}

.zoom:hover {
  transform: scale(2.5); /* (150% zoom - Note: if the zoom is too large, it will go outside of the viewport) */
}
</style>

</head>
<body>
<div class="row">
      <div class="col-md-12">
            <div class="panel with-nav-tabs panel-default">
                <div class="panel-heading">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#tab1default" data-toggle="tab">Menu Settings</a></li>
                            <!-- <li><a href="#tab2default" data-toggle="tab">Default 2</a></li> -->
                            
                        </ul>
                </div>
                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane fade in active" id="tab1default">
                            <h3 class="text-center">Customize Menus For Users</h3><hr width="50%">
                               
                            <div class="row">
                            <div class="col-md-10 col-md-offset-1 ">


                              <div id="accordion_search_bar_container" class="text-right">
                      <input type="search" id="accordion_search_bar" autofocus  placeholder="Search"/><br>
                  </div>


                            <div class="panel-group " id="accordion" role="tablist" aria-multiselectable="true">
                                <?php 
                            $row_count=0;
                            $i=0;
                            while ($row = $users_all->fetch()) 
                            { $row_count++; 
                                $sub_menu = $connect->query("SELECT * FROM sub_menu where submenu_access IN (1,2,3)  AND submenu_type <> 0");

                                ?>

                                    <div class="panel panel-default search">
                                      <div class="panel-heading test" role="tab" id="heading<?php echo $row_count ?>">
                                        <h4 class="panel-title" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $row_count; ?>" aria-expanded="false">
                                          <img src="../uploads/<?php echo $row['photo']?>" height="40px" class="zoom">&nbsp;
                                            <span class=""> <?php echo $row['username']?></span>
                                      </h4>
                                  </div>
                                  <div id="collapse<?php echo $row_count; ?>" class="panel-collapse collapse " role="tabpanel" aria-labelledby="heading<?php echo $row_count; ?>">
                                    <div class="panel-body">
                                        <table class="table">
                                            <thead><tr><th>Pages <i class="text-success">*Active</i>, <i class="text-danger">*Not Active</i></th><th>Accessibility Settings</th></tr></thead>
                                            <?php 
                                            while ($rows = $sub_menu->fetch()) 
                                            { 
                                                $i++;
                                                $qu=$connect->prepare("SELECT * FROM menu_user WHERE menu_id=".$rows['submenu_id']." AND menu_usrid=".$row['userid']);
                                                $qu->execute();
                                                $row2 = $qu->fetch(PDO::FETCH_BOTH);
                                                $color="";$display="";$display2="";
                                                 if($qu->rowCount() > 0) 
                                                {
                                                    $color="green";
                                                    $display="none";
                                                    $display2="block";

                                                }
                                                else
                                                {
                                                    $color="red";
                                                    $display="block";
                                                    $display2="none";
                                                }
                                                ?>
                                            <tr><td id="color<?php echo $i; ?>" style="color: <?php echo $color; ?>"><?php echo $rows['submenu_name']; ?></td>
                                                <td>
                                                    
                                                    <input type="button" class="btn btn-danger btn-on-2 btn-sm" id="<?php echo 'labelg'.$i ?>" onclick="changetoRed(<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['userid']?>)" value="OFF" style="display: <?php echo $display; ?>;width: 50px">
                                                
                                                    <input type="button" class="btn btn-success btn-on-2 btn-sm" id="<?php echo 'labelr'.$i ?>" onclick="changetoGreen(<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['userid']?>)" value="ON" style="width: 50px;display: <?php echo $display2; ?>">
                                               
                                                </td></tr>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <?php  } ?>
                        </div> 
                        </div>
                        </div>


                        </div>
                        <div class="tab-pane fade" id="tab2default">Default 2</div>
                        <div class="tab-pane fade" id="tab3default">Default 3</div>
                    </div>
                </div>
            </div>
        </div>
      


  </div>

<script>
$(document).ready(function(){
  $("#accordion_search_bar").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $(".search").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>

<!-- ------- Actived User in chat box------------- -->
<?php include '../footer.php'; ?>
<!-- ------- End Actived User in chat box------------- -->


<script type="text/javascript">
    function changetoRed(value,submenu_id,user_id) 
    {
    
        
       $.ajax({
           url:'insert.php',
           method:"POST",
           data:{submenu_id:submenu_id,user_id:user_id,action:"add"},
           success:function(data){
            // console.log(data);
            document.getElementById("labelg"+value).style.display = "none";
            document.getElementById("labelr"+value).style.display = "block";
            document.getElementById("color"+value).style.color = "green";

        }
    }) 
   }
   function changetoGreen(value,submenu_id,user_id) 
    {
      
        
    $.ajax({
           url:'insert.php',
           method:"POST",
           data:{submenu_id:submenu_id,user_id:user_id,action:"remove"},
           success:function(data){
            document.getElementById("labelg"+value).style.display = "block";
            document.getElementById("labelr"+value).style.display = "none";
            document.getElementById("color"+value).style.color = "red";

        }
    }) 
   }
</script>
</body>
</html>





