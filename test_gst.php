<form action="" method="post">
	<input type="" name="GST_no" id="GST_no">
<input type="submit" name="btn" >
</form>
<?php
if(isset($_POST['btn']))
{
	hello();
}
	function hello()
	{
	$gst = $_POST['GST_no'];
$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => "http://sheet.gstincheck.ml/check/163cf203af689653354772ce6d534c4e/".$gst,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "GET",
  CURLOPT_HTTPHEADER => array(
    "passthrough: 163cf203af689653354772ce6d534c4e"
  ),
));
$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);
if ($err) {
  echo "cURL Error #:" . $err;
} else {

echo $response;
}
	}
?>