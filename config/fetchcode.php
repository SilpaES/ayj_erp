	<?php



//fetch_data.php



 include('../config/database_connection.php');


 $query = "SELECT max(lid) as lid from accledger";

$statement = $connect->prepare($query);

if($statement->execute())

{
	while($row = $statement->fetch(PDO::FETCH_ASSOC))

	{

		$id=$row['lid'];

	}
}
	$query="SELECT lid,code from `accledger` where lid='$id'";
	$statement = $connect->prepare($query);

if($statement->execute())

{
	while($row = $statement->fetch(PDO::FETCH_ASSOC))

	{

		$data[]=$row;

	}
}
		if(empty($data))
		{
			$code='0001';
		}
		else
		{
			$code=$data[0]['code'];
			preg_match_all('!\d+!', $code, $matches);
			$code= $matches[0][0];
			$code = number_format($code)+1;
		}

echo $code;

?>