<?php
if(isset($_POST['submit_email']) && $_POST['email'])
{
  $email=$_POST['email'];
  //echo $email;
  $conn = new mysqli('localhost','ayj_admin', 'X+vdPX$7c,6T', 'ayj_erp');
  $sql="select mailid,password from user where mailid='".$email."'";
 // echo $sql;
  $result = $conn->query($sql);
  if($result){
 // echo 'Query ok';
  }
  if($result->num_rows>0)
  {
  //  echo "query working";
    while($row = $result->fetch_assoc())
    {
      $email=md5($row['mailid']);
      $pass=md5($row['password']);
    }
    $link="<a href='reset.php?key=".$email."&reset=".$pass."'>Click To Reset password</a>";
  echo $link;
    require_once('phpmail/PHPMailerAutoload.php');
    $mail = new PHPMailer();
    $mail->CharSet =  "utf-8";
    $mail->IsSMTP();
    // enable SMTP authentication
    $mail->SMTPAuth = true;                  
    // GMAIL username
    $mail->Username = "ayjsoft.test@gmail.com";
    // GMAIL password
    $mail->Password = "ayjsoft@2018";
    $mail->SMTPSecure = "ssl";  
    // sets GMAIL as the SMTP server
    $mail->Host = "smtp.gmail.com";
    // set the SMTP port for the GMAIL server
    $mail->Port = "465";
    $mail->From='ayjsoft.test@gmail.com';
    $mail->FromName='AyjSoft';
    $mail->AddAddress('ayjsoft.test@gmail.com', 'AyjSoft');
    $mail->Subject  =  'Reset Password';
    $mail->IsHTML(true);
    $mail->Body    = 'Click On This Link to Reset Password '.$pass.'';
    if($mail->Send())
    {
      echo "Check Your Email and Click on the link sent to your email";
    }
    else
    {
      echo "Mail Error - >".$mail->ErrorInfo;
    }
  }	
  else{
    echo "This E mail Address not exists";
  }
}
?>