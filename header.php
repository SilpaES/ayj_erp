
<?php

include('../config/database_connection.php');

?>
<style type="text/css">
  a:hover
  {
    text-decoration: none;
  }
/* side panel styles */
.sidenav {
  height: 33%;
  position: fixed;
  z-index: 1;
  top: 40;
  left: 0;
  background-color: #11111173;
  background: opacity(0.2);
  overflow-x: hidden;
  transition: 0.5s;
  padding-top: 10px;
  border-radius: 0px 10px 10px 0px;
}

.sidenav a {
  padding: 3px 3px 3px 32px;
  text-decoration: none;
  font-size: 25px;
  color: #818181;
  display: block;
  transition: 0.3s;
  margin-left: -25px !important;
}

.sidenav a:hover {
  color: #f1f1f1;
}

.sidenav .closebtn {
  position: absolute;
  top: 0;
  right: 10px;
  font-size: 36px;
  margin-left: 45px;
}

@media screen and (max-height: 450px) {
  .sidenav {padding-top: 15px;}
  .sidenav a {font-size: 18px;}
}
/*side anel style End*/

.onclick:active{
  padding: 8px;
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
.nav-tabs > li.active > a.tabs {
  color: #00cc00;
}
.nav-tabs > li > a.tabs {
  color: #0066ff;
}
.main_menu
{
  background: linear-gradient(to top, #828281,#c9c9c7,#828281);
  width: 40%;
  height: 7%;
 
}
/* The Close Button */
.close 
{
  color: #aaaaaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close:hover,
.close:focus 
{
  color: #000;
  text-decoration: none;
  cursor: pointer;
}
</style>
<script>
function showCoords(event) {
  var x = event.clientX;
  var y = event.clientY;
  if(x<=50 && y>=75)
  {
openNav();
  }
  else if(x>=50)
  {
 closeNav();
  }
}
function openNav() {
  document.getElementById("mySidenav").style.width = "50px";
}

function closeNav() {


  if($('#slide-homeback').prop("checked") == true)
  {
    	openNav();
  }
  else if($('#slide-homeback').prop("checked") == false)
  {
    
   document.getElementById("mySidenav").style.width = "8px";
  }

  
}
</script>
<body style="font-size: 11px;font-weight: bold;" onmouseover="showCoords(event)">

<div id="mySidenav" class="sidenav" onmouseover="openNav()">

  <input type="checkbox" id="slide-homeback" class="closebtn" onkeypress="closeNav()">
  <br>

 <a href="javascript:window.history.go(-1);" title="Go Backward">
  <img src="../uploads/back3.png" height="35px" width="35px" class="onclick" >
</a>
   <!--  &ensp;&ensp; -->
   <?php
   
if($_SESSION['role_id']==1 ||$_SESSION['role_id']==2)
 {
?>
<a href="../index.php"  title="Go Home">
<img src="../uploads/home3.png" height="35px" width="35px" class="onclick" >
</a> 
<?php
}
else
 {
?>
<a href="../user-home.php"  title="Go Home">
<img src="../uploads/home3.png" height="35px" width="35px" class="onclick" >
</a>
<?php
}
?>
    <!-- &ensp;&ensp; -->
<a href="javascript:window.history.go(1);"  title="Go Forward">
<img src="../uploads/back3.png" height="35px" width="35px" style=" transform: rotate(180deg);" class="onclick" >
</a> 

    <!-- &ensp;&ensp; -->
 <a href="../logout.php" title="Logout">
 <img src="../uploads/power3.png" height="35" width="35px" class="onclick" >
</a>

</div>
<div style="float: right">
  <a href="#" title="Calculator" onClick='window.open("../calculator.php", "_blank", "resizable=yes, scrollbars=yes, titlebar=yes, width=500, height=400")';>
  <img src="../uploads/calcu.png" height="35px" width="35px" class="onclick" >
</a>
 <a href="javascript:window.history.go(-1);" title="Go Backward">
  <img src="../uploads/back3.png" height="35px" width="35px" class="onclick" >
</a>
   <!--  &ensp;&ensp; -->
 <?php
   
if($_SESSION['role_id']==1 ||$_SESSION['role_id']==2)
 {
?>
<a href="../index.php"  title="Go Home">
<img src="../uploads/home3.png" height="35px" width="35px" class="onclick" >
</a> 
<?php
}
else
 {
?>
<a href="../user-home.php"  title="Go Home">
<img src="../uploads/home3.png" height="35px" width="35px" class="onclick" >
</a>
<?php
}
?>
    <!-- &ensp;&ensp; -->
<a href="javascript:window.history.go(1);"  title="Go Forward">
<img src="../uploads/back3.png" height="35px" width="35px" style=" transform: rotate(180deg);" class="onclick" >
</a> 
    <!-- &ensp;&ensp; -->
 <a href="../logout.php" title="Logout">
 <img src="../uploads/power3.png" height="35px" width="35px" class="onclick" >
</a>
</div>
</body>
