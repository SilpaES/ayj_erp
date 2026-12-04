<script>
var r = confirm("Are you sure want to delete this Complaint?");
if (r == true) {
    <?php
include('../config/database_connection.php');

$id=$_GET['id'];
$query = "DELETE FROM cmpl WHERE id='$id'";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{

    	?>
    	alert("Compliant Deleted Successfully.");
    	window.location.href="index.php";
    	<?php
    }
	?>
    }
    else{
        alert("Compliant Not Deleted!.Check your complaint!");
        window.location.href="index.php";
    }
</script>
