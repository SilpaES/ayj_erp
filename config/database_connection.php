
<?php
//database_connection.php

$connect = new PDO("mysql:host=localhost;dbname=erp_iaps;charset=utf8", "ayj_admin", "X+vdPX$7c,6T");

$host = "localhost"; /* Host name */
$user = "ayj_admin"; /* User */
$password = "X+vdPX$7c,6T"; /* Password */
$dbname = "erp_iaps"; /* Database name */

$con = mysqli_connect($host, $user, $password,$dbname);
// Check connection
if (!$con) {
 die("Connection failed: " . mysqli_connect_error());
}
?>



