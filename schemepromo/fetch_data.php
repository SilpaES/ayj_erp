<?php



//fetch_data.php



 include('../config/database_connection.php');


 $query = "SELECT s.Id ,s.hd1,g1.gcap as etype,s.fdt,s.tdt,s.Billing,p.name as schItemid,s.schqty,u.name as uom,s.cardbnsamt,s.dscamt,s.dscper,s.loypoint,s.ostatus,g2.gcap as ctype 
 from schmepromo s LEFT JOIN genopt g1 on s.etype = g1.id LEFT JOIN mst_item p on s.schItemid = p.id  LEFT JOIN genopt g2 on s.ctype = g2.id 
 LEFT JOIN mst_unit u on s.uom = u.id  ORDER BY `Id` DESC";

$statement = $connect->prepare($query);

if($statement->execute())

{

	while($row = $statement->fetch(PDO::FETCH_ASSOC))

	{
	    $row['fdt']= date("d-M-Y G:i:s",strtotime($row['fdt']));
	     $row['tdt']= date("d-M-Y G:i:s",strtotime($row['tdt']));

		$data[] = $row;

	}



	echo json_encode($data);

}



?>