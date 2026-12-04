<?php
include('../config/database_connection.php');

	
	$output = array();
	$id=$_POST['id'];
$smt = $connect->prepare("select id , name from  mst_unit ");
$smt->execute();
$unitmode = $smt->fetchAll();
 $sql= "SELECT t.id as id,pid,ibarcode,l.name,igstper,cgstper,sgstper,u.id as uid, u.name as unit,qty,irate,netamt,amt,discper,discamt,tamt from tempdet  t Left JOIN mst_item l ON ibarcode=l.barcode left JOIN mst_unit u ON uomid=u.id where t.id=$id"; 
         $xquery = $connect->query($sql);
	$xquery->execute();
	while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
	{
		$output[]= $xrow;
	}


?>


<tr>

 <td width="1%"><input type="hidden" value="<?php echo $output[0]['id']; ?>" class=" form-control txtborder" name="id" id="id" ></td>
  <td width="13%"><input type="text" value="<?php echo $output[0]['ibarcode']; ?>" class=" form-control txtborder" name="ibarcode" id="ibarcode" onblur="displayrate(this.id)"  ></td>

<td width="3%">
            <i class="fa fa-search"  onclick=display()></i>
          
</td>
  <td width="13%"><input type="text" value="<?php echo $output[0]['name']; ?>" class=" form-control txtborder" name="name" readonly id="name" readonly></td>
 <td width="10%"><select class="form-control" name="unit" id="unit" selected="true">
<option value="<?php echo $output[0]['uid']; ?>"><?php echo $output[0]['unit']; ?></option>
                   <?php foreach($unitmode  as $e): ?>
                    <option value=

                    <?= $e['id']; ?>>
                    <?= $e['name']; ?>
                  </option>
                <?php endforeach; ?>
                </select></td>
<td width="6%" class="text-right">
<input type="number" value="<?php echo $output[0]['qty']; ?>"  class=" form-control txtborder" name="qty" id="qty" onkeypress="findtotaledit(this.value,this.id)"></td>
 <td width="6%" class="text-right"><input type="number" value="<?php echo $output[0]['irate']; ?>"  class=" form-control txtborder" name="irate" id="irate"></td>

<input type="hidden" value="<?php echo $output[0]['igstper']; ?>"  class=" form-control txtborder" name="igstper" id="igstper">
<input type="hidden" value="<?php echo $output[0]['sgstper']; ?>"  class=" form-control txtborder" name="sgstper" id="sgstper">
<input type="hidden" value="<?php echo $output[0]['cgstper']; ?>"  class=" form-control txtborder" name="cgstper" id="cgstper">
<td width="9%" class="text-right"><input type="number" value="<?php echo $output[0]['amt']; ?>"  class=" form-control txtborder" name="amt" id="amt" readonly></td>
 <td width="5%" class="text-right"><input type="number" value="<?php echo $output[0]['discper']; ?>"  class=" form-control txtborder" name="discper" id="discper" onblur="finddiscedit(this.value,this.id)"></td>
<td width="7%" class="text-right"><input type="number" value="<?php echo $output[0]['discamt']; ?>"  class=" form-control txtborder" name="discamt" id="discamt"></td>
 <td width="7%" class="text-right"><input type="number" value="<?php echo $output[0]['amt']; ?>"  class=" form-control txtborder" name="amt" id="taxamt" readonly></td>
 <td width="7%" class="text-right"><input type="number" value="<?php echo $output[0]['tamt']; ?>"  class=" form-control txtborder" name="tamt" id="gamt" readonly></td>
 <td width="9%" class="text-right"><input type="number" value="<?php echo $output[0]['tamt']; ?>"  class=" form-control txtborder" name="tamt" id="netamt" readonly></td>
 <th width="2%" class="text-right"><button type="button"  class=" form-control btn btn-success" name="add" onclick="tempdet()">Save</button></td>

    </tr>
<br>
<script>
function tempdet()
 {
 
   var id= document.getElementById("id").value;
   var ibarcode= document.getElementById("ibarcode").value;
  var name= document.getElementById("name").value;

  var unit= document.getElementById("unit").value;
  var qty= document.getElementById("qty").value;

  var irate= document.getElementById("irate").value;
var igstper= document.getElementById("igstper").value;
var cgstper= document.getElementById("cgstper").value;
var sgstper= document.getElementById("sgstper").value;
  var amt= document.getElementById("amt").value;
  var discper= document.getElementById("discper").value;
  var discamt= document.getElementById("discamt").value;
  var taxamt= document.getElementById("taxamt").value;
  var gamt= document.getElementById("gamt").value;
  var netamt= document.getElementById("netamt").value;



   $.ajax({
    url: 'tempdetedit.php',
    type: 'post',
    data: {id: id, ibarcode: ibarcode, name: name, unit: unit, qty: qty, irate: irate, igstper: igstper,cgstper: cgstper,sgstper: sgstper,amt: amt, discper: discper, discamt: discamt, taxamt: taxamt,gamt: gamt,netamt: netamt},
    success: function(response){ 
alert(response);
location.reload();
     
    }
  });
       
 }
function findtotaledit(value,id)
{
var qty= document.getElementById("qty").value;
var irate= document.getElementById("irate").value;
var tot= parseFloat(qty)*parseFloat(irate);
document.getElementById("amt").value=tot.toFixed(2);
var igstper= document.getElementById("igstper").value;
var cgstper= document.getElementById("cgstper").value;
var sgstper= document.getElementById("sgstper").value;
var per=100+parseFloat(igstper);
//alert(igstper);
var taxamt=parseFloat(tot)*parseFloat(igstper)/parseFloat(per);
var taxamt1=parseFloat(tot)+parseFloat(taxamt);
document.getElementById("taxamt").value=taxamt1.toFixed(2);
document.getElementById("gamt").value=taxamt1.toFixed(2);
var cgstper=parseFloat(taxamt1)*parseFloat(cgstper)/100;
var sgstper=parseFloat(taxamt1)*parseFloat(sgstper)/100;
var netamt=parseFloat(cgstper)+parseFloat(sgstper)+parseFloat(taxamt1);
document.getElementById("netamt").value=netamt.toFixed(2);
//alert(qty);


}
function finddiscedit(value,id)
{
//alert(value);
var taxamt= document.getElementById("taxamt").value;
var discper= document.getElementById("discper").value;
var disamt=parseFloat(taxamt)*parseFloat(discper)/100;
document.getElementById("discamt").value=disamt.toFixed(2);
var discamt=document.getElementById("discamt").value;
var gamt=document.getElementById("gamt").value;
var gamt=parseFloat(discamt)+parseFloat(gamt);
document.getElementById("gamt").value=gamt.toFixed(2);
var igstper= document.getElementById("igstper").value;
var cgstper= document.getElementById("cgstper").value;
var sgstper= document.getElementById("sgstper").value;
var cgstper=parseFloat(gamt)*parseFloat(cgstper)/100;

var sgstper=parseFloat(gamt)*parseFloat(sgstper)/100;
var netamt=parseFloat(cgstper)+parseFloat(sgstper)+parseFloat(gamt);

document.getElementById("netamt").value=parseFloat(netamt.toFixed(2));


}
function displayrate(id)
{
//alert("ts");
 var value = $("#"+id).val();
//alert(value); 

   $.ajax({
    url: 'sendajaxfile.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
  // alert(response);
var obj = JSON.parse(response);
//alert(obj.barcode);
document.getElementById("name").value =obj.name;
 document.getElementById("unit").value =obj.unit;
 document.getElementById("irate").value =obj.srate;
 //document.getElementById("mrp").value =obj.mrp;


}




  });



}
</script>