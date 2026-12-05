
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Barcode Font Examples</title>
	<link rel="stylesheet" href="css/barcode-font.min.css">
	<script src="js/barcode-font.min.js"></script>
    <link href="css/sticky.css" rel="stylesheet" type="text/css">
	<style>
    body { font-family:'Open Sans'; background-color:#f7f7f7;}
    h1 { margin:150px auto 30px auto; text-align:center}
		#example-code128, #example-code39 {
			text-align: center;
		}
		.code128, .code39 {
			font-size: 80px;
		}
		.text {
			font-size: 32px;
		}
	</style>
</head>
<body><div id="css-script-menu">
  <div class="css-script-center">
    <ul>
      <li><a href="https://www.cssscript.com/font-based-barcode-generator-barcode-font/">Download</a></li>
      <li><a href="https://www.cssscript.com/">Back To CSS Script</a></li>
    </ul>
    <div class="css-script-ads">
    <script type="text/javascript"><!--
google_ad_client = "ca-pub-2783044520727903";
/* CSSScript Demo Page */
google_ad_slot = "3025259193";
google_ad_width = 728;
google_ad_height = 90;
//-->
</script>
      <script type="text/javascript" src="https://pagead2.googlesyndication.com/pagead/show_ads.js">
</script></div>
    <div class="css-script-clear"></div>
  </div>
</div>
<h1>Barcode Font Examples</h1>
	<div id="example-code128">
		<div class="text">39123439</div>
	</div>
	<br>
	<div id="example-code39">
		<div class="text">39123439</div>
	</div>

	<script>
		// code to creates barcode128
		var barcode128 = barcodeFont('code128', '39123439')
			.create({
				tagName: 'div',
				id: 'code128',
				className: 'codes test'
			});

		document.getElementById('example-code128').appendChild(barcode128);

		// code to creates barcode39
		var barcode39 = barcodeFont('code39', '39123439', true)
			.create({
				tagName: 'span',
				id: 'code39',
				className: 'codes test'
			});

		document.getElementById('example-code39').appendChild(barcode39);


	</script><script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-46156385-1', 'cssscript.com');
  ga('send', 'pageview');

</script>
</body>
</html>