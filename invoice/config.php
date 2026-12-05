<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'ayj_erp');
define('DB_USERNAME','ayj_admin');
define('DB_PASSWORD','X+vdPX$7c,6T');


$con = mysqli_connect(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
if( mysqli_connect_error()) echo "Failed to connect to MySQL: " . mysqli_connect_error();
