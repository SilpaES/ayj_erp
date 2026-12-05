<?php

//fetch_data.php

 include('../config/database_connection.php');
$val=$_POST['val'];

$query = "SELECT gtxt1 FROM genopt WHERE gval1=".$val." AND glist='taxtype' ";
$statement = $connect->prepare($query);
if($statement->execute())
{
	while($row = $statement->fetch(PDO::FETCH_ASSOC))
	{
		$data = $row['gtxt1'];
	}

	echo $data;
}

?>