<?php

$host = "148.72.216.130"; /* Host name */
$user = "ayj_admin"; /* User */
$password = "X+vdPX$7c,6T"; /* Password */
$dbname = "ayj_erp"; /* Database name */

$con = mysqli_connect($host, $user, $password,$dbname);
// Check connection
if (!$con) {
 die("Connection failed: " . mysqli_connect_error());
}