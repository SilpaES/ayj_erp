
<?php
include('../config/database_connection.php');
 session_start();
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
$userid =$_SESSION['userid'];
$roleid =$_SESSION['role_id'];
 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}

$id=$_POST['id'];
$rec = $_POST['rec'];
$delfrom="performa";
$smt = $connect->prepare("select entno,netamt,tqty from  salor where id='$id'");
$smt->execute();
$taxvalue = $smt->fetchAll();
$entno = $taxvalue[0]['entno'];
$netamt = $taxvalue[0]['netamt'];
$tqty = $taxvalue[0]['tqty'];
$qr = "insert into  delhist (deldt,delfrom,delid,entno,entamt,entqty,delusr,delreason ) values ('$servertime','$delfrom' , $id,$entno,$netamt,$tqty,$userid,'$rec' )";
$smt1 = $connect->prepare($qr);
$smt1->execute();

$select_cust="SHOW COLUMNS FROM salor";
$xquery = $connect->query($select_cust);
$xquery->execute();
while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
  {


  $fields[] = $xrow;;
}

$res="insert into salor  (";
for($i=0;$i<count( $fields);$i++)
{
 //   echo "<br>".$fields[$i]['Field'];
    $res .= $fields[$i]['Field']. ",";
    
}

       
$res .= ") values (";


$smt1 = $connect->prepare("select * from  salor where id='$id'");
$smt1->execute();
$salesvalue = $smt1->fetchAll();

//echo "<pre>" ;print_r($salesvalue) ; echo "<pre>";
for($i=0;$i<count( $fields);$i++)
{
     $val = $salesvalue[0][$fields[$i]['Field']];
     if($val == '')
     {
         $val =0;
     }


$res .= " '" .  $val ." ' ," ;

}


$res .=");";

$res = str_replace(',)', ')', $res);









$select_cust="SHOW COLUMNS FROM salordet";
$xquery = $connect->query($select_cust);
$xquery->execute();
while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
  {


  $fields1[] = $xrow;
}




$res1 ='';
$statement = $connect->prepare("select * from  salordet where pid='$id'");

if($statement->execute())
{
    
            while($row = $statement->fetch(PDO::FETCH_ASSOC))
  {
      $res1 .="\n";
      $res1.="insert into salordet  (";
      for($i=0;$i<count( $fields1);$i++)
{
 //   echo "<br>".$fields[$i]['Field'];
    $res1 .= $fields1[$i]['Field']. ",";
    
}

       
$res1 .= ") values (";
      
      
      
      
      
for($i=0;$i<count( $fields1);$i++)
{
    $val =$row[$fields1[$i]['Field']];
    

    
    
      if($val == '')
     {
         $val =0;
     }
    
    $res1 .= " '" .  $val ." ' ," ;
    
    
        if($fields1[$i]['Field'] == "qty")
      {
          $tqty= $row[$fields1[$i]['Field']];
      }
    

      if($fields1[$i]['Field'] == "itemid")
      {
          $itemid= $row[$fields1[$i]['Field']];
      }
    
    
   
  }
  $res1 .=");";
  
 $sql="UPDATE `mst_item` SET `qoh` + `qoh` +  '$tqty'  WHERE `mst_item`.`branch_id` = $branch and id='$itemid';";
  
   $res1 .="\n";
   
   $res1 .= $sql;
  
   
   
  } 
    
}

    
    

$res1 = str_replace(',)', ')', $res1);
$fname = "performa".$id.".sql";

$myfile = fopen('../delhistory/performa/'.$fname, "a") or die("Unable to open file!");
$txt = $res;
fwrite($myfile, $txt);
$txt = "\n";


fwrite($myfile, "\n");
fwrite($myfile, $res1);
fclose($myfile);


$id=$_POST['id'];
$query = "DELETE FROM salor WHERE id='$id'";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{

	$query = "DELETE FROM salordet WHERE pid='$id'";
	$statement = $connect->prepare($query);
	if($statement->execute())
	{
		
		$output= 1;
		echo $output;
		 
	}
}
	?>