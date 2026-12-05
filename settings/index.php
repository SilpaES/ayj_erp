 <?php
 session_start();

 include('../config/database_connection.php');
 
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
<html>
<head>
  <title>Settings</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- This page CSS -->

  <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>

  <link href="//netdna.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
  <script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
  <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
  <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
  <link rel="stylesheet" type="text/css" href="../styles.css" />
  <script src="../dist/datatable/jquery.min.js"></script>
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/css/bootstrap-select.min.css" />
  <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">





  <style type="text/css">
    span.badge
    {
      float: none;
      background-color: green;
    }
    hr{
    	width: 5%;border-bottom: solid #eee;
    }
    .btn-success{
    	background-color: #00358a;
    	border: solid 1px #00358a !important;
    }
    .btn-success:hover{
    	background-color: #fff;
    	color: #00358a;

    }
    .box {
  transition: box-shadow .3s;
  box-shadow: 0 0 11px rgb(0, 53, 138); 
  border-radius:10px;
  border: 1px solid #ccc;
  background: #eee;
  /*float: left;*/
  
}
.box:hover {
  box-shadow: unset; 
  background: #fff;
}

.table{
	background: #fff;
}
.panel-default
 {
  background: transparent;
  }
 </style>
</head>


<body ng-app="">
 <div class="panel with-nav-tabs panel-default" style="border-bottom: unset;">
  <div class="panel-heading">
    <ul class="nav nav-tabs">
         <li class="active"><a href="#tab4default" data-toggle="tab">Menu Settings</a></li>
            <li><a href="#tab5default" data-toggle="tab">Entry# Adjustment</a></li>
      <li><a href="#tab1default" data-toggle="tab">Theme Color Settings</a></li>
       <li><a href="#tab3default" data-toggle="tab">Page Color Settings</a></li>      
 <li><a href="#tab2default" data-toggle="tab">Party/Item Transfer</a></li>
    </ul>
  </div>
  <div class="panel-body">
    <div class="tab-content">


  <div class="tab-pane fade in active" id="tab1default">
    <h3 class="text-center">Set Theme For Pages</h3><hr width="50%">
                            <div class="row">
                                <div class="col-md-3 col-md-offset-3">Top Bar Color</div>
                                <div class="col-md-3 ">Side Bar Color</div>
                            </div>
                             <form action="set-home-theme.php" method="POST" >
                            <div class="row">
                               
                                <div class="col-md-3 col-md-offset-3">
                                    <input type="color" name="home_color" value="<?php echo $_SESSION['home_color'] ?>" class="form-control" >
                                </div>
                                <div class="col-md-3">
                                    <input type="color" name="home_backcolor" value="<?php echo $_SESSION['home_backcolor'] ?>" class="form-control">
                                </div>
                            
                            
                                <div class="col-md-1">
                                    <input type="submit" name="set_wallpapper" class="btn btn-success" value="Set">
                                </div>
                                
                            </div><br>
                        </form></div>
 <?php

$pages = $connect->query("SELECT gcap,glist,gid FROM `genopt`  where glist='theme'");
?>
 <div class="tab-pane" id="tab3default">
                            <h3 class="text-center">Set Theme For Pages</h3><hr width="50%">
                            <div class="row">
                                <div class="col-md-3 col-md-offset-1 ">Page Name</div>
                                <div class="col-md-3 ">Theme Background</div>
                                <div class="col-md-3 ">Theme Text</div>
                            </div>
                            <?php
                            while ($row = $pages->fetch()) 
                            { 

                            $page_themes = $connect->prepare("SELECT * FROM `usertheme` where webpage_id=".$row['gid']." AND usrid=".$_SESSION['userid']);
                            $page_themes->execute();
                            $row2 = $page_themes->fetch(PDO::FETCH_BOTH);
                            ?>
                            <form action="set-theme.php" method="POST">
                            <div class="row">
                                <div class="col-md-3 col-md-offset-1">
                                    <input type="hidden" name="theme_page" value="<?php echo empty($row2['theme_Id'])?'0':$row2['theme_Id'] ?>">
                                    <input type="hidden" name="webpage_id" value="<?php echo $row['gid'] ?>">
                                    <input type="text" value="<?php echo $row['gcap'] ?>" class="form-control" readonly>
                                </div>
                                <div class="col-md-3">
                                    <input type="color" name="theme_color" value="<?php echo empty($row2['back_color'])?'#ffffff':$row2['back_color']  ?>" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <input type="color" name="text_color" value="<?php echo $row2['front_color'] ?>" class="form-control">
                                </div>
                            
                                <div class="col-md-1">
                                    <input type="submit" name="set_theme" class="btn btn-success " value="Set">
                                </div>
                                
                            </div><br>
                        </form>
                        <?php  }?>
                        </div>
<?php 

$company_id= $_SESSION['company_id'] ;
$users_all = $connect->query("SELECT * FROM mst_role where id!=1 ORDER BY id ASC");
?>
 <div class="tab-pane" id="tab4default">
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
                                          
                                            <span class=""> <?php echo $row['name']?></span>
                                      </h4>
                                  </div>
                                  <div id="collapse<?php echo $row_count; ?>" class="panel-collapse collapse " role="tabpanel" aria-labelledby="heading<?php echo $row_count; ?>">
                                    <div class="panel-body">
                                        <table class="table">
                                            <thead><tr><th>Pages <i class="text-success">*Active</i>, <i class="text-danger">*Not Active</i></th><th>Accessibility Settings</th>
                                                <th><button type="button" class="btn btn-info btn-sm" title="Edit"><i class="fa fa-pencil" aria-hidden="true"  ></i></button></th>
                                                <th> <button type="button" class="btn btn-danger btn-sm" title="Delete" > <i class="fa fa-trash" aria-hidden="true" ></i></button></th>
                                                <th>  <button type="button" class="btn btn-success btn-sm" title="Print" > <i class="fa fa-print" aria-hidden="true"></i></button></th>
                                                <th> <button type="button" class="btn btn-primary btn-sm" title="Copy & save" ><i class="glyphicon glyphicon-copyright-mark" aria-hidden="true" ></i></button></th>
                                                <th> <button type="button" class="btn btn-warning btn-sm" title="Voucher" > <i class="fa fa-inr" aria-hidden="true" ></i></button></th></tr></thead>
                                            <?php 
                                            while ($rows = $sub_menu->fetch()) 
                                            { 
                                                $i++;
                                               
                                                $qu=$connect->prepare("SELECT * FROM menu_user WHERE menu_id=".$rows['submenu_id']." AND menu_roleid=".$row['id']);
                                                $qu->execute();
                                                $row2 = $qu->fetch(PDO::FETCH_BOTH);
                                                $color="";$display="";$display2="";
                                                 if($qu->rowCount() > 0) 
                                                {
                                                    $color="green";
                                                    $display="none";
                                                    $display2="block";
                                                    $button1 = $row2['button1'];
                                                    $button2 = $row2['button2'];
                                                    $button3 = $row2['button3'];
                                                    $button4 = $row2['button4'];
                                                    $button5 = $row2['button5'];

                                                }
                                                else
                                                {
                                                    $color="red";
                                                    $display="block";
                                                    $display2="none";
                                                    $button1 = 0;
                                                    $button2 = 0;
                                                    $button3 = 0;
                                                    $button4 = 0;
                                                    $button5 = 0;
                                                }
                                                ?>
                                            <tr><td id="color<?php echo $i; ?>" style="color: <?php echo $color; ?>"><?php echo $rows['submenu_name']; ?></td>
                                                <td>
                                                    
                                                    <input type="button" class="btn btn-danger btn-on-2 btn-sm" id="<?php echo 'labelg'.$i ?>" onclick="changetoRed(<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)" value="OFF" style="display: <?php echo $display; ?>;width: 50px">
                                                
                                                    <input type="button" class="btn btn-success btn-on-2 btn-sm" id="<?php echo 'labelr'.$i ?>" onclick="changetoGreen(<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)" value="ON" style="width: 50px;display: <?php echo $display2; ?>">
                                               
                                                </td>
                                                 <td>
                                                   
                                                    
<input type="checkbox"   title="Edit" <?php if($button1==2) { ?> disabled="true" <?php } else if($button1==0) { ?> value="1" <?php } else if($button1==1) { ?>  value="0" checked="checked" <?php } ?> onclick="changetobutton(1,this.value,<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)">
</td>
<td>
<input type="checkbox"   title="Delete" <?php if($button2==2) { ?> disabled="true" <?php } else if($button2==0) { ?> value="1" <?php } else if($button2==1) { ?>  value="0" checked="checked" <?php } ?> onclick="changetobutton(2,this.value,<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)">
</td>
<td>
<input type="checkbox"   title="Print" <?php if($button3==2) { ?> disabled="true" <?php } else if($button3==0) { ?> value="1" <?php } else if($button3==1) { ?>  value="0" checked="checked" <?php } ?> onclick="changetobutton(3,this.value,<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)">
</td>
<td>
<input type="checkbox"   title="Copy & Save" <?php if($button4==2) { ?> disabled="true" <?php } else if($button4==0) { ?> value="1" <?php } else if($button4==1) { ?>  value="0" checked="checked" <?php } ?> onclick="changetobutton(4,this.value,<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)">
</td>
<td>
<input type="checkbox"   title="Voucher" <?php if($button5==2) { ?> disabled="true" <?php } else if($button5==0) { ?> value="1" <?php } else if($button5==1) { ?>  value="0" checked="checked" <?php } ?> onclick="changetobutton(5,this.value,<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)">
                                                

                                                   <!--  <?php
                                                   

                                                if($rows['submenu_type']==2 AND $button1==0 AND ($rows['submenu_mainid']==6 OR $rows['submenu_mainid']==7  OR $rows['submenu_mainid']==8 OR $rows['submenu_mainid']==9 OR $rows['submenu_mainid']==10 OR $rows['submenu_mainid']==11 OR $rows['submenu_mainid']==12))
                                                {                                               
                                                ?>
                                                <input type="checkbox"  title="Edit" onclick="changetobutton(1,1,<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)">
                                                <?php 
                                                }
                                            else if($rows['submenu_type']==2 AND $button1==1 AND ($rows['submenu_mainid']==6 OR $rows['submenu_mainid']==7  OR $rows['submenu_mainid']==8 OR $rows['submenu_mainid']==9 OR $rows['submenu_mainid']==10 OR $rows['submenu_mainid']==11 OR $rows['submenu_mainid']==12))
                                                {                                               
                                                ?>
                                                     <input type="checkbox"  title="Edit" onclick="changetobutton(1,0,<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)" checked="true">
                                                     <?php
                                                 }
                                                ?>
                                                </td>      
                                                <td>
                                                    <?php

                                                if($rows['submenu_type']==2 AND $button2==0 AND ($rows['submenu_mainid']==6 OR $rows['submenu_mainid']==7  OR $rows['submenu_mainid']==8 OR $rows['submenu_mainid']==9 OR $rows['submenu_mainid']==10 OR $rows['submenu_mainid']==11 OR $rows['submenu_mainid']==12))
                                                {
                                                ?>
                                                <input type="checkbox"   title="Delete" onclick="changetobutton(2,1,<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)">
                                                 <?php
                                                 }
                                                 else if($rows['submenu_type']==2 AND $button2==1 AND ($rows['submenu_mainid']==6 OR $rows['submenu_mainid']==7  OR $rows['submenu_mainid']==8 OR $rows['submenu_mainid']==9 OR $rows['submenu_mainid']==10 OR $rows['submenu_mainid']==11 OR $rows['submenu_mainid']==12))
                                                 {
                                                 ?>
                                                    <input type="checkbox" class="btn btn-danger btn-sm" title="Delete" onclick="changetobutton(2,0,<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)" checked="true">
                                                     <?php
                                                 }
                                                 ?>
                                                </td>
                                                <td>
                                                    <?php

                                                if($rows['submenu_type']==2 AND $button3==0 AND ($rows['submenu_mainid']==8 OR $rows['submenu_mainid']==9 ))
                                                {
                                                ?>
                                              <input type="checkbox" title="Print" onclick="changetobutton(3,1,<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)">
                                                <?php 
                                                 }
                                                 else if($rows['submenu_type']==2 AND $button3==1 AND ($rows['submenu_mainid']==8 OR $rows['submenu_mainid']==9 ))
                                                 {
                                                 ?>
                                                    <input type="checkbox" title="Print" onclick="changetobutton(3,0,<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)" checked="true">
                                                     <?php 
                                                 }
                                                 ?>
                                                </td>
                                                <td>
                                                    <?php

                                                if($rows['submenu_type']==2 AND $button4==0 AND ( $rows['submenu_mainid']==8 OR $rows['submenu_mainid']==9 ))
                                                {
                                                ?>
                                                <input type="checkbox"  title="Copy & save" onclick="changetobutton(4,1,<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)">
                                                <?php 
                                                }
                                                else if($rows['submenu_type']==2 AND $button4==1 AND ( $rows['submenu_mainid']==8 OR $rows['submenu_mainid']==9))
                                                {
                                                ?>
                                                    <input type="checkbox" title="Copy & save" onclick="changetobutton(4,0,<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)" checked="true">
                                                    <?php 
                                                }
                                                ?>
                                                </td> 
                                                <td>
                                                    <?php

                                                if($rows['submenu_type']==2 AND $button5==0 AND  ( $rows['submenu_mainid']==8 OR $rows['submenu_mainid']==9 ))
                                                {
                                                ?>
                                                  <input type="checkbox" title="Voucher" onclick="changetobutton(5,1,<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)">
                                                  <?php 
                                              }
                                              else if($rows['submenu_type']==2 AND $button5==1 AND  ( $rows['submenu_mainid']==8 OR $rows['submenu_mainid']==9 ))
                                              {
                                              ?>
                                                     <input type="checkbox" title="Voucher" onclick="changetobutton(5,0,<?php echo $i; ?>,<?php echo $rows['submenu_id']; ?>,<?php echo $row['id']?>)" checked="true">
                                               
                                                <?php 
                                            }
                                        ?> --> </td>
                                                </tr>
                                                 <?php 
                                        

                                        } ?>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <?php  } ?>
                        </div> 
                        </div>
                        </div>


                        </div>
<!-- EntryN# Adjustment Tab -->
 <div class="tab-pane" id="tab5default">
      <h3 class="text-center">Customize EntryNo# (Sales & Purchase)</h3><hr width="50%">
     <?php 
    
$sidebar=$connect->query("SELECT * FROM  `sub_menu`  WHERE (submenu_mainid = 9 or submenu_mainid = 8) AND submenu_access!=0 ORDER BY submenu_id ASC");
?>
                           <table align="center">
                                    <?php
                                    while ($row_sidebar = $sidebar->fetch()) 

{ 
    $name = $row_sidebar['short_name'];
    $short_names=$connect->query("SELECT $name as entryno FROM  `branchfinsrno`  WHERE finid='$_SESSION[finid]'");
    $short_name = $short_names->fetch()
   
    ?>
<tr><th><br><h4><?php echo $row_sidebar['submenu_name']; ?><th><th><input type="text" id="<?php echo $name; ?>" class="form-control" value="<?php echo $short_name['entryno']; ?>"></h4></th><th><button onclick="changeEntry('<?php echo $name; ?>',<?php echo $short_name['entryno']; ?>)"><img src="tick.png" height="36x36"></button></th></tr>
<?php
}
 ?>
                               
 </table>                         
</div>
<div class="tab-pane" id="tab2default">
     <form action="set.php" method="POST" >
    <center> <select name="customize" id="customize" class="form-control" style="max-width: 30%" onchange="load_cust_item(this.value)">
      <option value="0">--- Select ---</option>
        <option value="1"> Transfer Party</option>
          <option value="2">Transfer Item</option>
      </select></center> 
    <hr width="50%">
  
                            <div class="row">
                               
                                <div class="col-md-3 col-md-offset-3"> From
                  <select class="form-control" name="ledger1"  id="ledger1" required="required" onchange="load_except(this.value)"> 
                   <option value= ""></option>                  
                </select>
                                </div>
                                <div class="col-md-3">
                                  To
                                    <select class="form-control" name="ledger2"  id="ledger2" required="required">
                                    </select>
                                </div>
                            
                            
                                <div class="col-md-1">
                                  <br>
                                    <input type="submit" name="transfer" class="btn btn-success" value="Transfer">
                                </div>
                                
                            </div><br>
                        </form>
    </div> </div>
</div>
</div>
</div> 
<!-- tab 2 -->
<script src="../assets/libs/jquery/dist/jquery.min.js"></script>
<script src="../assets/libs/perfect-scrollbar/dist/js/perfect-scrollbar.jquery.min.js"></script>

<script>if (window.navigator.product == "Gecko")
document.documentElement.removeAttribute("manifest");
</script>

<!-- ------- Actived User in chat box------------- -->
<?php include "../footer.php"; ?>

<!-- ------- End Actived User in chat box------------- -->
</body>
</html>
<script type="text/javascript">
  function load_cust_item(val)
  { 
      $.ajax({
                type:'POST',
                url:'load_customer.php',
                data: {val: val},
                success:function(data){
                $('#ledger1').html(data);    
                }
            });
  }
    function load_except(val)
  { 
    var customize = document.getElementById("customize").value;
      $.ajax({
                type:'POST',
                url:'load_except.php',
                data: {val: val, customize: customize},
                success:function(data){
                  console.log(data);
                $('#ledger2').html(data);    
                }
            });
  }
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
    function changeEntry(shortname,value) {
        var no = $('#'+shortname).val();
          
       $.ajax({
           url:'update_Entry.php',
           method:"POST",
           data:{shortname:shortname,no:no},
           success:function(data){
            console.log(data);
            if(data==1)
            {
                  alert("updated");
            }
          

        }
    }) 
    }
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
   function changetobutton(suffix,temp,value,submenu_id,user_id) 
    {
      
      //alert(temp);  
    $.ajax({
           url:'changetobutton.php',
           method:"POST",
           data:{submenu_id:submenu_id,user_id:user_id,temp:temp,suffix:suffix},
           success:function(data){
            console.log(data);

        }
    }) 
   }
</script>
</script>
