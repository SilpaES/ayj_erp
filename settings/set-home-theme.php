<?php include('../config/database_connection.php');
session_start();
$company_id=$_SESSION['company_id'];


if (isset($_POST['set_wallpapper'])) 
{
    $home_backcolor = $_POST['home_backcolor'];
    $home_color = $_POST['home_color'];
    $sql="UPDATE `company` SET  `home_backcolor`='$home_backcolor', `home_color`='$home_color' WHERE id=$company_id";
  	$connect->exec($sql);

    unset($_SESSION['home_backcolor']);
    unset($_SESSION['home_color']);
    $_SESSION['home_color'] =$home_color;
    $_SESSION['home_backcolor']=$home_backcolor;

  	header('Location: index.php');
}