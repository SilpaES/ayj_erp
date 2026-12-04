<?php
session_start();
if(!isset($_SESSION['username'])) 
{
    header('Location:login.php');
    
}
include('config/database_connection.php');
include 'admin-details.php';
// include 'admin-chart.php';
?>
<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>ERP Management System</title>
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
     <link rel="manifest" href="assets/home-screen/manifest.json">

    <!-- Scripts -->
    <script src="vendors/jquery/dist/jquery.min.js"></script> 
    <script src="vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="assets2/js/main.js"></script>
    <script src="vendors/jqvmap/dist/jquery.vmap.min.js"></script>
    <script src="vendors/jqvmap/examples/js/jquery.vmap.sampledata.js"></script>
    <script src="vendors/jqvmap/dist/maps/jquery.vmap.world.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

 <script type="text/javascript" src="https://www.google.com/jsapi"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <style type="text/css">
.header {
    background: #1f2937;   /* dark gray */
    color: #ffffff;
}
.header .btn {
    background: #2563eb;   /* blue */
    border-radius: 6px;
}

#customers {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #04AA6D;
  color: white;
}

/* The Modal (background) */
.modal {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: 100px; /* Location of the box */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content */
.modal-content {
  background-color: #fefefe;
  margin: auto;
  padding: 20px;
  border: 1px solid #888;
  width: 80%;
}

/* The Close Button */
.close {
  color: #aaaaaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close:hover,
.close:focus {
  color: #000;
  text-decoration: none;
  cursor: pointer;
}

.button {
position: absolute;
text-decoration: none;
background-color: rgb(0,0,0);
font-family: ‘Trebuchet MS’, ‘Lucida Sans Unicode’, ‘Lucida Grande’, ‘Lucida Sans’, Arial, sans-serif;
font-weight: bold;
font-size: 40px;
display: block;
padding: 4px;
border-radius: 10px;
-webkit-border-radius: 10px;
-moz-border-radius: 10px;
box-shadow: 0px 10px 0px #1672b5, 0px 10px 30px #1672b5;
-webkit-box-shadow: 0px 10px 0px #1672b5, 0px 10px 30px #1672b5;
-moz-box-shadow: 0px 10px 0px #1672b5, 0px 10px 30px #1672b5;
text-align: center;
transition: all .2s ease;
-webkit-transition: all .2s ease;
-moz-transition: all .2s ease;
-ms-transition: all .2s ease;
-o-transition: all .2s ease;
}
.button1 {
position: absolute;
text-decoration: none;
background-color: rgb(0,0,0);
font-family: ‘Trebuchet MS’, ‘Lucida Sans Unicode’, ‘Lucida Grande’, ‘Lucida Sans’, Arial, sans-serif;
font-weight: bold;
font-size: 40px;
display: block;
padding: 4px;
border-radius: 10px;
-webkit-border-radius: 10px;
-moz-border-radius: 10px;
box-shadow: 0px 10px 0px #1672b5, 0px 10px 30px #1672b5;
-webkit-box-shadow: 0px 10px 0px #1672b5, 0px 10px 30px #1672b5;
-moz-box-shadow: 0px 10px 0px #1672b5, 0px 10px 30px #1672b5;
text-align: center;
transition: all .2s ease;
-webkit-transition: all .2s ease;
-moz-transition: all .2s ease;
-ms-transition: all .2s ease;
-o-transition: all .2s ease;
}
.button:active{
position: relative;
top: 6px;
-webkit-box-shadow: 0px 3px 0px #095e9c, 0px 9px 25px #095e9c;
-moz-box-shadow: 0px 3px 0px #095e9c, 0px 9px 25px #095e9c;
box-shadow: 0px 3px 0px #095e9c, 0px 9px 25px #095e9c;
}
.button:hover {
text-shadow: 3px 3px #000000;
text-decoration-color:  #000000;
}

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
         .main_menu
        {

              background: linear-gradient(to top,#fff,#828281,#fff);
              width: 85%;
              height: 7%;
              color: #111;
              font-style: bold;
              font-size: 120%;
              font-weight: 20px;
              box-shadow: 5px 10px 8px #111 !important;
              /*border: 4px solid #111 !important;*/
              
        }
        .main_menu:hover
        {
              font-size: 130%;
              zoom : 110%;
              box-shadow: 5px 10px 8px #111 !important;

        }
        @media screen and (max-width: 1200px) 
        {
            .main_menu
            {
                zoom : 80%;
            }
            .main_menu:hover
            {
                zoom : 85%;
            }
            .menu_name
            {
                font-size: 90%;
            }
        
        }
        @media screen and (max-width: 50px) 
        {
            .main_menu
            {
                zoom : 80%;
            }
            .main_menu:hover
            {
                zoom : 85%;
            }
                .menu_name
            {
                font-size: 90%;
            }
        }
        .border{
            border-radius: 35px;
        }
        .sub_menuhvr:hover
        {
            zoom:105%;
        }
        .sub_menuhvr:active
        {
            zoom:90%;
        }
        .top_menu
        {
            background: linear-gradient(to top,#73fa6e,#9bf013,#09a303);
            width: 80%;
            height: 20%;
        }
        .topmenu_hvr:hover
        {
            font-size: 18px !important;
        }
        .topmenu_hvr:active
        {
            font-size: 12px !important;
        }
    </style>

  <!-- addde from the index page of user -->



         <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"> -->

</head>


<body ng-app="crudApp" ng-controller="crudController" style="font-size: 13px" >

    <!-- Left Panel -->
    <aside id="left-panel" class="left-panel">
        <nav class="navbar navbar-expand-sm navbar-default">

            <div class="navbar-header">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-menu" aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa fa-bars"></i>
                </button>
                <?php
        $yr_select=$connect->query("SELECT CONCAT(year(from_date),'-',right(year(to_date),2)) as eno from fin_yr where id='".$_SESSION['finid']."'");
                $row_yr = $yr_select->fetch();
                ?>
                                       
                <a class="navbar-brand" href="financial_year">   <?php echo $_SESSION['c_name'] ?>
                    <font size="4px" style="margin-left: -25%"><br><?php echo "[".$row_yr['eno']."]"; ?></a></font>
                <a class="navbar-brand hidden" href="#">   <?php echo $_SESSION['c_name'] ?></a>
            </div>

            <div id="main-menu" class="main-menu collapse navbar-collapse" style="line-height: 0.5px !important;">
                <ul class="nav navbar-nav">
                   <!--  <li>
                  <a href=""><button class="main_menu border"> <i style='font-size:17px; background-color:white; border-radius:50%; width:35px;height: 31px;margin-top: 0px;padding-top: 7px; text-align:center;background: linear-gradient(to top,#9bf013,#09a303);color: #fff;border:1px solid #111;' class="menu-icon fa fa-dashboard" ></i><b>Dashboard</b></button></a>
                    </li> -->

                    <?php while ($row = $menubars->fetch()) 

                    { 
                        ?>
                        <!-- <h3 class="menu-title"><?php echo $row['submenu_name'];  ?></h3><!-- /.menu-title --> -->
                        <?php 
                        $submenu=$connect->query("SELECT * FROM  `sub_menu` WHERE `submenu_mainid`= ".$row['submenu_id']."  AND `submenu_access` IN(1,2,3) AND submenu_type=1 ORDER BY `ord` ASC");
                        while ($row2 = $submenu->fetch()) 

                            { ?>
                               <li class="menu-item-has-children dropdown">
                                <?php if ($row2['submenu_link']=="#") 
                                { ?>
                                    <a href="#" class="dropdown-toggle " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-weight: 50%;"> <i style='font-size:17px; background-color:white; border-radius:50%; width:35px;height: 31px;margin-top: 0px;padding-top: 7px; text-align:center;background: linear-gradient(to top,#9bf013,#09a303);color: #fff;border:1px solid #111;' class="menu-icon <?php echo $row2['submenu_icon'] ?>"></i><b> <?php echo $row2['submenu_name']; ?></b></a>
                                    <ul class="sub-menu children dropdown-menu">
                                        <?php 

                                        if($_SESSION['role_id']!=1)
                                        {
                                        $subtree=$connect->query("SELECT * FROM `menu_user` LEFt JOIN `sub_menu` ON `menu_id` =`submenu_id` WHERE `submenu_mainid`= ".$row2['submenu_id']." AND menu_roleid=".$_SESSION['role_id']."  AND `submenu_access` IN(1,2,3) AND submenu_type=2 ORDER BY `ord` ASC ");
                                       }
                                       else
                                       {
$subtree=$connect->query("SELECT * FROM  `sub_menu`  WHERE `submenu_mainid`= ".$row2['submenu_id']."   AND `submenu_access` IN(1,2,3) AND submenu_type=2 ORDER BY `ord` ASC ");
                                       }
                                        while ($row3 = $subtree->fetch()) 

                                            { ?>
                                                <li class="sub_menuhvr"><i style='font-size:17px; background-color:white; border-radius:50%; width:35px;height: 29px;margin-top: -3%;padding-top: 7px; text-align:center;background: linear-gradient(to top,#828281,#fff,#828281);color: #111;border:1px solid #111;' class="menu-icon <?php echo $row3['submenu_icon'] ?>"></i><a target="_self" href="<?php echo $row3['submenu_link']; ?>" class="mousehv">&nbsp;&nbsp;&nbsp; <?php echo $row3['submenu_name']; ?></a></li>
                                            <?php 
                                            } ?>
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
 <div class="row">
          
               
 
                <div class="col-sm-1 col-xs-1 col-md-1 col-lg-1">
                    <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa fa-tasks"></i></a>
                    <div class="header-left">
                     
                        <div class="dropdown for-notification">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="notification" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-bell"></i>
                                <span class="count bg-success">
                                  <?php 
                                  // start date of the current month 
                                  $search_from = date('Y-m-01',strtotime(date('d-m-Y')));
                                  //End date of the current month
                                  //$search_to =  date('Y-m-t',strtotime(date('Y-m-d')));
                                  
                                  $reminders=$connect->query("SELECT * FROM remindr  WHERE rstatus!=3 AND rdt>='$search_from' AND brid='$branch' ORDER BY fdt ASC");
                                  $count = $reminders->rowCount();
                                  echo $count; ?></span>
                            </button>
                            
                        </div>

                        <div class="dropdown for-message">
                         
                        </div>
                    </div>
                </div> 
                

                <div class="col-sm-2 col-xs-2 col-md-2 col-lg-2"> 
    
                       
    <a href="https://ayjsoft.com/app_reg/?user=<?php echo $_SESSION['userid']; ?>" target="_blank" class="topmenu_hvr" style=" background: linear-gradient(to top,#73fa6e,#9bf013,#09a303) !important;text-decoration: none;  margin-top: -10px; width: 80%; height: 70%; font-size: 15px; float:left; color: #111; text-align: center; box-shadow: 5px 10px 8px #111 !important; border-radius: 8px;  margin-left: 50%;"><b>
                        Reg.List
                       </b></a>
                      
                   </div>
                     <div class="col-sm-2 col-xs-2 col-md-2 col-lg-2"> 
                        <!-- https://shop.iapsit.com/administrator/Admin -->
                         <?php
if($_SESSION['role_id']==1 OR $_SESSION['role_id']==2)
                       {
                       ?>
                        <!--    <a href="https://ayjsoft.com/iapsit/" class=" topmenu_hvr" target="_blank" style=" background: linear-gradient(to top,#73fa6e,#9bf013,#09a303) !important;text-decoration: none; margin-left: 30%; margin-top: -10px; width: 100%; height: 70%; font-size: 15px; float:left; color: #111; text-align: center; box-shadow: 5px 10px 8px #111 !important; border-radius: 8px;"><b>-->
                        <!--   E-Commerce-->
                        <!--</b></a>-->
                        <a href="https://erp.ayjsoft.com/job_card/" class=" topmenu_hvr" target="_blank" style=" background: linear-gradient(to top,#73fa6e,#9bf013,#09a303) !important;text-decoration: none; margin-left: 30%; margin-top: -10px; width: 100%; height: 70%; font-size: 15px; float:left; color: #111; text-align: center; box-shadow: 5px 10px 8px #111 !important; border-radius: 8px;"><b>
                          Job Card
                        </b></a>
                        <?php
                      }
                      ?>
                    </div>
                      <div class="col-sm-2 col-xs-2 col-md-2 col-lg-2"> 
           <?php
if($_SESSION['role_id']==1 OR $_SESSION['role_id']==2)
                       {
                       ?>
                          <a href="https://payroll.ayjsoft.com/" class="topmenu_hvr"  target="_blank" style=" background: linear-gradient(to top,#73fa6e,#9bf013,#09a303) !important;text-decoration: none; margin-top: -10px; margin-left: 35%; width: 80%; height: 70%; font-size: 15px; float:left; color: #111; text-align: center; box-shadow: 5px 10px 8px #111 !important; border-radius: 8px;"><b>
                           Payroll
                        </b></a>   <?php } ?></div>
                         <div class="col-sm-2 col-xs-2 col-md-2 col-lg-2">
                 
                 </div>
                    
                        <div class="col-sm-3 col-xs-3 col-md-3 col-lg-3" style="margin-top:-10px">
                    <div class="user-area dropdown float-right">
                        <a href="#" class="dropdown-toggle text-white" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <img src="uploads/<?php echo $_SESSION['photo'] ?>" style="height: 30px; border-radius: 15px;">
                           <font size="+1"> <?php echo $_SESSION['username']; ?></font>
                          <i class="fa fa-caret-down"></i>
                        </a>
         
                        <div class="user-menu dropdown-menu">
 <a class="nav-link" href="my_profile"  target="_blank"><i class="fa fa-user"></i> My Profile </a>
                                         <?php
 if($_SESSION['role_id']==1 OR $_SESSION['role_id']==2)
                       {
                       ?>

                            <a class="nav-link" href="settings" target="_blank"><i class="fa fa-cog"></i> Settings</a>
<?php
                  }
                    ?>

                            <a class="nav-link" href="logout.php"><i class="fa fa-power-off"></i> Logout</a>
                        </div>
                    </div>

                    
                    <div class="language-select dropdown" id="language-select">
                        <a class="dropdown-toggle text-white" href="#" data-toggle="dropdown"  id="language" aria-haspopup="true" aria-expanded="true">
                          <font size="3px">    <i class="fa fa-bank"></i>
                            
                            <?php echo $_SESSION['c_name'] ?></font>
                        </a>
                        
                    </div></div></div>


        </header><!-- /header -->
        <!-- Header-->




        

        <div class="breadcrumbs">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1 style="font-style: italic; color: green;"><b>Dashboard</h1>

                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                       <?php
                       if($_SESSION['role_id']==1)
                       {
                       ?>
                        <ol class="breadcrumb text-right">
                            <li class="active"><img src="uploads/pay_approval.png" width="40px" height="40px" title="Waiting for Approval" id="myBtn"></li>
                            <span class="count  bg-danger" style="border-radius: 50%; height: 1%; margin-left: -14%; color:white">
                                  <?php 
                                  // start date of the current month 
                                 if ( date('m') > 3 ) {
                                    $year = date('Y');
                                    }
                                    else {
                                    $year = date('Y')-1;
                                    }
                                    $finyr= $year."-04-01";
                                   $search_from = date($finyr,strtotime(date('d-m-Y')));
                               
                                  
                                  $reminders=$connect->query("SELECT * FROM cpo  WHERE payment_status=0 AND edt>='$search_from' AND brid='$branch' ORDER BY edt DESC");
                                  $count = $reminders->rowCount();
                                  echo $count; ?></span>
                        </ol>
                        <?php
                      }
                      ?>
                    </div>
                </div>
            </div>
        </div>

       <div class="content">

            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                 <?php 
               include("chart/index.php");
               ?>
               
              
            
            
            <!--  Card 4 -->

            
             <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6" >
                <div class="card" style="height: 360px;">
                    <div class="card-body pb-0">
                        <div class="d-flex flex-wrap">
                                        <div>
 
                                           
                                        </div>
                                        
                                    </div>
                                    <div id="donutchart" style="width:100% ;height:100%"></div>
                                           
                    </div>

                </div>
            </div>

<!--   card starts -------------->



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
                                                     
                                                            if ($cod>3000) 
                                                            {
                                                                $clas="w3-yellow";
                                                                $width2="height:15px;width:50%";
                                                            }
                                                            if ($cod>5000) 
                                                            {
                                                                $clas="w3-green";
                                                                $width2="height:15px;width:70%";
                                                            }
                                                            if ($cod<=3000) 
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
                                                                $width2="height:15px;width:15%";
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
                                                    <h6>Today Sales</h6>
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

<!----------------------->




            
            <!--  Card 5 -->

             <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6" >
                <div class="card" style="height: 360px;">
                    <div class="card-body pb-0">
                        <div class="d-flex flex-wrap">
                                        <div>
 
                                           
                                        </div>
                                        
                                    </div>
                                    <div id="chart_div" style="width:100% ;height:100%"></div>
                                           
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
                                                    <thead><tr><th>Reminder</th><th width="25%">Date</th><th>Enq From</th></tr></thead>
                                                    <?php 
                                                    $ico_clr="";
                                                     if(!empty($reminders_data))
                                                     foreach($reminders_data as $item) 
                                                        {

                                                            if ($item['rstatus']==1) 
                                                            {
                                                                $ico_clr="text-success";
                                                            }
                                                            else if ($item['rstatus']==2) 
                                                            {
                                                                $ico_clr="text-warning";
                                                            }
                                                            else 
                                                            {
                                                               $ico_clr="text-danger";
                                                            }
                                                    ?>
                                                     <tr class="bdr">
                                                        <td  class="font-12"><i class="fa fa-circle <?php echo $ico_clr ?>" style="font-size: 9px"></i> <?php echo $item['reminder']; ?></td>
                                                        <td  class="font-12"><?php echo date('d-m-Y',strtotime($item['rdt'])); ?></td>
                                                        <td  class="font-12"><?php echo $item['remfrom']; ?></td>
                                                        
                                                      </tr>
                                                        
                                                      <?php
                                                        }
                                                        
                                                         if(empty($reminders_data))
                                                            {
                                                                ?>
                                                                  <tr class="bdr"><td colspan="3"><?php echo "No Reminders" ?></td></tr>
                                                                <?php
                                                            }
                                                     ?>
                                                  </table>
                                                  
                                                  
                                            </div>
                                        </div>
                                        
                                        
                                    </div>
                    </div>

                </div>
            </div>

           

           

         <footer class="text-center"><br> © <a href="https://ayjsoft.com/" class="text-danger">Anikayaj Software Solutions Pvt Ltd.</a>  <?php echo date('Y') ?>. All  ® Reserved</footer>

        </div> <!-- .content -->
    </div><!-- /#right-panel -->

    <!-- Right Panel -->

  <!-- payment approval popup -->

  <div id="myModal" class="modal">

  <!-- Modal content -->
  <div class="modal-content">
    <span class="close" style="text-align: right" id="closed">&times;</span>
<table id="customers" class="display">
  <thead>
    <tr>
      <th>Date</th>
      <th>Customer</th>
      <th>Paymode</th>
      <th>Amount</th>
      <th>Payment</th>
    </tr>
  </thead>
  <tbody>
   <?php 
    if (date('m') > 3) {
        $year = date('Y');
    } else {
        $year = date('Y') - 1;
    }
    $finyr= $year."-04-01";
    $search_from = date($finyr, strtotime(date('d-m-Y')));

    $cpo=$connect->query("SELECT c.id,c.edt,c.acid,c.netamt,c.payment_status,a.name,a.address,r.chkno, genopt.gcap as paymode 
                          FROM cpo c 
                          LEFT JOIN accledger a ON c.acid=a.lid 
                          LEFT JOIN rcppay r ON c.rcppayid=r.Id 
                          LEFT JOIN genopt ON r.paymode=genopt.id 
                          WHERE rcppayid=0 AND payment_status=0 AND edt>='$search_from' AND c.brid='$branch' 
                          ORDER BY edt DESC");

    while ($result = $cpo->fetch()) { ?>
      <tr>
        <td><?php echo date('d-m-Y',strtotime($result['edt'])) ?></td>
        <td>
          <?php 
            if($result['address']!='') {
              echo $result['name']." (". $result['address'].") <font color='red'>".$result['chkno']; 
            } else {
              echo $result['name']." <font color='red'>".$result['chkno']; 
            }
          ?>
        </td>
        <td><?php echo $result['paymode']; ?></td>
        <td><?php echo $result['netamt']; ?></td>
        <td>
          <?php 
            if($result['payment_status'] == 0) {
                $display="block"; $display2="none";
            } else {
                $display="none"; $display2="block";
            }
          ?>
          <input type="button" class="btn btn-danger btn-sm" 
                 id="<?php echo 'labelg'.$result['id'] ?>" 
                 onclick="changetoRed(1,<?php echo $result['id']; ?>)" 
                 value="Pending" 
                 style="display: <?php echo $display; ?>;width: 80px; border-radius:15px">
          
          <input type="button" class="btn btn-success btn-sm" 
                 id="<?php echo 'labelr'.$result['id'] ?>" 
                 onclick="changetoGreen(0,<?php echo $result['id']; ?>)" 
                 value="Approved" 
                 style="width: 80px;display: <?php echo $display2; ?>; border-radius:15px">
        </td>
      </tr>
   <?php } ?>
  </tbody>
</table>

  </div>

</div>

  
 


<script>
     $(function(){
    $("#customers").dataTable();
  })
// Get the modal
var modal = document.getElementById("myModal");

// Get the <span> element that closes the modal
var span = document.getElementById("closed");

const myBtn = document.getElementById("myBtn");
if (myBtn) {
  myBtn.onclick = function() {
    modal.style.display = "block";
  };
}

// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
  location.reload();
}


// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>






<script type="text/javascript">
    $(".button").hover(function(){
       $(this).animate({fontSize: "20px"}, 300)
   }, function() {
      $(this).animate({fontSize: "14px"}, 300)  
   })
      var timoutWarning = 840000; // 14 minutes
    var timoutNow = 900000;     // 15 minutes
    var logoutUrl = 'logout.php';

    var warningTimer;
    var timeoutTimer;

    function StartTimers() {
        warningTimer = setTimeout(IdleWarning, timoutWarning);
        timeoutTimer = setTimeout(IdleTimeout, timoutNow);
    }

    function ResetTimers() {
        clearTimeout(warningTimer);
        clearTimeout(timeoutTimer);
        StartTimers();
        //$("#timeout").dialog('close'); // auto close warning if active
    }

    function IdleWarning() {
        $("#timeout").dialog({
            modal: true,
            title: "Session Expiring",
            buttons: {
                "Stay Logged In": function () {
                    $(this).dialog("close");
                    ResetTimers();
                }
            }
        });
    }

    function IdleTimeout() {
        window.location = logoutUrl;
    }

    // attach events
    //window.onload = StartTimers;
    document.onmousemove = ResetTimers;
    document.onkeypress = ResetTimers;
    document.onclick = ResetTimers;
    document.onscroll = ResetTimers;

 function changetoRed(val,id) 
    {
       $.ajax({
           url:'update_payment.php',
           method:"POST",
           data:{val:val,id:id},
           success:function(data){
            console.log(data);
            document.getElementById("labelg"+id).style.display = "none";
            document.getElementById("labelr"+id).style.display = "block";
            document.getElementById("color"+id).style.color = "green";

        }
    }) 
   }
   function changetoGreen(val,id) 
    {
    
    $.ajax({
           url:'update_payment.php',
           method:"POST",
           data:{val:val,id:id},
           success:function(data){
            document.getElementById("labelg"+id).style.display = "block";
            document.getElementById("labelr"+id).style.display = "none";
            document.getElementById("color"+id).style.color = "red";

        }
    }) 
   }
  $.ajax({
       url:'admin-chart.php',
       method:"POST",
       data:{action: 'lineChart'},
       success:function(data){
        // alert(data);
           var obj1 = JSON.parse(data);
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
                  title: 'Week',
                  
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
   <?php  
date_default_timezone_set('Asia/Kolkata');
$orderdate = explode('-', date("Y-m-d"));
$year = $orderdate[0];
$month   = $orderdate[1];
$date=$year."-".$month."-01";
$c_date=date("Y-m-d");


$branch_id=6;
$branch_data = $connect->query("SELECT * FROM branch where id='".$_SESSION['branch']."'");
while ($row = $branch_data->fetch()) 
{
    $br_id=$row['id'];
  
 $query = "SELECT `mst_item`.`name` as `p_name` , MAX(`qty`) AS `qty` FROM `sal` LEFt JOIN `saldet` ON `sal`.`id` =`saldet`.`pid`  LEFt JOIN `mst_item` ON `saldet`.`icode` =`mst_item`.`code` WHERE  `edate` >= '$date' AND `edate` <= '$c_date' AND `sal`.`brid` = '".$_SESSION['branch']."' AND itemid!='200' GROUP BY `icode`  ORDER BY qty DESC LIMIT 5";  
 $result = mysqli_query($con, $query);
   
 ?>  

           <script type="text/javascript">  
           google.charts.load('current', {'packages':['corechart']});  
           google.charts.setOnLoadCallback(drawChart);  
           function drawChart()  
           {  
                var data =  google.visualization.arrayToDataTable([  
                          ['Gender', 'Number'],  
                          <?php  
                          while($row = mysqli_fetch_array($result))  
                          {  
                               echo "['".$row["p_name"]."', ".$row["qty"]."],";  
                          }  
                      }
                          ?>  
                     ]);  
                var options = {  
                      title: 'Percentage of Most Selled Products (This Month)',  
                      //pieHole: 0.5,
          pieSliceTextStyle: {
            color: 'black',
          },
         // legend: 'none' 
                     };  
                var chart = new google.visualization.PieChart(document.getElementById('donutchart'));  
                chart.draw(data, options);  
           }  
           </script>










           <?php
   $query = "SELECT  accledger.name as ledger, MAX(`qty`) AS `qty` FROM `sal` LEFt JOIN `saldet` ON `sal`.`id` =`saldet`.`pid`  LEFt JOIN `accledger` ON `sal`.`acid` =`accledger`.`lid` WHERE  `edate` >= '$date' AND `edate` <= '$c_date' AND `sal`.`brid` = '".$_SESSION['branch']."' GROUP BY `icode`  ORDER BY qty DESC LIMIT 5";  
 $result = $connect->query($query);

$dataPoints = array();
$qty =0;
$percentage = 0;
while ($row1 = $result->fetch()) 
{
  $qty = $qty+$row1["qty"];
}
    $query = "SELECT  accledger.name as ledger, MAX(`qty`) AS `qty` FROM `sal` LEFt JOIN `saldet` ON `sal`.`id` =`saldet`.`pid`  LEFt JOIN `accledger` ON `sal`.`acid` =`accledger`.`lid` WHERE  `edate` >= '$date' AND `edate` <= '$c_date' AND `sal`.`brid` = '".$_SESSION['branch']."' GROUP BY `icode`  ORDER BY qty DESC LIMIT 5";  
 $result = $connect->query($query);
     foreach($result as $row)
        {
           $percentage = ($row["qty"]*100)/$qty;
            $dataPoints[] = array(
                'label'      =>  $row["ledger"],
                'y'         => $percentage,
                'symbol'         =>  '#' . rand(100000, 999999) . ''
            );
         }
         // echo json_encode($dataPoints);
 ?>

    <script>

 
var chart = new CanvasJS.Chart("chartContainer", {
    theme: "light2",
    animationEnabled: true,
    title: {
        text: "Top Parties"
    },
    data: [{
        type: "doughnut",
        indexLabel: "{label} - {y}",
        yValueFormatString: "#,##0.0\"%\"",
        showInLegend: true,
        legendText: "{label} : {y}",
        dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
    }]
});
chart.render();



 
</script>
    <center><div class="add-to" style="position: fixed;text-align: center; bottom:8px;width: 100%;display: block;z-index: 550;">
      <button class="add-to-btn btn btn-outline-danger" style="z-index: 1000">Add to home screen&nbsp;<i class="fa fa-desktop text"></i></button>
   </div></center>
<script type="text/javascript">
    google.charts.load('current', {'packages':['bar']});
google.charts.setOnLoadCallback(load_monthwise_data);


function load_monthwise_data() {


    var yr = $('#yr').val();
    // set cookie properly
    document.cookie = "ck=" + yr + "; path=/";

    // set dropdown value from PHP cookie
    document.getElementById('yr').value = "<?php echo isset($_COOKIE['ck']) ? $_COOKIE['ck'] : ''; ?>";
    <?php
       $myphpVar='';
        $myphpVar = $_COOKIE['ck'];
        ?>
       var data = google.visualization.arrayToDataTable([
          ['Year', 'Sales', 'Purchase', 'GST'],
          <?php
     
    $result12 = mysqli_query($con,"SELECT * FROM fin_yr WHERE id='$myphpVar'");
     $row_all = mysqli_fetch_array($result12);
    $from_date = $row_all['from_date'];
    $to_date = $row_all['to_date'];
     $yr1 = explode("-",$from_date);
    $yr2 = (int) ($yr1[0])+1;
     for($i=1; $i<=12; $i++)
    {
        if($i==1)
            {
                $name = 'April '.$yr1[0];
                $from = $yr1[0].'-04-01';
                $to = $yr1[0].'-04-31';
            }
        else if($i==2)
        {
            $name = 'May '.$yr1[0];
            $from = $yr1[0].'-'.'05-'.'01';
            $to = $yr1[0].'-'.'05-'.'31';
            
        }
        else if($i==3)
        {
                $name = 'June '.$yr1[0];
                $from = $yr1[0].'-'.'06-'.'01';
                $to = $yr1[0].'-'.'06-'.'31';
        }
        else if($i==4)
        {
            $name = 'july '.$yr1[0];
            $from = $yr1[0].'-'.'07-'.'01';
            $to = $yr1[0].'-'.'07-'.'31';
        }
        else if($i==5)
        {
            $name = 'Aug '.$yr1[0];
            $from = $yr1[0].'-'.'08-'.'01';
            $to = $yr1[0].'-'.'08-'.'31';
        }
        else if($i==6)
        {
            $name = 'Sep '.$yr1[0];
                $from = $yr1[0].'-'.'09-'.'01';
                $to = $yr1[0].'-'.'09-'.'31';
        }
        else if($i==7)
        {
            $name = 'oct '.$yr1[0];
                $from = $yr1[0].'-'.'10-'.'01';
                $to = $yr1[0].'-'.'10-'.'31';
        }
        else if($i==8)
        {
            $name = 'Nov '.$yr1[0];
                $from = $yr1[0].'-'.'11-'.'01';
                $to = $yr1[0].'-'.'11-'.'31';
        }
        else if($i==9)
        {
            $name = 'Dec '.$yr1[0];
                $from = $yr1[0].'-'.'12-'.'01';
                $to = $yr1[0].'-'.'12-'.'31';
        }
        else if($i==10)
        {
            $name = 'Jan'.$yr2;
                $from = $yr2.'-'.'01-'.'01';
                $to = $yr2.'-'.'01-'.'31';
        }
        else if($i==11)
        {
            $name = 'Feb'.$yr2;
                $from = $yr2.'-'.'02-'.'01';
                $to = $yr2.'-'.'02-'.'31';
        }
        else if($i==12)
        {
            $name = 'March'.$yr2;
                $from = $yr2.'-'.'03-'.'01';
                $to = $yr2.'-'.'03-'.'31';
        }

            $res=mysqli_query($con,"SELECT IFNULL(netamt, 0 ) as sale, IFNULL(netamt1, 0 ) as purchs, IFNULL(gst1,0) as gst1, IFNULL(gst2,0) as gst2 FROM (SELECT SUM(netamt) as netamt, SUM(tigst) as gst1 FROM sal WHERE edate>='$from' AND edate<='$to') AS A CROSS JOIN 
         ( SELECT SUM(netamt) as netamt1, SUM(tigst) as gst2 FROM pur WHERE edate>='$from' AND edate<='$to') AS B");
            while($data=mysqli_fetch_array($res)){
              $year=$name;
              $sale=$data['sale'];
              $expenses=$data['purchs'];
              $profit=$data['gst1']-$data['gst2'];
           ?>
           ['<?php echo $year;?>',<?php echo $sale;?>,<?php echo $expenses;?>,<?php echo $profit;?>],   
           <?php   
            }
        }
           ?> 
            ]);
       var options = {
          chart: {
            title: 'Company Performance',
            subtitle: 'Sales, Purchase, and GST',
          },
          bars: 'vertical' // Required for Material Bar Charts.
        };
        var chart = new google.charts.Bar(document.getElementById('chart_area'));

        chart.draw(data, google.charts.Bar.convertOptions(options));

      }

 
    function load_todaysale() {
        
        var data = google.visualization.arrayToDataTable([
          ['Year', 'Sales', 'Purchase', 'GST'],
          <?php     

$res=mysqli_query($con,"SELECT IFNULL(netamt, 0 ) as sale, IFNULL(netamt1, 0 ) as purchs, IFNULL(gst1,0) as gst, IFNULL(gst2,0) as gst2 FROM (SELECT SUM(netamt) as netamt, SUM(tigst) as gst1 FROM sal WHERE edate='".date('Y-m-d')."') AS A CROSS JOIN ( SELECT SUM(netamt) as netamt1, SUM(tigst) as gst2 FROM pur WHERE edate='".date('Y-m-d')."') AS B");
            while($data=mysqli_fetch_array($res)){
              $year=date('Y-m-d');
              $sale=$data['sale'];
              $expenses=$data['purchs'];
              $profit=$data['gst1']-$data['gst2'];
           ?>
           ['<?php echo $year;?>',<?php echo $sale;?>,<?php echo $expenses;?>,<?php echo $profit;?>],   
           <?php   
            }
        
           ?> 
        ]);
console.log(data);
        var options = {
          chart: {
            title: 'Company Performance',
            subtitle: 'Sales, Purchase, and GST',
          },
          bars: 'vertical' // Required for Material Bar Charts.
        };
        var chart = new google.charts.Bar(document.getElementById('chart_area'));

        chart.draw(data, google.charts.Bar.convertOptions(options));
      }  

      // End
   if ('serviceWorker' in navigator) {
     window.addEventListener('load', function() {
            // set default index only if element exists
    let yr = document.getElementById('yr');
    if (yr) {
        yr.selectedIndex = -1;
    }

    
       navigator.serviceWorker.register('./sw.js').then(function(registration) {
         // Registration was successful
         //console.log('ServiceWorker registration successful with scope: ', registration.scope);
       }, function(err) {
         // registration failed :(
         console.log('ServiceWorker registration failed: ', err);
       });
     });
   }

   let deferredPrompt;
   var div = document.querySelector('.add-to');
   var button = document.querySelector('.add-to-btn');
   div.style.display = 'none';

   window.addEventListener('beforeinstallprompt', (e) => {
     // Prevent Chrome 67 and earlier from automatically showing the prompt
     e.preventDefault();
     // Stash the event so it can be triggered later.
     deferredPrompt = e;
     div.style.display = 'block';

     button.addEventListener('click', (e) => {
     // hide our user interface that shows our A2HS button
     div.style.display = 'none';
     // Show the prompt
     deferredPrompt.prompt();
     // Wait for the user to respond to the prompt
     deferredPrompt.userChoice
       .then((choiceResult) => {
         if (choiceResult.outcome === 'accepted') {
           console.log('User accepted the A2HS prompt');
         } else {
           console.log('User dismissed the A2HS prompt');
         }
         deferredPrompt = null;
       });
   });
   });


   if( /Android|webOS|iPhone|iPad|Mac|Macintosh|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) ) {

    $('.add-to-btn ').html('Install App <i class="fa fa-android"></i>');
    $('.add-to').css({'bottom' :'40%', 'text-align' : 'right','width':'unset', 'right': '0'});
  }
</script>

</body>

</html>


