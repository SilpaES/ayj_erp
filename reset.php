<?php
if($_GET['key'] && $_GET['reset'])
{
  $email=$_GET['key'];
  $pass=$_GET['reset'];
    $conn = new mysqli('localhost','root', '', 'erp');
  $sql="select mailid,password from user where md5(mailid)='$email' and md5(password)='$pass'";
  $res = $conn->query($qry);
	
  if(mysqli_num_rows($res)==1)
  {
    ?>
    <form method="post" action="submit_new.php">
    <input type="hidden" name="email" value="<?php echo $email;?>">
    <p>Enter New password</p>
    <input type="password" name='password'>
    <input type="submit" name="submit_password">
    </form>
    <?php
  }
}
?>