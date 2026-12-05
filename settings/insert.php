

<?php  


$action=$_POST['action'];
//insert.php
switch($action) {
        case 'add' : add();break;
        case 'remove' : remove();break;
        // ...etc...
    }


    function add()
    {
                    include('../config/database_connection.php');

                $submenu_id=$_POST['submenu_id'];
                 $user_id=$_POST['user_id'];
                 date_default_timezone_set('Asia/Kolkata');
                $date=date("Y-m-d H:i:s");  


                    $stmts = $connect->prepare("INSERT INTO menu_user (menu_id,menu_roleid,menu_adate) VALUES($submenu_id,$user_id,'$date') ");
                    $stmts->execute();
                    echo 1;

    }

    function remove()
    {
         include('../config/database_connection.php');

                $submenu_id=$_POST['submenu_id'];
                 $user_id=$_POST['user_id'];
                    $stmts = $connect->prepare("DELETE FROM menu_user WHERE menu_id=$submenu_id AND menu_roleid=$user_id ");
                    $stmts->execute();
                    echo 1;
    }

           

?>