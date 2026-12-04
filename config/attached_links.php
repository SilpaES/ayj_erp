<head> 



  <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">

 

<script src="https://code.jquery.com/jquery-3.4.0.min.js"></script>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>

<link rel="stylesheet" href="bootstrap.min.css">

<link rel="stylesheet" type="text/css" href="custom-style.css"> 

<!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">-->

<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">

  

<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>

   

    

     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

   

  <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>

  <link rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">

<style type="text/css">

  .table-hight{

    height: 25px;

  }

   .td-padding{

    padding-left: 0 !important;

    padding-right: 1 !important;

  }

  <?php

    $page_id="sales_return";

    include '../theme/set-theme.php'; ?>

  label {

  display: block;

  text-align: right;

  font-weight: bold;

  color: <?php echo $theme_text_colour; ?>

}

div{

   font-weight: bold;

   background-color: <?php echo $theme_colour; ?>

}

table tr td{

  font-weight:bold !important; 

}



    input[type=number]::-webkit-inner-spin-button, 

input[type=number]::-webkit-outer-spin-button { 

    -webkit-appearance: none;

    -moz-appearance: none;

    appearance: none;

    margin: 0; 

}

.form-control{

  font-size: 11px

}

.div-txt{

  padding-top: 10px

}

input[type=date]::-webkit-inner-spin-button, 

input[type=date]::-webkit-outer-spin-button { 

  -webkit-appearance: none; 

  margin: 0; 

}

input[type="date"]::-webkit-clear-button {

    display: none;

}



.modal-open .modal{

  background:transparent;

}

.modal-dialog{

  background-color: #fff;

}

.modal-header{

  background-color: #fff;

}

.modal-body{

  background-color: #fff;

}



table thead tr th{

    font-size: 11px;

  }

  table tr td{

    font-size: 11px

  }

  @media (max-width: 2500px) 

{

    .due-width{

    width: 100%

  }

}

@media (max-width: 1600px) 

{

    .due-width{

    width: 112%

  }

}



#fileview {

  background-color: #279e88;

  color: white;

  padding: 1em 1.5em;

  position: relative;

  text-decoration: none;

  text-transform: uppercase;

  top: 10px;

}



#fileview:hover {

  background-color: #0a7d68;

  cursor: pointer;

}



</style>

<style>



/* The Modal (background) */

.modals{

  display: none; /* Hidden by default */

  position: fixed; /* Stay in place */

  z-index: 1; /* Sit on top */

  padding-top: 10px; /* Location of the box */

  left: 0;

  top: 0;

  width: 100%; /* Full width */

  height: 100%; /* Full height */

  overflow: auto; /* Enable scroll if needed */

  background-color: rgb(0,0,0); /* Fallback color */

  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */



}



/* Modal Content */

.modal-contents {

  background-color: #fefefe;

  margin: auto;

  padding: 20px;

  border: 1px solid #888;

  max-width: 60%;

  font-size:  16px;

  float: center;

  background-color: #fff;

  min-height: 30%;

}

  



h3{

  text-align: center;

}

#ok{



  float:center;

  margin-bottom:20px;

  margin-left:55%;

}

#error,#error1,#error2{

    color:red;

    font-size:11px;

    text-align:center;

    width:100%;

}





[data-tip] {

  position:relative;



}

[data-tip]:before {

  /* hides the tooltip when not hovered */

  display:none;

  border-left: 5px solid transparent;

  border-right: 5px solid transparent;

  border-bottom: 5px solid #1a1a1a; 

  position:absolute;

  top:20px;

  left:35px;

  z-index:8;

  font-size:0;

  line-height:0;

  width:0;

  height:0;

}

[data-tip]:after {

  display:none;

  content:attr(data-tip);

  position:absolute;

  top:40px;

  left:0px;

  padding:2px 5px;

  background:#111111c2;

  color:yellow;

  z-index:9;

  font-size: 1em;

  height:20px;

  line-height:18px;

  -webkit-border-radius: 3px;

  -moz-border-radius: 3px;

  border-radius: 3px;

  white-space:nowrap;

  word-wrap:normal;

}

[data-tip]:hover:before,

[data-tip]:hover:after {

  display:block;

}



.nor_imgclass:hover

{

    cursor: pointer;

}

                  

.nor_imgclass:active

{

     padding: 8px;

}

.active_tab:hover

{

    cursor: pointer;

}

.active,.active_tab:active

{

    padding: 3px;

    opacity: 1!important;

}



</style>

  

<?php 



$date = date("Y/m/d");





$smt = $connect->prepare('select emp_id ,ename from emp');

$smt->execute();

$dataemp = $smt->fetchAll();



$smt = $connect->prepare("select id , gcap , gval1 from  genopt where glist='taxtype'");

$smt->execute();

$typetax = $smt->fetchAll();



$smt = $connect->prepare("select id , gcap from  genopt where glist='PAYMODE'");

$smt->execute();

$paymode = $smt->fetchAll();



$smt = $connect->prepare("select id, gid, gcap from  genopt where glist='ENQTYPE'");

$smt->execute();

$enqtype = $smt->fetchAll();



$smt = $connect->prepare("select id, gid, gcap from  genopt where glist='ENQSTATUS'");

$smt->execute();

$enqstatus= $smt->fetchAll();



$smt = $connect->prepare("select id ,name from  mst_unit ");

$smt->execute();

$unitmode = $smt->fetchAll();



$smt = $connect->prepare("select id , gcap from  genopt where glist='Etype'");

$smt->execute();

$etype = $smt->fetchAll();



$smt = $connect->prepare("select id , gcap ,gval1 from  genopt where glist='taxtype'");

$smt->execute();

$etype1 = $smt->fetchAll();





$smt = $connect->prepare("select gid , gval1 from  genopt where glist='InTaxper'");

$smt->execute();

$taxvalue = $smt->fetchAll();

$taxrate = $taxvalue[0]['gval1'];



$smt = $connect->prepare("SELECT CONCAT(year(from_date),'-',right(year(to_date),2)) as eno from fin_yr where id='".$_SESSION['finid']."'");

$smt->execute();

$inv_finyr = $smt->fetchAll();

?>

<style>



/* The Modal (background) */

.rmodal,.Mmodal {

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

.rmodal-content {

  position: relative;

  background-color: #fefefe;

  margin: auto;

  padding: 0;

  border: 1px solid #888;

  width: 80%;

  box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2),0 6px 20px 0 rgba(0,0,0,0.19);

  -webkit-animation-name: animatetop;

  -webkit-animation-duration: 0.4s;

  animation-name: animatetop;

  animation-duration: 0.4s

}



/* Add Animation */

@-webkit-keyframes animatetop {

  from {top:-300px; opacity:0} 

  to {top:0; opacity:1}

}



@keyframes animatetop {

  from {top:-300px; opacity:0}

  to {top:0; opacity:1}

}



/* The Close Button */

.rclose {

  color: white;

  float: right;

  font-size: 28px;

  font-weight: bold;

}



.rclose:hover,

.rclose:focus {

  color: #000;

  text-decoration: none;

  cursor: pointer;

}



.rmodal-header {

  padding: 2px 16px;

  background-color: #186bce;

  color: white;

}



.rmodal-body {padding: 2px 16px;}



.rmodal-footer {

  padding: 2px 16px;

  background-color: #186bce;

  color: white;

}



</style>

<style type="text/css">

  .btn-green-moon {

    background: #56ab2f;

    width: 100%;

    background: linear-gradient(to top, #0ba9ea,#04206e,#09a7e3);  

    color: #fff;

    height: 7%;

    width: 100%;

    font-size: 150%;

    border: 10px solid;

    border-image-slice: 1;

    border-width: 0px;

    border-style: solid;

    border-top-color: #b5b5b5;

    border-color: #878787;

    border-bottom-color: #111111;

    /*box-shadow: 5px 5px 8px #888888;*/

}

.btn-green-moon:hover{

    background: linear-gradient(to top,#04206e,#09a7e3,#04206e);

}



.btn-red-moon {

    background: #56ab2f;

    width: 100%;

    background: linear-gradient(to top, #f70511,#80040a,#f70511); 

    color: #fff;

    height: 7%;

    width: 100%;

    font-size: 150%;

    border: 10px solid;

    border-image-slice: 1;

    border-width: 0px;

    border-style: solid;

    border-top-color: #b5b5b5;

    border-color: #878787;

    border-bottom-color: #111111;

    /*box-shadow: 5px 5px 8px #888888;*/

}

.btn-red-moon:hover{

    background: linear-gradient(to top,#80040a,#f70511,#80040a);

}

.border{

    border: 10px solid;

    border-image-slice: 1;

    border-width: 5px;

    border-style: solid;

    border-top-color: #b5b5b5;

    border-color: #878787;

    border-bottom-color: #111111;

}

.btn-purple-moon

{

    background: #56ab2f;

    width: 100%;

    background: linear-gradient(to top,#05289c,#5bedf0); 

    color: #fff;

    height: 5.5%;

    width: 10%;

    font-size: 150%;

    border-style: solid;

    border-width: 5px;

    /*box-shadow: 5px 5px 8px #888888;*/

}

.btn-purple-moon:hover{

  background: linear-gradient(to top,#5bedf0,#05289c);

}

.btn-rounded {

    border-radius: 35px;

}



.close-btn

{

    background: linear-gradient(to top, #ff3b3b,#ba0404,#ff3b3b);     

    border-radius: 50%;

    padding: 5px;

    text-align: center;

    width: 65%;

    font-size: 130%;

    height: 75%;

    /*box-shadow: 2px 5px 3px #888888;*/

}

.close-btn:hover{

    background: linear-gradient(to top,#ba0404,#ff3b3b,#ba0404);

}

.plus-btn

{

  

    background: -webkit-linear-gradient(to right, #a8e063, #56ab2f);

    background: linear-gradient(to top,#a8e063,#02b814,#a8e063);     

    border-radius: 50%;

    padding: 5px;

    text-align: center;

    color: #111;

    width: 85%; 

    font-size: 110%;

    height: 4%;

    /*box-shadow: 2px 5px 3px #888888;*/

}

.plus-btn:hover{

    background: linear-gradient(to top,#02b814,#a8e063,#02b814);

}

.search-btn

{

  

    background: -webkit-linear-gradient(to right, #a8e063, #56ab2f);  /* Chrome 10-25, Safari 5.1-6 */

    background: linear-gradient(to top, #828281,#c9c9c7,#828281);     

    border-radius: 50%;

    padding: 5px;

    text-align: center;

    color: #111;

    font-style: bold;

    border-width: 3px;

    width: 85%; 

    font-size: 110%;

    height: 4%;

    /*box-shadow: 2px 5px 3px #888888;*/

}

.search-btn:hover{

      background: linear-gradient(to top,#c9c9c7,#828281,#c9c9c7);

}



.print-btn

{

  

    background: -webkit-linear-gradient(to right, #a8e063, #56ab2f);  /* Chrome 10-25, Safari 5.1-6 */

    background: linear-gradient(to bottom,#f5730c,#f1b037);     

    border-radius: 50%;

    color: #fff;

    padding: 11px;

    margin-top: 7%;

    border : 5%;

    text-align: center;

    width: 65%;

    font-size: 150%;

    height: 6%;

    /*box-shadow: 2px 5px 3px #888888;*/

}

.print-btn:hover{

    background: linear-gradient(to bottom,#f1b037,#f5730c);

}

.reload-btn

{

  

    background: -webkit-linear-gradient(to right, #a8e063, #56ab2f);

    background: linear-gradient(to top,#29fb0d,#089213);     

    border-radius: 50%;

    color: #fff;

    padding: 11px;

    margin-top: 7%;

    border : 5%;

    text-align: center;

    width: 65%;

    font-size: 150%;

    height: 6%;

    /*box-shadow: 2px 5px 3px #888888;*/

}

.reload-btn:hover{

    background: linear-gradient(to top,#089213,#29fb0d);

}

.newcol-btn

{

    background: -webkit-linear-gradient(to right, #a8e063, #56ab2f);  /* Chrome 10-25, Safari 5.1-6 */

    background: linear-gradient(to top,#5bedf0,#05289c);    

    border-radius: 15%;

    font-style: bold;

    color: #fff;

    padding: 5px;

    margin-top: 7%;

    text-align: center;

    width: 120%;

    font-size: 100%;

    height: 75%;

    /*box-shadow: 1px 3px 2px #888888;*/

   }

   .newcol-btn:hover{

        background: linear-gradient(to top,#3c63e6,#5bedf0);

   }

   .searchB{

         background: linear-gradient(to top,#046e0a,#09e315);

         width: 50%;

         height: 5%;

         color: #fff;

         margin-top: 8%;

         border-radius: 8px;

   }

   .searchB:hover

   {

          background: linear-gradient(to top,#09e315,#046e0a);

          color: #fff;

   }

.tabs

{

    color: #041e87;



}

.nav-tabs > li.active > a.tabs {

  color: #00cc00;

}

.nav-tabs > li > a.tabs {

  color: #0066ff;

}

.main_menu{

  background: linear-gradient(to top, #828281,#c9c9c7,#828281);

  width: 40%;

  height: 7%;

 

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

</style>

</head>