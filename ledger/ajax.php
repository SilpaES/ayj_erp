<?php
   $val = $_POST['val'];
   $file = "contents.php";
   $data = file_get_contents('https://irisgst.com/gstin-filing-detail/?gstinno='.$val);
   file_put_contents($file, $data);
   $fp = fopen($file, 'r');
	$searchfor = 'legalName';

// the following line prevents the browser from parsing this as HTML.
header('Content-Type: text/plain');

// get the file contents, assuming the file to be readable (and exist)
$contents = file_get_contents($file);
// escape special characters in the query
$pattern = preg_quote($searchfor, '/');
// finalise the regular expression, matching the whole line
$pattern = "/^.*$pattern.*\$/m";
// search, and store all matching occurences in $matches
if(preg_match_all($pattern, $contents, $matches)){
   $trade =implode("\n",$matches[0]);
  $trade1 = explode("value=",$trade);
}
$searchfor = 'class="type"';

// escape special characters in the query
$pattern = preg_quote($searchfor, '/');
// finalise the regular expression, matching the whole line
$pattern = "/^.*$pattern.*\$/m";
// search, and store all matching occurences in $matches
if(preg_match_all($pattern, $contents, $matches)){
   $trade =implode("\n",$matches[0]);
   $trade2 = explode("value=",$trade);
}
$searchfor = 'regDate';

// escape special characters in the query
$pattern = preg_quote($searchfor, '/');
// finalise the regular expression, matching the whole line
$pattern = "/^.*$pattern.*\$/m";
// search, and store all matching occurences in $matches
if(preg_match_all($pattern, $contents, $matches)){
   $trade =implode("\n",$matches[0]);
   $trade3 = explode("value=",$trade);
}
$searchfor = 'consBusiness';

// escape special characters in the query
$pattern = preg_quote($searchfor, '/');
// finalise the regular expression, matching the whole line
$pattern = "/^.*$pattern.*\$/m";
// search, and store all matching occurences in $matches
if(preg_match_all($pattern, $contents, $matches)){
   $trade =implode("\n",$matches[0]);
   $trade4 = explode("value=",$trade);
}

	$searchfor = 'businessAct';

// escape special characters in the query
$pattern = preg_quote($searchfor, '/');
// finalise the regular expression, matching the whole line
$pattern = "/^.*$pattern.*\$/m";
// search, and store all matching occurences in $matches
if(preg_match_all($pattern, $contents, $matches)){
   $trade =implode("\n",$matches[0]);
   $trade5 = explode("value=",$trade);
}
	$searchfor = 'businessPlace';
// escape special characters in the query
$pattern = preg_quote($searchfor, '/');
// finalise the regular expression, matching the whole line
$pattern = "/^.*$pattern.*\$/m";
// search, and store all matching occurences in $matches
if(preg_match_all($pattern, $contents, $matches)){
   $trade =implode("\n",$matches[0]);
   $trade6 = explode("value=",$trade);
   $dta=[];
$dta['company']= str_replace( array( '\'', '"', 
    ',' , ';', '<', '>' ), ' ', $trade1[1]);
$dta['type']= str_replace( array( '\'', '"', 
    ',' , ';', '<', '>' ), ' ', $trade2[1]);
$dta['dor']= str_replace( array( '\'', '"', 
    ',' , ';', '<', '>' ), ' ', $trade3[1]);
$dta['cons']= str_replace( array( '\'', '"', 
    ',' , ';', '<', '>' ), ' ', $trade4[1]);
$dta['act']= str_replace( array( '\'', '"', 
    ',' , ';', '<', '>' ), ' ', $trade5[1]);
$dta['place']= str_replace( array( '\'', '"', 
    ',' , ';', '<', '>' ), ' ', $trade6[1]);  
}
else{
   $dta=[];
}

echo json_encode($dta);


   ?>