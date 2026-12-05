

<?php  


                include('../config/database_connection.php');

                $submenu_id=$_POST['submenu_id'];
                 $user_id=$_POST['user_id'];
                  $temp=$_POST['temp'];
                   $suffix=$_POST['suffix'];
                 date_default_timezone_set('Asia/Kolkata');
                $date=date("Y-m-d H:i:s");  


                    $stmts = $connect->prepare("UPDATE  menu_user SET button$suffix='$temp' WHERE menu_id='$submenu_id' AND menu_roleid='$user_id'");
                    $stmts->execute();
                    echo 1;


           

?>