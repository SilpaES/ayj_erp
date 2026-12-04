<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
<?php

$sql4 ="SELECT accledger.*,genopt.gtxt2 as gtxt3, genopt.gtxt3 as gtxt2 FROM `accledger` LEFT JOIN genopt ON accledger.country=genopt.gid WHERE accledger.lid='".$acid."'";
            //echo $sql4;
            $statement4 = $connect->prepare($sql4); 
            $statement4->execute();
            $row4 = $statement4->fetch(PDO::FETCH_ASSOC);
            $country1=$row4['country'];

function amount_format($number,$lc)
{

  if($lc=='113')
  {

     return preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i","$1,",$number,2);

  }
  else
  {

     return  number_format($number,2);


  }
}
?>
</body>
</html>