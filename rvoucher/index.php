<?php
session_start();
include('../config/database_connection.php');
$roleid =$_SESSION['role_id'];
$finyr =$_SESSION['finyr'];

if( $roleid == 1)
{
  $branch= $_SESSION['selbranch'] ;
}
else
{
  $branch=$_SESSION['branch'];
}
$query_com = "SELECT * FROM `company` WHERE id='".$_SESSION['company']."'";
$statement_company = $connect->prepare($query_com);
$statement_company->execute();
 $row_com = $statement_company->fetch(PDO::FETCH_ASSOC);

$query_branch = "SELECT * FROM `branch` WHERE id='".$branch."'";
$statement_branch = $connect->prepare($query_branch );
$statement_branch ->execute();
$row_branch = $statement_branch ->fetch(PDO::FETCH_ASSOC);

  
$smt = $connect->prepare("SELECT rcpno from `branch` where id='$branch'");
$smt->execute();
$invl = $smt->fetchAll();
?>
<html>
<head>
  <meta http-equiv="content-type" content="text/html; charset=utf-8">
  <title>Receipt Voucher</title>
<link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">  
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>
<!--<link rel="stylesheet" href="bootstrap.min.css">-->
<!--<link rel="stylesheet" type="text/css" href="custom-style.css"> -->

<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
<script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" type="text/css" href="http://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">

      <script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" /> 
    <script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
   <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/css/bootstrap-select.min.css" />
    <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.3/js/bootstrap-select.min.js"></script>
     <script type="text/javascript" src='https://cdn.jsdelivr.net/sweetalert2/6.3.8/sweetalert2.min.js'></script>
    <link media="screen" rel="stylesheet" href='https://cdn.jsdelivr.net/sweetalert2/6.3.8/sweetalert2.min.css' />
  <style type="text/css">
  @page { size: 8.5in 11in; margin: 0.5in }
  p { margin-bottom: 0.08in; direction: ltr; widows: 2; orphans: 2 }
/* The Modal (background) */
.modals {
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
  max-width: 70%;
  font-size: 14px;
  float: center;
  background-color: #fff;
  min-height: 30%;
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
h3{
  text-align: center;
}
#ok{

  float:center;
  margin-bottom:20px;
  margin-left:55%;
} 
  
</style>
</head>
<body lang="en-us" dir="ltr">
  <center>
    <div class="w3-container">
           <div class="w3-bar w3-black">
    <button class="w3-bar-item w3-button tablink w3-red" onclick="openCity(event,'menu1')">List Voucher</button>
    <button class="w3-bar-item w3-button tablink" onclick="openCity(event,'home')">New Voucher</button>

   
  </div>
  <br>
    <div class="tab-content">
              <div id="home" class="w3-container w3-border city" style="display:none">
<span style="padding-left:16%;">
<?php
include("../header.php");
?></span>
      <form method="post" action="insert.php" id="f1" name="f1" enctype="multipart/form-data">
      <div id="divToPrint">
      <!-- <div  style="margin-left: -350px; padding-top: 20px; border: 5px solid orange;border-radius: 5%;min-height: 450px;width: 75%"> -->
        <div style="margin-left: -350px; padding-top: 20px; border-radius: 5%;min-height: 450px;width: 75%">
        <div style="margin-left: 8.33333333%;width: 83.33333333%; float: left;position: relative;min-height: 1px;padding-right: 15px;padding-left: 15px;">
          <span style="padding-left: 20%; font-size: 23px; color: black; text-align: right;">Receipt voucher</span>

 <div style="margin-right: -15px;margin-left: -15px;">
            <div style="width: 25%; text-align: right;display: inline-block;"><img src="../uploads/logo.png"  width="180px"> </div> 
            <div style="width: 35%; text-align: right;display: inline-block;"></div>

            <div style="width: 38%; text-align: justify;display: inline-block;"><?php echo $row_com['name']; echo "<br>"; echo $row_branch['name']." Branch"; echo "<br>"; echo $row_branch['email']; echo "<br>"; echo "Mob.No:".$row_branch['tel'];?> 
          </div></div>
           <div style="margin-left: 800px; margin-top: -110px;">
            
                <img src="../pvoucher/tab1.png" height="40px" width="40px" onclick="load_sidebar(1)" title="Click here to Enter Bank Details"  style="background-color:#00A4CCFF;border-radius: 8px; border: 3px solid #F95700FF"><br><br>
         
              <img src="../pvoucher/tab2.png" height="40px" width="40px" onclick="load_sidebar(2)" title="Click here to Choose Your Attachment" style="background-color:#00A4CCFF;border-radius: 8px;  border: 3px solid #F95700FF">
            </div>  
       
          <hr style="border: solid 1px;">

        <div style="margin-right: -15px;">
          <div style="width: 12.33333333%;text-align: left;display: inline-block;">
            <label style="padding-top: 8px">Entry No&nbsp;:</label>
          </div>
          <div style="width: 33.3333%;text-align: left;display: inline-block;">
           <input type="text" name="recno" id="recno" class="text-line" value="<?php echo ++$invl[0]['rcpno'];?>" style="width: 75%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px; text-align: center;" readonly>
          </div>
          <div style="width: 10.33333333%;text-align: right;display: inline-block;margin-left: 16.66666667%;">
            <label style="padding-top: 8px">Date&nbsp;:</label>
          </div>
          <div style="width:25%;display: inline-block;">
            <?php
            $month = date('m');
            $day = date('d');
            $year = date('Y');
            $today = $day . '-' . $month . '-' . $year;
            ?>
            <input type="text" name="date" id="date" class="text-line" value="<?php echo $today; ?>" style="width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
          </div>
        </div>
        <br>
        <div style="margin-right: -15px;">
          <div style="width: 12.33333333%;text-align: left;display: inline-block;">
            <label style="padding-top: 8px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Type&nbsp;&nbsp;:</label>
          </div>
          <div style="width: 25%;text-align: left;display: inline-block;">
           <select name="role" name="role" onchange="myfunction(this.value)" style="width: 95%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
              <option value="Customer">Customer</option> <option value="Accounts">Accounts</option>
              <option value="Employee">Employee</option>
            </select>
          </div>


          <div style="width:10%;display: inline-block;">
            <label style="padding-top: 8px"></label>
          </div>
           <div style="width: 12.33%;text-align: left;display: inline-block;">
             
             </div>
            <div style="width: 10.66666667%;text-align: right;display: inline-block;">
            <label style="padding-top: 8px">From&nbsp;:</label>
          </div>
          <div style="width: 25.66666667%;text-align: left;display: inline-block;">
            <?php
            $smt1 = $connect->prepare("SELECT *  from emp ORDER BY ename ASC");
            $smt1->execute();

            $smt2 = $connect->prepare("SELECT * from accledger where lid>185 AND (branch_id=$branch or branch_id=0) ORDER BY name ASC");
            $smt2->execute();
            $smt3 = $connect->prepare("SELECT * from accledger where lid<=185 OR accgroupid=5 AND (branch_id=$branch or branch_id=0) ORDER BY name ASC");
            $smt3->execute();


            ?>
           <div id="accounts1">
            <select class="selectpicker form-control" data-show-subtext="true" data-live-search="true" name="apaidto" id="accounts" style="width: 91%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
              <option value="">--- Choose Name ---</option>
              <?php
              while($emp3 = $smt3->fetch(PDO::FETCH_ASSOC))
              {
                ?>

                <option value="<?php echo $emp3['lid']?>"><?php echo $emp3['name'];?></option>
                <?php
              }
              ?>
            </select>
            </div>
            <div id="customer1">
            <select class="selectpicker form-control" data-show-subtext="true" data-live-search="true" name="cpaidto" id="customer" style="display:none;width: 89%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
              <option value="">--- Choose Name ---</option>
              <?php
              while($emp2 = $smt2->fetch(PDO::FETCH_ASSOC))
              {
                ?>

                <option value="<?php echo $emp2['lid']?>"><?php echo $emp2['name'];?></option>
                <?php
              }
              ?>
            </select>
            </div>
            <div id="employee1">
            <select class="selectpicker form-control" data-show-subtext="true" data-live-search="true" name="epaidto" id="employee" style="display:none;width:89%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
              <option value="">--- Choose Name ---</option>
              <?php
              while($emp1 = $smt1->fetch(PDO::FETCH_ASSOC))
              {
                ?>

                <option value="<?php echo $emp1['emp_id'];?>"><?php echo $emp1['ename'];?></option>
                <?php
              }
              ?>
            </select>
</div>
          </div>
          <!-- <button onclick="custmerinsert()"><i class="fa fa-plus" aria-hidden="true" title="Customer Add" ></i></button> -->
        </div>
      </br>
     <div style="margin-right: -15px;">
          <div style="width: 8.33333333%;text-align: left;display: inline-block;">
         <label style="padding-top: 8px">Ledger&nbsp;&nbsp;&nbsp;:</label>
          </div> &nbsp;&nbsp;&nbsp;
         <div style="width: 24.33333333%;text-align: left;display: inline-block;">
          
           <?php
            $smt4 = $connect->prepare("SELECT * from accledger where lid=18 OR lid=14 OR accgroupid=5 AND (branch_id=$branch or branch_id=0) ORDER BY name ASC");
            $smt4->execute();
            ?> 
            <select class="selectpicker form-control" data-show-subtext="true" data-live-search="true" name="paidto" id="accounts123" style="width:75%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;" selected="selected">
              <option value="">--- Choose Name ---</option>
              <?php
              while($emp4 = $smt4->fetch(PDO::FETCH_ASSOC))
              {
                ?>

                <option value="<?php echo $emp4['lid']?>"><?php echo $emp4['name'];?></option>
                <?php
              }
              ?>
            </select>
          </div>

           <div style="width:10%;display: inline-block;">
            <label style="padding-top: 8px">PayType&nbsp;:</label>
          </div>
           <div style="width: 12.33%;text-align: left;display: inline-block;">
           	 <?php
           	  $query_mode = $connect->prepare("SELECT * from genopt where glist='PAYMODE' AND gid in (2,6,7,9,10,11)");
              $query_mode->execute();
            ?>
           	 <select id="paymode" name="paymode" class="form-control" onchange="load_Bank(0,this.value)">
           	 	 <?php
              while($result_mode = $query_mode->fetch(PDO::FETCH_ASSOC))
              {
                ?>

                <option value="<?php echo $result_mode['id']?>"><?php echo $result_mode['gcap'];?></option>
                <?php
              }
              ?>
           	 </select>
             </div>

           <div style="width: 10.33333333%;text-align: right;display: inline-block;">
         <label style="padding-top: 8px">&nbsp;&nbsp;&nbsp;&nbsp;Amount&nbsp;&nbsp;:</label>
        </div>
        <div style="width: 4.66666667%;text-align: right;display: inline-block;"> 
          <p style="font-size:25px">&#8377;</p> 
        </div>
      <div style="width:22%;display: inline-block;">
          <input type="text" name="amt" id="amt" class="form-control" value="0" required style="display: block;width: 100%;height: 34px;padding: 6px 12px;font-size: 14px;line-height: 1.42857143;color: #555;background-color: #fff;background-image: none;border: 1px solid #ccc;border-radius: 4px; text-align:right;">
        </div>
        </div>

      <div style="margin-right: -15px;min-height:39px;width: 100%">
        <div style="width: 15.666667%;text-align: center;display: inline-block; margin-left:-40px;">
          <label style="padding-top: 8px">Narration&nbsp;:</label>
        </div>
        <div style="width: 87%;text-align: left;display: inline-block;">
          <textarea class="text-line" rows="1" name="narration" id="narration"  style="width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;"></textarea>
        </div>
     </div>
     </div> <br>
      </div>

    </div>

     <!-- <div  style="margin-left: 950px; margin-top:-450px;padding-top: -200px; border: 5px solid orange;border-radius: 5%;min-height: 450px;width: 25%" id="Bank_details"> -->
      <div  style="margin-left: 950px; margin-top:-450px;padding-top: -200px; border-radius: 5%;min-height: 450px;width: 25%; display: none" id="Bank_details">
     	<h3>From Bank Details <img src="../uploads/close.png" height="30px" width="30px" style="margin-top: -30px; margin-left: 280px;" onclick="load_Bank(0,55)"></h3>
     	
          <div style="width: 30%;text-align: left;display: inline-block;">
          	 <label style="padding-top: 8px" id="date_cheque">Cheque Date&nbsp;:</label>
          </div>
          <div style="width: 60%;text-align: left;display: inline-block;">
           &nbsp;&nbsp;
         <input type="text" name="c_date" id="c_date" class="form-control" style="width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
		</div>
     	
     	<br>
          <div style="width: 30%;text-align: left;display: inline-block;">
          	 <label style="padding-top: 8px" id="no_cheque">Cheque No&nbsp;:</label>
          </div>
          <div style="width: 60%;text-align: left;display: inline-block;">
           &nbsp;&nbsp;
         <input type="text" name="c_no" id="c_no" class="form-control" style="width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
		</div>
     	
         <br>
          <div style="width: 30%;text-align: left;display: inline-block;">
          	 <label style="padding-top: 8px">Bank&nbsp;:</label>
          </div>
          <div style="width: 50%;text-align: left;display: inline-block;">
           &nbsp;&nbsp;
         <select name="c_bank" id="c_bank" class="form-control" onchange="load_Bank(1,this.value)">
         <option value="0">---Choose Your Bank--- </option>
 <?php
  $query = "SELECT * FROM `accledger` where accgroupid=5 ORDER BY name Asc";

$statement = $connect->prepare($query);

if($statement->execute())

{

  while($row = $statement->fetch(PDO::FETCH_ASSOC))

  {?>

    <option value="<?php echo $row['lid']; ?>"><?php echo $row['name']; ?></option>

<?php }

}
?>
 </select>

<input type="hidden" name="banknameid" id="banknameid" class="form-control" style="text-decoration: capitalize;"/>
<input type="text" name="bankname" id="bankname" placeholder="New Bank"  class="form-control" style="text-decoration: capitalize;" />
		</div>
 <div style="width: 10%;text-align: left;display: inline-block;">
           &nbsp;&nbsp;
     	<button type="button" name="new_bank" id="new_bank" class="btn btn-success btn-sm" onclick="insertnewbank()">
      <i class="glyphicon glyphicon-ok"></i></button>
   <input type="button" name="plus" id="plus" class="btn btn-primary btn-sm" value="+" onclick="bankinsert()" >
</div>
          <br>
          <div style="width: 30%;text-align: left;display: inline-block;">
          	 <label style="padding-top: 8px">A/c No&nbsp;:</label>
          </div>
          <div style="width: 60%;text-align: left;display: inline-block;">
           &nbsp;&nbsp;
         <input type="text" name="c_acno" id="c_acno" class="form-control" style="width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
		</div>
     	
          <br>  
          <div style="width: 30%;text-align: left;display: inline-block;">
          	 <label style="padding-top: 8px">Branch&nbsp;:</label>
          </div>
          <div style="width: 60%;text-align: left;display: inline-block;">
           &nbsp;&nbsp;
        <input type="text" name="c_branch" id="c_branch" class="form-control" style="width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
		</div>
     	
           <br>   
          <div style="width: 30%;text-align: left;display: inline-block;">
          	 <label style="padding-top: 8px">IFSC&nbsp;:</label>
          </div>
          <div style="width: 60%;text-align: left;display: inline-block;">
           &nbsp;&nbsp;
       <input type="text" name="c_ifsc" id="c_ifsc" class="form-control" style="width: 100%;background-color: transparent;color: black;outline: none;outline-style: none;border-top: none;border-left: none;border-right: none;border-bottom: dotted 1px;padding: 3px 10px;">
		</div> </div>
   <!--  <div  style="margin-left: 950px; margin-top:-450px;padding-top: -200px; border: 5px solid orange;border-radius: 5%;min-height: 450px;width: 25%" id="attach_details"> -->
    <div  style="margin-left: 950px; margin-top:-450px;padding-top: -200px; border-radius: 5%;min-height: 450px;width: 25%" id="attach_details">
     <br>
       <label style="color: red">Any Attachment <img src="../uploads/close.png" height="30px" width="30px" style="margin-top: -30px; margin-left: 280px;" onclick="load_Bank(0,55)"></label>
       <br><br><input type="file" name="attachment1"  accept= image/*><br><br>
      <input type="file" name="attachment2"  accept= image/*><br><br>
         <input type="file" name="attachment3"  accept= image/*>
       </div>
         
     

<br>
        <div class="row">
            <div class="col-md-5">
               
            </div>
          <div class="col-md-4" align="right">
             
            <input type="submit" value="Save [F2]" class="btn btn-success" name="save" >
            <input type="button" value="Print [F4]" class="btn btn-primary" name="print" id="print" disabled>
            <input type="button" value="Close" class="btn btn-danger" onclick="javascript:window.close()" id="close">
          
          </div>
          <div class="col-md-3">
           
            </div>
        </div>
      </form>
        </div></div></div>
        <script>
function openCity(evt, cityName) {
  var i, x, tablinks;
  x = document.getElementsByClassName("city");
  for (i = 0; i < x.length; i++) {
    x[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablink");
  for (i = 0; i < x.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" w3-red", "");
  }
  document.getElementById(cityName).style.display = "block";
  evt.currentTarget.className += " w3-red";
}
</script>

      <div id="menu1" class="w3-container w3-border city">



 <span style="padding-left: 10%; font-size: 23px; color: green; text-align: right;">Receipt voucher</span>
  
 <span style="padding-left:16%;">
                            <?php

                            include("../header.php");

                            ?></span>
                     
                      <hr>
                        <?php
            $month = date('m');
            $day = date('d');
            $year = date('Y');
            $today = $day . '-' . $month . '-' . $year;
            ?>
<form name="test">
                          <div class="row">
                            <div class="col-md-2 col-md-offset-1">From Date<input type="text"  class="form-control" id="dfrom" name="dfrom" value="<?php echo $today; ?>" autocomplete="off"></div>
                            <div class="col-md-2">To Date<input type="text" name="dto" class="form-control" id="dto" value="<?php echo $today; ?>" autocomplete="off"></div>
                           <div class="col-md-2">Search By<select id="searchby"  name="searchby" class="form-control">
                  <option value="1">Voucher No</option>
                  <option value="2">Customer Name</option>
                </select></div>

                            <div class="col-md-2">Description<input type="text" name="searchby_value"  id="searchby_value" class="form-control"></div>
                            <div class="col-md-2"><br><button type="button" class="btn btn-success" onclick="getsid()">Search...<i class="fa fa-search"></i></button></div>
                          </div>
<div id="result">
      
    </div>
                        </div>

     </form>


</div></div>

  <!-- Modal No:1-- load Bank-->
  <div id="Bank_Modal" class="modals">

  <!-- Modal content -->
  <div class="modal-contents" style="max-width: 45%;">
     <span class="close" name="close">&times;</span>
   <label style="text-align: center;">Bank Details </label>

 <div style="background-color: lightblue; width: 100%; height: 230px;">
     <div class="form-group col-md-12" style="background-color: lightblue;">
            <div class="col-md-6" style="background-color: lightblue;">
             Cheque Date :
    <br>
   <input type="text"  id="cheq_date" name="cheq_date" class="form-control" />
   </div>
   <div class="col-md-6" style="background-color: lightblue;">
     Cheque No :
     <input type="text" name="cheq_no" id="cheq_no" placeholder="Cheque No."  class="form-control" style="text-transform: uppercase;" />
   </div>
 </div>
 <div class="form-group col-md-12" style="background-color: lightblue;">
            <div class="col-md-5" style="background-color: lightblue;" id="demo">
             Bank :
    <br>
  <select name="bank" id="bank"  
                     class="form-control" onclick="getBank()" selected="selected">
                    <option value="0">---Choose Your Bank--- </option>
                    <?php
                     $query = "SELECT * FROM `accledger` where accgroupid=5 ORDER BY name Asc";

$statement = $connect->prepare($query);

if($statement->execute())

{
$i=0;
  while($row = $statement->fetch(PDO::FETCH_ASSOC))

  {$i++;
  	?>

    <option value="<?php echo $i ?>"><?php echo $row['name']; ?></option>

<?php }

}
?>
</select>
 <input type="hidden" name="banknameid" id="banknameid" class="form-control" style="text-decoration: capitalize;"/>
<input type="text" name="bankname" id="bankname" placeholder="New Bank"  class="form-control" style="text-decoration: capitalize;" />

</div>
<div class="col-md-1" style="background-color: lightblue;" >
<br>  
<button type="button" name="new_bank" id="new_bank" class="btn btn-success btn-sm" onclick="insertnewbank()">
      <i class="glyphicon glyphicon-ok"></i></button>
   <input type="button" name="plus" id="plus" class="btn btn-primary btn-sm" value="+" onclick="bankinsert()" >

              </div>
 

   <div class="col-md-6" style="background-color: lightblue;">
   	 A/c No. :
    <br>
  <input type="text" class="form-control" placeholder="Account Number"  id="accnumber" name="accnumber" style="text-transform: uppercase;"  />
  
   </div>
 </div>
 <div class="form-group col-md-12" style="background-color: lightblue;">
            <div class="col-md-6" style="background-color: lightblue;">
         Bank Branch :
   <input type="text" class="form-control" placeholder="Bank Branch" id="branch" name="branch"  />
   </div>
   <div class="col-md-6" style="background-color: lightblue;">
   IFSC Code
    <input   class="form-control text1" placeholder="IFSC Code" id="ifsc" name="ifsc" style="text-transform: uppercase;"  type="text"  onkeypress="return IsAlphaNumeric(event);" ondrop="return false;" onpaste="return false;" style="text-transform: uppercase;"  />
   </div>
 </div>
</div>
<div class="row">
 <div class="form-group col-md-12">
            <div class="col-md-8">
            </div>
             <div class="col-md-1">
          
   </div><div class="col-md-1"></div>
     <div class="col-md-1">
     	<br>
            <button style="float: right; margin-top: -5px;"  type="button" class="btn btn-success btn-sm" id="insert_voucher" name="insert_voucher"  onclick="voucher_save()">
     Save</button></div>
   </div>



    </div>
    </div>    
<!-- The Modal -->
<div id="osModal" class="modals">

  <!-- Modal content -->
  <div class="modal-contents">
    <span class="close">&times;</span>
    
          <div class="form-group">

          <form name="testform" id="testform" method="post">

             <div class="row">
              
                  <div class="col-lg-10">
                  
                    <h4 class="text-center">New Ledger</h4>   </div>
                    <div class="col-sm-2">
                        <input type="checkbox" name="active">
                        &nbsp;&nbsp;Active</div></div>
           <hr>
           <div id="error"></div>
           <div id="error1"></div>
           <div id="error2"></div>
                  <div class="row">
                    <div class="col-sm-2">Ledger</div>
                                 <div class="col-sm-6">
                                      <input type="text" class="form-control" id="newcustname" placeholder="Ledger Name" required="true"
                                 onchange="coderep(this.value);"  name="newcustname" style="text-transform: capitalize;"/></div>
                           

                    <div class="col-sm-1">Code</div>
                             <div class="col-sm-3"> <input type="text" class="form-control" placeholder="Code" required="true"  id="newcode" name="newcode" style="text-transform: uppercase;" readonly /></div>
                                </div>
                                 <br>
                            
                               <div class="row">
                                 <div class="col-sm-2">
                           A/C Group</div>
                              <div class="col-sm-6">
                            <select name="accgroup" id="accgroup" required="true"   
                     class="form-control" >
                  <option value="20" selected="true">Sundry Debtors</option>
                  <?php
                  $query = "SELECT * FROM accgroup ORDER BY id desc";
$statement = $connect->prepare($query);
if($statement->execute())
{
  while($row = $statement->fetch(PDO::FETCH_ASSOC))
  { ?>
    <option value="<?php echo $row['id']; ?>"><?php echo $row['groupname']; ?></option>
  <?php }
}
?>
                  </select> </div>

                    <div class="col-sm-1">Mobile</div>
                             <div class="col-sm-3"> <input  class="form-control" placeholder=" Mobile Number" 
                             required="true"  name="newmobileno" id="newmobileno" onchange="phonenumber(this.value,'newmobileno');" onkeypress="return isNumberKey(event)" ondrop="return false;"
onpaste="return false;" type="number" required /></div>
                                
                             </div>
                          <br>
                          
                              <div class="row">
                    <div class="col-sm-2">Address</div>
                            <div class="col-sm-10">  <textarea name="newaddress"  class="form-control" placeholder="Address"  id="newaddress" rows="1"/></textarea></div>

                       </div>
                                 <!-- <th>Area</th>
                                  <td>
                 <a href=""><i class="fa fa-plus" style="float:right; margin-top:-25px; "></i></a></td>
                              </tr>-->
                              <br>
                               <div class="row">
                                <div class="col-sm-2">Phone</div>
                                 <div class="col-sm-6"> <input type="text" class="form-control" onchange="phonenumber(this.value,'phoneno');"  placeholder="Phone Number"  id="phoneno" onkeypress="return isNumberKey(event)"/></div>
                    <div class="col-sm-1">Email</div>
                             
                    <div class="col-sm-3"><input type="email" onchange="validateEmail(this.value,'email');" class="form-control" placeholder="Email Address" id="email" name="email"  onblur="checkEmail(this.value)"  />
                                <span style="color:red"></div>
 
                    </div>
                                 <br>
                               <div class="row">
                    <div class="col-sm-2">Credit Days</div>
                             
                    <div class="col-sm-6"><input type="number" class="form-control" placeholder="Credit Days" name="creditdays" value="{{creditdays}}"  step="1"   onkeypress="return isNumberKey(event)" style="text-align:right"/>
                                </div>
   
                    <div class="col-sm-2"> 
                                 
                    <input type="number" class="form-control" placeholder="Interest(%)"  ng-model="interest" name="interest"  ng-max="100"  prevent-typing-greater step="any" /></div>
<div class="col-sm-2">
<input type="number" class="form-control" placeholder="Discount(%)"  ng-model="disc" name="disc"  ng-max="100"  prevent-typing-greater step="any" />

                      
                                </div></div>

 <br>
                               <div class="row">
                    <div class="col-sm-2">Bank</div>
                             
                    <div class="col-sm-10"><select name="bank" id="bank"  
                     class="form-control">
                    <option value="0">---Choose Your Bank--- </option>
                    <?php
                     $query = "SELECT * FROM `accledger` where accgroupid=5";

$statement = $connect->prepare($query);

if($statement->execute())

{

  while($row = $statement->fetch(PDO::FETCH_ASSOC))

  {?>

    <option value="<?php echo $row['lid']; ?>"><?php echo $row['name']; ?></option>

<?php }

}
?>
                
                  </select> 
                                </div></div><br>
                                 <div class="row">
                    <div class="col-sm-2">A/c No.</div>
                             
                    <div class="col-sm-10">
                     <input type="number" class="form-control" placeholder="Account Number"  name="accnumber" value="{{accnumber}}"  />
                                </div></div><br>
     <div class="row">
                    <div class="col-sm-2">Bank Branch</div>
                                 
                    <div class="col-sm-6"><input type="text" class="form-control" placeholder="Bank Branch "  ng-model="branch" name="branch"  />
                                </div>

                    <div class="col-sm-1">IFSC Code</div>
                             
                    <div class="col-sm-3"><input   class="form-control text1" placeholder="IFSC Code" ng-model="ifsc" name="ifsc" style="text-transform: uppercase;"  type="text"  onkeypress="return IsAlphaNumeric(event);" ondrop="return false;"
onpaste="return false;" />                       </div></div>
                                <br>
   <div class="row">
                    <div class="col-sm-2">GST No</div>
                             
                    <div class="col-sm-6"><input type="text" class="form-control" placeholder="GST No" ng-model="gstno" name="gstno" style="text-transform: uppercase;"  />
                                </div>
                    <div class="col-sm-1">PAN No</div>
                                 
                    <div class="col-sm-3"><input type="text" class="form-control text1" placeholder="PAN No"  ng-model="panno" name="panno" style="text-transform: uppercase;"    onkeypress="return IsAlphaNumeric(event);" ondrop="return false;"
onpaste="return false;"/>
                                </div></div>
                                 <br>
                  <div class="row">             
   
                    <div class="col-sm-2">Reg. No</div>
                                 
                    <div class="col-sm-6"><input type="text" class="form-control" placeholder="Registration No"  ng-model="regno" name="regno" style="text-transform: uppercase;" />
                                </div>
                           
                             
                                  <div class="col-sm-1"> Remarks </div>
                           <div class="col-sm-3"><textarea class="form-control"  ng-model="remarks"  name="remarks" placeholder="Remarks" rows="1" /></textarea></div>
                           

                       </div>
                   </div>
                 
          <div class="modal-footer">

              <input type="hidden" name="hidden_id" value="" />

              <input type="button" name="submit" id="submit" onclick="insertCust()" class="btn btn-info" value="Save" />

              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

            </div>
            
            </form>
  </div>

</div>       

 

 <script type="text/javascript">
$(function() {
  var currentYear = (new Date).getFullYear();
  var currentMonth = (new Date).getMonth();
  var currentDay = (new Date).getDate();

  $("#date").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
  $("#dfrom").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
  $("#dto").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
 $("#cheq_date").datepicker({
   
    dateFormat: 'dd-mm-yy',
    // minDate: new Date(currentYear, currentMonth, currentDay)
  });
  $("#c_date").datepicker({
   
    dateFormat: 'dd-mm-yy',
    // minDate: new Date(currentYear, currentMonth, currentDay)
  });
    document.getElementById('new_bank').style.display="none";
    document.getElementById('bankname').style.display="none";
    $("#accounts123").val(18).change();
    document.getElementById('narration').value="Cash Received Against";
    $("#Bank_details").fadeOut();
    $("#attach_details").fadeOut();
});
 
    function custmerinsert(){
   
    var r = confirm(" Customer not exist!.Do you want register new customer?");
    if (r == true) {
    var modal = document.getElementById('osModal');
    modal.style.display = "block";
    document.getElementById("newcustname").value=value;
    coderep(value);
    }
    else{
       document.getElementById("custname").focus(); 
    }
 

}
function insertCust(){
    if((document.getElementById("error").innerHTML == '')&&(document.getElementById("error1").innerHTML =='')&&(document.getElementById("error2").innerHTML ==''))
    {
   $.ajax({
    url: 'customer.php',
    type: 'POST',
     data:$("#testform").serialize(),
    success: function(data){ //alert(data);
     var modal = document.getElementById('osModal');
     modal.style.display = "none";
     var obj = JSON.parse(data);
    location.reload();
        }
    });
}
else{
    alert("Fill values");
}
}
var spans = document.getElementsByClassName("close")[0];
// When the user clicks on <span> (x), close the modal
spans.onclick = function() {
    var modal = document.getElementById('osModal');
  modal.style.display = "none";
   var modal1 = document.getElementById('Bank_Modal');
  modal1.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    var modal = document.getElementById('osModal');
  if (event.target == modal) {
    modal.style.display = "none";
  }
  var modal1 = document.getElementById('Bank_Modal');
  if (event.target == modal1) {
    modal1.style.display = "none";
  }
} 
function getsid()
 {
   var ddfrom = document.getElementById('dfrom').value;
   var ddto =  document.getElementById('dto').value;
   var searchby =  document.getElementById('searchby').value;
 var searchby_value= document.getElementById('searchby_value').value;


   $.ajax({
    url: 'voucherajax.php',
    type: 'post',
    data: {ddfrom: ddfrom , ddto: ddto,searchby:searchby,searchby_value:searchby_value},
    success: function(response){ 
//alert(response);
$('#result').html(response);
     
    }
  });
   
 }
  $(document).keydown(function(e) {
if (e.keyCode == 27) {
    var ok = confirm("Close the current tab ?");
    if(ok==true)
    {
        window.close ();
    }
         }
    });
      document.onkeydown = function(e) {
      // keycode for F5 function
      if (e.keyCode === 116) {
        var r = confirm("Are you want to refresh?");
    if (r == true) {
        return true;
    }
    else{
         return false;
    }
      }
     
    };

</script>
    </div>
    
    
    </center>
    </body>
    </html>
    <script type="text/javascript"> 
      function bankinsert(){
    swal({
                title: 'Want To Add New Bank ?',
                showCancelButton: true,
                showConfirmButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                confirmButtonClass: 'btn btn-success',
                cancelButtonClass: 'btn btn-danger',
                type: 'warning',
                buttonsStyling: false
            }).then(function (yes) {
                // Called if you click Yes.
                if (yes) {

                  document.getElementById('bank').style.display="none";
                  document.getElementById('c_bank').style.display="none";
    			document.getElementById('plus').style.display="none";
    			document.getElementById('new_bank').style.display="block";
    			document.getElementById('bankname').style.display="block";
    			
                }
            },
            function (no) {
                // Called if you click No.
                if (no == 'cancel') {
                    swal('Cancelled', '', 'error');
                }
            });
    
    
}
 function insertnewbank(){
  var bankname = document.getElementById('bankname').value;

$.ajax({
    url: '../salesinvoice/insert_newbank.php',
    type: 'post',
    data:{'bankname':bankname},
    success: function(response){
    document.getElementById('banknameid').value=response;
      swal('Success', '', 'success');
 document.getElementById('new_bank').setAttribute("disabled","disabled");
 document.getElementById('bankname').readOnly = true;
    }
  });

} 
   
    function load_sidebar(value)
{
  if(value==1)
  {
    $("#Bank_details").fadeIn("slow");
    $("#attach_details").fadeOut("slow");
  }
  if(value==2)
  {
    $("#Bank_details").fadeOut("slow");
    $("#attach_details").fadeIn("slow");
  }
}
    function load_Bank(i,value)
    {
      if(i==0)
      {
      if(value==59)
      {
        $("#accounts123").val(14).change();
        var string = document.getElementById("narration").value;
        str = string.split(" ");
        var res = string.replace(str[0], "Cheque");
        document.getElementById("narration").value = res;
      var date = document.getElementById("date").value;
        $("#cheq_date").datepicker({
          dateFormat: 'dd-mm-yy',
          minDate:date
        });
        $("#c_date").datepicker({
          dateFormat: 'dd-mm-yy',
          minDate:date
        });
        document.getElementById("cheq_date").value = date;
        $("#Bank_details").fadeIn("slow");
        $("#date_cheque").text('Cheque Date');
        $("#no_cheque").text('Cheque No');
        $("#attach_details").fadeOut("slow");
      }
      else if(value==55)
      {
        $("#accounts123").val(18).change();
        var string = document.getElementById("narration").value;
        str = string.split(" ");
        var res = string.replace(str[0], "Cash");
        document.getElementById("narration").value = res;
        $("#Bank_details").fadeOut("slow");
        $("#attach_details").fadeOut("slow");
      }
        else if(value==563)
      {
        $("#accounts123").val(14).change();
       var string = document.getElementById("narration").value;
        str = string.split(" ");
        var res = string.replace(str[0], "NEFT");
        document.getElementById("narration").value = res;
        $("#Bank_details").fadeIn("slow");
        $("#date_cheque").text('NEFT Date');
        $("#no_cheque").text('NEFT No');
          $("#attach_details").fadeOut("slow");
      }
       else if(value==564)
      {
        $("#accounts123").val(14).change();
       var string = document.getElementById("narration").value;
        str = string.split(" ");
        var res = string.replace(str[0], "RTGS");
        document.getElementById("narration").value = res;
         $("#Bank_details").fadeIn("slow");
        $("#date_cheque").text('RTGS Date');
        $("#no_cheque").text('RTGS No');
          $("#attach_details").fadeOut("slow");
      }
       else if(value==565)
      {
        $("#accounts123").val(14).change();
       var string = document.getElementById("narration").value;
        str = string.split(" ");
        var res = string.replace(str[0], "IMPS");
        document.getElementById("narration").value = res;
        $("#Bank_details").fadeIn("slow");
        $("#date_cheque").text('IMPS Date');
        $("#no_cheque").text('IMPS No');
          $("#attach_details").fadeOut("slow");
      }
    }
    else if(i==1)
{
  var c_bank = document.getElementById("c_bank").value;
  if(c_bank!=0)
     $.ajax({
    url: '../pvoucher/load_Bank.php',
    type: 'post',
    data: {accid:c_bank},
    success: function(response){ 
    var obj = JSON.parse(response);
    console.log(obj);
document.getElementById("c_acno").value = obj['bankacno'];
document.getElementById("c_branch").value = obj['bankbr'];
document.getElementById("c_ifsc").value = obj['bankbrIFSC'];
}
  });
   
  }
    }   
    function voucher_save()
    {
   		document.getElementById('c_date').value = document.getElementById('cheq_date').value;
    	document.getElementById('c_no').value = document.getElementById('cheq_no').value;
    	if(document.getElementById("bank").value==0)
    	{document.getElementById('c_bank').selectedIndex = document.getElementById("banknameid").value;
    	}
    else{
    document.getElementById('c_bank').selectedIndex = document.getElementById("bank").value;
    }
    	 
    	document.getElementById('c_acno').value = document.getElementById('accnumber').value;
    	document.getElementById('c_branch').value = document.getElementById('branch').value;
    	document.getElementById('c_ifsc').value = document.getElementById('ifsc').value;
    	
      var modal1 = document.getElementById('Bank_Modal');
      modal1.style.display = "none";
     }
    
    
 </script>
    <script>
      $(function() {
        var currentYear = (new Date).getFullYear();
        var currentMonth = (new Date).getMonth();
        var currentDay = (new Date).getDate();

        $("#mydate").datepicker({
          minDate: new Date((2015 - 1), 12, 1),
          dateFormat: 'dd-mm-yy',
          maxDate: new Date(currentYear, currentMonth, currentDay)
        });
        document.getElementById("employee1").style.display = "none";
        document.getElementById("customer1").style.display = "block";
        document.getElementById("accounts1").style.display = "none";
      });
      function myfunction(value)
      {
        if(value=="Accounts")
        {
          document.getElementById("employee1").style.display = "none";
           document.getElementById("customer1").style.display = "none";
          document.getElementById("accounts1").style.display = "block";
        }
        if(value=="Customer")
        {
           document.getElementById("accounts1").style.display = "none";
          document.getElementById("employee1").style.display = "none";
          document.getElementById("customer1").style.display = "block";
        }
        if(value=="Employee")
        {
           document.getElementById("accounts1").style.display = "none";
          document.getElementById("customer1").style.display = "none"  
          document.getElementById("employee1").style.display = "block";

        }
      }
      </script>
      <script type="text/javascript">
        document.onkeydown = function(e) {
      // keycode for F5 function
      if (e.keyCode === 116) {
        var r = confirm("Are you want to refresh?");
    if (r == true) {
        return true;
    }
    else{
         return false;
    }
      }
     
    };

    $(document).keydown(function(e) {
if (e.keyCode == 27) {
    var ok = confirm("Close the current tab ?");
    if(ok==true)
    {
        window.close ();
    }
         }
    });
</script>
  
 <!-- ------- Actived User in chat box------------- -->
<?php 
include('../footer.php');
?>
<!-- ------- End Actived User in chat box------------- -->