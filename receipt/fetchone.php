<?php
include('../config/database_connection.php');

	
	$output = array();
	$id=$_POST['id'];
$smt = $connect->prepare("select id , name from  mst_unit ");
$smt->execute();
$unitmode = $smt->fetchAll();
 $sql= "SELECT barcode,i.name,i.igstper as igst,i.cgstper as cgst,i.sgstper as sgst,staxincl,srate,mrp,mainunit,u.name as unit from mst_item i LEFT JOIN mst_unit u ON mainunit=u.id where i.id='$id'"; 
         $xquery = $connect->query($sql);
	$xquery->execute();
	while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
	{
		$output[]= $xrow;
	}
$smt = $connect->prepare("select id , gval1 from  genopt where glist='InTaxper'");
$smt->execute();
$taxvalue = $smt->fetchAll();
$taxrate = $taxvalue[0]['gval1'];
if($output[0]['staxincl']==0)
{
$divide=$taxrate+100;
$srateamt = $output[0]['srate'] * $taxrate  / $divide ;
$srate1 = $output[0]['srate'] - $srateamt ;
$srate = $srate1 ;
$srate=floor($srate * 100) / 100;
} 
else
{
$srate=$output[0]['srate'];
$srate=floor($srate * 100) / 100;
}
$igstper=$output[0]['igst'];
$cgstper= $output[0]['cgst'];
$sgstper= $output[0]['sgst'];
$per=100+$igstper;
//alert(igstper);
$taxamt=$srate*$igstper/$per;
$taxamt1=$srate-$taxamt;
$taxamt1=floor($taxamt1* 100) / 100;


?>
<tr>
 <td width="1%"></td>
 <td width="13%"><input type="text" value="<?php echo $output[0]['barcode']; ?>" class=" form-control txtborder" name="ibarcode" id="ibarcode" ></td>
<td width="3%">
            <i class="fa fa-search"  onclick=display()></i>
          
</td>
  <td width="13%"><input type="text" value="<?php echo $output[0]['name']; ?>" class=" form-control txtborder" name="name" readonly id="name" readonly ></td>
  <td width="10%"><select class="form-control" name="unit" id="unit" >
<option value="<?php echo $output[0]['mainunit']; ?>"><?php echo $output[0]['unit']; ?></option>
                   <?php foreach($unitmode  as $e): ?>
                    <option value=

                    <?= $e['id']; ?>>
                    <?= $e['name']; ?>
                  </option>
                <?php endforeach; ?>
                </select></td>
<td width="6%" class="text-right">
<input type="number" value="1.00"  class=" form-control txtborder" name="qty" id="qty" onblur="findtotaledit(this.value,this.id)"></td>
<input type="hidden" value="<?php echo $igstper; ?>"  class=" form-control txtborder" name="igstper" id="igstper">
<input type="hidden" value="<?php echo $sgstper; ?>"  class=" form-control txtborder" name="sgstper" id="sgstper">
<input type="hidden" value="<?php echo $cgstper ?>"  class=" form-control txtborder" name="cgstper" id="cgstper">
 <td width="6%" class="text-right"><input type="number" value="<?php echo $srate; ?>"  class=" form-control txtborder" name="irate" id="irate"></td>
<td width="9%" class="text-right"><input type="number" value="<?php echo $srate; ?>"  class=" form-control txtborder" name="amt" id="amt"></td>
 <td width="5%" class="text-right"><input type="number"   class=" form-control txtborder" name="discper" id="discper" onblur="finddiscedit(this.value,this.id)"></td>
<td width="7%" class="text-right"><input type="number"   class=" form-control txtborder" name="discamt" id="discamt"></td>
 <td width="7%" class="text-right"><input type="number" value="<?php echo $taxamt1; ?>"  class=" form-control txtborder" name="amt" id="taxamt" readonly></td>
 <td width="7%" class="text-right"><input type="number" value="<?php echo $taxamt1; ?>"  class=" form-control txtborder" name="tamt" id="gamt" readonly></td>
 <td width="9%" class="text-right"><input type="number" value="<?php echo $srate; ?>"  class=" form-control txtborder" name="tamt" id="netamt" readonly></td>
 <th width="2%" class="text-right"><button type="button"  class=" form-control btn btn-success" name="add" onclick="tempdet()">Save</button></td>

      </tr>
<br>
<script>
function tempdet()
 {

  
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
    url: 'tempdetadd.php',
    type: 'post',
    data: {ibarcode: ibarcode, name: name, unit: unit, qty: qty, irate: irate, igstper: igstper,cgstper: cgstper,sgstper: sgstper,amt: amt, discper: discper, discamt: discamt, taxamt: taxamt,gamt: gamt,netamt: netamt},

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
alert(igstper);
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
var gamt=parseFloat(taxamt)-parseFloat(discamt);
document.getElementById("gamt").value=gamt.toFixed(2);
var cgstper= document.getElementById("cgstper").value;
//alert("pp");
var igstper= document.getElementById("igstper").value;


var sgstper= document.getElementById("sgstper").value;
var cgstper=parseFloat(gamt)*parseFloat(cgstper)/100;
//alert(cgstper);
//alert(sgstper);


var sgstper=parseFloat(gamt)*parseFloat(sgstper)/100;
var netamt=parseFloat(cgstper)+parseFloat(sgstper)+parseFloat(gamt);
//alert(netamt);
document.getElementById("netamt").value=parseFloat(netamt.toFixed(2));


}
</script>