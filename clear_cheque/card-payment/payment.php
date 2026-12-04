
<!DOCTYPE html>
<html  style="background: #ddf9d6;">
<head>
	<title>Pay online</title>
<link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
	<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">


<style type="text/css">
	.wrapper {
    text-align: center;
}

.btn {
    position: absolute;
    top: 50%;
}
.h3{
    text-align: center;
    margin-top: 20%;
   font-size: 30px; 
   color: #09ff1e;
}
</style>
</head>
<body>
<div class="wrapper">

<form action="pay.php" action="GET">
    
<script
    src="https://checkout.razorpay.com/v1/checkout.js"
    data-key="rzp_live_0cksUJO28lQ0QD"
    data-amount="4820000"
    data-buttontext="Pay Online"
    data-name="IAPS"
    data-description="IAPS Order Payment"
    data-image="http://shop.iapsit.com/assets/images/icons/logo.png"
    data-prefill.name=""
    data-prefill.contact=""
    data-prefill.email=""
    data-theme.color="rgb(99, 114, 255)"
    data-buttoncss="text-danger"
></script>
<input type="hidden" name="invoiceno">
</form>

</div>
<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
<script type="text/javascript">
    $(".razorpay-payment-button").addClass("btn btn-success btn-lg");
</script> 
</body>
</html>

