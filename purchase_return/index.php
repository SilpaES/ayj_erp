<?php
session_start();
    if(empty($_SESSION['username'])) {
   header('Location:../login.php');
    }
    ?>
    <?php
    
$roleid=$_SESSION['role_id'];
 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 {
$branch=$_SESSION['branch'];
}
?>
<head>
  <title>Purchase Return</title>
 <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
<script src="https://code.jquery.com/jquery-3.4.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>
<link rel="stylesheet" href="bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="custom-style.css"> 
<!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">-->
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
 <!-- <script src="../dist/datatable/jquery.dataTables.min.js"></script>
 <script src="../dist/datatable/angular-datatables.min.js"></script>-->
   
    
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
      <script type="text/javascript" charset="utf8" src="https://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
  <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
<style type="text/css">
 
[data-tip] {
  position:relative;

}
[data-tip]:before {
  /* hides the tooltip when not hovered */
  display:none;
  border-left: 5px solid transparent;
  border-right: 5px solid transparent;
  border-bottom: 5px solid #1a1a1a; 
  position:absolute;
  top:20px;
  left:35px;
  z-index:8;
  font-size:0;
  line-height:0;
  width:0;
  height:0;
}
[data-tip]:after {
  display:none;
  content:attr(data-tip);
  position:absolute;
  top:40px;
  left:0px;
  padding:2px 5px;
  background:#111111c2;
  color:yellow;
  z-index:9;
  font-size: 1em;
  height:20px;
  line-height:18px;
  -webkit-border-radius: 3px;
  -moz-border-radius: 3px;
  border-radius: 3px;
  white-space:nowrap;
  word-wrap:normal;
}
[data-tip]:hover:before,
[data-tip]:hover:after {
  display:block;
}

  .table-hight{
    height: 25px;
  }
   .td-padding{
    padding-left: 0 !important;
    padding-right: 1 !important;
  }
  <?php
    $page_id=4;
    include '../theme/set-theme.php'; ?>
  label {
  display: block;
  text-align: right;
  font-weight: bold;
  color: <?php echo $theme_text_colour; ?>
}
div{
   font-weight: bold;
   background-color: <?php echo $theme_colour; ?>
}
table tr td{
  font-weight:bold !important; 
}

    input[type=number]::-webkit-inner-spin-button, 
input[type=number]::-webkit-outer-spin-button { 
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    margin: 0; 
}
.form-control{
  font-size: 11px
}
.div-txt{
  padding-top: 10px
}
input[type=date]::-webkit-inner-spin-button, 
input[type=date]::-webkit-outer-spin-button { 
  -webkit-appearance: none; 
  margin: 0; 
}
input[type="date"]::-webkit-clear-button {
    display: none;
}

.modal-open .modal{
  background:transparent;
}
.modal-dialog{
  background-color: #fff;
}
.modal-header{
  background-color: #fff;
}
.modal-body{
  background-color: #fff;
}

table thead tr th{
    font-size: 11px
  }
  table tr td{
    font-size: 11px
  }
  @media (max-width: 2500px) 
{
    .due-width{
    width: 100%
  }
}
@media (max-width: 1600px) 
{
    .due-width{
    width: 112%
  }
}
</style>
<style>

/* The Modal (background) */
.modals {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: 100px; /* Location of the box */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */

}

/* Modal Content */
.modal-contents {
  background-color: #fefefe;
  margin: auto;
  padding: 20px;
  border: 1px solid #888;
  max-width: 70%;
  font-size: 14px;
  float: center;
  background-color: #fff;
  min-height: 30%;
}
  

/* The Close Button */
.close {
  color: #aaaaaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close:hover,
.close:focus {
  color: #000;
  text-decoration: none;
  cursor: pointer;
}
h3{
  text-align: center;
}
#ok{

  float:center;
  margin-bottom:20px;
  margin-left:55%;
}
</style>
  
<?php 
include('../config/database_connection.php');



$date = date("Y/m/d");

$smt = $connect->prepare('select emp_id ,ename from emp WHERE deptid=17' );
$smt->execute();
$dataemp = $smt->fetchAll();

$smt = $connect->prepare("select id , gcap from  genopt where glist='Etype'");
$smt->execute();
$etype = $smt->fetchAll();

$smt = $connect->prepare("select id , gcap from  genopt where glist='PAYMODE'");
$smt->execute();
$paymode = $smt->fetchAll();

$smt = $connect->prepare("select id , gcap from  genopt where glist='salemode'");
$smt->execute();
$salemode = $smt->fetchAll();

$smt = $connect->prepare("select id, gid , gval1 from  genopt where glist='taxtype'");
$smt->execute();
$taxper = $smt->fetchAll();

$smt = $connect->prepare("select id , name from  mst_unit ");
$smt->execute();
$unitmode = $smt->fetchAll();


$smt = $connect->prepare("select gid , gval1 from  genopt where glist='InTaxper'");
$smt->execute();
$taxvalue = $smt->fetchAll();
$taxrate = $taxvalue[0]['gval1'];

$smt = $connect->prepare("SELECT prno from `branchfinsrno` where brid='$branch' AND finid='".$_SESSION['finid']."'");
$smt->execute();
$invl = $smt->fetchAll();

$smt = $connect->prepare("SELECT CONCAT(year(from_date),'-',right(year(to_date),2)) as eno from fin_yr where id='".$_SESSION['finid']."'");
$smt->execute();
$inv_finyr = $smt->fetchAll();


?>


<!--<form>-->
<!--firstheadertable-->
<?php
if(isset($_GET['id'])&&!isset($_GET['f'])){
$idno=$_GET['id'];
$_SESSION['billno'] = $idno;
$output = array();
$items= array();
$sql= "SELECT * FROM pur WHERE id=$idno AND brid='".$branch."'"; 

$xquery = $connect->query($sql);
$xquery->execute();
while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
{
$output= $xrow;
}
$qr = "SELECT * FROM purdet where pid = $idno AND brid='".$branch."'";

$smtx1 = $connect->prepare($qr);
$smtx1->execute();
$items1= $smtx1->fetchAll();
$itemscount = count($items1);

$sqlfqty="SELECT sum(qty) as tqty FROM purdet where pid='".$idno."' AND brid='".$branch."' ORDER BY id DESC";
//echo $sqlfqty;
//die();

$statementfqty = $connect->prepare($sqlfqty);

if($statementfqty->execute())
{
    $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
}
}


if(isset($_GET['id'])&&isset($_GET['f'])){
$idno=$_GET['id'];
$_SESSION['billno'] = $idno;
$output = array();
$items= array();
$sql= "SELECT * FROM purret WHERE id=$idno AND brid='".$branch."'";
//echo $sql;      
$xquery = $connect->query($sql);
$xquery->execute();
  while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
  {
    $output= $xrow;
  }
$qr = "SELECT * FROM purretdet where pid = $idno AND brid='".$branch."'";
//echo $qr;
$smtx1 = $connect->prepare($qr);
$smtx1->execute();
$items1= $smtx1->fetchAll();
$itemscount = count($items1);
//print_r($itemscount);


$sqlfqty="SELECT sum(fqty) as tqty FROM purretdet where pid='".$idno."' AND brid='".$branch."' ORDER BY id DESC";
//echo $sqlfqty;
//die();

$statementfqty = $connect->prepare($sqlfqty);

if($statementfqty->execute())
{
    $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
}
}
//echo $itemscount;

$smt = $connect->prepare("select id , gcap , gval1 from  genopt where glist='taxtype'");
$smt->execute();
$typetax = $smt->fetchAll();

 // echo "hai";

?>
</head>
<body style="font-size: 11px;font-weight: bold;">
  <form id="f1" autocomplete="off">
<div class="row">
      <div class="col-md-12">
            <div class="panel with-nav-tabs panel-default">
                <div class="panel-heading">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#tab1default" data-toggle="tab" style=" font-style: bold; font-size: 110%; "  class="tabs"> New</a></li> 
                            <li><a href="#tab2default" data-toggle="tab" style="font-style: bold; font-size: 110%; " class="tabs">List</a></li>
                            <span style="padding-left: 33%; font-size: 22px; text-align: right;">Purchase Return</span>
                            
                            <span style="padding-left:33%;">
                            <?php

                            include("../header.php");

                            ?></span>
                        </ul>
                </div>
                <div class="panel-body" style="margin-top: -10px;">
                    <div class="tab-content">
                        <div class="tab-pane fade in active" id="tab1default">
                          <!-- <div class="container-fluid" style="background-color: #fff"> -->
       
      <!-- <div style="overflow-x:unset;background-color: #fff" class="header" id="myHeader"> -->
         <!-- <h3 style="text-align: center;">New invoice</h3> -->
         <!-- <hr> -->
      
         <div class="row" style="margin-left: -20px">
           <div class="col-md-2">
           	<div class="row">
           		<div class="col-md-5"><label class="div-txt">Tax :</label></div>
           		<div class="col-md-7">
                <select id="taxtype"  name="taxtype" class="form-control txtborder">
                   <?php foreach($etype as $e): ?>
                    <option <?php if(isset($output['etype'])&&$output['etype']==$e['id']){?> selected="selected" <?php } ?>  value=

                    <?= $e['id']; ?>>
                    <?= $e['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select></div>
           	</div>
           	
           	
           </div>
<!--<div id="ddd"></div>-->
           <div class="col-md-3">
           	<div class="row">
           		<div class="col-md-5"><label class="div-txt">Invoice No :</label></div>
           		<div class="col-md-6">

               <input type="text" name="invoiceno" readonly id="invoiceno"  <?php if($idno == 0) { ?>  value="<?php echo ++ $invl[0]['prno'];?>" <?php } else { ?> value="<?php echo $output['entno'];?>"<?php } ?>    align="right" class=" form-control txtborder"   style="margin-left: -18px;width:120%;text-align: right; display: none;">
                <input type="text" name="invoiceno1" id="invoiceno1" readonly
              value="<?php if(isset($output['prno'])&&$_GET['f']){ echo $output['entno'];}else{ echo $inv_finyr[0]['eno']."/".$invl[0]['prno']; }?>" align="right" class=" form-control txtborder" style="margin-left: -18px;width:120%;text-align: right;">
            </div>
           	</div>
           	
           	
           </div>

 <input type="text"  class="form-control" id="idnoo" name="idnoo" value="<?php echo $idno; ?>" style="margin-left: -18px;width:120%;text-align: center;display:none;" >

           <?php
if(isset($output['acid'])){
 $id=$output['acid'];

$select_cust="SELECT lid,name,phoneno,lstate FROM `accledger` where lid=$id";
//echo $select_cust;
//exit;
$xquery = $connect->query($select_cust);
$xquery->execute();
while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
  {
         $output1= $xrow;
  }

}
?>
            <div class="col-md-1"><label class="div-txt">Customer :</label></div>
           <div class="col-md-3" data-tip="[F8]-> list Customers">
            
                 <input type="text" name="custname" id="custname" value="<?php if(isset($output1['name'])) echo $output1['name']?><?php if(isset($_GET['name'])) echo $_GET['name']?>" onblur="dispcust(this.value)" style="padding-top:12px;width: 80%;text-align: center;padding: 6px 12px; text-transform: capitalize;">

                    <input type="text" name="acid" id="acid"  value="<?php if(isset($output1['lid'])) echo $output1['lid']?>" style="display: none" >

                    <input type="text" name="lstat" style="display: none;" id="lstat"  value="<?php if($output1['lstate'] || $output1['lstate']=="") { echo $output1['lstate']; } else { echo "13"; }  ?>"  >



                    <input type="hidden" name="pid" id="pid"  value="<?php if(isset($idno))echo $idno ?>"  >
                    <input type="hidden" name="confrm" id="confrm">
                    
                
                    <div class="button button2 search-btn" id="custpopkey" onclick="venddisplay()" style="width: 9%;background-color: transparent;border: none; ">
                  <i class="fa fa-search-plus" aria-hidden="true"></i>
                </div>

                <div id="overLay"></div>
                <div class="popupBox" id="xPopup"></div>
           </div>
            <?php
          $sqlinv= "SELECT DISTINCT entno, id FROM pur WHERE brid='".$branch."' ORDER BY id DESC"; 
                    //echo $sqlinv;
                    $invquery = $connect->query($sqlinv);
                    $invquery->execute();
          ?>
        <div class="col-md-3">
           	<div class="row">
           		<div class="col-md-5"><label class="div-txt">Pur.Inv.No : </label></div>
           		<div class="col-md-7"><select name="salid" id="salid" onchange="getInvId(this.value);" class="form-control">
                <option value="0">Select</option>
                <?php
                    
                    while($invrow=$invquery->fetch(PDO::FETCH_ASSOC))
                    { 
                        ?>
                        
                    <option <?php if($idno==$invrow['id']){?> selected="selected" <?php } ?> value=

                    <?php echo $invrow['id']; ?>>
                    <?php echo $invrow['entno']; ?>
                  </option>
                  <?php
                    }
                    ?>
               </select></div>
           	</div>
           	
            </div>
           
            

<div class="row" style="margin-top: 10px; margin-left: -1px">
    <div class="col-md-2">
           	<div class="row">
           		<div class="col-md-5"><label class="div-txt">Type : </label></div>
           		<div class="col-md-7"><select id="saletype" name="saletype"  class=" form-control txtborder" style="width: 101px;">
                 <?php foreach($salemode as $s): ?>
                    <option <?php if(isset($output['doctype'])&&$output['doctype']==$s['id']){?> selected="selected" <?php } ?> value=

                    <?= $s['id']; ?>>
                    <?= $s['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select></div>
           	</div>
           	
             
           </div>
           <div class="col-md-3" style="margin-left: -4px;">
           	<div class="row">
           		<div class="col-md-5"><label class="div-txt">Date  : </label></div>
           		<div class="col-md-6"><?php 

              $month = date('m');
              $day = date('d');
              $year = date('Y');
              $today = $day . '-' . $month . '-' . $year;
              $due_date= date('Y-m-d', strtotime($today. ' + 30 days'));
              ?>
<input type="text"  class="form-control" id="currentdate" name="currentdate" value="<?php echo $today; ?>" style="margin-left: -18px;width:119%;text-align: center;" >
           </div>
           	</div>
           	
             
           </div>      
         
         
           <div class="col-md-1"><label class="div-txt">Address : </label></div>
           <div class="col-md-3" style="margin-left: -3px;"><textarea  rows="1" cols="40"  name="address" id="address" class="form-control txtborder" style="resize: none;"><?php if(isset($output['acadd'])) echo $output['acadd']?></textarea></div>
            <div class="col-md-3">
           	<div class="row" style=" margin-left: -22px;">
            <div class="col-md-5"><label class="div-txt">Tel No : </label></div>
           <div class="col-md-7" style="width: 56%;"><input type="text" name="contactno"  id="contactno" value="<?php if(isset($output['phoneno'])) echo $output['phoneno']?>" class="form-control txtborder" ></div>

</div>
</div>
         

           
         </div>  
       
      <hr>
      <!-- </div> -->
  <!-- </div> -->


  <div class="container-fluid" style="margin-top: -25px;">

  <section class="row"  ng-app="invoice" ng-controller="InvoiceController">
    <div style="overflow: scroll;height: 240px">
      
      
    <table class="table table-hover" id = "pricetable" >
                 <thead style="font-size:10px;">
      <tr>
        <th width="1%">Sr. No</th>
        <th width="6%">Barcode</th>
        <th width="12%">Item</th>
        <th width="10%">Unit</th>
        <th width="6%" class="text-right">Qty</th>
        <th width="6%" class="text-right">Pur.Qty</th>
        <th width="6%" class="text-right">Rate</th>
        <th width="9%" class="text-right">Amount</th>
        <th width="5%" class="text-right">Disc%</th>
        <th width="7%" class="text-right">Disc.Amt</th>
        <th width="7%" class="text-center">Tax Type</th>
        <th width="7%" class="text-right">Taxable</th>
        <th width="6%" class="text-right">Cess</th>
        <th width="10%" class="text-right">Gr.Amt</th>
        <th width="9%" class="text-right">Total</th>
        <th width="2%">Delete</th>
                              
      </tr>
      </thead>
      <tbody>
        <tr ng-repeat="item in invoice.items">
      <td>{{$index + 1}}<input type="hidden" id="indx" value="{{$index + 1}}"></td>
    
      <td class="td-padding">
        
           
          <input type="text" class="form-control table-hight"
          placeholder="Search"  id="barcode{{$index}}"  autofocus="true"  ng-model="item.code" name="barcode[]" maxlength="16" ng-model="item.code" onclick="choose_cust()" />
          
      </td>
      <td class="td-padding">
         <input type="text" name="saldetid[]" style="display: none;" id="saldetid{{$index}}"  ng-model="item.saldetid" />
         <input type="text" name="code[]"  style="display: none;"  id="code{{$index}}"     ng-model="item.Code" />
        
            <input type="text" name="srdtid[]" style="display: none;" id="srdtid{{$index}}" ng-model="item.srdtid" />
            
            <input type="text" name="itemid[]" style="display: none;"   id="itemid{{$index}}" ng-model="item.itemid" />

        <div style="display: table;">    

                <div style="display: table;" data-tip="[F8]->list Items">
           
                    <input type="text" name="name[]" id="name{{$index}}" ng-model="item.name"  class="form-control table-hight" placeholder="Search by Name" onkeyup="itemkey(this.id);" onclick="choose_cust()"  />

                    <span class="input-group-addon table-hight">

                          <i class="fa fa-search" id="search{{$index}}" onclick= "display(this.id)"></i>

                    </span>

           </div>

        </div>
        
        <input type="text" name="bcode[]" style="display: none;" id="bcode{{$index}}" ng-model="item.bCode" />
        
        <input type="text" name="sgst[]"  style="display: none" id="sgst{{$index}}"     ng-model="item.sgst" />
        <input type="text" name="cgst[]"  id="cgst{{$index}}"   style="display: none"   ng-model="item.cgst" />
        <input type="text" name="sgstamt[]"  id="sgstamt{{$index}}" style="display: none"    ng-model="item.sgstamt" />
        <input type="text" name="cgstamt[]"  id="cgstamt{{$index}}"  style="display: none"    ng-model="item.cgstamt" />
        <input type="number" name="inclusive[]" id="inclusive{{$index}}" style="display: none;" ng-model="item.inclusive" />
      </td>
      <td class="td-padding">
      


<select id="unitmode{{$index}}"  name="unitmode[]" class="form-control txtborder table-hight" s>
                   <?php foreach($unitmode  as $e): ?>
                    <option value=

                    <?= $e['id']; ?>>
                    <?= $e['name']; ?>
                  </option>
                <?php endforeach; ?>
                </select>






        <!-- <input type="text" name="unit[]" id="unit{{$index}}" ng-model="item.unit"    class="form-control table-hight"   /> -->
        <input type="text" name="mainunit[]" style="display: none;" id="mainunit{{$index}}"     ng-model="item.mainunit" />
      </td>
      <td class="td-padding"><input type="number" ng-model="item.qty" id="qty{{$index}}" name="qty[]" style="text-align: right;"  onkeyup="findtotal(this.id)" class="form-control table-hight"    /></td>
      
      <td class="td-padding" width="6%"><input type="number" id="enqrate{{$index}}"  ng-model="item.enqrate" name="enqrate[]" style="text-align: right;" class="form-control table-hight" value="0"    /></td>


      <input type="hidden" id="purrate{{$index}}" name="purrate[]"  style="text-align: right;" ng-model="item.irate" readonly class="form-control table-hight"  />

      
      <td class="td-padding"><input type="number"  min="1" ng-model="item.salerate" id="salerate{{$index}}" name="salerate[]" style="text-align: right;"  class="form-control table-hight" onblur="findtotal(this.id)"/></td>

      
      <td class="td-padding" width="6%"><input type="number"  name="amount[]" readonly="readonly" id="amount{{$index}}" ng-model="item.amount" class="form-control table-hight" readonly style="background: #cbcaca;text-align: right;"  /></td>

      
      <td class="td-padding" width="4%"><input type="number"  id="disc{{$index}}" name="disc[]" onblur="findtotal(this.id)" ng-model="item.descamt" class="form-control table-hight" style="text-align: right;"    /></td>

      <td class="td-padding" width="5%"><input type="number" ng-model="item.discountamt" id="discamt{{$index}}" name="discamt[]" onblur="disc_calc(this.value,this.id)"    class="form-control table-hight" style="text-align: right;"  /></td>

     
      <td class="td-padding">

         <select id="tytax{{$index}}"  name="tytax[]"  <?php if($idno) { ?> ng-model="item.taxtyp1" <?php } ?>    onchange="findtotal(this.id)" class="form-control txtborder table-hight" >
            <opton value="">--select Tax Type--</opton>
                   <?php foreach($typetax as $t): ?>
                   <option value="<?php echo $t['gval1']; ?>" ><?php echo $t['gcap']; ?></option>
                <?php endforeach; ?>
                </select>
      </td>



      <td class="td-padding"><input type="number" ng-model="item.taxable" id="taxable{{$index}}" name="taxable[]"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  /></td>


 	<td class="td-padding">
 	<input type="number"   id="cess1{{$index}}" name="cess1[]"  ng-model="item.cess" class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  />

         <input type="number"  ng-model="item.cess" id="cess{{$index}}" name="cess[]"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right; display:none;"  />

 </td>


     
      <td class="td-padding"><input type="number" ng-model="item.grossamount" id="grossamount{{$index}}" name="grossamount[]" readonly style="background: #cbcaca;text-align: right;"  class="form-control table-hight"  /></td>
     
      <td class="td-padding"><input type="number" name="ptotal[]" ng-model="item.ptotal" id="ptotal{{$index}}" readonly="readonly"  style="text-align: right;background: #cbcaca"  value="0.00" class="form-control table-hight" ng-focus="add()"  onfocusout="runScript(this.id)" /> </td>
      
      <td class="td-padding"><button type="button" class="nor_imgclass close-btn" tabindex="1"  ng-click="remove($index)"><i class="fa fa-times" style="color: #fff;"></i></button></td>
      <!--<td><button type="button" class="btn btn-primary" ng-click="add()">+</button></td>-->
    </tr>
    <tr>
     <td><button type="button" class="btn btn-info btn-xs newcol-btn" ng-click="add()">+ New</button></td>
     <td></td>
     <td></td>
     <td style="display: none;">Total : </td>
     <td style="display: none;"><input type="text" value="<?php if(isset($output['tgamt'])) echo $output['tgamt']; else echo "0.00";?>" name="grandtotal" ng-model="grandtotal" id="grandtotal" class="form-control" /> </td>
   </tr>
 </tbody>
    </table>
  </div>
    <!--<div>
       <button ng-click="submit()">Submit Data</button>   
       <button ng-click="removeRow()">Remove Row</button>
    </div>-->

     <table class="table" >
      <tr>
        <td width="6%" style="vertical-align: middle;"><label>Enter By</label></td>
        <td width="12%"><select name="employee" class="form form-control table-hight" disabled>
               
                    <option value=<?= $_SESSION['userid']; ?>>
                    <?= $_SESSION['u_name']; ?>
                  </option>
               
              </select></td>
              <td width="8%"></td>
        <td width="9%" style="vertical-align: middle;text-align: right;"><label>Total Qty </label></td>
        <td width="6%" class="text-right td-padding"><input type="text" name="totqty" id="totqty" readonly value="<?php if(isset($rowfqty['tqty']))echo $rowfqty['tqty']; else echo "0.00";?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="7%" class="text-right" style="vertical-align: middle;"><label>Total Amount </label></td>
        <td width="9%" class="text-right td-padding"><input type="text" name="totalamt1" id="totalamt1" readonly align="right" value="<?php if(isset($output['tamt'])) echo $output['tamt']; else echo "0.00";?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="5%" class="text-right"></td>
        <!-- <td width="5%" class="text-right"></td>
        <td width="5%" class="text-right"></td> -->


<td width="5%" class="text-right">Cess</td>

<td width="8%" class="text-right"><input type="number"   value="<?php if(isset($output['totcess'])) echo $output['totcess']; else echo "0.00";?>"    id="cess_1{{$index}}" name="cess_1"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  /></td>
      
        <td width="13%" class="text-right" style="vertical-align: middle;"><label>Net Amount</label></td>
        <td width="10%" class="text-right td-padding"><input type="text" name="netamt1" id="netamt1" value="<?php if(isset($output['netamt'])) echo $output['netamt']; else echo "0.00";?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="1%"></td>
                              
      </tr>
     
     

     
    </table>
  
  </section>
 
</div>


<div class="container-fluid" style="margin-top: -10px;">
  <div class="row" style="padding-bottom:20px;">
    
    <div class="col-sm-8">
    <ul class="nav nav-tabs navbar-expand-md" data-toggle="collapse" >
    <li class="active"><a data-toggle="tab" href="#General">Bill Details</a></li>
    <li><a data-toggle="tab" href="#Settings">Card Info</a></li>
    <div class="row">
         <div class="col-md-3"> <label class="div-txt">Cash Recieved :</label></div>
         <div class="col-md-2"><input type="number" name="rcvamt" id="rcvamt" onblur="receivedamt()" value="<?php if(isset($output['rcvamt'])) echo $output['rcvamt']; else echo "0.00";?>" style="text-align: right;width: 100%" class=" form-control txtborder"></div>
      
         <div class="col-md-1"><label  class="div-txt" style="font-size: 14px; margin-top: -3px;">Balance</label></div>
         <div class="col-md-2" >  <label id="label1"  class="div-txt" style="text-align: left; font-size: 14px; margin-top: -1px;"><?php if(isset($output['balamt'])) echo $output['balamt']; else echo "0.00";?></label></div>
       </div>
    </ul>
<div class="tab-content" style="padding-bottom:12px;padding-right: 2px;padding-left:2px;">
  <div id="General" class="tab-pane fade in active" style="padding-top:10px;padding-right: 8px;">
    <div style="overflow-x:unset;">
     

     <div class="row">
  <div class="col-md-2"><label>GrossTotal : </label></div>
  <div class="col-md-3"><input type="text" name="grosstotal" id="grosstotal" value="<?php if(isset($output['tgamt'])) echo $output['tgamt']; else echo "0.00";?>" readonly="readonly" style="text-align: right;width: 60%;background: #cbcaca" class=" form-control" readonly></div>
  <div class="col-md-2"> <label>Other Add : </label></div>
  <div class="col-md-5"><input type="number" name="oaamount" id="oaamount" value="<?php if(isset($output['oaamt'])) echo $output['oaamt']; else echo "0.00";?>" style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 20%;padding: 6px 12px;" onchange="getOtax('oa');">
          <input type="text" name="oadesc" id="oadesc" <?php if(isset($output['oadesc'])) echo $output['oadesc']; else echo "";?> style="padding-top:9px;text-align: left;width: 38%;height: 34px;border-radius:4px;padding: 6px 12px;">
<select type="text" name="oataxtype" id="oataxtype" style="padding-top:9px;text-align: left;width: 38%;height: 34px;border-radius:4px;padding: 6px 12px;" onchange="getOtax('oa');">
            <option>--Select Tax Type--</option>
                 <?php foreach($taxper as $tp): ?>
                  <?php if($tp['gval1']==0){
                    ?>
                    <option value="<?php echo $tp['id']; ?>">Exempt GST </option>
                  <?php } 
                  else{
                    ?>
                    <option value="<?php echo $tp['id']; ?>">GST @ <?php echo $tp['gval1']; ?>% </option>
                    <?php
                  }?>
                <?php endforeach; ?>
          </select>
          <input type="text" id="preoa" style="display: none;" name="preoa" value="0">
          <input type="text" id="preoaper" style="display: none;" name="preoaper" value="0">
        </div>
</div>
          
         <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Total Discount : </label></div>
           <div class="col-md-3"><input type="number" name="tdamount" id="tdamount" value="<?php if(isset($output['tdamt'])) echo $output['tdamt']; else echo "0.00";?>" style="text-align: right;width: 60%;background: #cbcaca" class="form-control txtborder" readonly></div>
           <div class="col-md-2"><label>Other Ded : </label></div>
           <div class="col-md-5"><input type="number" name="odamt" id="odamt" value="<?php if(isset($output['odamt'])) echo $output['odamt']; else echo "0.00";?>"  style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 20%;padding: 6px 12px;" onchange="getOtax('od');">
          <input type="text" name="oddesc" id="oddesc" <?php if(isset($output['oddesc'])) echo $output['oddesc']; else echo "";?> style="padding-top:9px;text-align: left;width: 38%;height: 34px;border-radius:4px;padding: 6px 12px;">
          <select type="text" name="odtaxtype" id="odtaxtype" style="padding-top:9px;text-align: left;width: 38%;height: 34px;border-radius:4px;padding: 6px 12px;" onchange="getOtax('od');">
            <option>--Select Tax Type--</option>
                 <?php foreach($taxper as $tp): ?>
                  <?php if($tp['gval1']==0){
                    ?>
                    <option value="<?php echo $tp['id']; ?>">Exempt GST </option>
                  <?php } 
                  else{
                    ?>
                    <option value="<?php echo $tp['id']; ?>">GST @ <?php echo $tp['gval1']; ?>% </option>
                    <?php
                  }?>
                <?php endforeach; ?>
          </select>
          <input type="text" id="preod" name="preod" style="display: none;" value="0">
          <input type="text" id="preodper" name="preodper" style="display: none;" value="0">
          </div>
         </div>
          <?php
          if(isset($_GET['f'])){
          ?>
          <input type="text" name="f"  style="display: none;"  id="f" value="<?php echo $_GET['f']; ?>" />
          <input type="text" name="hdnsrid"  style="display: none;"  id="hdnsrid" value="<?php echo $_GET['id']; ?>" />
          <?php
          }?>
          
                   <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Total Taxable : </label></div>
           <div class="col-md-3"><input type="number" name="totaltaxable" id="totaltaxable" value="<?php if(isset($output['tigst'])) echo $output['tigst']; else echo "0.00";?>" style="text-align: right;width: 60%;background: #cbcaca" class="form-control txtborder" readonly></div>


           <div class="col-md-2"></div>
           <div class="col-md-3"></div>
         </div>

          <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Discount : </label></div>
           <div class="col-md-3">
           	<input type="number" name="discountper" id="discountper" onblur="findtotaldiscountamt()" style="width:20%;padding-top: 9px;text-align: right;height: 34px;padding: 6px 12px;" value="<?php if(isset($output['docdiscper'])) echo $output['docdiscper']; else echo "0.00";?>" placeholder="%">
            <input type="number" name="totaldiscountamt" id="totaldiscountamt"  onblur="findtotaldiscountpercent()" style="padding-top:9px;width: 78%;text-align: right;height: 34px;padding: 6px 12px;" value="<?php if(isset($output['docdiscamt'])) echo $output['docdiscamt']; else echo "0.00";?>" placeholder="Value">





           </div>




           <div class="col-md-2"><label id="labelamt">Net Amount : </label></div>
           <div class="col-md-4">
           	<input type="number" name="netamount" class=" form-control txtborder" id="netamount" value="<?php if(isset($output['netamt'])) echo $output['netamt']; else echo "0.00";?>" style="text-align: right;height: 34px;border-radius:4px;background: #cbcaca" readonly>
           </div>
         </div>
       <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Remarks : </label></div>
           <div class="col-md-3"><input type="text" value="<?php if(isset($output['Inotes'])) echo $output['lnotes']; else echo "0.00";?>" name="remarks" id="remarks" class=" form-control" ></div>
           <div class="col-md-2"><label>Terms : </label></div>
           <div class="col-md-4"><input type="text" name="sterms" id="sterms" value="<?php if(isset($output['sterms'])) echo $output['sterms']; else echo "0.00";?>" class=" form-control" ></div>
         </div>

    </div>
  </div>

<div id="Settings" class="tab-pane fade" style="padding-top:37px;">
          <table>
    <tbody style="font-size:11px;font-weight:400;">
        <tr>
          <td>
          <label>Card Name : &nbsp;</label>
          </td>
          <td>
          <input type="text" value="<?php if(isset($output['crcard'])) echo $output['crcard']?>" name="cardname" id="cardname" class=" form-control txtborder">
          </td>
          <td>
          <label>Card No : &nbsp;</label>
          </td>
          <td>
          <input type="text" value="<?php if(isset($output['cardno'])) echo $output['cardno']?>" name="cardno" id="cardno" class=" form-control txtborder">
          </td>
          
          
        </tr>
      </tbody>
    </table>
  </div>
  
  
  </div>
  </div>
  <div class="col-sm-4"><br>
       
       <div class="row" >
        <div class="col-md-6 col-sm-6 h4" style="margin-top: -12px;"><label   class="div-txt" style="color: #C0392B;">Net Amount</label></div>
         <div class="col-md-6 col-sm-6 h4" style="margin-top: -12px;"><label  id="label2" class="div-txt" style="text-align: left;"><?php if(isset($output['netamt'])) echo $output['netamt']; else echo "0.00";?></label></div>
       </div>
 <div class="row">
            <div class="col-md-2 col-sm-2">
          <button type="button" class="print-btn" style="width: 100%" id="print" title="Save & Print">
             <i class="fa fa-print" style="margin-top: -9%"></i>&nbsp;
          </button>
          </div>
         <div class="col-md-4 col-sm-4 ">
          <button type="button" class="btn-green-moon btn-rounded" style="width: 100%" id="save" >
             <i class="fa fa-save"></i>&nbsp;Save 
           </button> 
         </div>
         <div class="col-md-4 col-sm-4 ">
             <button type="button"  onclick="javascript:window.location.href='../index.php'" class="btn-red-moon btn-rounded" style="width: 100%" >
          <i class="glyphicon glyphicon-remove"></i>&nbsp;Close
        </button>
        </div>
        <div class="col-md-2 col-sm-2">
        <button type="button" class="reload-btn" style="width: 100%"  onClick="history.go(0)" VALUE="Refresh" title="Refresh">
        <i class="glyphicon glyphicon-refresh" style="margin-top: -10%"></i>&nbsp;
      </button>
         </div>
      </div>

  </div>
</div>
</div>
</div>
<div style="height:100px;">
<div class="container-fluid">
</form>
</div>
</div>
                        </div>

                        <div class="tab-pane fade" id="tab2default"> 
                           <h3 style="text-align: center;">List Purchase Return</h3>
                          <hr>
<form name="test" autocomplete="off">
                          <div class="row">
                            <div class="col-md-2 col-md-offset-1">From Date<input type="text"  class="form-control" id="dfrom" name="dfrom" value="<?php echo $today; ?>"></div>
                            <div class="col-md-2">To Date<input type="text" name="dto" class="form-control" id="dto" value="<?php echo $today; ?>"></div>
                           <div class="col-md-2">Search By<select id="searchby"  name="searchby" class="form-control">
                  <option value="1">Bill Type</option>
                  <option value="2">Invoice No</option>
                  <option value="3">Customer Name</option>
                  <option value="4">Employee Name</option>
                </select></div>

                            <div class="col-md-2">Value<input type="text" name="searchby_value"  id="searchby_value" class="form-control"></div>
                            <div class="col-md-2"><br><button type="button" class="btn searchB" onclick="getsid()">Search...<i class="fa fa-search"></i></button></div>
                          </div>
<div id="result">
      
    </div>
                        </div>

     </form>

                    </div>
                </div>
            </div>

        </div>

    </div>
    
<!-- The Modal -->
<div id="osModal" class="modals">

  <!-- Modal content -->
  <div class="modal-contents">
    <span class="close" name="close" onclick="closecust();">&times;</span>
    <br>

              
          <div class="form-group">

          <form name="testform" id="testform" method="post" autocomplete="off">

             <div class="row">
              
                  <div class="col-lg-10">
                  
                    <h4 class="text-center">New Ledger</h4>   </div>
                    <div class="col-sm-2">
                        <input type="checkbox" name="active">
                        &nbsp;&nbsp;Active</div></div>
           <hr>
           <div id="error"></div>
           <div id="error1"></div>
           <div id="error2"></div>
                  <div class="row">
                    <div class="col-sm-2">Ledger</div>
                                 <div class="col-sm-6">
                                      <input type="text" class="form-control" id="newcustname" placeholder="Ledger Name" required="true"
                                 onchange="coderep(this.value);"  name="newcustname" style="text-transform: capitalize;"/></div>
                           

                    <div class="col-sm-1">Code</div>
                             <div class="col-sm-3"> <input type="text" class="form-control" placeholder="Code" required="true"  id="newcode" name="newcode" style="text-transform: uppercase;" readonly /></div>
                                </div>
                                 <br>
                            
                               <div class="row">
                                 <div class="col-sm-2">
                           A/C Group</div>
                              <div class="col-sm-6">
                            <select name="accgroup" id="accgroup" required="true"   
                     class="form-control" >
                  <option value="20" selected="true">Sundry Debtors</option>
                  <?php
                  $query = "SELECT * FROM accgroup ORDER BY id desc";
$statement = $connect->prepare($query);
if($statement->execute())
{
  while($row = $statement->fetch(PDO::FETCH_ASSOC))
  { ?>
    <option value="<?php echo $row['id']; ?>"><?php echo $row['groupname']; ?></option>
  <?php }
}
?>
                  </select> </div>

                    <div class="col-sm-1">Mobile</div>
                             <div class="col-sm-3"> <input  class="form-control" placeholder=" Mobile Number" 
                             required="true"  name="newmobileno" id="newmobileno" onchange="phonenumber(this.value,'newmobileno');" onkeypress="return isNumberKey(event)" ondrop="return false;"
onpaste="return false;" type="number" required /></div>
                                
                             </div>
                          <br>
                          
                              <div class="row">
                    <div class="col-sm-2">Address</div>
                            <div class="col-sm-10">  <textarea name="newaddress"  class="form-control" id="" placeholder="Address"  id="newaddress" rows="1"/></textarea></div>

                       </div>
                                 <!-- <th>Area</th>
                                  <td>
                 <a href=""><i class="fa fa-plus" style="float:right; margin-top:-25px; "></i></a></td>
                              </tr>-->
                              <br>
                               <div class="row">
                                <div class="col-sm-2">Phone</div>
                                 <div class="col-sm-6"> <input type="text" class="form-control" onchange="phonenumber(this.value,'phoneno');"  placeholder="Phone Number"  id="phoneno" onkeypress="return isNumberKey(event)"/></div>
                    <div class="col-sm-1">Email</div>
                             
                    <div class="col-sm-3"><input type="email" onchange="validateEmail(this.value,'email');" class="form-control" placeholder="Email Address" id="email" name="email"  onblur="checkEmail(this.value)"  />
                                <span style="color:red"></div>
 
                    </div>
                                 <br>
                               <div class="row">
                    <div class="col-sm-2">Credit Days</div>
                             
                    <div class="col-sm-6"><input type="number" class="form-control" placeholder="Credit Days" name="creditdays" value="{{creditdays}}"  step="1"   onkeypress="return isNumberKey(event)" style="text-align:right"/>
                                </div>
   
                    <div class="col-sm-2"> 
                                 
                    <input type="number" class="form-control" placeholder="Interest(%)"  ng-model="interest" name="interest"  ng-max="100"  prevent-typing-greater step="any" /></div>
<div class="col-sm-2">
<input type="number" class="form-control" placeholder="Discount(%)"  ng-model="disc" name="disc"  ng-max="100"  prevent-typing-greater step="any" />

                      
                                </div></div>

 <br>
                               <div class="row">
                    <div class="col-sm-2">Bank</div>
                             
                    <div class="col-sm-10"><select name="bank" id="bank"  
                     class="form-control">
                    <option value="0">---Choose Your Bank--- </option>
                    <?php
                     $query = "SELECT * FROM `accledger` where accgroupid=5";

$statement = $connect->prepare($query);

if($statement->execute())

{

  while($row = $statement->fetch(PDO::FETCH_ASSOC))

  {?>

    <option value="<?php echo $row['lid']; ?>"><?php echo $row['name']; ?></option>

<?php }

}
?>
                
                  </select> 
                                </div></div><br>
                                 <div class="row">
                    <div class="col-sm-2">A/c No.</div>
                             
                    <div class="col-sm-10">
                     <input type="number" class="form-control" placeholder="Account Number"  name="accnumber" value="{{accnumber}}"  />
                                </div></div><br>
     <div class="row">
                    <div class="col-sm-2">Bank Branch</div>
                                 
                    <div class="col-sm-6"><input type="text" class="form-control" placeholder="Bank Branch "  ng-model="branch" name="branch"  />
                                </div>

                    <div class="col-sm-1">IFSC Code</div>
                             
                    <div class="col-sm-3"><input   class="form-control text1" placeholder="IFSC Code" ng-model="ifsc" name="ifsc" style="text-transform: uppercase;"  type="text"  onkeypress="return IsAlphaNumeric(event);" ondrop="return false;"
onpaste="return false;" />                       </div></div>
                                <br>
   <div class="row">
                    <div class="col-sm-2">GST No</div>
                             
                    <div class="col-sm-6"><input type="text" class="form-control" placeholder="GST No" ng-model="gstno" name="gstno" style="text-transform: uppercase;"  />
                                </div>
                    <div class="col-sm-1">PAN No</div>
                                 
                    <div class="col-sm-3"><input type="text" class="form-control text1" placeholder="PAN No"  ng-model="panno" name="panno" style="text-transform: uppercase;"    onkeypress="return IsAlphaNumeric(event);" ondrop="return false;"
onpaste="return false;"/>
                                </div></div>
                                 <br>
                  <div class="row">             
   
                    <div class="col-sm-2">Reg. No</div>
                                 
                    <div class="col-sm-6"><input type="text" class="form-control" placeholder="Registration No"  ng-model="regno" name="regno" style="text-transform: uppercase;" />
                                </div>
                           
                             
                                  <div class="col-sm-1"> Remarks </div>
                           <div class="col-sm-3"><textarea class="form-control" id="" ng-model="remarks"  name="remarks" placeholder="Remarks" rows="1" /></textarea></div>
                           

                       </div>
                   </div>
                 
          <div class="modal-footer">

              <input type="hidden" name="hidden_id" value="" />

              <input type="button" name="submit" id="submit" onclick="insertCust()" class="btn btn-info" value="Save" />

              <button type="button" class="btn btn-default" onclick="closecust();" name="close" data-dismiss="modal">Close</button>

            </div>
            
            </form>
  </div>

</div>      



<!-- The Modal -->
<div id="calModal" class="modals">

  <!-- Modal content -->
  <div class="modal-contents" style="width:55%; background-color: #e6f1f9;">
    <span class="close" onclick="closecal();">&times;</span>
    <h3><b><u>Tax Calculation</u></b></h3><br>
    <div class="col-md-1">
    <label style="text-align: left">Amt&nbsp;:</label></div>
    <div class="col-md-2">
    <input type="number" name="taxamnt" id="taxamnt" value="0.00" class="form-control" onkeyup="taxcalculation();"/>
  </div>
    <div class="col-md-1">
    <label style="text-align: left">Tax&nbsp;%:</label></div>
    <div class="col-md-2">
    <input type="number" name="taxper" id="taxper" max="100" maxlength="5" oninput="maxLengthCheck(this.value)" value="0.00" class="form-control" onkeyup="taxcalculation();" />
  </div>
  
  <div class="col-md-6" style="padding-bottom: 200px;">
      <label style="text-align: right"><div class="col-md-6">Inclusive Tax : </div><div class="col-md-6" id="intax" style="font-weight: bold; color:red; text-align: right; float: right;">0.00</div></label><br>
      <label style="text-align: right"><div class="col-md-6">Exclusive Tax : </div><div class="col-md-6" id="exctax" style="font-weight: bold; color:red; text-align: right; float: right;">0.00</div></label>
  </div>
  </div>

</div> 

  <!-- Modal -->

<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog" style="width: 80%; max-height: 700px; overflow: scroll;">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"></h4>
      
        </div>&nbsp;  
              
     <label style="margin-left: 10px; float: left; "> SEARCH</label>   
     <input type="text"  class="live-search1" style="margin-left: 10px; " onkeyup="liveSerch(1)">
     <input type="text"  class="live-search2" style="margin-left: 10px; " onkeyup="liveSerch(2)" onclick="demo()">
     <!-- <input type="text" id="noo" class="no"  style="margin-left: 10px; "> -->

        <div class="modal-body">
 
      </div>

    <br />

<script type="text/javascript">
  // New Customer Add window country chooses loads States List
    function sele_state(val)

    {

      if(val==113)

      {

        document.getElementById("state").disabled=false;

        document.getElementById("state").value=0;

        $("#state option[value='99']").hide();

          document.getElementById("premobileno").value="+91";



      }

      else

      {

        document.getElementById("state").value=99;

        document.getElementById("state").disabled=true;

          $.ajax({

        url: '../config/fetch_mobprefx.php',

        type: 'post',

        data: {val:val},

        success: function(response){
          var obj = JSON.parse(response);
     document.getElementById("premobileno").value=obj[0]['gtxt1'];



      }

      });

      }

    }

  



// $("#taxper").keyup(function(e){

//   match = (/(\d{0,2})[^.]*((?:\.\d{0,4})?)/g).exec(this.value.replace(/[^\d.]/g, ''));

//   this.value = match[1] + match[2];

// });



// F9 pressed in calculator window popup close

    function closecal(){

      var modal = document.getElementById('calModal');

      modal.style.display = "none";

    }



//calculator window tax calculation

    function taxcalculation(){

      var taxamnt = document.getElementById('taxamnt').value;

      var taxper = document.getElementById('taxper').value;

      var taxvalue = (parseFloat(taxamnt) * parseFloat(taxper)) /100 ;

      var intax = parseFloat(taxvalue);

      var exctax = (parseFloat(taxamnt) * 100)/ (100+ parseFloat(taxper));

      if(intax.toFixed(2)==="NaN") intax=0.00;

      if(exctax.toFixed(2)==="NaN") exctax=0.00;

      document.getElementById('intax').innerHTML = intax.toFixed(2);

      document.getElementById('exctax').innerHTML = exctax.toFixed(2);

    }



// calculator window tax percentage calculation

    function percentcalctax(id1,value)

    {



      var num = id1.match(/\d+/g);

      var idx = num[0];





      grossamount = document.getElementById("grossamount"+idx).value;

      taxable = parseFloat(grossamount*value) / 100;



      document.getElementById("taxable"+idx).value= taxable.toFixed(2);





      document.getElementById("ptotal"+idx).value = (parseFloat(taxable)+parseFloat(grossamount)).toFixed(2);

      grandtotalamt();

    }





// In File info Tab - To Upload Full invoice or any Attachment



    function upload_file() {

      var file_data = $('#file_up').prop('files')[0];   

      var form_data = new FormData();                  

      form_data.append('file', file_data);

      filename=document.getElementById("filename").value;  

      form_data.append('filename', filename);

      $.ajax({

            url: 'upload.php', // point to server-side PHP script 

            dataType: 'text',  // what to expect back from the PHP script, if anything

            cache: false,

            contentType: false,

            processData: false,

            data: form_data,                       

            type: 'post',

            success: function(php_script_response){

                var a = document.getElementById('fileview'); //or grab it by tagname etc

                a.href = "uploads/"+php_script_response;

                document.getElementById("filename").value= php_script_response; // display response from the PHP script, if any

              }

            });

    }





//to load index page according to Inv No Chooses

    function getInvId(inv){

        window.location.href = "index.php?id="+inv;

    }



// Reminders popup Function

    function Invpopup(){   

        // When the user clicks the button, open the modal 

        var rmyModal = document.getElementById('rmyModal');



        rmyModal.style.display = "block";



        // When the user clicks on <span> (x), close the modal



      }

        // Get the <span> element that closes the modal

        var rspan = document.getElementsByClassName("rclose")[0];

        rspan.onclick = function() {



          var rmyModal = document.getElementById('rmyModal');

          rmyModal.style.display = "none";

        }



// When the user clicks anywhere outside of the modal, close it

    window.onclick = function(event) {

      var rmyModal = document.getElementById('rmyModal');

      if (event.target == rmyModal) {

        rmyModal.style.display = "none";

      }

    }



// List All saved data Search button presses

      function getsid()

      {

       var ddfrom = document.getElementById('dfrom').value;

       var ddto =  document.getElementById('dto').value;

       var searchby =  document.getElementById('searchby').value;

       var searchby_value= document.getElementById('searchby_value').value;





       $.ajax({

        url: 'invoiceajax.php',

        type: 'post',

        data: {ddfrom: ddfrom , ddto: ddto,searchby:searchby,searchby_value:searchby_value},

        success: function(response){ 

      //alert(response);

      $('#result').html(response);



      }

      });



      }



// Item Name Search Button Pressed

       function display(id)

      {
      if(document.getElementById("acid").value=="")
      {
        choose_cust();
        exit();
      }
       var num = id.match(/\d+/g);

       var idx = num[0];



       value = $("#name"+idx).val();



       $.ajax({

        url: '../config/ajaxfile.php',

        type: 'post',

        data: {userid: value , barid: id},

        success: function(response){ 

            // Add response in Modal body

            $('.modal-body').html(response);



            // Display Modal

            $('#myModal').modal('show'); 

            $('#myModal').on('shown.bs.modal', function () {

              $('.live-search2').show();

              $('.product-search').hide();

              $('.live-search1').hide();

              $('#example_filter label').hide();

              $('.live-search2').val(value);

              $('.live-search2').focus();

            })

          }

        });



      }



// function dispcode(id)

// {

// var value = $("#"+id).val();

//   // alert(value);



//    $.ajax({

//     url: 'sendajaxcode.php',

//     type: 'post',

//     data: {userid: value , barid: id},

//     success: function(response){ 

//    //  alert(response);

// var obj = JSON.parse(response);

// //alert("code"+ obj['code'] );

// document.getElementById("inclusive"+obj['barid'] ).value =obj['staxincl'];

// if(typeof(obj['code']) != 'undefined' )

//  {

//  document.getElementById("code"+obj['barid'] ).value =obj['code'] ;

// }

// if(typeof(obj['name']) != 'undefined' )

//  {

//  document.getElementById("name"+obj['barid'] ).value =obj['name'] ;

// }

// if(typeof(obj['srate']) != 'undefined' )

//  {

//  document.getElementById("enqrate"+obj['barid'] ).value =obj['srate'] ;

// }

// if(typeof(obj['srate']) != 'undefined' )

//  {

//  document.getElementById("enqrate"+obj['barid'] ).value =obj['srate'] ;

// }

// if(typeof(obj['mrp']) != 'undefined' )

//  {

//   document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;

// }

// document.getElementById("grossamount"+obj['barid'] ).value =obj['srate'] ;

// document.getElementById("ptotal"+obj['barid'] ).value =obj['srate'] ;



// grandtotalamt();



// //alert(obj['code']);

// console.log(obj);

// console.log(obj['code']);



//     }



//   });

    

//  }



    function displayrate(e,id)

    {



     var value = $("#"+id).val();



     if(value != '')

     {

      mystring = value.substring(0, 4);



      if(mystring != 9991)

      {

        $.ajax({

          url: '../config/sendajaxfile.php',

          type: 'post',

          data: {userid: value , barid: id},

          success: function(response){ 

                console.log(response);

                var obj = JSON.parse(response);

                if( obj['srate'] < 1 ) 

                {

                  alert("Sales Rate must be specified");



                }

                else

                {

                  if(typeof(obj['code']) != 'undefined' )

                  {

                    document.getElementById("code"+obj['barid'] ).value =obj['code'] ;

                  }

                  else

                  {

                    document.getElementById("code"+obj['barid'] ).value ="" ; 



                  }

                  document.getElementById("disc"+obj['barid'] ).value = 0.00;
                  document.getElementById("discamt"+obj['barid'] ).value = 0.00;




                  if(typeof(obj['name']) != 'undefined' )

                  {

                    document.getElementById("name"+obj['barid'] ).value =obj['name'] ;

                    document.getElementById("enqrate"+obj['barid'] ).value =obj['srate'] ;

                  }



                  else

                  {

                    document.getElementById("name"+obj['barid'] ).value ="";  

                    document.getElementById("enqrate"+obj['barid'] ).value ="" ; 



                  }

                  document.getElementById("qty"+obj['barid'] ).value = 1;  





                  document.getElementById("cess1"+obj['barid']).value=0;

                  if(typeof(obj['slastrate']) != 'undefined' )

                  {



                    if( obj['slastrate'] != '0.00'  ) 

                    {

                      if(obj['srate']!=obj['slastrate']){

                        var r=confirm("Old Rate [ " + obj['srate'] + "]  New Rate [" + obj['slastrate'] + " ] \n Sale with oldrate ? Ok");

                        if (r==true)

                        {



                          document.getElementById("enqrate"+obj['barid'] ).value =obj['srate'] ;

                          obj['srate']=obj['srate'];

                        }

                        else

                        {

                          document.getElementById("enqrate"+obj['barid'] ).value =obj['slastrate'] ; 

                          obj['srate']=obj['slastrate'];

                        }

                      }

                    }



                  }

                  if(typeof(obj['id']) != 'undefined' )

                  {

                    document.getElementById("itemid"+obj['barid'] ).value =obj['id'] ;

                  }



                  if(typeof(obj['mainunit']) != 'undefined' )

                  {

                    document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;

                    document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;

                  }

                  else

                  {

                    document.getElementById("unitmode"+obj['barid'] ).value =0 ; 



                  }

                  taxtype =  document.getElementById("taxtype").value

                  if(typeof(obj['barcode']) != 'undefined' )

                  {

                    document.getElementById("barcode"+obj['barid'] ).value =obj['barcode'] ;

                  }

                  else

                  {

                    document.getElementById("barcode"+obj['barid'] ).value ="";

                  }

                  document.getElementById("bcode"+obj['barid'] ).value =obj['barcode'] ;

                  var  srate = obj['srate'];

                  if(obj['staxincl'] == 0)

                  {

                    var devide1 =  parseFloat(obj['taxrate']) + 100;

                //alert(devide1);

                var srateamt = parseFloat(obj['srate']) * parseFloat(obj['taxrate']) / devide1 ;

                var srate1 = parseFloat(srate) - parseFloat(srateamt);

                var srate = srate1 ;

                document.getElementById("enqrate"+obj['barid'] ).value =srate.toFixed(2);



                document.getElementById("amount"+obj['barid'] ).value = srate.toFixed(2);

                 document.getElementById("tytax"+obj['barid'] ).value =obj['taxrate'] ; 



              }

              else

              {





                document.getElementById("amount"+obj['barid'] ).value = obj['srate']; 

                document.getElementById("grossamount"+obj['barid'] ).value = obj['srate'];

                document.getElementById("ptotal"+obj['barid'] ).value =obj['srate']; ; 

                document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;
                  document.getElementById("tytax"+obj['barid'] ).value =obj['taxrate'] ; 



              }

              if(taxtype == 42)

              {



                document.getElementById("sgst"+obj['barid'] ).value =obj['sgstper'] ;

                document.getElementById("cgst"+obj['barid'] ).value =obj['cgstper'] ;



                var igstrate = parseFloat(obj['sgstper']) + parseFloat(obj['cgstper']);



                var totper = parseFloat(obj['sgstper']) + parseFloat(obj['cgstper']) ;



                var srate = document.getElementById("amount"+obj['barid'] ).value;

                document.getElementById("grossamount"+obj['barid'] ).value = parseFloat(srate).toFixed(2);

                if(obj['staxincl'] == 0)

                {

                    document.getElementById("tytax"+obj['barid'] ).value =obj['taxrate'] ;

                  var taxamt = parseFloat((document.getElementById("grossamount"+obj['barid'] ).value) * parseFloat(igstrate )) / 100 ;

                }

                else{

                 var taxamt=0.00;

               }

               var  taxableamt = parseFloat(taxamt);





               document.getElementById("taxable"+obj['barid'] ).value = parseFloat(taxableamt).toFixed(2);





               var netamt = parseFloat(taxamt) + parseFloat(document.getElementById("grossamount"+obj['barid'] ).value );







               document.getElementById("ptotal"+obj['barid'] ).value =parseFloat(netamt).toFixed(2) ;



             }

             if(taxtype == 43)

             {

              document.getElementById("taxable"+obj['barid'] ).value = 0.00 ;

            }







            findtotal(obj['barid']);











            var ids = parseFloat(obj['barid']) + 1; 



            document.getElementById("barcode"+ids).focus() ;











                  //alert(obj['code']);

                  console.log(obj);

                  console.log(obj['code']);

                }

              }





            });





    }



    else

    {







      var num = id.match(/\d+/g);

      var idx = num[0];



      $.ajax({

        url: '../config/sendajaxfile.php',

        type: 'post',

        data: {userid: value , barid: id},

        success: function(response){









          document.getElementById("barcode"+idx ).value =value ;

          document.getElementById("qty"+idx ).value = 1 ;

          document.getElementById("code"+idx ).value =100 ;

          document.getElementById("name"+idx ).value ="Vegitables & Fruits";  

          document.getElementById("name"+idx ).focus();



          mystring2 = value.substring(4, 10);

                  //  alert(mystring2);

                  var  mystring3 =  mystring2.slice(-2);

                  var  mystring4 =  value.substring(4, 8);

                  // alert(mystring4);

                  if(mystring4.charAt(0) ==  0)

                  {



                    mystring4 = value.substring(5, 8);

                  }

                  var trimmed = mystring4.replace(/\b0+/g, "");

                  mystring1  =trimmed + '.' + mystring3 ;







                  document.getElementById("bcode"+idx ).value =value ;

                  document.getElementById("enqrate"+idx ).value = mystring1;  

                  document.getElementById("unitmode"+idx ).value =16 ;

                  document.getElementById("amount"+idx ).value =mystring1; ; 

                  document.getElementById("grossamount"+idx ).value = mystring1; ;

                  document.getElementById("ptotal"+idx ).value =mystring1; 

                  document.getElementById("taxable"+idx ).value = 0.00 ;



                  document.getElementById("itemid"+idx ).value =100 ;









                  grandtotalamt();





                  var ids = parseFloat(idx) + 1; 



                  document.getElementById("barcode"+ids).focus() ;

                }



              });









    }



    }

    var ids = parseFloat(idx) + 1; 

    document.getElementById("barcode"+ids).focus() ;

    }                         



//Cursor focus to the next row barcode to enter next details of item

    function runScript(id1) {

        //See notes about 'which' and 'key'

        var num = id1.match(/\d+/g);

        var idx = num[0];

        var idx = parseFloat(idx) + 1;

        $("#barcode"+idx).focus();

      }



//Customer name type And key pressess

    $( "#custname" ).on( "keyup", function( event ) {

     var customer = $('#custname').val();

       //When Backspace 

       if(event.which==8)

       {

        document.getElementById("acid").value ="";

        document.getElementById("address").value ="";

        document.getElementById("contactno").value ="";

        document.getElementById("lstat").value ="";

        document.getElementById("gst_no").value ="";

      }

       // When F8 Presses

       if(event.which==119){

        venddisplay();



      }

        //On Enter Pressess

        if(event.which==13){

          if(customer!=''){



           $.ajax({

            url: '../config/venddetails.php',

            type: 'post',

            data: {userid: customer },

            success: function(response){

             var obj = JSON.parse(response); 

             if (obj.length == 0) {

              custmerinsert();

            }

            else

            {

              venddisplay();





            }



          }

        });

         }

       }

     });



//F8 Presses Popup For item list (At barcode And item name)

    function itemkey(searchid){

         //alert();

           // alert(event.which);

           if(event.which==119 || event.which==13)

            {

            display('search'+searchid);

            }

            }

            function new_itemkey(val)

            {

              if(event.which==118)

            {

               $('#crudmodal').modal('show'); 

            }

            }

 //Customer Serach Button press And popup Window           

            function venddisplay()

            {

             var value = $("#custname").val();



             $.ajax({

              url: '../config/vendajaxfile.php',



              type: 'post',



              data: {userid: value },



              success: function(response)

              { 

                              // Add response in Modal body



                              $('.modal-body').html(response);



                              // Display Modal



                              $('#myModal').modal('show'); 



                              $('#myModal').on('shown.bs.modal', function () 

                              {

                                $('#datatablevend_filter label').hide();

                                $('.customer-search').hide();

                                $('.live-search2').hide();

                                $('.live-search1').show();







                                $('.live-search1').val(value);



                                $('.live-search1').focus();

                              })

                            }

                          });

           }



//Works according to search value at popup window search textbox

           function liveSerch(val)

           {

            if(val==1)

            {

             var value = $(".live-search1").val();



             $.ajax({

              url: '../config/vendajaxfile.php',



              type: 'post',



              data: {userid: value },



              success: function(response)

              { 

                $('.modal-body').html(response);

                $('#datatablevend_filter label').hide();

                $('.customer-search').hide();

              }

            });

           }

           else if(val==2)

           {

             var value = $(".live-search2").val();

             // var num = id.match(/\d+/g);

              // var idx = num[0];

              var text_id =$('#barcode').val();

             $.ajax({

              url: '../config/ajaxfile.php',



              type: 'post',



              data: {userid: value, barid : text_id},



              success: function(response)

              { 

                $('.modal-body').html(response);

                $('#example_filter label').hide();

                $('.product-search').hide();

              }

            });

           }

         }



// Customer insert popup window 

         function custmerinsert(){

          var acid = document.getElementById("acid").value;

          if(acid=="")

          {

           var value=document.getElementById("custname").value;

           var r = confirm("Do you want Register new customer?");

           if (r == true) {

            var modal = document.getElementById('osModal');

            modal.style.display = "block";

            if(value)

            {

             document.getElementById("newcustname").value=value;

              document.getElementById("premobileno").value="+91";

           }

           else

           {

            document.getElementById("newcustname").value="";

              document.getElementById("premobileno").value="+91";



          }

          coderep(value);



        }

        if (r == false){

          document.getElementById("custname").value = "CASH SALE";

          document.getElementById("acid").value = 185;

        }

      }

      else

      {

        alert("Customer Already Exist!")

      }



    }





//Add new customer Save button clicks   

    function insertCust(){

      if((document.getElementById("error").innerHTML == '')&&(document.getElementById("error1").innerHTML =='')&&(document.getElementById("error2").innerHTML ==''))

      {

        var name =  document.getElementById("custname").value;

    //alert(name);

    $.ajax({

      url: '../config/customer.php',

      type: 'POST',

   // data: {email: name,custname:custname},

   data:$("#testform").serialize(),

    success: function(data){
     var modal = document.getElementById('osModal');
     modal.style.display = "none";
     var obj = JSON.parse(data);
     alert("Saved Successfully");
     document.getElementById("custname").value=obj['name'];

     document.getElementById("acid").value=obj['id'];

     document.getElementById("contactno").value=obj['phone'];

    document.getElementById("address").value=obj['address'];
    document.getElementById("gst_no").value=obj['gstno'];
    document.getElementById("lstat").value=obj['state'];
   }

 });

  }

  else{

    alert("Fill values");

  }

}



// When the user clicks on <span> (x), close the modal

    var spans = document.getElementsByClassName("close")[0];

    spans.onclick = function() {

      var modal = document.getElementById('osModal');

      modal.style.display = "none";

      document.getElementById("custname").value = "";

      document.getElementById("acid").value ="";

    }



// When the user clicks anywhere outside of the modal, close it

    window.onclick = function(event) {

      var modal = document.getElementById('osModal');

      if (event.target == modal) {

        modal.style.display = "none";

      }

    }



// When the user clicks close (X) outside of the modal, close it

    function closecust(){

      var modal = document.getElementById('osModal');

      modal.style.display = "none";

      document.getElementById("custname").value = "";

      document.getElementById("acid").value ="";



    }





// On Discount Amount Entered

        function disc_calc(val,idx)

        {

         var ids = idx[idx.length -1];

         var state=document.getElementById("lstat").value;



         amount=document.getElementById("amount"+ids).value;



         var discountpercent = val * 100  /amount ;

         document.getElementById("disc"+ids).value=discountpercent.toFixed(2);





         document.getElementById("amount"+ids).value=amount;



         var tytax=document.getElementById("tytax"+ids).value;

         grsamt = amount - val;

         document.getElementById("grossamount"+ids).value=grsamt.toFixed(2)

         taxable= (grsamt*tytax)/100;

         document.getElementById("taxable"+ids).value=taxable.toFixed(2);

    //alert(taxable);

    if(state!=13 || state=="")

    {

      cess1=0;

      document.getElementById("cess1"+ids).value=cess1.toFixed(2);



      netamt=grsamt+taxable+cess1;



      document.getElementById("ptotal"+ids).value=netamt.toFixed(2);

      grandtotalamt();



    }

    else

    {

     $.ajax({



      url: 'cess_val.php',

      type: 'POST',

      data: {val: tytax},



      success: function(data){ 

       document.getElementById("cess"+ids).value=data;



       cess1=(grsamt*data)/100;

       document.getElementById("cess1"+ids).value=cess1.toFixed(2);



       netamt=grsamt+taxable+cess1;



       document.getElementById("ptotal"+ids).value=netamt.toFixed(2);





       grandtotalamt();

     }

    });

    }



    }



//on Qty Entered, rate , or disc% or Type tax Full calculation

    function findtotal(idx) {

       var state=document.getElementById("lstat").value;

      // var gst_no=document.getElementById("gst_no").value;

      var amount=0,grsamt=0,taxable=0,netamt=0,cess1=0;
       var num = idx.match(/\d+/g);

       var ids = num[0];
      var qty=document.getElementById("qty"+ids).value;



      var enqrate=document.getElementById("salerate"+ids).value;





      var disc=document.getElementById("disc"+ids).value;



      amount= qty*enqrate;

      document.getElementById("amount"+ids).value=amount.toFixed(2);

      if(disc!=0)

      {

      //alert(amount); 

      var discountamt = (amount * disc) /100 ;

      

      document.getElementById("discamt"+ids).value=discountamt.toFixed(2);

    }



    var discamt=document.getElementById("discamt"+ids).value;





    var tytax=document.getElementById("tytax"+ids).value;



    grsamt = amount - discamt;

    document.getElementById("grossamount"+ids).value=grsamt.toFixed(2);

// console.log(tytax);

    taxable= (grsamt*tytax)/100;



    document.getElementById("taxable"+ids).value=taxable.toFixed(2);





    if(state!=13 || state=="")

    {

      cess1=0;

      document.getElementById("cess1"+ids).value=cess1.toFixed(2);



      netamt=grsamt+taxable+cess1;



      document.getElementById("ptotal"+ids).value=netamt.toFixed(2);




      receivedamt();
      grandtotalamt();



    }

    else if(state==13)

    {

      cess1=0;

      document.getElementById("cess1"+ids).value=cess1.toFixed(2);



      netamt=grsamt+taxable+cess1;



      document.getElementById("ptotal"+ids).value=netamt.toFixed(2);




      receivedamt();
      grandtotalamt();



    }

    else

    {



     $.ajax({



      url: '../config/cess_val.php',

      type: 'POST',

      data: {val: tytax},



      success: function(data){ 



       //   alert(data);

       document.getElementById("cess"+ids).value=data;





       

       cess1=(grsamt*data)/100;

       document.getElementById("cess1"+ids).value=cess1.toFixed(2);



       netamt=grsamt+taxable+cess1;



       document.getElementById("ptotal"+ids).value=netamt.toFixed(2);




       receivedamt();
       grandtotalamt();



     }



    });

    }
    }
//Overall Sum-up
    function grandtotalamt()

    {

      var gtot = 0;

      var qtot = 0;

      var atot = 0;

      var grtot = 0 ;

      var discamt = 0;

      var tottax = 0 ;

      var cess=0;



    //alert("testing");

    var names = document.getElementsByName('ptotal[]');

    var grandtotal = document.getElementsByName('ptotal[]');

    for (var i = 0, iLen = names.length; i < iLen; i++) {

       // alert(names[i].value);

       if(names[i].value != '')

       {

        gtot +=  parseFloat(names[i].value) ;

      }



    }



    var names = document.getElementsByName('amount[]');

    for (var i = 0, iLen = names.length; i < iLen; i++) {

        //alert(names[i].value);

        if(names[i].value != '')

        {

          atot +=  parseFloat(names[i].value) ;

        }



      }



      var names = document.getElementsByName('grossamount[]');

      for (var i = 0, iLen = names.length; i < iLen; i++) {

        //alert(names[i].value);

        if(names[i].value != '')

        {

          grtot +=  parseFloat(names[i].value) ;

        }    



      }





      var names = document.getElementsByName('discamt[]');

      for (var i = 0, iLen = names.length; i < iLen; i++) {

        //alert(names[i].value);

        if(names[i].value != '')

        {

          discamt +=  parseFloat(names[i].value) ;

        } 

      }





      var names = document.getElementsByName('taxable[]');

      for (var i = 0, iLen = names.length; i < iLen; i++) {

       if(names[i].value != '')

       {

        tottax +=  parseFloat(names[i].value) ;

      }

    }







    var names1 = document.getElementsByName('qty[]');

    for (var i = 0, iLen = names1.length; i < iLen; i++) {

      if((grandtotal[i].value) != 0 )

      {



        qtot +=  parseFloat(names1[i].value) ;



      }

    }





    var names1 = document.getElementsByName('cess1[]');

    for (var i = 0, iLen = names1.length; i < iLen; i++) {

      if((grandtotal[i].value) != 0 )

      {



        cess +=  parseFloat(names1[i].value) ;



      }

    }



    document.getElementById("cess_1").value = cess.toFixed(2);



    document.getElementById("totaltaxable").value = tottax.toFixed(2);



    document.getElementById("tdamount").value = discamt.toFixed(2);



    document.getElementById("totalamt1").value =atot.toFixed(2);

    var roundnet1 = Math.round(gtot);

    document.getElementById("netamt1").value =gtot.toFixed(2);

    document.getElementById("netamount").value =gtot.toFixed(2);

    $('#label2').text(roundnet1.toFixed(2));

    document.getElementById("grosstotal").value = grtot.toFixed(2);



    document.getElementById("totqty").value =qtot.toFixed(3);

    findtotaldiscountamt();

    addoaamount();

    decreaseamt();

}

    //Add Adtitional Amt 

    function addoaamount()

    {

      var addamt =parseFloat( document.getElementById("oaamount").value) ;

      var totamt = parseFloat(document.getElementById("netamount").value);



      var additionamt = parseFloat(addamt) + parseFloat(totamt) ;



      document.getElementById("netamount").value = additionamt.toFixed(2);



      var roundnet1 = Math.round(additionamt);

      $('#label2').text(roundnet1.toFixed(2));

    }



    //When CAsh Received Enters

    function receivedamt()

    {



      var netamount = parseFloat( document.getElementById("netamount").value) ;

      var recamt = parseFloat( document.getElementById("rcvamt").value) ;



      var balamt = parseFloat(netamount) - parseFloat(recamt) ;



      $('#label1').text(balamt.toFixed(2));

      }







//Decreses Amount

    function decreaseamt()

    {

     var decreaseamt = parseFloat( document.getElementById("odamt").value) ;

     var totamt = parseFloat(document.getElementById("netamount").value);

     var decreaseamt = parseFloat(totamt) - parseFloat(decreaseamt);



     document.getElementById("netamount").value = decreaseamt.toFixed(2);



     var roundnet1 = Math.round(decreaseamt);

     $('#label2').text(roundnet1.toFixed(2));



    }







// Overall Decreased Amt

    function granddecreaseamt(idx)

    { 

     

      var gtot = document.getElementById("grosstotal").value ;

      var damt = document.getElementById("ptotal"+idx).value ;



      if(damt > 0)

      {

        var grossamountval = document.getElementById("grossamount"+idx).value ;

        var gtotalval = document.getElementById("grosstotal").value ;

        var minusgtotalval = parseFloat(gtotalval) - parseFloat(grossamountval);



        document.getElementById("grosstotal").value =minusgtotalval.toFixed(2);



        var amountval = document.getElementById("amount"+idx).value ;

        var totamte =document.getElementById("totalamt1").value ;



        var totamt1 = totamte - amountval;

    //alert(totamt1);

    document.getElementById("totalamt1").value = totamt1.toFixed(2);



    var minusvalue = gtot - damt ;







    var cess = document.getElementById("cess1"+idx).value ;

    var tcess = document.getElementById("cess_1").value ;

    var minuscess = tcess - cess ;



    document.getElementById("cess_1").value=minuscess.toFixed(2);



    var tottax = document.getElementById("totaltaxable").value;

    var curtax = document.getElementById("taxable"+idx).value;

    var ptax = parseFloat(tottax) - parseFloat(curtax);



    document.getElementById("totaltaxable").value = ptax.toFixed(2);

    var neta=document.getElementById("netamount").value - damt; 

    //alert(idx);

    var net1 =document.getElementById("netamt1").value;

    netamt1 = parseFloat(net1) - parseFloat(damt);



    document.getElementById("netamt1").value =  Math.round(netamt1);

    //document.getElementById("netamt1").value = neta.toFixed(2);

    document.getElementById("netamount").value = Math.round(neta);

    //document.getElementById("netamount").value =minusvalue;

    //document.getElementById("totalamt1").value =minusvalue;

    var roundnet1 = Math.round(neta);

    $('#label2').text(roundnet1.toFixed(2));



    /*var roundnet1 = minusvalue.toFixed(2);

    document.getElementById("netamt1").value =  roundnet1.toFixed(2);*/





    var tqty = document.getElementById("totqty").value ;

    var cqty = document.getElementById("qty"+idx).value ;



    var minusqty = tqty - cqty ;

    document.getElementById("totqty").value =minusqty.toFixed(3);



    }



    }



// Total Discout Calculation

    function findtotaldiscountamt()

    {



      var netamt  =parseFloat(document.getElementById("netamt1").value) ;

      var discoountamt = parseFloat(document.getElementById("discountper").value);



      var discoountamt = parseFloat(netamt) * parseFloat(discoountamt) / 100 ;



      document.getElementById("totaldiscountamt").value = discoountamt.toFixed(2);

      var netamt2 = document.getElementById("netamount").value ;



      var netamt1 = parseFloat(netamt) - parseFloat(discoountamt) ;



      var oaamount = document.getElementById("oaamount").value ;

      var odamt = document.getElementById("odamt").value ;



      netamtfinal=(parseFloat(netamt1) + parseFloat(oaamount)) - parseFloat(odamt);



      document.getElementById("netamount").value = netamtfinal.toFixed(2);

      var roundnet1 = Math.round(netamtfinal);

      $('#label2').text(roundnet1.toFixed(2));



    //addoaamount();

    }



// Total Discout % Calculation   

 function findtotaldiscountpercent()

    {

      var netamt  = parseFloat(document.getElementById("netamt1").value) ;

      var discountamt = parseFloat(document.getElementById("totaldiscountamt").value) ;

      var pamount = parseFloat(discountamt) * 100 / netamt ;

      discountper = document.getElementById("discountper").value;



      document.getElementById("discountper").value = pamount.toFixed(2);



      var netamt2 = document.getElementById("netamount").value ;



      var netamt1 = parseFloat(netamt) - parseFloat(discountamt) ;

      var oaamount = document.getElementById("oaamount").value ;

      var odamt = document.getElementById("odamt").value ;



      netamtfinal=(parseFloat(netamt1) + parseFloat(oaamount)) - parseFloat(odamt);



      document.getElementById("netamount").value = netamtfinal.toFixed(2);

      var roundnet1 = Math.round(netamtfinal);

      $('#label2').text(roundnet1.toFixed(2));





    }



// keycode for F9 function

document.onkeydown = function(e) {

  if (e.keyCode === 120) {

    var modal = document.getElementById('calModal');

    modal.style.display = "block";

  }



// keycode for F5 function

    if (e.keyCode === 116) {

      var r = confirm("Are you want to refresh?");

      if (r == true) {

        return true;

      }

      else{

       return false;

     }

    }



    };





$(document).on('keyup', 'input', function(e) {

  

 if(e.keyCode == 13 && e.target.type !== 'submit') {

   var inputs =   $(e.target).parents("form").eq(0).find(":input:visible"),

   idx = inputs.index(e.target);

       if (idx == inputs.length - 1) {

          inputs[0].select()

       } else {

          inputs[idx + 1].focus();

         inputs[idx + 1].select();

       }

 }

});



//Item Popup Click Event

    $(document).on('click', '#example', function(){ 

     var barid = document.getElementById("barcode").value;

     console.log(barid);  

     var num = barid.match(/\d+/g);

     var idx = num[0];

     var qty  = 1 ;



     var tbl = document.getElementById("example");

            //alert(tbl);

            for (var i = 0; i < tbl.rows.length; i++) {

             tbl.rows[i].onclick = function () { 



               var person = this.innerHTML;

               var rex = /(<([^>]+)>)/ig;

               var rex1 = person.replace(rex , " ");



               str = rex1.replace(/\s{2,}/g,' ');

               string = str .split(" ");

               $.ajax({

                url: '../config/searchcode.php',

                type: 'post',

                data: {userid: string[1] , barid: idx},

                success: function(response){ 
                  var obj = JSON.parse(response);
    document.getElementById("qty"+obj['barid'] ).value =1;
document.getElementById("cess1"+obj['barid']).value = 0.00;
    document.getElementById("disc"+obj['barid']).value = 0.00;
    document.getElementById("discamt"+obj['barid']).value = 0.00;
     document.getElementById("enqrate"+obj['barid']).value = 0.00;
    if( obj['srate'] < 1 ) 

    {

      alert("Sales Rate must be specified");



    }

    else

    {

      if(typeof(obj['code']) != 'undefined' )

      {

       document.getElementById("code"+obj['barid'] ).value =obj['code'] ;

     }

     if(typeof(obj['name']) != 'undefined' )

     {

       document.getElementById("name"+obj['barid'] ).value =obj['name'] ;

     }

     if(typeof(obj['srate']) != 'undefined' )

     {

       document.getElementById("enqrate"+obj['barid'] ).value =obj['srate'] ;

     }

    //alert(obj['mainunit']);

    if(typeof(obj['mainunit']) != 'undefined' )

    {

     document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;

     document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;

    }

    document.getElementById("cess1"+obj['barid'] ).value =0.00 ;



    taxtype =  document.getElementById("taxtype").value;

    if(typeof(obj['barcode']) != 'undefined' )

    {

      document.getElementById("barcode"+obj['barid'] ).value =obj['barcode'] ;

    }



    if(typeof(obj['id']) != 'undefined' )

    {

     document.getElementById("itemid"+obj['barid'] ).value =obj['id'] ;

    }



    document.getElementById("bcode"+obj['barid'] ).value =obj['barcode'] ;

    var  srate = obj['srate'];





    if(obj['staxincl'] == 0)

    {

      var devide1 =  parseFloat(obj['taxrate']) + 100;

      var srateamt = parseFloat(obj['srate']) * parseFloat(obj['taxrate']) / devide1 ;

      var srate1 = parseFloat(srate) - parseFloat(srateamt);

      document.getElementById("enqrate"+obj['barid'] ).value =srate1.toFixed(2);

      document.getElementById("amount"+obj['barid'] ).value = srate1.toFixed(2); 

      document.getElementById("tytax"+obj['barid'] ).value =obj['taxrate'] ; 



    }

    else

    {



      document.getElementById("amount"+obj['barid'] ).value = obj['srate']; 

      document.getElementById("grossamount"+obj['barid'] ).value = obj['srate'];

      document.getElementById("ptotal"+obj['barid'] ).value =obj['srate']; ; 

      document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;
       document.getElementById("tytax"+obj['barid'] ).value =0; 
    }
    if(taxtype == 42)

    {



      document.getElementById("sgst"+obj['barid'] ).value =obj['sgstper'] ;

      document.getElementById("cgst"+obj['barid'] ).value =obj['cgstper'] ;

      var igstrate = parseFloat(obj['sgstper']) + parseFloat(obj['cgstper']);

      var srate = document.getElementById("amount"+obj['barid'] ).value; 

      document.getElementById("grossamount"+obj['barid'] ).value = parseFloat(srate).toFixed(2); 

      var grossamt = document.getElementById("grossamount"+obj['barid'] ).value;

      if(obj['staxincl'] == 0)

      {

         document.getElementById("tytax"+obj['barid'] ).value =obj['taxrate'] ; 

        var taxamt = parseFloat((grossamt) * igstrate ) / 100 ;

      }

      else{
       
        var taxamt =0.00;

      }

      document.getElementById("taxable"+obj['barid'] ).value = taxamt.toFixed(2) ;

      var netamt =  parseFloat(document.getElementById("grossamount"+obj['barid'] ).value) + parseFloat(document.getElementById("taxable"+obj['barid'] ).value);

      document.getElementById("ptotal"+obj['barid'] ).value =netamt.toFixed(2) ;

    }

    if(taxtype == 43)

    {

      document.getElementById("taxable"+obj['barid'] ).value = 0.00 ;

    }



    document.getElementById("qty"+obj['barid'] ).focus() ;

    findtotal(obj['barid']);



    $('#myModal').modal('hide'); 



    //alert(obj['code']);

    // console.log(obj);

    // console.log(obj['code']);

    }

    } 

    });

             };



           }



         });

//Customer Popup Click Event

    $(document).on('click', '#datatablevend', function(){ 

      // alert();



     var tbl = document.getElementById("datatablevend");



     for (var i = 0; i < tbl.rows.length; i++) {

       tbl.rows[i].onclick = function () { 



         var person = this.innerHTML;

         var rex = /(<([^>]+)>)/ig;

         var rex1 = person.replace(rex , " ");



         str = rex1.replace(/\s{2,}/g,' ');

         string = str .split(" ");

         $.ajax({

          url: '../config/venddisplayfile.php',

          type: 'post',

          data: {userid: string[1] },

          success: function(response){ 
      var obj = JSON.parse(response);

    //alert("name"+ obj['name'] );

    document.getElementById("acid").value = obj['id'] ;

    if(typeof(obj['name']) != 'undefined' )

    {

     document.getElementById("custname").value = obj['name'] ;

    }



    if(typeof(obj['address']) != 'undefined' )

    {

     document.getElementById("address").value = obj['address'] ;

    }



    if(typeof(obj['mobileno']) != 'undefined' )

    {

     document.getElementById("contactno").value = obj['mobileno'] ;

    }
    if(typeof(obj['lstate']) != 'undefined' )

    {

      //alert(obj['lstate'] );

      document.getElementById("lstat").value = obj['lstate'] ;

    }

    if(typeof(obj['gst_no']) != 'undefined' )

    {

     document.getElementById("gst_no").value = obj['gst_no'] ;

     if(obj['lstate']==13 && obj['gst_no']==0)

     {

       document.getElementById("gst_no_label").style.display = "none";

       document.getElementById("gst_no").style.display = "none";

       document.getElementById("taxtype"). selectedIndex = "4";

     }

     else if(obj['gst_no']==0)

     {

       document.getElementById("gst_no_label").style.display = "none";

       document.getElementById("gst_no").style.display = "none";

     }

     else

     {

      document.getElementById("gst_no_label").style.display = "block";

      document.getElementById("gst_no").style.display = "block";

      document.getElementById("taxtype"). selectedIndex = "0";

    }

    }

    $('#myModal').modal('hide'); 

    //alert(obj['code']);

    console.log(obj);

    console.log(obj['code']);

    }

    });





    $('#myModal').modal('hide'); 





       };



     }



    });





//GEt Date picker today date by default displays

     $(document).ready( function() {
          var now = new Date();

          var today = now.getDate()  + '/' + (now.getMonth() + 1) + '/' + now.getFullYear();

       $('#datePicker').val(today);

     })





//F2 save and F3 print Applies

      $(document).on('keyup', function(e) {

        //alert( e.keyCode) ;

        if(e.keyCode==115){

          var id=document.getElementById("invoiceno").value;

          net = document.getElementById("netamt1").value;

          if(net!=0){

            saveinv();

          }

          else{

            alert("Item details must be specified!");

          }

        }

        if(e.keyCode==113){

          var id=document.getElementById("invoiceno").value;

          net = document.getElementById("netamt1").value;

          if(net!=0){

           saveinvs();

         }

         else{

          alert("Item details must be specified!");

        }

      }

    });





 //id Print button pressss     

      $(document).on('click', '#print', function(){ 

    

      net = document.getElementById("netamt1").value;
    acid = document.getElementById("acid").value;
    if(acid=="")
    {
      alert("Choose Customer");
      document.getElementById("custname").focus();
    }
    else
    {
      if(net!=0){



       saveinv();

       

      }

      else{

        alert("Item details must be specified!");

      }
    }



      });



// id save buttn pressess
$(document).on('click', '#save', function(){ 



    net = document.getElementById("netamt1").value;
    var acid = document.getElementById("acid").value;
    if(acid=="")
    {
      alert("Choose Customer");
      document.getElementById("custname").focus();
    }
    else

    {
    if(net!=0){



     saveinvs();

     

    }

    else{

      alert("Item details must be specified!");

    }
}


    });



 $(function() {

  var currentYear = (new Date).getFullYear();

  var currentMonth = (new Date).getMonth();

  var currentDay = (new Date).getDate();

  

$('#country option[value="113"]').attr("selected",true); 

$('#state option[value="13"]').attr("selected",true); 

document.getElementById("state").disabled=false;

$("#state option[value='99']").hide();



  $("#dfrom").datepicker({

    minDate: new Date((2015 - 1), 12, 1),

    dateFormat: 'dd-mm-yy',

    maxDate: new Date(currentYear, currentMonth, currentDay)

  });

  $("#dto").datepicker({

    minDate: new Date((2015 - 1), 12, 1),

    dateFormat: 'dd-mm-yy',

    maxDate: new Date(currentYear, currentMonth, currentDay)

  });



  $("#currentdate").datepicker({

    minDate: new Date((2015 - 1), 12, 1),

    dateFormat: 'dd-mm-yy',

    maxDate: new Date(currentYear, currentMonth, currentDay)

  });





});





//only numbers types

    function isNumberKey(evt)

    {

      var charCode = (evt.which) ? evt.which : evt.keyCode;

      if ( charCode > 31 

        && (charCode < 48 || charCode > 57))

       return false;



     return true;

    }





//danger close button closes

function removeinv(id,inv){

  var r = confirm("Are you sure want to delete this Inv.No."+inv);

  if (r == true) {

   $.ajax({

    url: 'removeinv.php',

    type: 'post',

    data: {id: id},

    success: function(response){ 

      if(response==1){

        alert("Record Deleted Successfully");

        getsid();

      }





    }

  });

 }

 else{

           // alert("Record Not Deleted!");
         }
       }
       //
       function choose_cust()
       {
        if(document.getElementById("acid").value=="")
        {
          alert("Choose Customer First");
          $("#custname").focus();
        }
       }
       $("#custname").focus();

//name wise code fotr ledger
function coderep(value){

  var str = value;
var matches = str.match(/\b(\w)/g); // ['J','S','O','N']
var acronym = matches.join(''); // JSON

if(acronym.length==1)
{
acronym=acronym+'000';
}
else if(acronym.length==2)
{
acronym=acronym+'000';
}
else if(acronym.length==3)
{
acronym = acronym+'000';
}
else if(acronym.length>3)
{
acronym=acronym+'000';
}

$.ajax({
url: '../config/fetchcode.php',
type: 'GET',
success: function(response){
codefetch = (acronym+response).replace(/\s/g,'');
document.getElementById("newcode").value=codefetch;

}
});

      

    }







    function phonenumber(inputtxt,id)

    {

      var val = inputtxt;

      if (/^\d{10}$/.test(val)) {

       if(id=='phoneno'){

        document.getElementById("error2").innerHTML ="";

      }

      if(id=='newmobileno')

      {

        document.getElementById("error").innerHTML ="";

      }

    } else {

      if(id=='newmobileno'){

        document.getElementById("error").innerHTML = "* Invalid Mobile Number!";

      }

      else{

        document.getElementById("error2").innerHTML = "* Invalid Phone Number!";

      }

      document.getElementById("#"+id).focus();

      return false;

    }

  }





  function validateEmail(emailField,id){

    var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;



    if (reg.test(emailField) == false) 

    {

      document.getElementById("error1").innerHTML = "* Invalid Email!";

      document.getElementById("#"+id).focus();

      return false;

    }

    else{

      document.getElementById("error1").innerHTML ="";

    }

    return true;



  }





// validate ledger name

    function validate_name(name)

    {

       $.ajax({

        url: '../config/validate_name.php',

        type: 'post',

        data: {name:name},

        success: function(response){ 

      if(response==0)

      {

         $('#display_checkname').hide();

      

    }

     if(response==1)

      {

      $('#display_checkname').show();

      document.getElementById("newcustname").focus();

      

     }

      }

      });

    }

//Esc Button 

      $(document).keydown(function(e) {

       if (e.keyCode ==27) {

        var ok = confirm("Exit from Current Tab ?");

        if(ok==true)

        {

         window.history.back(-1);

       }

     }

    });

  



  function getOtax(type){

    // alert(type);

  if(type=='oa'){

    var id=document.getElementById("oataxtype").value;

    var value=document.getElementById("oaamount").value;

    if(document.getElementById("preoa").value==0.00){

      document.getElementById("preoa").value = parseFloat(value);

      var prevalue=document.getElementById("preoa").value;

    }

    else{

      var prevalue = parseFloat(document.getElementById("preoa").value);

      document.getElementById("preoa").value = parseFloat(value);

      

    }

  }

  if(type=='od'){

    var id=document.getElementById("odtaxtype").value;

    var value=document.getElementById("odamt").value;

    if(document.getElementById("preod").value == 0.00){

      document.getElementById("preod").value = parseFloat(value);

      var prevalue=document.getElementById("preod").value;

    }

    else{

      var prevalue = parseFloat(document.getElementById("preod").value);

      document.getElementById("preod").value = parseFloat(value);

    }

  }

 // alert(value);

  if(value>0){

    $.ajax({

      url: '../config/getTaxrate.php',

      type: 'POST',

      data: {id: id , value: value, type: type, prevalue : value},

      success: function(response){ 

       console.log(response);

       if(type=='oa'){

          document.getElementById("oaamount").value=parseFloat(response);

          var netamt  = parseFloat(document.getElementById("netamt1").value) ;

          var discountamt = parseFloat(document.getElementById("totaldiscountamt").value) ;

          var netamt1 = parseFloat(netamt) - parseFloat(discountamt) ;

          var oaamount =  response;

          var odamt = document.getElementById("odamt").value ;

          netamtfinal=(parseFloat(netamt1) + parseFloat(oaamount)) - parseFloat(odamt);

          document.getElementById("netamount").value = Math.round(netamtfinal);

          var roundnet1 = Math.round(netamtfinal);

          $('#label2').text(roundnet1.toFixed(2));

        }

        if(type=='od'){

          document.getElementById("odamt").value=response;

          document.getElementById("odamt").value=response;

          var netamt  = parseFloat(document.getElementById("netamt1").value) ;

          var discountamt = parseFloat(document.getElementById("totaldiscountamt").value) ;

          var netamt1 = parseFloat(netamt) - parseFloat(discountamt) ;

          var oaamount = document.getElementById("oaamount").value ;

          var odamt = response ;

          netamtfinal=(parseFloat(netamt1) + parseFloat(oaamount)) - parseFloat(odamt);

          document.getElementById("netamount").value = Math.round(netamtfinal);

          var roundnet1 = Math.round(netamtfinal);

          $('#label2').text(roundnet1.toFixed(2));

        }

        

      }

    });

  }

  else{

    grandtotalamt();

  }

}

</script>

<script language="javascript">


$("#taxper").keyup(function(e){
	debugger;
  match = (/(\d{0,2})[^.]*((?:\.\d{0,4})?)/g).exec(this.value.replace(/[^\d.]/g, ''));
    this.value = match[1] + match[2];
});



window.onload = function(e){ 
    
}

function runScript(id1) {
        //See notes about 'which' and 'key'
        var num = id1.match(/\d+/g);
        var idx = num[0];
        var idx = parseFloat(idx) + 1;
        $("#barcode"+idx).focus();
      }
      
function sprint(id){
/*if(confirm("Is it Slip Format?"))
    {*/
    		debugger;
        window.location.reload();
        printWindow = window.open('/salesinvoice/print.php?id='+id, '_blank');
        printWindow.print(); 
        //printWindow.close();
   /* }
else{
window.open('/testinvoice/print_sale.php?id='+id, '_blank');
}*/
}



function dispcode(id)
{
var value = $("#"+id).val();
  // alert(value);
	debugger;
   $.ajax({
    url: 'sendajaxcode.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
   //  alert(response);
var obj = JSON.parse(response);
//alert("code"+ obj['code'] );
document.getElementById("inclusive"+obj['barid'] ).value =obj['staxincl'];
if(typeof(obj['code']) != 'undefined' )
 {
 document.getElementById("code"+obj['barid'] ).value =obj['code'] ;
}
if(typeof(obj['name']) != 'undefined' )
 {
 document.getElementById("name"+obj['barid'] ).value =obj['name'] ;
}
if(typeof(obj['srate']) != 'undefined' )
 {
 document.getElementById("salerate"+obj['barid'] ).value =obj['srate'] ;
}
if(typeof(obj['mrp']) != 'undefined' )
 {
  document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
}
document.getElementById("grossamount"+obj['barid'] ).value =obj['srate'] ;
document.getElementById("ptotal"+obj['barid'] ).value =obj['srate'] ;

grandtotalamt();

//alert(obj['code']);
console.log(obj);
console.log(obj['code']);

    }

  });
    
 }
 

function dispitemname(id)
{	
	debugger;
    
var value = $("#"+id).val();
  // alert(value);
 if(value != 'Vegitables & Fruits')
 {
   $.ajax({
    url: 'sendajaxitemname.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
  
var obj = JSON.parse(response);
document.getElementById("inclusive"+obj['barid'] ).value =obj['staxincl'];
//alert("code"+ obj['code'] );
if(typeof(obj['code']) != 'undefined' )
{
 document.getElementById("code"+obj['barid'] ).value =obj['code'] ;
}
else
{
     document.getElementById("code"+obj['barid'] ).value ="" ;
}

if(typeof(obj['name']) != 'undefined' )
 {
 document.getElementById("name"+obj['barid'] ).value =obj['name'] ;
}
else
{
    document.getElementById("name"+obj['barid'] ).value ="" ;
}
if(typeof(obj['srate']) != 'undefined' )
 {
 document.getElementById("salerate"+obj['barid'] ).value =obj['srate'] ;
}
else
{
 document.getElementById("salerate"+obj['barid'] ).value ="" ;   
}
//alert(obj['mainunit']);
if(typeof(obj['mainunit']) != 'undefined' )
 {
 document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;
  document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;
}
else
{
document.getElementById("unitmode"+obj['barid'] ).value ="" ;   
}


if(typeof(obj['id']) != 'undefined' )
 {
 document.getElementById("itemid"+obj['barid'] ).value =obj['id'] ;
 }

taxtype =  document.getElementById("taxtype").value


//alert(obj['staxincl']);
//alert(obj['taxrate']);
//alert(taxtype);
//alert(obj['srate']);

//if(typeof(obj['mrp']) != 'undefined' )
// {
//  document.getElementById("mrp"+obj['barid'] ).value =obj['mrp'] ;
//}

if(typeof(obj['barcode']) != 'undefined' )
 {
  document.getElementById("barcode"+obj['barid'] ).value =obj['barcode'] ;
}
else
{
document.getElementById("barcode"+obj['barid'] ).value = "" ;   
}

document.getElementById("bcode"+obj['barid'] ).value =obj['barcode'] ;
var  srate = obj['srate'];


if(obj['staxincl'] == 0)
{
var devide1 =  parseFloat(obj['taxrate']) + 100;
//alert(devide1);
var srateamt = parseFloat(obj['srate']) * parseFloat(obj['taxrate']) / devide1 ;
var srate1 = parseFloat(srate) - parseFloat(srateamt);
var srate = srate1 ;
document.getElementById("salerate"+obj['barid'] ).value =srate.toFixed(2);

document.getElementById("amount"+obj['barid'] ).value = srate.toFixed(2); 

}
else
{

document.getElementById("amount"+obj['barid'] ).value = obj['srate']; 
document.getElementById("grossamount"+obj['barid'] ).value = obj['srate'];
document.getElementById("ptotal"+obj['barid'] ).value =obj['srate']; ; 
document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;

}
if(taxtype == 42)
{

document.getElementById("sgst"+obj['barid'] ).value =obj['sgstper'] ;
document.getElementById("cgst"+obj['barid'] ).value =obj['cgstper'] ;

var igstrate = parseFloat(obj['sgstper']) + parseFloat(obj['cgstper']);

var totper = parseFloat(obj['sgstper']) + parseFloat(obj['cgstper']);
var srate = document.getElementById("amount"+obj['barid'] ).value;

if(obj['staxincl'] == 0)
  {
  var taxamt = parseFloat((srate) * igstrate ) / totper ;
  }
  else{
     var taxamt=0.00;
  }



document.getElementById("grossamount"+obj['barid'] ).value = srate.toFixed(2);

document.getElementById("taxable"+obj['barid'] ).value = taxamt.toFixed(2) ;
var sgstamt = parseFloat( document.getElementById("grossamount"+obj['barid'] ).value) * parseFloat(obj['sgstper']) /100 ;
var cgstamt = parseFloat( document.getElementById("grossamount"+obj['barid'] ).value) * parseFloat(obj['cgstper']) /100 ;

var netamt = parseFloat(sgstamt) + parseFloat(cgstamt)  + parseFloat(document.getElementById("grossamount"+obj['barid'] ).value );



document.getElementById("ptotal"+obj['barid'] ).value =netamt.toFixed(2) ;
}
if(taxtype == 43)
{
document.getElementById("taxable"+obj['barid'] ).value = 0.00 ;
}
var ids = parseFloat(obj['barid']) + 1; 
  
document.getElementById("barcode"+ids).focus() ;
grandtotalamt();


//alert(obj['code']);
console.log(obj);
console.log(obj['code']);

    }

  });
}

else
{
    
    var num = id.match(/\d+/g);
         var idx = num[0];
  var ids = parseFloat(idx) + 1; 

document.getElementById("barcode"+ids).focus() ;  
    
}



}


$( "#custname" ).on( "keydown", function( event ) {
    //alert(event.which);
    if(event.which==119 || event.which==13){
        venddisplay();
        //$('div.dataTables_filter input').focus();
    }
});

function itemkey(searchid){
     //alert();
     	debugger;
       // alert(event.which);
        if(event.which==119 || event.which==13){
            display('search'+searchid);
            //$('div.dataTables_filter input').focus();
        }

}


// function dispcust(custname)
// {
// 		// debugger;
//     if(custname!=''){

//    $.ajax({
//     url: '../config/venddetails.php',
//     type: 'post',
//     data: {userid: custname },
//     success: function(response){ 
    
// if ( response.length == 0 ) {
// custmerinsert(custname);
// }
// else
// {
// var obj = JSON.parse(response);

// if(typeof(obj['name']) != 'undefined' )
//  {
//  document.getElementById("custname").value = obj['name'] ;
// }
// else
// {
// custmerinsert(custname);
// }

// if(typeof((obj['address'])) != 'undefined' )
//  {
//  document.getElementById("address").value = obj['address'] ;
// }

// if(typeof(obj['phoneno']) != 'undefined' )
//  {
//  document.getElementById("contactno").value = obj['phoneno'] ;
// }
// document.getElementById("acid").value = obj['id'] ;


// }

//     }
//   });
  
// }

// }


function finddiscount(value,id1)
{
		debugger;
  if(value!=''){
  var num = id1.match(/\d+/g);
  var idx = num[0];
  var taxtype =  document.getElementById("taxtype").value;
  if(taxtype == 42)
  {
    var taxable = document.getElementById("taxable"+idx ).value ;
    var amount = parseFloat(document.getElementById("amount"+idx ).value);
    var discountper = parseFloat(document.getElementById("disc"+idx ).value); 
    var discountamt = (amount * discountper) /100 ;
    document.getElementById("discamt"+idx ).value =discountamt.toFixed(2) ;
    var grossamt = parseFloat(amount) - parseFloat(discountamt) ;
    document.getElementById("grossamount"+idx ).value = grossamt.toFixed(2);


    var sgstamt =parseFloat((document.getElementById("sgst"+idx ).value ));
    var cgstamt = parseFloat((document.getElementById("cgst"+idx ).value ));
    var igst = sgstamt + cgstamt;

    if(document.getElementById("inclusive"+idx ).value==0)
      {
        //var taxamt = parseFloat((grossamt) * igstrate ) / 100 ;
        var taxable =(parseFloat( document.getElementById("grossamount"+idx ).value) * igst) / 100 ;
      }
      else{
        var taxable =0.00;
      }

    //var taxable =(parseFloat( document.getElementById("grossamount"+idx ).value) * igst) / 100 ;
    document.getElementById("taxable"+idx ).value = taxable.toFixed(2);


    var ptotalamt = parseFloat (grossamt ) + parseFloat (taxable );
    document.getElementById("ptotal"+idx ).value =ptotalamt.toFixed(2);
  }

  if(taxtype == 43)
  {
    var amount = parseFloat(document.getElementById("amount"+idx ).value);
    var discountper = parseFloat(document.getElementById("disc"+idx ).value); 
    var discountamt = (amount * discountper) /100 ;
    document.getElementById("discamt"+idx ).value =discountamt.toFixed(2) ;
    var grossamt = parseFloat(amount) - parseFloat(discountamt) ;
    document.getElementById("grossamount"+idx ).value = grossamt.toFixed(2);
    var sgstamt =parseFloat((document.getElementById("sgst"+idx ).value ) * grossamt ) / 100;
    var cgstamt = parseFloat((document.getElementById("cgst"+idx ).value ) * grossamt ) / 100;
    var ptotalamt = parseFloat (grossamt ) + parseFloat (sgstamt ) + parseFloat (cgstamt );
    document.getElementById("ptotal"+idx ).value =ptotalamt.toFixed(2);
  }
  grandtotalamt();
}
else{
 document.getElementById("discamt"+idx ).value =0.00;
 document.getElementById("disc"+idx ).value =0.00;
}
}
function finddiscountpercent(value,id1)
{
		debugger;
  if(value!=''){
  var num = id1.match(/\d+/g);
  var idx = num[0];
  var taxtype =  document.getElementById("taxtype").value;
  var discountper = parseFloat(document.getElementById("discamt"+idx ).value);
  if(isNaN(discountper) == false)
  {
    if(taxtype == 42)
    {
      var amount = parseFloat(document.getElementById("amount"+idx ).value);
      var discountamt = parseFloat( document.getElementById("discamt"+idx ).value) ;
      var discountpercent = discountamt * 100  /amount ;
      document.getElementById("disc"+idx ).value = discountpercent.toFixed(1); 
      document.getElementById("discamt"+idx ).value =discountamt.toFixed(2) ;
      var grossamt = parseFloat(amount) - parseFloat(discountamt) ;
      document.getElementById("grossamount"+idx ).value = grossamt.toFixed(2);
      var taxable = document.getElementById("taxable"+idx ).value ;
      var sgstamt =parseFloat((document.getElementById("sgst"+idx ).value ));
      var cgstamt = parseFloat((document.getElementById("cgst"+idx ).value ));
      var igst = sgstamt + cgstamt;


      if(document.getElementById("inclusive"+idx ).value==0)
      {
        //var taxamt = parseFloat((grossamt) * igstrate ) / 100 ;
        var taxable =(parseFloat( document.getElementById("grossamount"+idx ).value) * igst) / 100 ;
      }
      else{
        var taxable =0.00;
      }

      
      document.getElementById("taxable"+idx ).value = taxable.toFixed(2);
      var ptotalamt = parseFloat (grossamt ) + parseFloat (taxable);
      document.getElementById("ptotal"+idx ).value =ptotalamt.toFixed(2);
    }

    if(taxtype == 43)
    {

      var discountamt = document.getElementById("discamt"+idx ).value ;
      var amount = document.getElementById("amount"+idx ).value ;
      var percentage = parseFloat(100 * discountamt) / amount;
      document.getElementById("disc"+idx ).value = percentage.toFixed(1) ;
      var percentvalue = parseFloat(amount - discountamt );
      document.getElementById("grossamount"+idx ).value =percentvalue.toFixed(2) ;
      document.getElementById("taxable"+idx ).value = 0.00;
      document.getElementById("ptotal"+idx ).value =percentvalue.toFixed(2) ;
    }
    grandtotalamt();
  }
}
else{
 document.getElementById("discamt"+idx ).value =0.00;
 document.getElementById("disc"+idx ).value =0.00;
}
}





function findtotalbyqty(value,id1)
{
		debugger;
 var num = id1.match(/\d+/g);
 var idx = num[0];
 var qty =  document.getElementById("mrp"+idx).value;

 document.getElementById("ptotal"+idx ).value = qty *  value ;
grandtotalamt();
}


document.onkeydown = function(e) {
		debugger;
  if (e.keyCode === 120) {
  var modal = document.getElementById('calModal');
    modal.style.display = "block";
  }
      // keycode for F5 function
      if (e.keyCode === 116) {
        var r = confirm("Are you want to refresh?");
    if (r == true) {
        return true;
    }
    else{
         return false;
    }
      }
     
    };

$(document).on('keyup', 'input', function(e) {
		debugger;
 if(e.keyCode == 13 && e.target.type!== 'submit') {
   var inputs =   $(e.target).parents("form").eq(0).find(":input:visible"),
   idx = inputs.index(e.target);
       if (idx == inputs.length - 1) {
          inputs[0].select()
       } else {
          
          inputs[idx + 1].focus();
         inputs[idx + 1].select();

       }
 }
 
  //if(e.keyCode==113){

  // display(1);
 // }

 

});






           $(document).on('click', '#example', function(){ 
           	debugger;
         var barid = document.getElementById("barcode").value;
         //alert(barid);
         var num = barid.match(/\d+/g);
         var idx = num[0];
         var qty  = 1 ;

          var tbl = document.getElementById("example");
        //alert(tbl);
     for (var i = 0; i < tbl.rows.length; i++) {
     tbl.rows[i].onclick = function () { 
debugger;
       var person = this.innerHTML;
    var rex = /(<([^>]+)>)/ig;
     var rex1 = person.replace(rex , " ");
  
str = rex1.replace(/\s{2,}/g,' ');
string = str .split(" ");
  $.ajax({
    url: 'searchcode.php',
    type: 'post',
    data: {userid: string[1] , barid: idx},
    success: function(response){ 
var obj = JSON.parse(response);
//alert("code"+ obj['code'] );
    document.getElementById("qty"+obj['barid'] ).value =1;
document.getElementById("cess1"+obj['barid']).value = 0.00;
    document.getElementById("disc"+obj['barid']).value = 0.00;
    document.getElementById("discamt"+obj['barid']).value = 0.00;
     document.getElementById("enqrate"+obj['barid']).value = 0.00;
     document.getElementById("tytax"+obj['barid']).value = 0;
 if( obj['srate'] < 1 ) 
 {
    alert("Sales Rate must be specified");

}
else
{
if(typeof(obj['code']) != 'undefined' )
{
 document.getElementById("code"+obj['barid'] ).value =obj['code'] ;
}
if(typeof(obj['name']) != 'undefined' )
 {
 document.getElementById("name"+obj['barid'] ).value =obj['name'] ;
}
if(typeof(obj['prate']) != 'undefined' )
 {
 document.getElementById("salerate"+obj['barid'] ).value =obj['prate'] ;
}
//alert(obj['mainunit']);
if(typeof(obj['mainunit']) != 'undefined' )
 {
 document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;
 document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;
}

taxtype =  document.getElementById("taxtype").value;




if(typeof(obj['barcode']) != 'undefined' )
 {
  document.getElementById("barcode"+obj['barid'] ).value =obj['barcode'] ;
}

   if(typeof(obj['id']) != 'undefined' )
   {
     document.getElementById("itemid"+obj['barid'] ).value =obj['id'] ;
   }

document.getElementById("bcode"+obj['barid'] ).value =obj['barcode'] ;
var  srate = obj['prate'];
document.getElementById("inclusive"+obj['barid'] ).value=obj['staxincl'];

if(obj['staxincl'] == 0)
{
var devide1 =  parseFloat(obj['taxrate']) + 100;
var srateamt = parseFloat(obj['prate']) * parseFloat(obj['taxrate']) / devide1 ;
var srate1 = parseFloat(srate) - parseFloat(srateamt);
document.getElementById("salerate"+obj['barid'] ).value =srate1.toFixed(2);
document.getElementById("amount"+obj['barid'] ).value = srate1.toFixed(2); 

}
else
{

document.getElementById("amount"+obj['barid'] ).value = obj['prate']; 
document.getElementById("grossamount"+obj['barid'] ).value = obj['prate'];
document.getElementById("ptotal"+obj['barid'] ).value =obj['srate']; ; 
document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;

}






if(taxtype == 42)
{

  document.getElementById("sgst"+obj['barid'] ).value =obj['sgstper'] ;
  document.getElementById("cgst"+obj['barid'] ).value =obj['cgstper'] ;
  var igstrate = parseFloat(obj['sgstper']) + parseFloat(obj['cgstper']);
  var srate = document.getElementById("amount"+obj['barid'] ).value; 
  document.getElementById("grossamount"+obj['barid'] ).value = parseFloat(srate).toFixed(2); 
  var grossamt = document.getElementById("grossamount"+obj['barid'] ).value;

  if(obj['staxincl'] == 0)
  {
    var taxamt = parseFloat((grossamt) * igstrate ) / 100 ;
  }
  else{
    var taxamt =0.00;
  }
  document.getElementById("taxable"+obj['barid'] ).value = taxamt.toFixed(2) ;
   document.getElementById("cess1"+obj['barid'] ).value = 0  ;
  var netamt =  parseFloat(document.getElementById("grossamount"+obj['barid'] ).value) + parseFloat(document.getElementById("taxable"+obj['barid'] ).value);
  document.getElementById("ptotal"+obj['barid'] ).value =netamt.toFixed(2) ;
}
if(taxtype == 43)
{
document.getElementById("taxable"+obj['barid'] ).value = 0.00 ;
}

document.getElementById("qty"+obj['barid'] ).focus() ;
grandtotalamt();

$('#myModal').modal('hide'); 

//alert(obj['code']);
console.log(obj);
console.log(obj['code']);
    }
    } 
    
    
    
  });


//grandtotal();

};

   }
   
});




$(document).ready( function() {
		debugger;
    var now = new Date();
    var today = now.getDate()  + '/' + (now.getMonth() + 1) + '/' + now.getFullYear();
   // alert(today);
document.getElementById("datePicker").value =today;
    $('#datePicker').val(today);
})

function custpopdis()
{	debugger;
   //alert(e.keyCode);
   venddisplay();
  // alert();
}
// $(document).on('keyup', function(e) {
//     //alert( e.keyCode) ;
//     if(e.keyCode==115){
//         var id=document.getElementById("invoiceno").value;
//         net = document.getElementById("netamt1").value;
//         if(net!=0){
//             saveinv();
//         }
//         else{
//             alert("Item details must be specified!");
//         }
//     }
//     if(e.keyCode==113){
//         var id=document.getElementById("invoiceno").value;
//         net = document.getElementById("netamt1").value;
//         if(net!=0){
//          saveinvs();
//         }
//         else{
//           alert("Item details must be specified!");
//         }
//     }
// });





 //id Print button pressss     

      $(document).on('click', '#print', function(){ 

    

      net = document.getElementById("netamt1").value;
    acid = document.getElementById("acid").value;
    if(acid=="")
    {
      alert("Choose Customer");
      document.getElementById("custname").focus();
    }
    else
    {
      if(net!=0){



       saveinv();

       

      }

      else{

        alert("Item details must be specified!");

      }
    }



      });



// id save buttn pressess
$(document).on('click', '#save', function(){ 



    net = document.getElementById("netamt1").value;
    var acid = document.getElementById("acid").value;
    if(acid=="")
    {
      alert("Choose Customer");
      document.getElementById("custname").focus();
    }
    else

    {
    if(net!=0){



     saveinvs();

     

    }

    else{

      alert("Item details must be specified!");

    }
}


    });



function saveinv(){
    
	debugger;
//var name =($('[name="code[]"]').serialize());
//alert($("#f1").serialize());

//var custname =($('[name="name[]"]').serialize());
//alert(custname);
//var customername = $("#custname").val();
//alert(customername);

$('input[name="code[]"]').each(function(){
  //alert($(this).val());
//var name = $(this).val();
});
//alert(name);

var id=document.getElementById("invoiceno").value;
 $.ajax({
    url: 'insert.php',
    type: 'POST',
   // data: {email: name,custname:custname},
     data:$("#f1").serialize(),
    success: function(data){ 
        //$('#ddd').html(data);
       // alert(data);
    var obj = JSON.parse(data);
var pid=obj['id'];
if(pid != 0 )
{

var invoiceno=obj['invoiceno'];
//alert("Invoice No: "+invoiceno+" Sucessfully Saved" );
   /*if(confirm("Is it Slip Format?"))
    {*/
        printWindow=window.open('../print/print_prn.php?id='+pid, '_blank');
        printWindow.print(); 
        window.location.reload();
        //printWindow.close();
   /* }
else{
window.open('/testinvoice/print_sale.php?id='+pid, '_blank');
}*/
    }

}

  });

}




function saveinvs(){ 
//var name =($('[name="code[]"]').serialize());
//alert($("#f1").serialize());


//var custname =($('[name="name[]"]').serialize());
//alert(custname);
//var customername = $("#custname").val();
//alert(customername);

$('input[name="code[]"]').each(function(){
  //alert($(this).val());
//var name = $(this).val();
});
//alert(name);
var id=document.getElementById("invoiceno").value;
 $.ajax({ 
    url: 'insert.php',
    type: 'POST',
    // data: {email: name,custname:custname},
    data:$("#f1").serialize(),
    success: function(data){ 

    var obj = JSON.parse(data);
    var invoiceno=obj['invoiceno'];
    if(invoiceno!=undefined)
    {
    alert("Invoice No: "+invoiceno+" Sucessfully Saved" );
  }
  else{
 alert("Sucessfully Updated");
  }
   
    window.location.href='index.php';
   
    }

  });

 }

</script>
        </div>
      </div>
      
    </div>

</div>

</div>

<script>

 
    var invoice = angular.module('invoice', []);
invoice.controller('InvoiceController', function($scope){
		debugger;

<?php

if($itemscount >0)
{
 ?>
 
 $scope.invoice = {
         

     items: [
<?php 
for($i=0;$i<$itemscount;$i++)
{
    $tqty=0;
    $barcode = $items1[$i]['ibarcode'] ;
    $Code = $items1[$i]['ibarcode'] ;
    $itemid=$items1[$i]['itemid'] ;
  $saldetidv =  $items1[$i]['id'];
      $qty = $items1[$i]['qty'];
      $fqty = $items1[$i]['qty'];
      $uomid =  $items1[$i]['uomid'];
    
     $amt=  $items1[$i]['amt'];
//     $rate1 = $items1[$i]['amt'];
     $discper = $items1[$i]['discper'];
     $discountamt = $items1[$i]['discamt'];
    $tottax = $items1[$i]['tottax'];
//     // if(isset($_GET['f'])){
//     //     $srdtid = $items1[$i]['id'] ;
//     // }
//     // else{
//     //     $srdtid='0';
//     // }
     $cess = $items1[$i]['cess'] ;

     $tamt= $items1[$i]['tamt'];
     $salerate = $items1[$i]['irate'];
     $ptotal = $items1[$i]['netamt'];
     $sgstamtvalue = $items1[$i]['sgstamt'];
    $cgstamtvalue = $items1[$i]['cgstamt'];

      $taxtyp = $items1[$i]['taxtype'];


//     $tqty=$tqty+$fqty;
     $smt13 = $connect->prepare("select name,cgstper,sgstper from  mst_item where id ='$itemid'");
     $smt13->execute();
     $namevalue = $smt13->fetchAll();
    
     $namescount = count($namevalue);
    if($namescount > 0)
    {
    $name = $namevalue[0]['name'];
    $cgstper = $namevalue[0]['cgstper'];
    if($cgstper=='')
    $cgstper=0.00;
    $sgstper = $namevalue[0]['sgstper'];
    if($sgstper=='')
    $sgstper=0.00;
    }



else
{
    $resultname = substr($code, 0, 4);
    if($resultname == 9991)
     {
           $name = "Vegitables & Fruits";
           $cgstper = 0;;
            $sgstper = 0;  
         
     }
}
 ?>

{
      code: <?php echo $barcode; ?>,
       Code: <?php echo $Code; ?>,
       itemid: <?php echo $itemid ?>,
       saldetid :  <?php echo $saldetidv; ?>,
       name: '<?php echo $name; ?>',
       unitmode: '<?php echo $uomid; ?>',
       fqty : <?php echo $fqty; ?>,
      // srdtid : <?php echo $srdtid; ?>,
       qty:<?php echo $qty; ?>,
      // tqty : <?php echo $tqty; ?>,
      // irate : <?php echo $rate1; ?>,
       sgst : <?php echo $sgstper; ?>,
       cgst : <?php echo $cgstper; ?>,   
       sgstamt : <?php echo $sgstamtvalue; ?>,
       cgstamt : <?php echo $cgstamtvalue; ?>,
      // bCode:'<?php echo $barcode; ?>',
      // barcode:'<?php echo $barcode; ?>',
       amount : <?php echo $amt; ?>,
       descamt: <?php echo $discper; ?>,
      discountamt:<?php echo $discountamt; ?>,
       taxable:<?php echo $tottax; ?>,
      grossamount:<?php echo $tamt; ?>,
      //  itemid:<?php echo $itemid; ?>,
      // mainunit:<?php echo $uomid; ?>,
       ptotal: <?php echo $ptotal; ?>,
     salerate: <?php echo $salerate; ?>,
     enqrate:0,
       taxtyp1:'<?php echo $taxtyp; ?>',
       cess: <?php echo $cess; ?>,
    },

  <?php 
}
?>
]



  };
  
<?php

}

else
{
    ?>
  $scope.invoice = {
      items: [{
        name: '',
        description: '',
        qty: 1,
        irate : 0,
        descamt : 0,
        discountamt : 0,
        taxable : 0,
        grossamount : 0,
        descamt : 0,
        amount : 0,
        srdtid : 0,
        fqty : 0,
        sgst:0,
        cgst:0,
        price: 5.5,
        ptotal: 0.00,
        enqrate: 0.00
      }]
    };  
 <?php   
}

?>


  // <!--edited by me--> 
   $scope.update = function() {
   		debugger;
  // $scope.invoice.items.splice($index, 1);
    window.alert("Selected Value: "  );
}
      $scope.loadEditForm = function () {
      		debugger;
    alert("Welcome") ;
       // $scope.checkItem = "yes";
        $modal.open({
            templateUrl: 'modal.html',
            controller: 'modalController',
            scope: $scope
        })
        .result.then(function() {
            alert('closed');
        }, function() {
            alert('canceled');
        });
    };
// <!--end-->
   

  
  
  $scope.add = function(){
  		debugger;
  
   var newItemNo = $scope.invoice.items.length+1;
 
  
 // $scope.choices.push({'id' : 'choice' + newItemNo, 'name' : 'choice' + newItemNo});
  
    $scope.invoice.items.push({
        barcode:'',
      name: '',
      description: '',
      qty: 1,
      fqty: 0,
      price: 0,
      ptotal : 0.00
    });
  },
  
  $scope.onEnterKeyPress = function (event) {
  		debugger;
        if (event.charCode == 13) //if enter is hot then call ValidateInputvalue().
        alert("text");
            $scope.add();
}
  
  
  
  
  
    $scope.remove = function(index){
	debugger;
    $scope.invoice.items.splice(index, 1);

granddecreaseamt(index);
  },
  
      // REMOVE SELECTED ROW(s) FROM TABLE.
   
    $scope.total = function(){
    		debugger;
    var total = 0;
    angular.forEach($scope.invoice.items, function(item){
      total += item.qty * item.mrp;
    })
    return total;
  }
});
</script>



<!--tab-->

<!--end-->
<!--footer section-->

<!--end--->
<!---->
<!-- <input type="submit" name="test"> -->
<!--</form>-->


<!-- ------- Actived User in chat box------------- -->
<?php
include("../footer.php");
?>
<!-- ------- End Actived User in chat box------------- -->
</body>
</html>



<!--<script>
document.getElementById("x").onclick = function () {
var xpopup = document.getElementById("xPopup");
    xpopup.style.display = "block";
}
</script>-->
<script>
$(function() {
		debugger;
  var currentYear = (new Date).getFullYear();
  var currentMonth = (new Date).getMonth();
  var currentDay = (new Date).getDate();

  $("#dfrom").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
  $("#dto").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });

  $("#currentdate").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });


});


$(document).ready(function () {
		debugger;
    $('input').removeAttr('onFocus');
  $('#barcode0').focus();
});
</script>

<script type="text/javascript">


  $(document).on('click', '#datatablevend', function(){ 

      // alert();



     var tbl = document.getElementById("datatablevend");



     for (var i = 0; i < tbl.rows.length; i++) {

       tbl.rows[i].onclick = function () { 



         var person = this.innerHTML;

         var rex = /(<([^>]+)>)/ig;

         var rex1 = person.replace(rex , " ");



         str = rex1.replace(/\s{2,}/g,' ');

         string = str .split(" ");

         $.ajax({

          url: '../config/venddisplayfile.php',

          type: 'post',

          data: {userid: string[1] },

          success: function(response){ 

      var obj = JSON.parse(response);

    //alert("name"+ obj['name'] );

    document.getElementById("acid").value = obj['id'] ;

    if(typeof(obj['name']) != 'undefined' )

    {

     document.getElementById("custname").value = obj['name'] ;

    }



    if(typeof(obj['address']) != 'undefined' )

    {

     document.getElementById("address").value = obj['address'] ;

    }



    if(typeof(obj['phoneno']) != 'undefined' )

    {

     document.getElementById("contactno").value = obj['phoneno'] ;

    }





    if(typeof(obj['lstate']) != 'undefined' )

    {

      //alert(obj['lstate'] );

      document.getElementById("lstat").value = obj['lstate'] ;

    }

    if(typeof(obj['gst_no']) != 'undefined' )

    {

     document.getElementById("gst_no").value = obj['gst_no'] ;

     if(obj['lstate']==13 && obj['gst_no']==0)

     {

       document.getElementById("gst_no_label").style.display = "none";

       document.getElementById("gst_no").style.display = "none";

       document.getElementById("taxtype"). selectedIndex = "4";

     }

     else if(obj['gst_no']==0)

     {

       document.getElementById("gst_no_label").style.display = "none";

       document.getElementById("gst_no").style.display = "none";

     }

     else

     {

      document.getElementById("gst_no_label").style.display = "block";

      document.getElementById("gst_no").style.display = "block";

      document.getElementById("taxtype"). selectedIndex = "0";

    }

    }

    $('#myModal').modal('hide'); 

    //alert(obj['code']);

    console.log(obj);

    console.log(obj['code']);

    }

    });





    $('#myModal').modal('hide'); 





       };



     }



    });

</script>