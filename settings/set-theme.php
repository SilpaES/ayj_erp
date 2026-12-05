<?php
session_start();
 include('../config/database_connection.php');
$roleid=$_SESSION['role_id'];
$user_id=$_SESSION['userid'];
$branch=$_SESSION['branch'];
if( $roleid == 1)
{
	$branch= $_SESSION['selbranch'] ;
}
else
{
	$branch=$_SESSION['branch'];
}
$page_id="";
$page_data = $connect->query("SELECT back_color,front_color FROM usertheme WHERE `webpage_id`='$page_id' AND `usrid`='$user_id'");
$page_data->execute();
$data = $page_data->fetch(PDO::FETCH_BOTH);

	$theme_colour =empty($data['back_color'])?'#ffff':$data['back_color'];
	$theme_text_colour =empty($data['front_color'])?'#000000':$data['front_color'];


$datas="SELECT back_color,front_color FROM usertheme WHERE `webpage_id`='$page_id' AND usrid=$user_id";

if(isset($_POST['set_theme']))
{
    $theme_page_id = $_POST['theme_page'];
    $webpage_id = $_POST['webpage_id'];
    $theme_color = $_POST['theme_color'];
    $text_color = $_POST['text_color'];
    date_default_timezone_set('Asia/Kolkata');
	$current_date=date('Y-m-d H:i:s');
    if ($theme_page_id==0) 
    {
    	echo $sql="INSERT INTO `usertheme`(`webpage_id`, `back_color`, `front_color`, `usrid`, `brid`, `adate`) VALUES ('$webpage_id','$theme_color','$text_color','$user_id','$branch','$current_date')";
    }
    else
    {
      $sql="UPDATE `usertheme` SET `back_color`='$theme_color', `front_color`='$text_color' WHERE usrid='$user_id' AND `theme_id`='$theme_page_id'";
    }
  	$connect->exec($sql);
  	header('Location: /settings');
	    
}