<?php
session_start();
include('config/database_connection.php');


$today = date("Y-m-d");
$sele_finyr = $connect->prepare("select id from fin_yr WHERE from_date <='$today' AND to_date >= '$today'");
$sele_finyr->execute();
$row_yr = $sele_finyr->fetch(PDO::FETCH_ASSOC);
if(empty($row_yr))
{
  $from = date('Y',strtotime($today));
  $to =date('y')+1;
  $ft = $from." - ".$to; 
  $message = "<div height='10px' style='background-color:black; color:lightgreen !important'><center><p id='blink'>Open New Financial Year! [". $ft ."]</div>";
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon.png">
    <title>Login</title>
    <link href="dist/css/style.css" rel="stylesheet">
    <!-- This page CSS -->
    <link href="dist/css/pages/authentication.css" rel="stylesheet">
    <!-- This page CSS -->
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="hFttps://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
</head>


    <div class="main-wrapper">
        ============================================================== -->
        <!-- Preloader - style you can find in spinners.css -->
        <!-- ============================================================== -->
        <style type="text/css"> #blink {
        font-size: 15px;
        font-weight: bold;
        font-family: sans-serif;
        color: lightgreen;
        background-color:black;
        transition: 0.4s;
        </style>
        
      
        <body style="background-image:url(assets/images/banner.png);background-position: center;background-repeat: no-repeat;  background-size: cover;opacity: 1">
        <div class="preloader">
            <div class="loader">
                <div class="loader__figure"></div>
                <p class="loader__label">Material Admin</p>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- Preloader - style you can find in spinners.css -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Login box.scss -->
        <!-- ============================================================== -->
        <?php

if(isset($_POST['login']))
{

?>
<script type="text/javascript">
</script>
<?php
$user = $_POST['email'];
$pass = $_POST['password'];
$branch= $_POST['branch'];

if(empty($user) || empty($pass)) {
$message = 'All field are required';
} 
 
else 
{
  if(empty($row_yr))
{
 $fromdate = date("Y")."-04-01";
 $nxt = date("Y")+1;
 $nxt1 = date("y")+1;
 $todate = $nxt."-03-31"; 
 $comments = 'New Year';
 $prefix = date('Y')."-".$nxt1;
   $query = "
      INSERT INTO fin_yr 
        (from_date,to_date,comments) VALUES 
        ('$fromdate' ,'$todate', '$comments')
      ";
      $statement = $connect->prepare($query);
      if($statement->execute()) 
      {

        $pid= $connect->lastInsertId();
        $query = "
        INSERT INTO `branchfinsrno`( `brid`, `finid`, `sprfx`) VALUES ('$branch','$pid','$prefix')";
      $statement = $connect->prepare($query);
      $statement->execute();
      $_SESSION['finid'] = $pid;
      
      }
}
else
{
$_SESSION['finid'] = $row_yr['id'];
}

 $query = $connect->prepare("SELECT * FROM mst_user WHERE mailid='$user' OR username='$user' OR phno='$user'");
$query->execute();

$row = $query->fetch(PDO::FETCH_BOTH);


if($query->rowCount() > 0 && $row['uactive']==1)
 {
  if(password_verify($pass, $row['password']))
  {
  $_SESSION['start'] = time();
  $_SESSION['expire'] = $_SESSION['start'] + (30 * 60) ; 
  $_SESSION['username'] = $user;
   $_SESSION['u_name'] = $row['username'];
  $_SESSION['branch'] = $branch;
  $_SESSION['role_id'] =$row['roleid'];
 
    $_SESSION['photo'] = $row['photo'];
   $_SESSION['company_id']=$row['company_id'];  
   $company_id=$row['company_id'];
  //os update
  $_SESSION['userid'] = $row['userid'];
 $user_id=$row['userid'];
  //end os update
  $query = $connect->prepare("SELECT id,company_id,name,finid FROM branch WHERE id='$branch' order by name");
  $query->execute();
  $row = $query->fetch(PDO::FETCH_BOTH);
  $_SESSION['selbranch'] = $row['id'];
  $_SESSION['company'] = $row['company_id'];
  $_SESSION['c_name'] = $row['name'];

  $query2 = $connect->prepare("SELECT home_color,home_backcolor,name FROM company WHERE id='$company_id'");
  $query2->execute();
  $row2 = $query2->fetch(PDO::FETCH_BOTH);
  $_SESSION['home_backcolor'] = $row2['home_backcolor'];
  $_SESSION['home_color'] = $row2['home_color'];
  $_SESSION['company_name'] = $row2['name'];
 

  //  ------------ Insert Login time ----------- //
  date_default_timezone_set('Asia/Kolkata');
  $current_date=date("Y-m-d H:i:s");  
  if(isset($_SESSION['username']))
  {
   $stmts = $connect->prepare("UPDATE mst_user SET lastlogindate='$current_date',last_logout_date='',login_status=1, ip_address='".$_SERVER['REMOTE_ADDR']."' WHERE userid=".$user_id);
    $stmts->execute();
    //os update
    $dt=date("Y-m-d");
    $usrid=$_SESSION['userid'];
    $brid=$_SESSION['branch'];
    $sltos=$connect->prepare("SELECT * FROM dusrsal WHERE usrid='".$usrid."' AND dt='".$dt."'");
    $sltos->execute();
    $rowos = $sltos->fetch(PDO::FETCH_BOTH);
    if($sltos->rowCount() == 0) 
    {
        $sqlos="INSERT INTO `dusrsal`(`dt`, `usrid`, `brid`, `adate`, `Logg_in`) VALUES ('".$dt."','".$usrid."','".$brid."','".$current_date."','".$current_date."')";

        $connect->exec($sqlos);
        echo $sqlos;
        $last_id = $connect->lastInsertId();
        $_SESSION['osid']=$last_id;
    }
    else{
        $sltdu=$connect->prepare("UPDATE `dusrsal` SET `dt`='".$dt."', `usrid`='".$usrid."', `brid`='".$brid."', `adate`='".$current_date."',
        `Logg_in`='".$current_date."'"); 
        $sltdu->execute();
        $rowdu = $sltdu->fetch(PDO::FETCH_BOTH);
        $last_id = $rowdu['Id'];
        $_SESSION['osid']=$last_id;
    }
  //end os update
  }

  
  if($_SESSION['role_id']==1 ||$_SESSION['role_id']==2)
 {
     //echo "hai";
    //echo $row['login_status'];
     
   header('location:index.php');
 }
 // else if ($_SESSION['role_id']==2) 
 else
 {
     header('location:user-home.php');
 }
 
if(!empty($_POST["remember"])) {
				setcookie ("email",$_POST["email"],time()+ (10 * 365 * 24 * 60 * 60));
				setcookie ("password",$_POST["password"],time()+ (10 * 365 * 24 * 60 * 60));
            }

            else {
				if(isset($_COOKIE["email"])) {
					setcookie ("email","");
				}
				if(isset($_COOKIE["password"])) {
					setcookie ("password","");
				}
			}

      } 
   // header("location:index.php"); 
}


else {
  
$message = "<p id='blink'>Username/Password OR Branch is Incorrect </p>";

}

}
}
?>
            <div class="auth-wrapper d-flex no-block justify-content-center align-items-center" style="">
                <div class="auth-box">
                    <div id="loginform">
                        <div class="logo">
                            <span class="db"><img src="assets/images/logo.png" alt="IMG-LOGO" style="height: 40%"></span>
                            <!-- <h5 class="font-medium m-b-20">Sign In to IAPS Admin Portal</h5> -->
                        </div>
                        <!-- Form -->
                        <?php
if(isset($message)) {
echo $message;
}
?>
                            <div class="row">
                                <form class="col s12" method="post" action="" name="f1">
                                    <!-- email -->


                                    <div class="row">
                                        <div class="input-field col s12">
                                            <input type="text" name="email" class="validate" value="<?php if(isset($_COOKIE[" email "])) { echo $_COOKIE["email "]; } ?>" onblur="checkuname(this.value)" required  id="email">
                                            <label for="email">Email / Username / Mobile No</label>
                                        </div>
                                    </div>
                                    <!-- pwd -->
                                    <div class="row">
                                        <div class="input-field col s12">
                                            <input id="password" type="password" class="validate" name="password" value="<?php if(isset($_COOKIE[" password "])) { echo $_COOKIE["password "]; } ?>" required>
                                            <label for="password">Password</label>
                                        </div>
                                    </div>
                                    <!-- pwd -->


                                    <?php
                                    $query = $connect->prepare("SELECT * FROM branch ORDER BY  id ASC");
                                    $query->execute();
                                    
                                    ?>   
                                      <div class="row">
                                      <div class="input-field col s12" id="branch" style="display: none;">
                                                <select name="branch" id="branch_select">
                                                    <?php
                                                    while($row = $query->fetch(PDO::FETCH_BOTH))
                                                    {
                                                    ?>
                                                    <option value="<?php echo $row['id']?>"><?php echo $row['name']?></option>
                                                    <?php
                                                    
                                                    }
                                                    ?>
                                                </select>
                                                <label>Branch</label>
                                            </div>


                                    <!-- pwd -->

                                    <div class="row m-t-5">
                                        <div class="col s7">
                                            <label>
                                                <input type="checkbox" name="remember" <?php if(isset($_COOKIE[ "email"])) { ?> checked
                                                <?php } ?>/>
                                                    <span>Remember Me?</span>
                                            </label>
                                        </div>
                                        <div class="col s5 right-align">
                                            <a href="#" class="link" id="to-recover">
                                                <!--Forgot Password?-->
                                            </a>
                                        </div>
                                    </div>
                                    <!-- pwd -->
                                    <div class="row m-t-40">
                                        <div class="col s12">
                                            <button class="btn-large w100 blue accent-4" style="background: linear-gradient(to right, rgb(99, 114, 255) 0%, rgb(92, 169, 251) 100%);" type="submit" name="login" onclick="return valid()">Login</button>
                                        </div>
                                    </div>
                                </form>
                               
                            </div>
                            <div class="center-align m-t-20 db">
                                <!-- <a href="#" class="btn indigo darken-1 tooltipped m-r-5" data-position="top" data-tooltip="Login with Facebook"><i class="fab fa-facebook-f"></i></a> <a href="#" class="btn orange darken-4 tooltipped" data-position="top" data-tooltip="Login with Facebook"><i class="fab fa-google-plus-g"></i></a>-->
                            </div>
                            <div class="center-align m-t-20 db">
                                <!--  Don't have an account? <a href="authentication-register1.html">Sign Up!</a> -->
                            </div>
                    </div>
                   <!--  <div id="recoverform">
                        <div class="logo">
                            <span class="db"><img src="assets/images/logo-icon.png" alt="logo" /></span>
                            <h5 class="font-medium m-b-20">Recover Password</h5>
                            <span>Enter your Email and instructions will be sent to you!</span>
                        </div>
                        <div class="row"> -->
                            <!-- Form -->
                            <!-- <form class="col s12" action="send_link.php" method="post"> -->
                                <!-- email -->
                                <!-- <div class="row">
                                    <div class="input-field col s12">
                                        <input id="email1" type="email" class="validate" name="email" required>
                                        <label for="email1">Email</label>
                                    </div>
                                </div> -->
                                <!-- pwd -->
                               <!--  <div class="row m-t-20">
                                    <div class="col s12">
                                        <button class="btn-large w100 red" type="submit" name="submit_email">Reset</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div> -->
                </div>
            </div>
            <script>
            
                                function valid()
                                {
                                if(document.f1.branch.value=="")
                                {
                                alert("Please Select your Branch");
                                
                                document.f1.branch.focus();
                                return false;
                                }
                                }
                            
     function checkuname(email)
     {
                  //var email=document.getElementById("email").value; 
                  
                  $.ajax({
                 url:'login-check.php',
                    method:"POST",
                    data:{'email': email},
                    success:function(data){
                    //console.log(data);
                    var array = data.split(",");
                    
                         if (array[0]==1) 
                     {
                         //console.log(array[0]);
                        document.f1.branch.value = array[1];
                        document.getElementById("branch").style.display = "none";
                     }
                     else
                     {
                         //console.log(array[1]);
                        document.getElementById("branch").style.display = "block";
                     }

                 }
                })
}
    
            </script>
            <!-- ============================================================== -->
            <!-- Login box.scss -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Page wrapper scss in scafholding.scss -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Page wrapper scss in scafholding.scss -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Right Sidebar -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Right Sidebar -->
            <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- All Required js -->
    <!-- ============================================================== -->
    <script src="assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="dist/js/materialize.min.js"></script>
    <script src="assets/libs/perfect-scrollbar/dist/js/perfect-scrollbar.jquery.min.js"></script>
    <!-- ============================================================== -->
    <!-- Apps -->
    <!-- ============================================================== -->
    <script src="dist/js/app.js"></script>
    <script src="dist/js/app.init.js"></script>
    <script src="dist/js/app-style-switcher.js"></script>
    <!-- ============================================================== -->
    <!-- Custom js -->
    <!-- ============================================================== -->
    <script src="dist/js/custom.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugin js -->
    <!-- ============================================================== -->
    <script src="assets/extra-libs/prism/prism.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugin js -->
    <!-- ============================================================== -->
    <script>
        $('.tooltipped').tooltip();
        // ============================================================== 
        // Login and Recover Password 
        // ============================================================== 
        $('#to-recover').on("click", function() {
            $("#loginform").slideUp();
            $("#recoverform").fadeIn();
        });
        $(function() {
            $(".preloader").fadeOut();
        });
    </script>

    <script type="text/javascript">
      var blink = document.getElementById('blink');
      // setInterval(function() {
      //   blink.style.opacity = (blink.style.opacity == 0 ? 1 : 0);
      // }, 500);
    </script>
</body>

</html>