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
    <title>Nisarga Organics Erp</title>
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


		<script src="../dist/datatable/jquery.min.js"></script>
		<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.3.15/angular.min.js"></script>
		<script src="../dist/datatable/jquery.dataTables.min.js"></script>
		<script src="../dist/datatable/angular-datatables.min.js"></script>
		<script src="../dist/datatable/bootstrap.min.js"></script>
		<link rel="stylesheet" href="../dist/datatable/datatables.bootstrap.css">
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
                <a class="navbar-brand" href="#"><!-- <img src="http://www.nisargaorganics.com/assets/images/icons/nisarga-logo.png" alt="IMG-LOGO" style="    background-color: #739868;height: 80%">  --> NISARGA</a>
                <a class="navbar-brand hidden" href="#">N</a>
            </div>

            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="active">
                        <a href="../"> <i class="menu-icon fa fa-dashboard"></i>Dashboard </a>
                    </li>

                     <h3 class="menu-title">Sales & Purchase</h3><!-- /.menu-title -->
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-cart-plus"></i>Sales</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-file-text"></i><a href="../testinvoice">Sales Invoice</a></li>
                            <li><i class="menu-icon fa fa-location-arrow"></i><a href="../localsales">Local Sales</a></li>
                            <li><i class="menu-icon fa fa-undo"></i><a href="../sales_return">sales Return</a></li>
                            <li><i class="menu-icon fa fa-sticky-note"></i><a href="../deliverynote">Delivery Note</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-shopping-cart"></i>Purchase</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-file-text"></i><a href="#">Purchase Invoice</a></li>
                            <li><i class="menu-icon fa fa-location-arrow"></i><a href="#">Local Purchase</a></li>
                            <li><i class="menu-icon fa fa-undo"></i><a href="#">Purchase Return</a></li>
                            <li><i class="menu-icon fa fa-sticky-note"></i><a href="#">Receipt Note</a></li>
                        </ul>
                    </li>
                      
                    

                    
                    
                    
                    <h3 class="menu-title">Masters</h3><!-- /.menu-title -->
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-cubes"></i>Inventory</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-product-hunt"></i><a href="../Listitem">Product</a></li>
                            <li><i class="menu-icon fa fa-list"></i><a href="../category">Category</a></li>
                            <li><i class="menu-icon fa fa-industry"></i><a href="../mst_manufacturer">Manufacturer</a></li>
                            <li><i class="menu-icon fa fa-anchor"></i><a href="../unit">Measure Units</a></li>
                            <li><i class="menu-icon fa fa-inr"></i><a href="../price_list">Price Types</a></li>
                        </ul>
                    </li>

                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-pie-chart"></i>Accounts</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-sign-in"></i><a href="../ledger">Ledger</a></li>
                            <li><i class="menu-icon fa fa-male"></i><a href="../listvendor">Vendor</a></li>
                            <li><i class="menu-icon fa fa-user"></i><a href="../listcustomer">Customer</a></li>
                            <li><i class="menu-icon fa fa-users"></i><a href="../accgroup">Account Group</a></li>
                            <li><i class="menu-icon fa fa-heart-o"></i><a href="../loyalty">Loyalty</a></li>
                        </ul>
                    </li>

                    <h3 class="menu-title">Accounts</h3><!-- /.menu-title -->
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-pencil-square-o"></i>Manage Accounts</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-external-link-square"></i><a href="#">Opening Voucher</a></li>
                            <li><i class="menu-icon fa fa-sign-in"></i><a href="#">Receipt Voucher</a></li>
                            <li><i class="menu-icon fa fa-money"></i><a href="#">Payment Voucher</a></li>
                            <li><i class="menu-icon fa fa-book"></i><a href="#">Debit note</a></li>
                            <li><i class="menu-icon fa fa-paper-plane"></i><a href="#">Contra</a></li>
                            <li><i class="menu-icon fa fa-book"></i><a href="#">Day Book</a></li>
                        </ul>
                    </li>

                    <h3 class="menu-title">Reports</h3><!-- /.menu-title -->
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-file-text"></i>Sales Report</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-shopping-cart"></i><a href="../sales_daybook">Sales DayBook</a></li>
                            <li><i class="menu-icon fa fa-shopping-cart"></i><a href="#">Sales Daybook Details</a></li>
                            <li><i class="menu-icon fa fa-paper-plane"></i><a href="#">Item Summary</a></li>
                            <li><i class="menu-icon fa fa-paper-plane"></i><a href="#">Item Details</a></li>
                            <li><i class="menu-icon fa fa-list"></i><a href="#">Category Summary</a></li>
                            <li><i class="menu-icon fa fa-list"></i><a href="#">Category Detail</a></li>
                            <li><i class="menu-icon fa fa-industry"></i><a href="#">Manufacturer Detail</a></li>
                            <li><i class="menu-icon fa fa-location-arrow"></i><a href="#">Area-wise Summary</a></li>
                            <li><i class="menu-icon fa fa-location-arrow"></i><a href="#">Area-wise Details</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-keyboard-o"></i>Purchase Report</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-sign-in"></i><a href="#">Purchase DayBook</a></li>
                            <li><i class="menu-icon fa fa-sign-in"></i><a href="#">Purchase Daybook Details</a></li>
                            <li><i class="menu-icon fa fa-paper-plane"></i><a href="#">Item Summary</a></li>
                            <li><i class="menu-icon fa fa-paper-plane"></i><a href="#">Item Details</a></li>
                            <li><i class="menu-icon fa fa-paper-plane"></i><a href="#">Category Summary</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-undo"></i>Order Return Report</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-first-order"></i><a href="../page-login.html">Order DayBook</a></li>
                            <li><i class="menu-icon fa fa-first-order"></i><a href="../page-register.html">Order DayBook Details</a></li>
                            <li><i class="menu-icon fa fa-first-order"></i><a href="../pages-forget.html">Order Item Summary</a></li>
                            <li><i class="menu-icon fa fa-undo"></i><a href="../pages-forget.html">Return DayBook</a></li>
                            <li><i class="menu-icon fa fa-undo"></i><a href="../pages-forget.html">Return DayBook Details</a></li>
                            <li><i class="menu-icon fa fa-undo"></i><a href="../pages-forget.html">Return Item Summary</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-file"></i>Account Report</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-file-text"></i><a href="../page-login.html">Ledger Report</a></li>
                            <li><i class="menu-icon fa fa-male"></i><a href="../page-register.html">Outstanding Customers</a></li>
                            <li><i class="menu-icon fa fa-male"></i><a href="../pages-forget.html">Outstanding Vendors</a></li>
                            <li><i class="menu-icon fa fa-list"></i><a href="../pages-forget.html">Debtors List</a></li>
                            <li><i class="menu-icon fa fa-money"></i><a href="../pages-forget.html">Voucher Type Receipt</a></li>
                            <li><i class="menu-icon fa fa-list"></i><a href="../pages-forget.html">Ledger List</a></li>
                        </ul>
                    </li>

                    <h3 class="menu-title">Tools</h3><!-- /.menu-title -->
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-address-book"></i>Company Profile</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-bank"></i><a href="../profile">Comapany</a></li>
                            <li><i class="menu-icon fa fa-calendar"></i><a href="../financial_year">Financial Year</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-user"></i>User Profile</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-user-plus"></i><a href="../user">New User</a></li>
                            <li><i class="menu-icon fa fa-users"></i><a href="../userrole">User Role </a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-barcode"></i>Barcode</a>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-cog"></i>Settings</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-cog"></i><a href="../settings">Default Settings</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-exchange"></i>Export/Import</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-upload"></i><a href="#">Export</a></li>
                            <li><i class="menu-icon fa fa-download"></i><a href="#">Import</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="menu-icon fa fa-cloud-upload"></i>Backup/Restore</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li><i class="menu-icon fa fa-cloud-upload"></i><a href="../page-login.html">Backup</a></li>
                            <li><i class="menu-icon fa fa-undo"></i><a href="../page-register.html">Restore</a></li>
                            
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

                <div class="col-sm-7">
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

                <div class="col-sm-5">
                    <div class="user-area dropdown float-right">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <i class="fa fa-user text-success"></i>  <?php echo $_SESSION['username']; ?>
                          <i class="fa fa-caret-down"></i>
                        </a>

                        <div class="user-menu dropdown-menu">
                            <a class="nav-link" href="../#"><i class="fa fa-user"></i> My Profile</a>

                            <a class="nav-link" href="../#"><i class="fa fa-user"></i> Notifications <span class="count">13</span></a>

                            <a class="nav-link" href="../#"><i class="fa fa-cog"></i> Settings</a>

                            <a class="nav-link" href="../#"><i class="fa fa-power-off"></i> Logout</a>
                        </div>
                    </div>

                    <div class="language-select dropdown" id="language-select">
                        <a class="dropdown-toggle text-danger" href="../#" data-toggle="dropdown"  id="language" aria-haspopup="true" aria-expanded="true">
                            <!-- <i class="flag-icon flag-icon-in"></i> -->
                            <i class="fa fa-bank"></i>
                            <?php echo $_SESSION['c_name'] ?> :
                        </a>
                        <!-- <div class="dropdown-menu" aria-labelledby="language">
                            <div class="dropdown-item">
                                <span class="flag-icon flag-icon-in"></span> English India
                            </div>
                            
                        </div> -->
                    </div>

                </div>
            </div>

        </header><!-- /header -->
        <!-- Header-->





        <!-- footer -->
<footer class="text-center fixed-bottom"><br> © Nisarga Oragnics <?php echo date('Y') ?>. All rights reserved. Powered by <a href="http://ayjsoft.com/">Anikayaj Software Solutions Private Ltd.</a></footer>
