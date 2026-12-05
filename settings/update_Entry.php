 <?php
 session_start();
 include('../config/database_connection.php');

                $shortname=$_POST['shortname'];
                 $value=$_POST['no'];
                    $stmts = $connect->prepare("update branchfinsrno set $shortname= '$value' WHERE finid='$_SESSION[finid]'");
                    $stmts->execute();
                    echo 1;