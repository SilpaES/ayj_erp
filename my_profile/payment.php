 <?php
 session_start();
 include('../config/database_connection.php');

 if(empty($_SESSION['username'])) {
   header('Location:login.php');
 }
 $u_name=$_SESSION['u_name'];

 $result = mysqli_query($con, "SELECT * from mst_user WHERE username='" . $_SESSION["username"] . "'");
 $row = mysqli_fetch_array($result);
 $photo=$row['photo'];
 $reg_id=$row['reg_id'];
 $userid=$row['userid'];
 $photo1=$row['photo'];
 if (isset($_POST['submit'])) {
  if (password_verify($_POST["currentPassword"],$row["password"])) {
   $photo1=$_FILES['image']['name'];
   if($_POST['newPassword']=='')
   {
     $_POST['newPassword']=$row['password'];
   }
   move_uploaded_file($_FILES['image']['tmp_name'],"../uploads/".$photo1); 
   if(!empty($photo1))
   {
    $photo1=$userid."-".$_FILES['image']['name'];
     mysqli_query($con, "UPDATE mst_user set phno='" . $_POST["phno"] . "',mailid='" . $_POST["email"] . "',password='" .password_hash($_POST["newPassword"],PASSWORD_DEFAULT). "' , photo='$photo1' WHERE username='" . $_SESSION["u_name"] . "'");
   }
   else
   {

     mysqli_query($con, "UPDATE mst_user set phno='" . $_POST["phno"] . "',mailid='" . $_POST["email"] . "',password='" .password_hash($_POST["newPassword"],PASSWORD_DEFAULT). "' WHERE username='" . $_SESSION["u_name"] . "'");
   }
   ?>
   <script>
    alert("Profile Details updated");
    window.location.href="";
  </script>
  <?php

} else
{
  ?>
  <script>
    alert("Current Password is not correct");
  </script>

  <?php
}

}

?>
<html>
<head>
  <title>My Profile</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- This page CSS -->

  <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
  <link href="../dist/css/style.css" rel="stylesheet">

  <link href="//netdna.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
  <script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
  <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
  <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/logos/<?php echo $_SESSION['logo']; ?>">
  <link rel="stylesheet" type="text/css" href="../styles.css" />
  <script src="../dist/datatable/jquery.min.js"></script>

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
      <li class="active"><a href="#tab1default" data-toggle="tab" onclick="background(1)">Account Settings</a></li>
      <?php if ($_SESSION['role_id']==1) 
      {
        ?>
        <li><a href="#tab2default" data-toggle="tab" onclick="background(2)">Payment</a></li>
        <li><a href="#tab3default" data-toggle="tab" onclick="background(1)">Theme Settings</a></li>
      <?php } ?>

    </ul>
  </div>
  <div class="panel-body">
    <div class="tab-content">
      <div class="tab-pane fade in active" id="tab1default" >
        <center>


<style type="text/css">
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;900&display=swap');

input {
  caret-color: red;
}

body {
  margin: 0;
  width: 100vw;
  height: 100vh;
  background: #ecf0f3;
  display: flex;
  align-items: center;
  text-align: center;
  justify-content: center;
  place-items: center;
  overflow: hidden;
  font-family: poppins;
}

.container {
  position: relative;
  width: 350px;
  height: 500px;
  border-radius: 20px;
  padding: 40px;
  box-sizing: border-box;
  background: #ecf0f3;
  box-shadow: 14px 14px 20px #cbced1, -14px -14px 20px white;
}

.brand-logo {
  height: 100px;
  width: 100px;
  background: url("https://img.icons8.com/color/100/000000/twitter--v2.png");
  margin: auto;
  border-radius: 50%;
  box-sizing: border-box;
  box-shadow: 7px 7px 10px #cbced1, -7px -7px 10px white;
}

.brand-title {
  margin-top: 10px;
  font-weight: 900;
  font-size: 1.8rem;
  color: #1DA1F2;
  letter-spacing: 1px;
}

.inputs {
  text-align: left;
  margin-top: 30px;
}

label, input, button {
  display: block;
  width: 100%;
  padding: 0;
  border: none;
  outline: none;
  box-sizing: border-box;
}

label {
  margin-bottom: 4px;
}

label:nth-of-type(2) {
  margin-top: 12px;
}

input::placeholder {
  color: gray;
}

input {
  background: #ecf0f3;
  padding: 10px;
  padding-left: 20px;
  height: 50px;
  font-size: 14px;
  border-radius: 50px;
  box-shadow: inset 6px 6px 6px #cbced1, inset -6px -6px 6px white;
}

button {
  color: white;
  margin-top: 20px;
  background: #1DA1F2;
  height: 40px;
  border-radius: 20px;
  cursor: pointer;
  font-weight: 900;
  box-shadow: 6px 6px 6px #cbced1, -6px -6px 6px white;
  transition: 0.5s;
}

button:hover {
  box-shadow: none;
}



h1 {
  position: absolute;
  top: 0;
  left: 0;
}
</style>


         <form name="frmChange" method="post" action="" onSubmit="return validatePassword()"enctype="multipart/form-data">
           <div style="width: 600px; height:500px">
            <div class="message"><?php if(isset($message)) { echo $message; } ?></div>
       <div class="inputs">     <table border="0" cellpadding="10" cellspacing="0"  width="500" align="center" class="tblSaveForm">

              <div style=" margin-left: 250px;">
               <img id="blah" src="../uploads/<?php echo $row['photo'] ?>" alt="Your Image" height="100px" width="125px"/>
               <input name="image" type="file" class="input-sm" accept="image/*" id="imgInp" onchange="readURL(this)" >
             </div>
             <tr>
              <td width="40%"><br><label style="font-size:20px">Email</label></td>
              <td width="60%"><br><input type="email" name="email" id="email" value="<?php echo $row['mailid']?>" /></td>
            </tr>
            <tr>
              <td width="40%"><br><label style="font-size:20px">Current Password</label></td>
              <td width="60%"><br><input type="password"
                name="currentPassword" id="current" /><td onclick="myFunction(1)">
                  <i class="fa fa-eye-slash" id="cur1"></i><i class="fa fa-eye" id="cur2" style="display:none"></i></td><span
                  id="currentPassword" class="required"></span></td>
                </tr>
                <tr>
                  <td><br><label style="font-size:20px">New Password</label></td>
                  <td><br><input type="password" name="newPassword" id="new" /><td onclick="myFunction(2)"><i class="fa fa-eye-slash" id="new1"></i><i class="fa fa-eye" id="new2" style="display:none"></i></td><span id="newPassword"
                  class="required"></span></td>
                </tr>
                <td><br><label style="font-size:20px">Confirm Password</label></td>
                <td><br><input type="password" name="confirmPassword"
                  id="confirm" /><td onclick="myFunction(3)"><i class="fa fa-eye-slash" id="con1"></i><i class="fa fa-eye" id="con2" style="display:none"></i></td><span id="confirmPassword"
                  class="required"></span></td>
                </tr>
                <tr>
                  <td width="40%"><br><label style="font-size:20px">Phone No.</label></td>
                  <td width="60%"><br><input type="text" name="phno" id="phno" value="<?php echo $row['phno']?>" /></td>
                </tr>
                <tr>

                  <td colspan="2"><br><center><input type="submit" name="submit"  value="Submit" class="btnSubmit"></center></td>
                </tr>
              </table>
            </div>
            </div>
          </form>
        </center>

      </div>
      <div class="tab-pane fade" id="tab2default" >
        <center> <h3 style="color: #fff">Details of Application Registration</h3><hr style="width: 5%">
         <br><br>
         <table   align="center" class="table box">
           <tr>
            <td width="20%">Application Name</td>
            <td width="3%">:</td>
            <td width="27%">ERP Basic Version</td>
            <td width="20%" style="border-left: solid 1px">Registered Person</td>
            <td width="3%">:</td>
            <td width="27%"><?php echo $app_data['cname']?></td>
          </tr> 
          <tr>
            <td>Registered Mail id</td>
            <td>:</td>
            <td><?php echo $app_data['email']?></td>
            <td style="border-left: solid 1px">Registered Phone</td>
            <td>:</td>
            <td><?php echo $app_data['ph1']?></td>
          </tr>
          <tr>
            <td>Registration Date</td>
            <td>:</td>
            <td><?php echo $app_data['regdt']?></td>
            <td style="border-left: solid 1px">Date of Expiry</td>
            <td>:</td>
            <td><?php echo $app_data['expdt']?></td>
          </tr>
          <tr>
            <td>Amount Paid</td>
            <td>:</td>  
            <td>Nill</td>
            <td style="border-left: solid 1px">Available Days</td>
            <td>:</td>
            <td id="demo"></td>
          </tr>
        </table>
        
        <div class="row">
        	<div class="col-md-4">
        		<div class="box">
        		<h3><i class="fa fa-rupee-sign fa-xs"></i>100/1 Month</h3><hr>
        		<p class="text-justify" style="padding:10px 10px 10px 10px">
        			<i class="fas fa-bolt"></i> Inventory classification can handle the most complex products<br><br>
        			<i class="fas fa-bolt"></i> Module level and function level security based on user<br><br>
        			<i class="fas fa-bolt"></i> integrates with e-commerce and logistics solutions<br><br>

        			<form action="save-payment.php" method="POST">
        				<!-- Note that the amount is in paise = 50 INR -->
        				<script
        				src="https://checkout.razorpay.com/v1/checkout.js"
        				data-key="rzp_live_0cksUJO28lQ0QD"
        				data-amount="100"
        				data-buttontext="Purchase"
        				data-name="AYJSOFT"
        				data-description="ERP Purchase Payment"
        				data-image="../assets/images/ayj-logo.png"
        				data-prefill.name="<?php echo $app_data['cname'] ?>"
        				data-prefill.contact="<?php echo $app_data['ph1'] ?>"
        				data-prefill.email="<?php echo $app_data['email'] ?>"
        				data-theme.color="rgb(99, 114, 255)"
        				data-buttoncss="text-danger"
        				></script>
        				<input type="hidden" value="<?php echo $reg_id ?>" name="reg_id">
        				<input type="hidden" value="100" name="payment_amount">
        			</form>
        		</p>
        	</div>
        	</div>
        	<div class="col-md-4">
        		<div class="box">
        		<h3><i class="fa fa-rupee-sign fa-xs"></i>200/3 Month</h3><hr>
        		<p class="text-justify" style="padding:10px 10px 10px 10px">
        			<i class="fas fa-bolt"></i> Inventory classification can handle the most complex products<br><br>
        			<i class="fas fa-bolt"></i> Module level and function level security based on user<br><br>
        			<i class="fas fa-bolt"></i> integrates with e-commerce and logistics solutions<br><br>
        			<form action="save-payment.php" method="POST">
        				<!-- Note that the amount is in paise = 50 INR -->
        				<script
        				src="https://checkout.razorpay.com/v1/checkout.js"
        				data-key="rzp_live_0cksUJO28lQ0QD"
        				data-amount="200"
        				data-buttontext="Purchase"
        				data-name="AYJSOFT"
        				data-description="ERP Purchase Payment"
        				data-image="../assets/images/ayj-logo.png"
        				data-prefill.name="<?php echo $app_data['cname'] ?>"
        				data-prefill.contact="<?php echo $app_data['ph1'] ?>"
        				data-prefill.email="<?php echo $app_data['email'] ?>"
        				data-theme.color="rgb(99, 114, 255)"
        				data-buttoncss="text-danger"
        				></script>
        				<input type="hidden" value="<?php echo $reg_id ?>" name="reg_id">
        				<input type="hidden" value="200" name="payment_amount">
        			</form>
        		</p>
        	</div>
        	</div>
        	<div class="col-md-4">
        		<div class="box">
        		<h3><i class="fa fa-rupee-sign fa-xs"></i>1100/1 Year</h3><hr>
        		<p class="text-justify" style="padding:10px 10px 10px 10px">
        			<i class="fas fa-bolt"></i> Inventory classification can handle the most complex products<br><br>
        			<i class="fas fa-bolt"></i> Module level and function level security based on user<br><br>
        			<i class="fas fa-bolt"></i> integrates with e-commerce and logistics solutions<br><br>
        			<form action="save-payment.php" method="POST">
        				<!-- Note that the amount is in paise = 50 INR -->
        				<script
        				src="https://checkout.razorpay.com/v1/checkout.js"
        				data-key="rzp_live_0cksUJO28lQ0QD"
        				data-amount="300"
        				data-buttontext="Purchase"
        				data-name="AYJSOFT"
        				data-description="ERP Purchase Payment"
        				data-image="../assets/images/ayj-logo.png"
        				data-prefill.name="<?php echo $app_data['cname'] ?>"
        				data-prefill.contact="<?php echo $app_data['ph1'] ?>"
        				data-prefill.email="<?php echo $app_data['email'] ?>"
        				data-theme.color="rgb(99, 114, 255)"
        				data-buttoncss="text-danger"
        				></script>
        				<input type="hidden" value="<?php echo $reg_id ?>" name="reg_id">
        				<input type="hidden" value="1100" name="payment_amount">
        			</form>
        		</p>
        	</div>
        	</div>
       
    </div>
        
    </center>
  </div>
  <div class="tab-pane fade" id="tab3default">
    <h3 class="text-center">Set Theme For Pages</h3><hr width="50%">
                            <div class="row">
                                <div class="col-md-3 col-md-offset-3">Top Bar Color</div>
                                <div class="col-md-3 ">Side Bar Color</div>
                            </div>
                             <form action="set-theme.php" method="POST" >
                            <div class="row">
                               
                                <div class="col-md-3 col-md-offset-3">
                                    <input type="color" name="home_color" value="<?php echo $_SESSION['home_color'] ?>" class="form-control" >
                                </div>
                                <div class="col-md-3">
                                    <input type="color" name="home_backcolor" value="<?php echo $_SESSION['home_backcolor'] ?>" class="form-control">
                                </div>
                            
                            
                                <div class="col-md-1">
                                    <input type="submit" name="set_wallpapper" class="btn btn-success " value="Set">
                                </div>
                                
                            </div><br>
                        </form>
  </div>
</div>
</div>
</div> 
<?php include "../footer.php"; ?>



<script src="../assets/libs/jquery/dist/jquery.min.js"></script>
<script src="../assets/libs/perfect-scrollbar/dist/js/perfect-scrollbar.jquery.min.js"></script>

<script>if (window.navigator.product == "Gecko")
document.documentElement.removeAttribute("manifest");
</script>

<!-- ------- Actived User in chat box------------- -->
<?php include "../footer.php"; ?>
<script>

  
	$(".razorpay-payment-button").addClass("btn btn-success");
	$("#contact").attr('readonly', true);
  function background(value)
  {
    if (value==2) 
    {
      $("body").css("background", "linear-gradient(to right, rgb(99, 114, 255) 0%, rgb(92, 169, 251) 100%)");
    }
    else{
      $("body").css("background", "#fff");
    }
  }
  function popup(url) 
  {
    window.open(url);
  }
  function validatePassword() 
  {
    var currentPassword,newPassword,confirmPassword,output = true;

    currentPassword = document.frmChange.currentPassword;
    newPassword = document.frmChange.newPassword;
    confirmPassword = document.frmChange.confirmPassword;

    if(!currentPassword.value) 
    {
     currentPassword.focus();
     document.getElementById("currentPassword").innerHTML = "required";
     output = false;
   }
   if(newPassword.value != confirmPassword.value) 
   {
     newPassword.value="";
     confirmPassword.value="";
     newPassword.focus();
     document.getElementById("confirmPassword").innerHTML = "not same";
     output = false;
   }  
   return output;
 }
 function myFunction(a) {
  if(a==1)
  {

    var x = document.getElementById("current");
    if (x.type === "password") 
    {
      x.type = "text";
      document.getElementById("cur1").style.display="none";
      document.getElementById("cur2").style.display="block";
    }
    else 
    {
      x.type = "password";
      document.getElementById("cur1").style.display="block";
      document.getElementById("cur2").style.display="none";
    }
  }
  if(a==2)
  {
    var x = document.getElementById("new");
    if (x.type === "password") 
    {
      x.type = "text";
      document.getElementById("new1").style.display="none";
      document.getElementById("new2").style.display="block";
    } else 
    {
      x.type = "password";
      document.getElementById("new1").style.display="block";
      document.getElementById("new2").style.display="none";
    }
  }
  if(a==3)
  {
    var x = document.getElementById("confirm");
    if (x.type === "password") 
    {
      x.type = "text";
      document.getElementById("con1").style.display="none";
      document.getElementById("con2").style.display="block";
    } else 
    {
      x.type = "password";
      document.getElementById("con1").style.display="block";
      document.getElementById("con2").style.display="none";
    }
  }
}
</script>

<script type="text/javascript">
  function readURL(input) 
  {
    if (input.files && input.files[0]) 
    {
      var reader = new FileReader();
      reader.onload = function(e) .
      {
        $('#blah').attr('src', e.target.result);
      }

      reader.readAsDataURL(input.files[0]);
    }
  }

  $("#imgInp").change(function() 
  {
    readURL(this);
  });

</script>


<!--  time counter -->

<script>
// Set the date we're counting down to
var countDownDate = new Date("<?php echo $app_data['expdt'] ?>").getTime();

// Update the count down every 1 second
var x = setInterval(function() {

  // Get todays date and time
  var now = new Date().getTime();
    
  // Find the distance between now and the count down date
  var distance = countDownDate - now;
    
  // Time calculations for days, hours, minutes and seconds
  var days = Math.floor(distance / (1000 * 60 * 60 * 24));
  var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  var seconds = Math.floor((distance % (1000 * 60)) / 1000);
    
  // Output the result in an element with id="demo"
  document.getElementById("demo").innerHTML = days + "d " + hours + "h "
  + minutes + "m " + seconds + "s ";
    
  // If the count down is over, write some text 
  if (distance < 0) {
    clearInterval(x);
    document.getElementById("demo").innerHTML = "EXPIRED";
  }
}, 1000);
</script>

<!-- ------- End Actived User in chat box------------- -->
</body>
</html>
