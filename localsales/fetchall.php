<?php
include('../config/database_connection.php');

	
	$output = array();
	$id=$_POST['id'];

        $sql= "SELECT t.id as id,pid,ibarcode,l.name,u.name as unit,qty,irate,netamt from tempdet t Left JOIN mst_item l ON ibarcode=l.barcode inner JOIN mst_unit u ON uomid=u.id where t.id=$id"; 
         $xquery = $connect->query($sql);
	$xquery->execute();
	while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
	{
		$output[]= $xrow;
	}
	
?>	


<div class="row">
 <div class="col-md-1"> <input type="text" value="<?php echo $output[0]['id']; ?>" class=" form-control txtborder" ></div>
 <div class="col-md-2"><input type="text" value="<?php echo $output[0]['ibarcode']; ?>" class=" form-control txtborder" ></div>
 <div class="col-md-2"><input type="text" value="<?php echo $output[0]['ibarcode']; ?>"  onclick="alert(<?php echo $output[0]['ibarcode']; ?>)" class=" form-control txtborder" ></div>
 <div class="col-md-1"><input type="text" value="<?php echo $output[0]['unit']; ?>"  class=" form-control txtborder"></div>
 <div class="col-md-1"><input type="text" value="<?php echo $output[0]['qty']; ?>"  class=" form-control txtborder"></div>
 <div class="col-md-1"><input type="text" value="<?php echo $output[0]['irate']; ?>"  class=" form-control txtborder"></div>
 <div class="col-md-2"><input type="text" value="<?php echo $output[0]['netamt']; ?>"  class=" form-control txtborder"></div>
 <div class="col-md-1"><input type="submit" value="Add To List"  class=" form-control btn btn-primary"></div>

      </div>
<br>