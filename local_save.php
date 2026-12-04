<?php
  
    // Initialize a file URL to the variable
    // $url = 
    // 'https://erp.ayjsoft.com/mysqlbackup/erp_iaps_backup_1650970574.sql';
      
    // // Use basename() function to return the base name of file
    // $file_name = basename($url);
      
    // // Use file_get_contents() function to get the file
    // // from url and use file_put_contents() function to
    // // save the file by using base name
    // if (file_get_contents($file_name, file_get_contents($url)))
    // {
    //     echo "File downloaded successfully";
    // }
    // else
    // {
    //     echo "File downloading failed.";
    // }

    $path = "https://erp.ayjsoft.com/mysqlbackup/erp_iaps_backup_1650970574.sql";
/* echo "Downloading: $path"; */
$data = file_get_contents($path); /* echo "$data"; */
// echo $data;
$dest = "C:/wamp64/www/silpa1/erp_iaps_1409_1.sql"; /* echo "<br />$dest"; */

$fp = fopen($dest,'wb');
$str = stream_get_contents($fp);
echo $str;
if ( $fp === FALSE ) echo "<br />Error in fopen";
$result = fwrite($fp,$data);
if ( $result === FALSE ) echo "<br />Can not write to $dest";
/* else echo "<br />$result bytes written"; */
$result = fclose($fp); /* echo "<br />Close: $result"; */
?>