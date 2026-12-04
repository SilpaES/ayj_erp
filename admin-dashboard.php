<?php 
// include 'admin-slidebar.php'; 
 include 'admin-details.php';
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


?>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>AyjSoft - ERP Management System</title>
    <meta name="description" content="Sufee Admin - HTML5 Admin Template">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="../apple-icon.png">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">

    <link rel="stylesheet" href="../vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="../vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../vendors/themify-icons/css/themify-icons.css">
    <link rel="stylesheet" href="../vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="../vendors/selectFX/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="../vendors/jqvmap/dist/jqvmap.min.css">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="../assets2/css/style.css">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>

    <!-- Scripts -->
    <script src="../vendors/jquery/dist/jquery.min.js"></script>
    <script src="../vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="../vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="../assets2/js/main.js"></script>
    <script src="../vendors/jqvmap/dist/jquery.vmap.min.js"></script>
    <script src="../vendors/jqvmap/examples/js/jquery.vmap.sampledata.js"></script>
    <script src="../vendors/jqvmap/dist/maps/jquery.vmap.world.js"></script>
  <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>


  <!-- addde from the index page of user -->



         <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"> -->

</head>

    <body ng-app="crudApp" ng-controller="crudController"style="font-size: 13px">


    <!-- Left Panel -->

    <aside id="left-panel" class="left-panel">
        <nav class="navbar navbar-expand-sm navbar-default">

            <div class="navbar-header">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-menu" aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa fa-bars"></i>
                </button>
                <a class="navbar-brand" href="#">AYJSOFT</a>
                <a class="navbar-brand hidden" href="#">AYJ</a>
            </div>

            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li>
                        <a href="../"> <i class="menu-icon fa fa-dashboard"></i>Dashboard </a>
                    </li>

                     <h3 class="menu-title">Sales & Purchase</h3><!-- /.menu-title -->

                     <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-paperclip"></i>Quick Links</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-file-text"></i><a target="_blank" href="enquiry">Enquiry</a></li>
                            <li><i class="menu-icon fa fa-sticky-note"></i><a target="_blank" href="remainder">Remainder</a></li>
                            <li><i class="menu-icon fa fa-sticky-note"></i><a target="_blank" href="compliant">Compliant</a></li>
                            <li><i class="menu-icon fa fa-file-text"></i><a target="_blank" href="../salesinvoice">Sales Invoice</a></li>
                            <li><i class="menu-icon fa fa-file-text"></i><a target="_blank" href="purchase">Purchase Invoice</a></li>
                            <li><i class="menu-icon fa fa-undo"></i><a target="_blank" href="../sales_return">sales Return</a></li>
                            <li><i class="menu-icon fa fa-sticky-note"></i><a target="_blank" href="../purchase_return">Purchase Return</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-paperclip"></i>Enq.|Ord.</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-file-text"></i><a target="_blank" href="enquiry">Enquiry</a></li>
                            <li><i class="menu-icon fa fa-file-text"></i><a target="_blank" href="quotation">Quotation</a></li>
                            <li><i class="menu-icon fa fa-file-text"></i><a target="_blank" href="cpo">C.Purchase Order</a></li>
                            <li><i class="menu-icon fa fa-undo"></i><a target="_blank" href="dpo">D.Purchase Order</a></li>
                            <li><i class="menu-icon fa fa-sticky-note"></i><a target="_blank" href="sales_order">Sales Order</a></li>
                            <li><i class="menu-icon fa fa-sticky-note"></i><a target="_blank" href="amc">AMC</a></li>
                             <li><i class="menu-icon fa fa-sticky-note"></i><a target="_blank" href="service_invoice">Service Invoice</a></li>
                            <li><i class="menu-icon fa fa-sticky-note"></i><a target="_blank" href="compliant">Compliant</a></li>
                            <li><i class="menu-icon fa fa-sticky-note"></i><a target="_blank" href="emailhistory">Email History</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-cart-plus"></i>Sales</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-file-text"></i><a target="_blank" href="../salesinvoice">Sales Invoice</a></li>
                            <li><i class="menu-icon fa fa-location-arrow"></i><a target="_blank" href="../outward">Outward</a></li>
                             <li><i class="menu-icon fa fa-location-arrow"></i><a target="_blank" href="../issue">Issue</a></li>
                            <li><i class="menu-icon fa fa-undo"></i><a target="_blank" href="../sales_return">sales Return</a></li>
                          
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-shopping-cart"></i>Purchase</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-file-text"></i><a target="_blank" href="purchase">Purchase Invoice</a></li>
                             <li><i class="menu-icon fa fa-undo"></i><a target="_blank" href="pexpense">Purchase Expense</a></li>
                            <li><i class="menu-icon fa fa-location-arrow"></i><a target="_blank" href="inward">Inward</a></li>
                             <li><i class="menu-icon fa fa-location-arrow"></i><a target="_blank" href="receipt">Receipt</a></li>
                            <li><i class="menu-icon fa fa-undo"></i><a target="_blank" href="purchase_return">Purchase Return</a></li>
                            
                            <!-- <li><i class="menu-icon fa fa-sticky-note"></i><a target="_blank" href="receiptnote">Receipt Note</a></li> -->
                        </ul>
                    </li>
                      
                    

                    
                    
                    
                    <h3 class="menu-title">Masters</h3><!-- /.menu-title -->
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-cubes"></i>Inventory</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-product-hunt"></i><a target="_blank" href="../Item">Product</a></li>
                            <li><i class="menu-icon fa fa-list"></i><a target="_blank" href="../category">Category</a></li>
                            <li><i class="menu-icon fa fa-industry"></i><a target="_blank" href="../mst_manufacturer">Manufacturer</a></li>
                            <li><i class="menu-icon fa fa-anchor"></i><a target="_blank" href="../unit">Measure Units</a></li>
                            <li><i class="menu-icon fa fa-shopping-basket"></i><a target="_blank" href="../istock">Stock</a></li>
                        </ul>
                    </li>

                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-pie-chart"></i>Accounts</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-sign-in"></i><a target="_blank" href="../ledger">Ledger</a></li>
                            <li><i class="menu-icon fa fa-male"></i><a target="_blank" href="../listvendor">Vendor</a></li>
                            <li><i class="menu-icon fa fa-user"></i><a target="_blank" href="../listcustomer">Customer</a></li>
                            <li><i class="menu-icon fa fa-users"></i><a target="_blank" href="../accgroup">Account Group</a></li>
                            <!-- <li><i class="menu-icon fa fa-heart-o"></i><a target="_blank" href="../loyalty">Loyalty</a></li> -->
                        </ul>
                    </li>

                    <h3 class="menu-title">Accounts</h3><!-- /.menu-title -->
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-pencil-square-o"></i>Manage Accounts</a>
                        <ul class="sub-menu children dropdown-menu">
                            <!-- <li><i class="menu-icon fa fa-external-link-square"></i><a target="_blank" href="opening_voucher">Opening Voucher</a></li> -->
                            <li><i class="menu-icon fa fa-sign-in"></i><a target="_blank" href="rvoucher">Receipt Voucher</a></li>
                            <li><i class="menu-icon fa fa-money"></i><a target="_blank" href="pvoucher">Payment Voucher</a></li>
                            <!-- <li><i class="menu-icon fa fa-book"></i><a href="#">Debit note</a></li>
                            <li><i class="menu-icon fa fa-paper-plane"></i><a href="#">Contra</a></li>
                            <li><i class="menu-icon fa fa-book"></i><a href="#">Day Book</a></li> -->
                        </ul>
                    </li>

                    <h3 class="menu-title">Reports</h3><!-- /.menu-title -->
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-file-text"></i>Sales Report</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-shopping-cart"></i><a target="_blank" href="../sales_daybook">Sales DayBook</a></li>
                            <li><i class="menu-icon fa fa-shopping-cart"></i><a target="_blank" href="Item_details">Sales Daybook Details</a></li>
                            <li><i class="menu-icon fa fa-paper-plane"></i><a target="_blank" href="report_inward">Inward Reports</a></li>
                            <li><i class="menu-icon fa fa-paper-plane"></i><a target="_blank" href="report_salesReturn">Sales Return Report</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-keyboard-o"></i>Purchase Report</a>
                        <ul class="sub-menu children dropdown-menu">
                            <!-- <li><i class="menu-icon fa fa-sign-in"></i><a href="#">Purchase DayBook</a></li>
                            <li><i class="menu-icon fa fa-sign-in"></i><a href="#">Purchase Daybook Details</a></li>
                            <li><i class="menu-icon fa fa-paper-plane"></i><a href="#">Category Summary</a></li> -->
                        </ul>
                    </li>
                    <!-- <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-undo"></i>Order Return Report</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-first-order"></i><a target="_blank" href="">Order DayBook</a></li>
                            <li><i class="menu-icon fa fa-first-order"></i><a target="_blank" href="">Order DayBook Details</a></li>
                            <li><i class="menu-icon fa fa-first-order"></i><a target="_blank" href="">Order Item Summary</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-file"></i>Account Report</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-file-text"></i><a target="_blank" href="../page-login.html">Ledger Report</a></li>
                            <li><i class="menu-icon fa fa-male"></i><a target="_blank" href="../page-register.html">Outstanding Customers</a></li>
                            <li><i class="menu-icon fa fa-male"></i><a href="#">Outstanding Vendors</a></li>
                            <li><i class="menu-icon fa fa-list"></i><a href="#">Debtors List</a></li>
                            <li><i class="menu-icon fa fa-money"></i><a href="#">Voucher Type Receipt</a></li>
                            <li><i class="menu-icon fa fa-list"></i><a href="#">Ledger List</a></li>
                        </ul>
                    </li> -->

                    <h3 class="menu-title">Tools</h3><!-- /.menu-title -->
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-address-book"></i>Company Profile</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-bank"></i><a target="_blank" href="../profile">Comapany</a></li>
                            <li><i class="menu-icon fa fa-calendar"></i><a target="_blank" href="../financial_year">Financial Year</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-user"></i>User Profile</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-user-plus"></i><a target="_blank" href="../user">New User</a></li>
                            <li><i class="menu-icon fa fa-users"></i><a target="_blank" href="../userrole">User Role </a></li>
                        </ul>
                    </li>
                    
                   <!--  <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-cog"></i>Settings</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-cog"></i><a target="_blank" href="../settings">Default Settings</a></li>
                        </ul>
                    </li> -->
                   <!--  <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-exchange"></i>Export/Import</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-upload"></i><a href="#">Export</a></li>
                            <li><i class="menu-icon fa fa-download"></i><a href="#">Import</a></li>
                        </ul>
                    </li> -->
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-cloud-upload"></i>Backup/Restore</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-cloud-upload"></i><a target="_blank" href="../page-login.html">Backup</a></li>
                            <!-- <li><i class="menu-icon fa fa-undo"></i><a target="_blank" href="../page-register.html">Restore</a></li> -->
                            
                        </ul>
                    </li>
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
                        <!-- <button class="search-trigger"><i class="fa fa-search"></i></button>
                        <div class="form-inline">
                            <form class="search-form">
                                <input class="form-control mr-sm-2" type="text" placeholder="Search ..." aria-label="Search">
                                <button class="search-close" type="submit"><i class="fa fa-close"></i></button>
                            </form>
                        </div> -->

                        <div class="dropdown for-notification">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="notification" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-bell"></i>
                                <span class="count bg-success">0</span>
                            </button>
                            <!-- <div class="dropdown-menu" aria-labelledby="notification">
                                <p class="red">You have 3 Notification</p>
                                <a class="dropdown-item media bg-flat-color-1" href="../#">
                                <i class="fa fa-check"></i>
                                <p>Server #1 overloaded.</p>
                            </a>
                                <a class="dropdown-item media bg-flat-color-4" href="../#">
                                <i class="fa fa-info"></i>
                                <p>Server #2 overloaded.</p>
                            </a>
                                <a class="dropdown-item media bg-flat-color-5" href="../#">
                                <i class="fa fa-warning"></i>
                                <p>Server #3 overloaded.</p>
                            </a>
                            </div> -->
                        </div>

                        <div class="dropdown for-message">
                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                id="message"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ti-email"></i>
                                <span class="count bg-success">0</span>
                            </button>
                           <!--  <div class="dropdown-menu" aria-labelledby="message">
                                <p class="red">You have 4 Mails</p>
                                <a class="dropdown-item media bg-flat-color-1" href="../#">
                                <span class="photo media-left"><img alt="avatar" src="images/avatar/1.jpg"></span>
                                <span class="message media-body">
                                    <span class="name float-left">Jonathan Smith</span>
                                    <span class="time float-right">Just now</span>
                                        <p>Hello, this is an example msg</p>
                                </span>
                            </a>
                                <a class="dropdown-item media bg-flat-color-4" href="../#">
                                <span class="photo media-left"><img alt="avatar" src="images/avatar/2.jpg"></span>
                                <span class="message media-body">
                                    <span class="name float-left">Jack Sanders</span>
                                    <span class="time float-right">5 minutes ago</span>
                                        <p>Lorem ipsum dolor sit amet, consectetur</p>
                                </span>
                            </a>
                                <a class="dropdown-item media bg-flat-color-5" href="../#">
                                <span class="photo media-left"><img alt="avatar" src="images/avatar/3.jpg"></span>
                                <span class="message media-body">
                                    <span class="name float-left">Cheryl Wheeler</span>
                                    <span class="time float-right">10 minutes ago</span>
                                        <p>Hello, this is an example msg</p>
                                </span>
                            </a>
                                <a class="dropdown-item media bg-flat-color-3" href="../#">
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
                            <a class="nav-link" href="../#"><i class="fa fa-user"></i> My Profile</a>

                            <a class="nav-link" href="menu"><i class="fa fa-user"></i> Menus </a>

                            <a class="nav-link" href="../#"><i class="fa fa-cog"></i> Settings</a>

                            <a class="nav-link" href="logout.php"><i class="fa fa-power-off"></i> Logout</a>
                        </div>
                    </div>

                    
                    <div class="language-select dropdown" id="language-select">
                        <a class="dropdown-toggle text-white" href="../#" data-toggle="dropdown"  id="language" aria-haspopup="true" aria-expanded="true">
                            <i class="fa fa-bank"></i>
                            <?php echo $_SESSION['c_name'] ?> :
                        </a>
                        
                    </div>
                    <div class="language-select dropdown" style="max-width: unset;" id="language-select">
                        <a class="dropdown-toggle text-white" href="http://payroll.ayjsoft.com/" target="_blank" style="color: #fff900 !important;text-decoration: underline;">
                            Manage Payroll
                        </a>
                        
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
                <div class="alert  alert-success alert-dismissible fade show" role="alert">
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
            
            <!--  Card 3 -->

             <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="card .scrollbar-default" style="height: 360px;">
                    <div class="card-body pb-0">
                        <div class="d-flex flex-wrap">
                                        <div>
                                            <h4 class="card-title font-weight-bold">Sales</h4>
                                        </div>
                                        
                                    </div>
                                    <div class="left-align">
                                        <div class="row">
                                            <div class="col-md-12">
                                              
                                                  <table class="table">

                                                    <?php $clas="w3-red";
                                                        $width="height:15px;width:10%";
                                                     foreach($new_array as $item) 
                                                        {
                                                            if ($item['amount']>4000) 
                                                            {
                                                                $clas="w3-yellow";
                                                                $width="height:15px;width:50%";
                                                            }
                                                            if ($item['amount']>2000) 
                                                            {
                                                                $clas="w3-green";
                                                                $width="height:15px;width:50%";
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
                                                              <div class="w3-red" style="height:15px;width:10%"></div>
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

            <!--  Card 4 -->

             <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
                <div class="card" style="height: 360px;overflow-y: scroll;">
                    <div class="card-body pb-0">
                        <div class="d-flex flex-wrap">
                                        <div>
                                            <h4 class="card-title font-weight-bold">Most Selled</h4>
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
                                                            if ($item['most_qty']>10) 
                                                            {
                                                                $clas="w3-green";
                                                                $width="height:15px;width:50%";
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


            <!--  Card 5 -->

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


            <!--  Card 6 -->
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

           

        <footer class="text-center"><br> © IAPS <?php echo date('Y') ?>. All  ® Powered by <a href="http://ayjsoft.com/" class="text-danger">Anikayaj Software Solutions Pvt Ltd.</a></footer>

        </div> <!-- .content -->
    </div><!-- /#right-panel -->

    <!-- Right Panel -->

  
     <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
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
