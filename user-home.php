<?php 
// include 'admin-slidebar.php'; 
 // include 'admin-chart.php';
?>
<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js" lang="en">
<!--<![endif]-->
<?php
    session_start();
    if(empty($_SESSION['username'])) {
   header('Location:login.php');
    }
    ?>
<?php
 session_start();
 include 'user-details.php';
 


?>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $_SESSION['company_name']; ?> - ERP Management System</title>
    <meta name="description" content="Sufee Admin - HTML5 Admin Template">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="apple-icon.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon.png">

    <link rel="stylesheet" href="vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendors/themify-icons/css/themify-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/selectFX/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="vendors/jqvmap/dist/jqvmap.min.css">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="assets2/css/style.css">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>

    <!-- Scripts -->
    <script src="vendors/jquery/dist/jquery.min.js"></script>
    <script src="vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="assets2/js/main.js"></script>
    <script src="vendors/jqvmap/dist/jquery.vmap.min.js"></script>
    <script src="vendors/jqvmap/examples/js/jquery.vmap.sampledata.js"></script>
    <script src="vendors/jqvmap/dist/maps/jquery.vmap.world.js"></script>
  <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>


  <!-- addde from the index page of user -->



         <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"> -->

         <style type="text/css">
           aside.left-panel {
            background: <?php echo $_SESSION['home_backcolor']; ?>;
        }
        .open aside.left-panel .navbar .navbar-nav li.menu-item-has-children .sub-menu {
            background-color: <?php echo $_SESSION['home_backcolor']; ?>;
        }
        .menutoggle {
            background: linear-gradient(to right,  <?php echo $_SESSION['home_color']; ?>  0%, <?php echo $_SESSION['home_backcolor']; ?>  100%);
        }

        #live-chat  {
            background: <?php echo $_SESSION['home_backcolor']; ?>;
        }
        .right-panel header.header {
            background: <?php echo $_SESSION['home_color']; ?>;
        }

    </style>

</head>

    <body ng-app="crudApp" ng-controller="crudController"style="font-size: 13px">

    <!-- Left Panel -->

    <aside id="left-panel" class="left-panel">
        <nav class="navbar navbar-expand-sm navbar-default">

            <div class="navbar-header">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-menu" aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa fa-bars"></i>
                </button>
                <a class="navbar-brand" href="#">AYJ SOFT</a>
                <a class="navbar-brand hidden" href="#">AYJ</a>
            </div>

            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li>
                        <a href=""> <i class="menu-icon fa fa-dashboard"></i>Dashboard </a>
                    </li>

                    <?php while ($row = $menubars->fetch()) 

                    { 
                        ?>
                        <h3 class="menu-title"><?php echo $row['submenu_name'];  ?></h3><!-- /.menu-title -->
                        <?php
                      
                        $submenu=$connect->query("SELECT * FROM `menu_user` LEFT JOIN `sub_menu` ON `menu_id` =`submenu_id` WHERE `submenu_mainid`= ".$row['submenu_id']."   AND `submenu_access` IN(1,2,3) AND submenu_type=1 AND menu_roleid=".$_SESSION['role_id']."  ORDER BY `submenu_id` ASC");
                        while ($row2 = $submenu->fetch()) 

                            { 
                                ?>
                               <li class="menu-item-has-children dropdown">
                                <?php if ($row2['submenu_link']=="#") 
                                { ?>
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon <?php echo $row2['submenu_icon'] ?>"></i><?php echo $row2['submenu_name']; ?></a>
                                    <ul class="sub-menu children dropdown-menu">
                                        <?php 
                                        $subtree=$connect->query("SELECT * FROM `menu_user` LEFt JOIN `sub_menu` ON `menu_id` =`submenu_id` WHERE `submenu_mainid`= ".$row2['submenu_id']." AND menu_roleid=".$_SESSION['role_id']."  AND `submenu_access` IN(1,2,3) AND submenu_type=2 ORDER BY `submenu_id` ASC ");
                                        while ($row3 = $subtree->fetch()) 

                                            { ?>
                                                <li><i class="menu-icon <?php echo $row3['submenu_icon'] ?>"></i><a target="_blank" href="<?php echo $row3['submenu_link']; ?>"><?php echo $row3['submenu_name']; ?></a></li>
                                            <?php } ?>
                                        </ul>
                                    <?php } ?>
                                </li>

                            <?php } } ?>

                        </ul>
                    </div>
        </nav>
    </aside><!-- /#left-panel -->

    <!-- Left Panel -->

    <!-- Right Panel -->

    <div id="right-panel" class="right-panel">

        <!-- Header-->
        <header id="header" class="header">

            <div class="header-menu">

                <div class="col-sm-5">
                    <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa fa-tasks"></i></a>
                    <div class="header-left">
                        <br>
                          <div class="col-sm-8 col-xs-8 col-md-2 col-lg-2"></div>

                <div class="col-sm-4 col-xs-4 col-md-2 col-lg-4"> 
                        <a href="https://ayjsoft.com/app_reg/?user=<?php echo $_SESSION['userid']; ?>" target="_blank" class="topmenu_hvr" style=" background: linear-gradient(to top,#73fa6e,#9bf013,#09a303) !important;text-decoration: none;  margin-top: -10px; width: 80%; height: 70%; font-size: 15px; float:left; color: #111; text-align: center; box-shadow: 5px 10px 8px #111 !important; border-radius: 8px;  margin-left: 50%;"><b>
                        Reg.List
                       </b></a></div>
                        <div class="col-sm-4 col-xs-4 col-md-2 col-lg-4"> 

                    <a href="https://erp.ayjsoft.com/job_card/" class=" topmenu_hvr" target="_blank" style=" background: linear-gradient(to top,#73fa6e,#9bf013,#09a303) !important;text-decoration: none; margin-left: 30%; margin-top: -10px; width: 100%; height: 70%; font-size: 15px; float:left; color: #111; text-align: center; box-shadow: 5px 10px 8px #111 !important; border-radius: 8px;"><b>
                          Job Card
                        </b></a>

                    </div>
                        <!-- <button class="search-trigger"><i class="fa fa-search"></i></button>
                        <div class="form-inline">
                            <form class="search-form">
                                <input class="form-control mr-sm-2" type="text" placeholder="Search ..." aria-label="Search">
                                <button class="search-close" type="submit"><i class="fa fa-close"></i></button>
                            </form>
                        </div> -->

                        <div class="dropdown for-notification">
                            <!-- <button class="btn btn-secondary dropdown-toggle" type="button" id="notification" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-bell"></i>
                                <span class="count bg-success">0</span>
                            </button> -->
                            <!-- <div class="dropdown-menu" aria-labelledby="notification">
                                <p class="red">You have 3 Notification</p>
                                <a class="dropdown-item media bg-flat-color-1" href="#">
                                <i class="fa fa-check"></i>
                                <p>Server #1 overloaded.</p>
                            </a>
                                <a class="dropdown-item media bg-flat-color-4" href="#">
                                <i class="fa fa-info"></i>
                                <p>Server #2 overloaded.</p>
                            </a>
                                <a class="dropdown-item media bg-flat-color-5" href="#">
                                <i class="fa fa-warning"></i>
                                <p>Server #3 overloaded.</p>
                            </a>
                            </div> -->
                        </div>

                        <div class="dropdown for-message">
                           <!--  <button class="btn btn-secondary dropdown-toggle" type="button"
                                id="message"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ti-email"></i>
                                <span class="count bg-success">0</span>
                            </button> -->
                           <!--  <div class="dropdown-menu" aria-labelledby="message">
                                <p class="red">You have 4 Mails</p>
                                <a class="dropdown-item media bg-flat-color-1" href="#">
                                <span class="photo media-left"><img alt="avatar" src="images/avatar/1.jpg"></span>
                                <span class="message media-body">
                                    <span class="name float-left">Jonathan Smith</span>
                                    <span class="time float-right">Just now</span>
                                        <p>Hello, this is an example msg</p>
                                </span>
                            </a>
                                <a class="dropdown-item media bg-flat-color-4" href="#">
                                <span class="photo media-left"><img alt="avatar" src="images/avatar/2.jpg"></span>
                                <span class="message media-body">
                                    <span class="name float-left">Jack Sanders</span>
                                    <span class="time float-right">5 minutes ago</span>
                                        <p>Lorem ipsum dolor sit amet, consectetur</p>
                                </span>
                            </a>
                                <a class="dropdown-item media bg-flat-color-5" href="#">
                                <span class="photo media-left"><img alt="avatar" src="images/avatar/3.jpg"></span>
                                <span class="message media-body">
                                    <span class="name float-left">Cheryl Wheeler</span>
                                    <span class="time float-right">10 minutes ago</span>
                                        <p>Hello, this is an example msg</p>
                                </span>
                            </a>
                                <a class="dropdown-item media bg-flat-color-3" href="#">
                                <span class="photo media-left"><img alt="avatar" src="images/avatar/4.jpg"></span>
                                <span class="message media-body">
                                    <span class="name float-left">Rachel Santos</span>
                                    <span class="time float-right">15 minutes ago</span>
                                        <p>Lorem ipsum dolor sit amet, consectetur</p>
                                </span>
                            </a>
                            </div> -->
                        </div>
                    </div>
                </div>

                <div class="col-sm-7">

                    <div class="user-area dropdown float-right">
                        <a href="#" class="dropdown-toggle text-white" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <i class="fa fa-user"></i>  <?php echo $_SESSION['username']; ?>
                          <i class="fa fa-caret-down"></i>
                        </a>

                        <div class="user-menu dropdown-menu">
                            <a class="nav-link" href="my_profile" target="_blank"><i class="fa fa-user"></i> My Profile</a>

                            <!-- <a class="nav-link" href="#"><i class="fa fa-user"></i> Notifications <span class="count">13</span></a> -->


                            <a class="nav-link" href="settings" target="_blank"><i class="fa fa-th"></i> Settings</a>

                            <a class="nav-link" href="logout.php"><i class="fa fa-power-off"></i> Logout</a>
                        </div>
                    </div>

                   

                    <div class="language-select dropdown" id="language-select">
                      <!--   <a class="dropdown-toggle text-white" href="#" data-toggle="dropdown"  id="language" aria-haspopup="true" aria-expanded="true">
                            <img src="assets/images/logos/<?php echo $_SESSION['logo']; ?>" style="height: 46px;margin-top: -15px">
                        </a> -->
                        
                    </div>

                    
                    

                </div>
            </div>

        </header><!-- /header -->
        <!-- Header-->




        

        <div class="breadcrumbs">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>Dashboard</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li class="active">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content mt-3">

            <div class="col-sm-12">
                <div class="alert  alert-success alert-dismissible show" role="alert" >
                    Welcome <?php echo $_SESSION['u_name']; ?> to IAPS ERP - Logged in to : <?php echo $_SESSION['c_name'] ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>


            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="card" style="height: 360px;">
                    <div class="card-body pb-0">
                        <div class="d-flex flex-wrap">
                                        <div>
                                            <h4 class="card-title font-weight-bold">Sales</h4>
                                        </div>
                                      
                                    </div>
                                            <div class=" flex-row align-items-center m-t-20">
                                                <div>
                                                    <span class="display-7"><i class="fa fa-inr"></i> <?php echo $cod ?></span>
                                                    <h6>By Cash</h6>
                                                </div>
                                                <?php   $clas="w3-red";
                                                        $width2="height:15px;width:10%";
                                                     
                                                            if ($cod>200000) 
                                                            {
                                                                $clas="w3-yellow";
                                                                $width2="height:15px;width:50%";
                                                            }
                                                            if ($cod>150000) 
                                                            {
                                                                $clas="w3-green";
                                                                $width2="height:15px;width:75%";
                                                            }
                                                            if ($cod<=100000) 
                                                            {
                                                                $clas="w3-red";
                                                                $width2="height:15px;width:10%";
                                                            }
                                                            if ($cod==0) 
                                                            {
                                                                $clas="w3-red";
                                                                $width2="height:15px;width:1%";
                                                            }
                                                        ?>
                                                <div class="ml-auto">
                                                     <div class="w3-light-grey">
                                                        <div class="<?php echo $clas  ?>" style="<?php echo $width2 ?>"></div>
                                                     </div><br>
                                                </div>
                                            </div>  

                                            <?php   $clas="w3-red";
                                                        $width2="height:15px;width:10%";
                                                     
                                                            if ($card>3000) 
                                                            {
                                                                $clas="w3-yellow";
                                                                $width2="height:15px;width:50%";
                                                            }
                                                            if ($card>8000) 
                                                            {
                                                                $clas="w3-green";
                                                                $width2="height:15px;width:75%";
                                                            }
                                                            if ($card<=3000) 
                                                            {
                                                                $clas="w3-red";
                                                                $width2="height:15px;width:10%";
                                                            }
                                                            if ($card==0) 
                                                            {
                                                                $clas="w3-red";
                                                                $width2="height:15px;width:1%";
                                                            }
                                                        ?>
                                            <div class=" flex-row align-items-center m-t-20">
                                                <div>
                                                    <span class="display-7"><i class="fa fa-inr"></i> <?php echo $card ?></span>
                                                    <h6>Others</h6>
                                                </div>
                                                <div class="ml-auto">
                                                     <div class="w3-light-grey">
                                                        <div class="<?php echo $clas  ?>" style="<?php echo $width2 ?>"></div>
                                                      </div>
                                                </div>
                                            </div><br>

                                            <?php   $clas="w3-green";
                                                        $width2="height:15px;width:10%";
                                                     
                                                            if ($due_amount>2000) 
                                                            {
                                                                $clas="w3-yellow";
                                                                $width2="height:15px;width:50%";
                                                            }
                                                            if ($due_amount>4000) 
                                                            {
                                                                $clas="w3-red";
                                                                $width2="height:15px;width:50%";
                                                            }
                                                            if ($due_amount==0) 
                                                            {
                                                                $clas="w3-green";
                                                                $width2="height:15px;width:1%";
                                                            }
                                                        ?>
                                            
                                            <div class=" flex-row align-items-center m-t-20">
                                                <div>
                                                    <span class="display-7"><i class="fa fa-inr"></i> <?php echo $due_amount ?></span>
                                                    <h6>Over Due</h6>
                                                </div>
                                                <div class="ml-auto">
                                                     <div class="w3-light-grey">
                                                        <div class="<?php echo $clas  ?>" style="<?php echo $width2 ?>"></div>
                                                      </div>
                                                </div>
                                            </div><br>

                                            <?php   $clas="w3-red";
                                                        $width2="height:15px;width:10%";
                                                     
                                                            if ($today_amount>3000) 
                                                            {
                                                                $clas="w3-yellow";
                                                                $width2="height:15px;width:50%";
                                                            }
                                                            if ($today_amount>8000) 
                                                            {
                                                                $clas="w3-green";
                                                                $width2="height:15px;width:75%";
                                                            }
                                                            if ($today_amount<=3000) 
                                                            {
                                                                $clas="w3-red";
                                                                $width2="height:15px;width:10%";
                                                            }
                                                            if ($today_amount==0) 
                                                            {
                                                                $clas="w3-red";
                                                                $width2="height:15px;width:1%";
                                                            }
                                                        ?>
                                            <div class=" flex-row align-items-center m-t-20">
                                                <div>
                                                    <span class="display-7"><i class="fas fa-rupee-sign"></i> <?php echo $today_amount ?></span>
                                                    <h6>Today's Sales</h6>
                                                </div>
                                                <div class="ml-auto">
                                                     <div class="w3-light-grey">
                                                        <div class="<?php echo $clas  ?>" style="<?php echo $width2 ?>"></div>
                                                      </div>
                                                </div>
                                            </div>
                    </div>

                </div>
            </div>


            <!--  Card 2 -->
             
            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="card" style="height: 360px;overflow-y: scroll;">
                    <div class="card-body pb-0">
                        <div class="d-flex flex-wrap">
                                        <div>
                                            <h4 class="card-title font-weight-bold">Reminders</h4>
                                        </div>
                                        <div class="ml-auto align-self-center">
                                            <ul class="list-inline h6 dl m-r-10">
                                                <li class="text-success"><i class="fa fa-circle"></i> Active</li>
                                                <li class="text-warning"><i class="fa fa-circle"></i> followup</li>
                                                <li class="text-danger text-accent-4"><i class="fa fa-circle"></i> Closed</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="left-align">
                                        <div class="row">
                                            <div class="col-md-12">
                                              
                                                  <table class="table table-responsive">
                                                    <thead><tr><!-- <th>Added Date</th> --><th>Reminder</th><th>Date</th><th>Enq From</th></tr></thead>
                                                    <?php 
                                                    $ico_clr="";
                                                     foreach($reminders_data as $item) 
                                                        {
                                                            if ($item['rstatus']==3) 
                                                            {
                                                                $ico_clr="text-success";
                                                            }
                                                            else 
                                                            {
                                                               $ico_clr="text-danger";
                                                            }
                                                            
                                                        ?>
                                                      
                                                      <tr class="bdr">
                                                        <!-- <td class="font-12"><?php echo $item['rdt']; ?></td> -->
                                                        <td  class="font-12"><i class="fa fa-circle <?php echo $ico_clr ?>" style="font-size: 9px"></i> <?php echo $item['reminder']; ?></td>
                                                        <td  class="font-12"><?php echo $item['fdt']; ?></td>
                                                        <td  class="font-12"><?php echo $item['remfrom']; ?></td>
                                                        
                                                      </tr>
                                                      
                                                     
                                                     <?php } ?>

                                                     

                                                    

                                                     
                                                  </table>
                                                  
                                                  
                                            </div>
                                        </div>
                                        
                                        
                                    </div>
                    </div>

                </div>
            </div>
            
         

            <!--  Card 5 -->

             <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="card .scrollbar-default" style="height: 300px;">
                    <div class="card-body pb-0">
                        <div class="d-flex flex-wrap">
                                        <div>
                                            <h4 class="card-title font-weight-bold">Sales By Branch</h4>
                                        </div>
                                        
                                    </div>
                                    <div class="left-align">
                                        <div class="row">
                                            <div class="col-md-12">
                                              
                                                  <table class="table">

                                                      <?php 
                                                     foreach($new_array as $item) 
                                                        {
                                                            $clas="w3-red";
                                                            $width="height:15px;width:10%";
                                                            
                                                            if ($item['amount']>100000) 
                                                            {
                                                                $clas="w3-yellow";
                                                                $width="height:15px;width:50%";
                                                            }
                                                            if ($item['amount']>1500000) 
                                                            {
                                                                $clas="w3-green";
                                                                $width="height:15px;width:80%";
                                                            }
                                                            if ($item['amount']==0) 
                                                            {
                                                                $clas="w3-red";
                                                                $width="height:15px;width:1%";
                                                            }
                                                        
                                                        ?>
                                                      <tr class="bdr">
                                                        <td><?php echo $item['name']; ?></td><td> </td>
                                                      </tr>
                                                      <tr class="bdr">
                                                        <td>Sales</td>
                                                        <td><i class="fas fa-rupee-sign text-black"></i> <?php echo $item['amount']; ?>
                                                        </td>
                                                        <td style="width: 50%">
                                                         <div class="ml-auto">
                                                            <div class="w3-light-grey">
                                                              <div class="<?php echo $clas; ?>" style="<?php echo $width; ?>"></div>
                                                            </div>
                                                         </div>
                                                        </td>
                                                      </tr>
                                                      <tr class="bdr">
                                                        <td>Purchase</td>
                                                        <td><i class="fas fa-rupee-sign text-black"></i> 0
                                                        </td>
                                                        <td style="width: 50%">
                                                         <div class="ml-auto">
                                                            <div class="w3-light-grey">
                                                              <div class="w3-red" style="height:15px;width:1%"></div>
                                                            </div>
                                                         </div>
                                                        </td>
                                                      </tr>
                                                     
                                                     <?php } ?>

                                                     
                                                  </table>
                                                  <a href="">View More</a>
                                                  
                                            </div>
                                        </div>
                                        
                                        
                                    </div>
                    </div>

                </div>
            </div>



            <!--  Card 6 -->
              <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="card" style="height: 300px;overflow-y: scroll;">
                    <div class="card-body pb-0">
                        <div class="d-flex flex-wrap">
                                        <div>
                                            <h4 class="card-title font-weight-bold">Most Sold</h4>
                                        </div>
                                        
                                    </div>
                                            <div class="leftft-align">
                                        <div class="row">
                                            <div class="col-md-12">
                                              
                                                  <table class="table">

                                                    <?php $clas="w3-red";
                                                        $width="height:15px;width:10%";
                                                     foreach($most_selled as $item) 
                                                        {
                                                            if ($item['most_qty']>5) 
                                                            {
                                                                $clas="w3-yellow";
                                                                $width="height:15px;width:50%";
                                                            }
                                                            if ($item['most_qty']>30) 
                                                            {
                                                                $clas="w3-green";
                                                                $width="height:15px;width:50%";
                                                            }
                                                            if ($item['most_qty']==0) 
                                                            {
                                                                $clas="w3-red";
                                                                $width="height:15px;width:1%";
                                                            }
                                                        ?>
                                                      <tr class="bdr">
                                                        <td><b><?php echo $item['branch']; ?></b></td><td> </td>
                                                      </tr>
                                                      <tr class="bdr">
                                                       
                                                        <td> <?php echo $item['p_name']; ?> </td>
                                                        <td style="width: 50%">
                                                         <div class="ml-auto">Quantity
                                                            <?php echo $item['most_qty']; ?><br>
                                                            <div class="w3-light-grey">
                                                              <div class="<?php echo $clas; ?>" style="<?php echo $width; ?>"></div>
                                                            </div>
                                                         </div>
                                                        </td>
                                                      </tr>
                                                      
                                                     
                                                     <?php } ?>

                                                     
                                                  </table>
                                                  <a href="">View More</a>
                                                  
                                            </div>
                                        </div>
                                        
                                        
                                    </div>
                    </div>

                </div>
            </div>

   <!--  Card 3 -->
            <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6" >
                <div class="card" style="height: 360px;">
                    <div class="card-body pb-0">
                        <div class="d-flex flex-wrap">
                                        <div>
                                            <!-- <h4 class="card-title font-weight-bold">Financial Year</h4> -->
                                            <h4 class="card-title font-weight-bold">Sales</h4>
                                        </div>
                                        
                                    </div>
                                     <div id="chart_div" style="width:100% ;height: 80%"></div>
                                           
                    </div>

                </div>
            </div>
             
            <!--  Card 4 -->

             <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="card" style="height: 360px;">
                    <div class="card-body pb-0">
                        <div class="d-flex flex-wrap">
                                        <div>
                                            <h4 class="card-title font-weight-bold">Expenses</h4>
                                        </div>
                                       
                                    </div>
                                     <div id="donutchart"  style="width:100% ;height: 80%" id="donut_chart"></div>
                                            
                    </div>

                </div>
            </div>
           

        <footer class="text-center"><br> <strong> &copy; <a href="http://ayjsoft.com/" class="text-danger"> Anikayaj Software Solutions Pvt Ltd</a> <?php echo date('Y') ?> All &reg; Reserved. </strong></footer>

        </div> <!-- .content -->
    </div><!-- /#right-panel -->


  
     <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

  <script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en',defaultLanguage: 'en',}, 'google_translate_element');
}
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

  <script type="text/javascript">
    $(document).ready(function(){
        $("#branches").change(function(){
            var Branch_id = $(this).children("option:selected").val();

            $.ajax({
                url:'admin-chart.php',
                method:"POST",
                data:{Branch_id: Branch_id,action:'changeBranch'},
                success:function(data)
                {
                    // console.log(data);
                    location.reload();
                }
            }) 
        });
    });
</script>

    <script type="text/javascript">

    $.ajax({
       url:'admin-chart.php',
       method:"POST",
       data:{action: 'lineChart'},
       success:function(data){
           var obj1 = JSON.parse(data);
           // console.log(obj1);
           google.charts.load('current', {packages: ['corechart', 'line']});
           google.charts.setOnLoadCallback(drawBasic);

           function drawBasic() {

               var data = new google.visualization.DataTable();
            data.addColumn('string', 'Branch');
            data.addColumn('number', '');
            
            data.addRows(obj1);
               
            // Set chart options
            var options = {
               hAxis: {
                  title: 'Branch',
                  
               },
               
               vAxis: {
                  title: 'Sales',
                  
               }, 
               
               'width':'100%',
               'height':'100%'   
            };

          var chart = new google.visualization.LineChart(document.getElementById('chart_div'));

          chart.draw(data, options);
      }
  }
        }) // --------- ajax end -----
  </script>
   <script type="text/javascript">
    
                  $.ajax({
                 url:'admin-chart.php',
                    method:"POST",
                    data:{action: 'donut'},
                    success:function(data){
                     var obj = JSON.parse(data);
                     
                    // -------------- pie chart -----------
                      google.charts.load("current", {packages:["corechart"]});
                      google.charts.setOnLoadCallback(drawChart);
                      function drawChart() {
                        var data = google.visualization.arrayToDataTable(obj);

                            var options = {
                              pieHole: 0.6,
                              chartArea: {
                              left:0,
                              top: 5,
                              height: "100%",
                              width: "100%"
                            },
                            colors: ['#c10808', 'orange', 'red', '#79167f', '#0861cc']
                            };

                        var chart = new google.visualization.PieChart(document.getElementById('donutchart'));
                        chart.draw(data, options);
                    }
                  
                 }
                }) // --------- ajax end -----
   

     
    </script>
</body>

</html>
