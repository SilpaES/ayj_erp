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
  <title>Outward</title>
 <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>
<link rel="stylesheet" href="bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="custom-style.css"> 
<!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">-->
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
<!-- <script src="../dist/datatable/jquery.dataTables.min.js"></script>
    <script src="../dist/datatable/angular-datatables.min.js"></script>
    <script src="../dist/datatable/bootstrap.min.js"></script>
    <link rel="stylesheet" href="../dist/datatable/bootstrap.min.css">
    <link rel="stylesheet" href="../dist/datatable/datatables.bootstrap.css"> -->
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
    $page_id=6;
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
  max-width: 60%;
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


$smt = $connect->prepare("select id , gcap , gval1 from  genopt where glist='taxtype'");
$smt->execute();
$typetax = $smt->fetchAll();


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

$smt = $connect->prepare("select id , name from  mst_unit");
$smt->execute();
$unitmode = $smt->fetchAll();


$smt = $connect->prepare("select gid , gval1 from  genopt where glist='InTaxper'");
$smt->execute();
$taxvalue = $smt->fetchAll();

$smt = $connect->prepare("SELECT ono from `branchfinsrno` where brid='$branch' AND finid='".$_SESSION['finid']."'");
$smt->execute();
$invl = $smt->fetchAll();

$smt = $connect->prepare("SELECT CONCAT(year(from_date),'-',right(year(to_date),2)) as eno from fin_yr where id='".$_SESSION['finid']."'");
$smt->execute();
$inv_finyr = $smt->fetchAll();

$taxrate = $taxvalue[0]['gval1'];
 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}


if(isset($_GET['id'])&&!isset($_GET['f'])){
$idno=$_GET['id'];
$_SESSION['billno'] = $idno;
$output = array();
$items= array();
$sql= "SELECT * FROM iout WHERE id=$idno AND brid='".$branch."'"; 

$xquery = $connect->query($sql);
$xquery->execute();
while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
{
$output= $xrow;
}
$qr = "SELECT * FROM ioutdet where pid = $idno ORDER BY id ASC";
//echo $qr;
$smtx1 = $connect->prepare($qr);
$smtx1->execute();
$items1= $smtx1->fetchAll();
$itemscount = count($items1);

// $sqlfqty="SELECT tqty FROM enq where id='".$idno."' AND brid='".$branch."' ORDER BY id DESC";
// //echo $sqlfqty;
// //die();

// $statementfqty = $connect->prepare($sqlfqty);

// if($statementfqty->execute())
// {
//     $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
// }
}
if(isset($_GET['id'])&&isset($_GET['f'])){
$idno=$_GET['id'];
$_SESSION['billno'] = $idno;
$output = array();
$items= array();
$sql= "SELECT * FROM iout WHERE id=$idno";
//echo $sql;      
$xquery = $connect->query($sql);
$xquery->execute();
  while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
  {
    $output= $xrow;
  }
$qr = "SELECT * FROM ioutdet where pid = $idno";

$smtx1 = $connect->prepare($qr);
$smtx1->execute();
$items1= $smtx1->fetchAll();
$itemscount = count($items1);


// $sqlfqty="SELECT tqty FROM enq where id='".$idno."' AND brid='".$branch."' ORDER BY id DESC";
// //echo $sqlfqty;
// //die();

// $statementfqty = $connect->prepare($sqlfqty);

// if($statementfqty->execute())
// {
//     $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
// }
}






?>
<!--<form>-->
<!--firstheadertable-->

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
                            <li><a href="#tab3default" data-toggle="tab" style="font-style: bold; font-size: 110%; " class="tabs">Import</a></li>
                            <span style="padding-left: 33%; font-size: 20px; text-align: right;">Outward</span>
                            
                            <span style="padding-left:35%;">
                            <?php

                            include("../header.php");

                            ?></span>
                        </ul>
                </div>
                <div class="panel-body">
                    <div class="tab-content">
                        <div class="tab-pane fade in active" id="tab1default" style="margin-top: -20px;">
         <div class="row" style="margin-left: -20px">
           <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Tax :</label></div>
              <div class="col-md-7"><select id="taxtype"  name="taxtype" class="form-control txtborder">
                   <?php foreach($etype as $e): ?>
                    <option value=

                    <?= $e['id']; ?>>
                    <?= $e['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select></div>
            </div>
            
            
           </div>

           <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Outward&nbsp;No&nbsp;:</label></div>
              <div class="col-md-7"><input type="text" name="invoiceno" readonly id="invoiceno"  <?php if($idno == 0) { ?>  value="<?php echo ++$invl[0]['ono'];?>" <?php } else { ?> value="<?php echo $output['entno'];?>"<?php } ?>    align="right" class=" form-control txtborder"   style="margin-left: -18px;width:120%;text-align: right; display:none ;">

                 <input type="text" name="invoiceno1" id="invoiceno1" readonly
              value="<?php if(isset($output['entno'])&&$_GET['f']){ echo $output['entno'];}else{ echo $inv_finyr[0]['eno']."/".$invl[0]['ono']; }?>" align="right" class=" form-control txtborder" style="margin-left: -18px;width:120%;text-align: right;">


              </div>
            </div>
            
            
           </div>

           <input type="text"  class="form-control" id="idnoo" name="idnoo" value="<?php echo $idno; ?>" style="margin-left: -18px;width:120%;text-align: center;display:none;" >

          <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Doc No :</label></div>
              <div class="col-md-7"><input  type="text" name="docno" <?php if($idno) { ?> value="<?php echo $output['docno'] ?>" <?php } ?> id="docno" class="form-control txtborder" style="margin-left: -18px;width:120%;text-align: right;">
           </div>
            </div>
            
             
           </div>

           <div class="col-md-1"><label class="div-txt">Customer :</label></div>
           <div class="col-md-2" data-tip="[F8]-> list Customers">
          
            <?php
            if(isset($output['acid'])){
             $id=$output['acid'];
            $select_cust="SELECT lid,name,phoneno,lstate FROM `accledger` where lid=$id";
            $xquery = $connect->query($select_cust);
            $xquery->execute();
            while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
              {
                     $output1= $xrow;
                     $val=$output1['name'];
                    
              }
            
            }
            ?>

            
                <input type="text" name="custname" id="custname"  <?php if($idno == 0) { ?>  value="<?php echo "Transfer A/c";?>" <?php } else { ?> value="<?php echo $val;?>" <?php } ?> onblur="dispcust(this.value)" style="padding-top:12px;width: 80%;text-align: center;padding: 6px 12px;">
                    
                    <input type="text" name="acid" id="acid" style="display: none;" value="<?php if(isset($output1['lid'])) { echo $output1['lid']; } else { echo "187"; } ?>"  >

                    <input type="text" name="lstat"  style="display: none;"  id="lstat"  value="<?php if($output1['lstate'] || $output1['lstate']=="") { echo $output1['lstate']; } else { echo "13"; }  ?>"  >
                    
                
                    <div class="button button2 search-btn" id="custpopkey" onclick="venddisplay()" style="width: 12%;background-color: transparent;border: none;">
                      <i class="fa fa-search"></i>
                </div>
                
                <div id="overLay"></div>
                <div class="popupBox" id="xPopup"></div>
   </div>
                    <div class="col-md-3">
            <div class="row">
              <div class="col-md-4" style="margin-left: -1px;"><label class="div-txt">GST No :</label></div>
              <div class="col-md-8" ><input type="text" name="gst_no"  id="gst_no" class="form-control txtborder" readonly="true" style="font-size: 14px; font-weight: bold;">  </div>
            </div>
            
            
        

           </div>
           
          
           <div class="col-md-2">
           </div>
             </div>
         <div class="row" style="margin-left: -20px">
           <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">SaleType :</label></div>
              <div class="col-md-7"><select id="saletype" name="saletype"  class=" form-control txtborder">
                 <?php foreach($salemode as $s): ?>
                    <option value=

                    <?= $s['id']; ?>>
                    <?= $s['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select></div>
            </div>
            
            
           </div>

           <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Date : </label></div>
              <div class="col-md-7"><?php 

              $month = date('m');
              $day = date('d');
              $year = date('Y');
              $today = $day . '-' . $month . '-' . $year;
              $due_date= date('Y-m-d', strtotime($today. ' + 30 days'));
              ?>
<input type="text"  class="form-control" id="currentdate" name="currentdate" style="margin-left: -18px;width:120%;text-align: center;" value="<?php if(isset($output['edt'])){ echo date('d-m-Y',strtotime($output['edt']));}else{ echo $today; }?>" ></div>
            </div>
            
            
           </div>
             <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Doc Date :  </label></div>
              <div class="col-md-7">
<input type="text" name="docdate"  id="docdate" class="form-control txtborder"   value="<?php if(isset($output['docdt'])){ echo date('d-m-Y',strtotime($output['docdt']));}else{ echo $today; }?>" style="margin-left: -18px;width:120%;text-align: center;" >
           </div>
            </div>
            
             
           </div>
            <?php
           $bb = $connect->prepare("SELECT * from `branch` WHERE id!='$branch'");

$bb->execute();
$bbb = $bb->fetchAll();
?>
<div id="bid" style="display:block">
 <div class="col-md-1"><label class="div-txt">To : </label></div>
           <div class="col-md-2">
             <select name="fbrid"  id="fbrid" class="form-control txtborder">
                 <option value="0">Select</option>
                 <?php foreach($bbb as $b): ?>
                    <option value=

                    <?= $b['id']; ?>>
                    <?= $b['name']; ?>
                  </option>
                <?php endforeach; ?>
                </select>
           </div>
</div>
<div class="col-md-1"><label class="div-txt" id="gst_no_label"> Docate No : </label></div>
           <div class="col-md-2"><input type="text" name="docate_no" id="docate_no" value="<?php if(isset($output['docate_no'])) { echo $output['docate_no']; } ?>" style="padding-top:12px;width: 100%;text-align: center;padding: 6px 12px;"  ></div></div>
   
      <hr>
  <div class="container-fluid" style="margin-top: -25px;">

  <section class="row"  ng-app="invoice" ng-controller="InvoiceController">
    <div style="overflow: scroll;height: 240px">
      
      
     <table class="table table-hover" id = "pricetable" >
                 <thead style="font-size:10px;">
      <tr>
         <th width="1%">Sr. No</th>
        <th width="7%">Barcode</th>
        <th>Name</th>
        <th width="6%">Unit</th>
        <th width="7%" class="text-right">Qty</th>
        <th width="8%" class="text-right">Rate</th>
        <th width="8%" class="text-right">Amount</th>
        <th width="4%" class="text-right">Disc%</th>
        <th width="5%" class="text-right">Disc.Amt</th>
        <th width="7%" class="text-center">Tax Type</th>
        <th width="7%" class="text-right">Tax</th>
        <th width="6%" class="text-right">Cess</th>
        <th width="10%" class="text-right">Gr.Amt</th>
        <th width="10%" class="text-right">Total</th>
        <th width="1%">Delete</th>

      </tr>
      </thead>
      <tbody>
        <tr ng-repeat="item in invoice.items">
      <td width="1%">{{$index + 1}}</td>
    
      <td class="td-padding" width="7%">
           
          <input type="text" class="form-control table-hight"
          placeholder="Search"  id="barcode{{$index}}" onkeyup="new_itemkey(this.id);" autofocus="true"  ng-model="item.code" name="barcode[]" maxlength="16" ng-model="item.code" onchange="displayrate(event,this.id)"     />
          

      </td>
      <td class="td-padding" width="14%">
         <input type="text" name="saldetid[]" id="saldetid{{$index}}"  style="display: none;"   ng-model="item.saldetid" />
         <input type="text" name="code[]"  style="display: none;"  id="code{{$index}}"     ng-model="item.Code" />
        
            <input type="text" name="srdtid[]" style="display: none;" id="srdtid{{$index}}" ng-model="item.srdtid" />
            <input type="text" name="itemid[]" style="display: none;"  id="itemid{{$index}}" ng-model="item.itemid" />
            <input type="number" name="inclusive[]" id="inclusive{{$index}}" style="display: none;" ng-model="item.inclusive" />
            
        <div style="display: table;" data-tip="[F8]->list Items">
           
        <input type="text" name="name[]" id="name{{$index}}" ng-model="item.name"  class="form-control table-hight" placeholder="Search by Name" onkeyup="itemkey(this.id);" />
         <span class="input-group-addon table-hight">
            <i class="fa fa-search" id="search{{$index}}" onclick="display(this.id)"></i>
          </span>
           </div>
        <input type="text" name="bcode[]" style="display: none;" id="bcode{{$index}}" ng-model="item.bCode" />
        
        <input type="text" name="sgst[]"  style="display: none" id="sgst{{$index}}"     ng-model="item.sgst" />
        <input type="text" name="cgst[]"  id="cgst{{$index}}"   style="display: none"   ng-model="item.cgst" />
        <input type="text" name="sgstamt[]"  id="sgstamt{{$index}}" style="display: none"    ng-model="item.sgstamt" />
        <input type="text" name="cgstamt[]"  id="cgstamt{{$index}}"  style="display: none"    ng-model="item.cgstamt" />
      </td>
      <td class="td-padding" width="6%">
      


<select id="unitmode{{$index}}"  name="unitmode[]" ng-model="item.unitmode" class="form-control txtborder table-hight" s>
                   <?php foreach($unitmode  as $e): ?>
                    <option value=

                    <?= $e['id']; ?> >
                    <?= $e['name']; ?>
                  </option>
                <?php endforeach; ?>
                </select>

        <input type="text" name="mainunit[]" style="display: none;" id="mainunit{{$index}}"     ng-model="item.mainunit" />
      </td>
      <td class="td-padding" width="4%"><input type="number" ng-model="item.qty" id="qty{{$index}}" name="qty[]" style="text-align: right;"  onchange="findtotal(this.id);" class="form-control table-hight"    /></td>

      <td class="td-padding" width="6%"><input type="number" id="enqrate{{$index}}" onblur="findtotal(this.id);" ng-model="item.enqrate" name="enqrate[]" style="text-align: right;" class="form-control table-hight"    /></td>

      <input type="text" id="salerate{{$index}}" name="salerate[]"  style="text-align: right; display: none" ng-model="item.irate" readonly class="form-control table-hight"  />

      <td class="td-padding" width="6%"><input type="number"  name="amount[]" readonly="readonly" id="amount{{$index}}" ng-model="item.amount" class="form-control table-hight" readonly style="background: #cbcaca;text-align: right;"  /></td>
      
      <td class="td-padding" width="4%"><input type="number"  id="disc{{$index}}" name="disc[]" onblur="findtotal(this.id);" ng-model="item.descamt" class="form-control table-hight" style="text-align: right;"    /></td>

      <td class="td-padding" width="5%"><input type="number" ng-model="item.discountamt" id="discamt{{$index}}" name="discamt[]" onblur="disc_calc(this.value,this.id)"    class="form-control table-hight" style="text-align: right;"  /></td>

<td class="td-padding" width="8%">

       <select id="tytax{{$index}}"  name="tytax[]" <?php if($idno) { ?> ng-model="item.taxtyp1" <?php } ?> onchange="findtotal(this.id);" class="form-control txtborder table-hight" >
            <opton value="">--select Tax Type--</opton>
                   <?php foreach($typetax as $t): ?>
                    <!-- <option value=

                    <?= $t['id']; ?>>
                    <?= $t['gcap']; ?>
                  </option> -->

                   <option value="<?php echo $t['gval1']; ?>" ><?php echo $t['gcap']; ?></option>
                <?php endforeach; ?>
                </select>
              </td>


              

      <td class="td-padding" width="7%"><input type="number" ng-model="item.taxable" id="taxable{{$index}}" name="taxable[]"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  /></td>
        <td class="td-padding" width="6%"> <input type="number"   id="cess1{{$index}}" name="cess1[]"  ng-model="item.cess" class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  />



         <input type="number"  ng-model="item.cess" id="cess{{$index}}" name="cess[]"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right; display:none;"  /></td>

      <td class="td-padding" width="10%"><input type="number" ng-model="item.grossamount" id="grossamount{{$index}}" name="grossamount[]" readonly style="background: #cbcaca;text-align: right;"  class="form-control table-hight"  /></td>
      <td class="td-padding" width="9%"><input type="number" name="ptotal[]" ng-model="item.ptotal" id="ptotal{{$index}}" readonly="readonly"  style="text-align: right;background: #cbcaca"  value="0.00" class="form-control table-hight" ng-focus="add()"  onfocusout="runScript(this.id)" /> </td>
      <td class="td-padding" width="2%"><button type="button" class="nor_imgclass close-btn" tabindex="1"  ng-click="remove($index)"><i class="fa fa-times" style="color: #fff;"></i></button></td>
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
     <table class="table" >
      <tr>
        <td width="6%" style="vertical-align: middle;"><label>Enter By </label></td>
        <td width="12%"><select name="employee" class="form form-control table-hight" disabled>
               
                    <option value=<?= $_SESSION['userid']; ?>>
                    <?= $_SESSION['u_name']; ?>
                  </option>
               
              </select></td>
              <td width="9%" class="text-right" style="vertical-align: middle;"><label>Transportation No</label></td>
              <td width="8%" class="text-right td-padding">
                 
                    <input list="transno" name="transno" value="<?php if($idno){ echo $output['transno']; }?>" style="text-transform: uppercase;" class=" form-control form table-hight">
                      <?php
           $bb = $connect->prepare("SELECT DISTINCT transno from `inw`");

$bb->execute();
$bbb = $bb->fetchAll();
?>
  <datalist id="transno">
      <?php foreach($bbb as $b): ?>
    <option value=" <?= $b['transno']; ?>">
     <?php endforeach; ?>
  </datalist></td><td width="6%" style="vertical-align: middle;text-align: right;"><label>Total Qty </label></td>
        <td width="6%" class="text-right td-padding"><input type="text" name="totqty" id="totqty" readonly <?php if($idno == 0) { ?>  value="0.00" <?php } else { ?> value="<?php echo $output['tqty']; ?>" <?php } ?> style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="7%" class="text-right" style="vertical-align: middle;"><label>Total Amount</label> </td>
        <td width="9%" class="text-right td-padding"><input type="text" name="totalamt1" id="totalamt1" readonly align="right" <?php if($idno == 0) { ?>  value="0.00" <?php } else { ?> value="<?php echo $output['tamt'];?>"  <?php } ?> style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="5%" class="text-right"></td>


          <td width="4%" class="text-right" style="vertical-align: middle;"><label>CESS</label></td>
        <td width="5%" class="text-right"><input type="number"   value="<?php if(isset($output['totcess'])) echo $output['totcess']; else echo "0.00";?>"    id="cess_1{{$index}}" name="cess_1"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  /></td>
        <td width="13%" class="text-right" style="vertical-align: middle;">Net Amount</td>
        <td width="10%" class="text-right td-padding"><input type="text" name="netamt1" id="netamt1" <?php if($idno == 0) { ?>  value="0.00" <?php } else { ?> value="<?php echo $output['netamt'];?>"  <?php } ?> style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="1%"></td>
                              
      </tr>
     
     

     
    </table>
  
  </section>
 
</div>


<div class="container-fluid">
  <div class="row" style="padding-bottom:20px;">
    
    <!-- <table width="90%"  style="font-size:11px;padding-right: 10px" align="right">
     <tr>
              <td>
                <label>Sales Man  : &nbsp;</label>
              </td>
              <td>
                <select name="employee" class="form-control txtborder" >
                 <?php foreach($dataemp as $emp): ?>
                    <option value=

                    <?= $emp['emp_id']; ?>>
                    <?= $emp['ename']; ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </td>
            <td>
          <label>Total Amount : &nbsp;</label>
          </td>
          <td style="width: 10%">
          <input type="text" name="totalamt1" id="totalamt1" readonly align="right" value="0.00" style="text-align: right;background: #cbcaca" class=" form-control txtborder" readonly>
          </td>
        
          <td>c
          <label>Total Qty : &nbsp;</label>
          </td>
          <td style="width: 10%">
          <input type="text" name="totqty" id="totqty" readonly value="0.00" style="text-align: right;background: #cbcaca" class=" form-control txtborder" readonly>
          </td>
           <td>
          <label>Net Amount : &nbsp;</label>
          </td>
          <td style="width: 15%">
          <input type="text" name="netamt1" id="netamt1" value="0.00" style="text-align: right;background: #cbcaca" class=" form-control txtborder" readonly>
          </td>
         

          </tr>
          </table> -->
    <div class="col-sm-8" style="margin-top: -6px;">
    <ul class="nav nav-tabs navbar-expand-md" data-toggle="collapse" >
    <li class="active"><a data-toggle="tab" href="#General">Bill Details</a></li>
    <li><a data-toggle="tab" href="#Settings">Card Info</a></li>
    
    </ul>
<div class="tab-content" style="padding-bottom:12px;padding-right: 2px;padding-left:2px;">
  <div id="General" class="tab-pane fade in active" style="padding-top:10px;padding-right: 8px;">
    <div style="overflow-x:unset;">
          <div class="row">
  <div class="col-md-2"><label>GrossTotal : </label></div>
  <div class="col-md-3"><input type="text" name="grosstotal" id="grosstotal" <?php if($idno == 0) { ?>  value="0.00" <?php } else { ?> value="<?php echo $output['tgamt'];?>"  <?php } ?> readonly="readonly" style="text-align: right;width: 60%;background: #cbcaca" class=" form-control" readonly></div>
  <div class="col-md-2"> <label>Other Add : </label></div>
  <div class="col-md-5"><input type="number" name="oaamount" id="oaamount" value="<?php if(isset($output['oaamt'])) echo $output['oaamt']; else echo "0.00";?>" style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 20%;padding: 6px 12px;" onchange="getOtax('oa');">
          <input type="text" name="oadesc" id="oadesc" value="<?php if(isset($output['oadesc'])) echo $output['oadesc']; else echo "";?>" style="padding-top:9px;text-align: left;width: 38%;height: 34px;border-radius:4px;padding: 6px 12px;">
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
           <div class="col-md-3"><input type="number" name="tdamount" id="tdamount" <?php if($idno == 0) { ?>  value="0.00" <?php } else { ?> value="<?php echo $output['tdamt'];?>"  <?php } ?> style="text-align: right;width: 60%;background: #cbcaca" class="form-control txtborder" readonly></div>
           <div class="col-md-2"><label>Other Ded : </label></div>
           <div class="col-md-5"><input type="number" name="odamt" id="odamt" value="<?php if(isset($output['odamt'])) echo $output['odamt']; else echo "0.00";?>"  style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 20%;padding: 6px 12px;" onchange="getOtax('od');">
          <input type="text" name="oddesc" id="oddesc" value="<?php if(isset($output['oddesc'])) echo $output['oddesc']; else echo "";?>" style="padding-top:9px;text-align: left;width: 38%;height: 34px;border-radius:4px;padding: 6px 12px;">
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
           <div class="col-md-3"><input type="number" name="totaltaxable" id="totaltaxable" value="0.00" style="text-align: right;width: 60%;background: #cbcaca" class="form-control txtborder" readonly></div>
           <div class="col-md-2"></div>
           <div class="col-md-3"></div>
         </div>

          <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Discount : </label></div>
           <div class="col-md-3">
            <input type="number" name="discountper" id="discountper" onblur="findtotaldiscountamt()" style="width:20%;padding-top: 9px;text-align: right;height: 34px;padding: 6px 12px;" <?php if($idno == 0) { ?>  value="0.00" <?php } else { ?> value="<?php echo $output['docdiscper'];?>"  <?php } ?> placeholder="%">
            <input type="number" name="totaldiscountamt" id="totaldiscountamt"  onblur="findtotaldiscountpercent()" style="padding-top:9px;width: 78%;text-align: right;height: 34px;padding: 6px 12px;" <?php if($idno == 0) { ?>  value="0.00" <?php } else { ?> value="<?php echo $output['docdiscamt'];?>"  <?php } ?> placeholder="Value">
           </div>
           <div class="col-md-2"><label id="labelamt">Net Amount : </label></div>
           <div class="col-md-4">
            <input type="number" name="netamount" class=" form-control txtborder" id="netamount" <?php if($idno == 0) { ?>  value="0.00" <?php } else { ?> value="<?php echo $output['netamt'];?>"  <?php } ?> style="text-align: right;height: 34px;border-radius:4px;background: #cbcaca" readonly>
           </div>
         </div>

                  <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Remarks : </label></div>
           <div class="col-md-3"><input type="text" name="remarks" value="<?php if($idno){ echo $output['lnotes']; } ?>" id="remarks" class=" form-control" ></div>
           <div class="col-md-2"><label>Sell Terms : </label></div>
           <div class="col-md-4"><input type="text" value="<?php if($idno){ echo $output['pterms']; } ?>" name="sterms" id="sterms" class=" form-control" ></div>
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
          <input type="text" name="cardname" id="cardname" class=" form-control txtborder">
          </td>
          <td>
          <label>Card No : &nbsp;</label>
          </td>
          <td>
          <input type="text" name="cardno" id="cardno" class=" form-control txtborder">
          </td>
          
          
        </tr>
      </tbody>
    </table>
  </div>
  
  
  </div>
  </div>
  <div class="col-sm-4" style="margin-top: -28px;"><br>

 <div class="row">
        <div class="col-md-6 col-sm-6 text-danger h4"><label   class="div-txt" style="color: #C0392B;">Net Amount</label></div>
         <div class="col-md-6 col-sm-6 text-danger h4" ><label  id="label2" class="div-txt" style="text-align: left;"><?php if(isset($output['netamt'])) echo $output['netamt']; else echo "0.00";?></label></div>
       </div>
       <div class="row">
            <div class="col-md-2 col-sm-2">
          <button type="button" class="print-btn" style="width: 100%" id="print" title="Save & Print">
             <i class="fa fa-print" style="margin-top: -9%"></i>&nbsp;
          </button>
          </div>
         <div class="col-md-4 col-sm-4">
          <button type="button" class="btn-green-moon btn-rounded" style="width: 100%" id="save" >
             <i class="fa fa-save"></i>&nbsp;Save 
           </button> 
         </div>
         <div class="col-md-4 col-sm-4">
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

<div style="height:100px;">
<div class="container-fluid">
    </form>
</div>
</div>
                        </div>

                        <div class="tab-pane fade" id="tab2default" style="margin-top: -20px;"> 
                           
<form name="test" autocomplete="off">
                          <div class="row">
                            <div class="col-md-2 col-md-offset-1">From Date<input type="text"  class="form-control" id="dfrom" name="dfrom" value="<?php echo $today; ?>"></div>
                            <div class="col-md-2">To Date<input type="text" name="dto" class="form-control" id="dto" value="<?php echo $today; ?>"></div>
                           <div class="col-md-2">Search By<select id="searchby"  name="searchby" class="form-control">
                            <option value="3">Customer Name</option>
                            <option value="1">Bill Type</option>
                            <option value="2">Invoice No</option>
                            <option value="4">Employee Name</option>
                          </select></div>

                            <div class="col-md-3">Value<input type="text" name="searchby_value"  id="searchby_value" class="form-control"></div>
                            <div class="col-md-2"><br><button type="button" class="btn searchB" onclick="getsid()">Search...<i class="fa fa-search"></i></button></div>
                          </div>
<div id="result">
      
    </div>
                        </div>

     </form>


                      <div class="tab-pane fade" id="tab3default" style="margin-top: -20px;"> 
                              
<form name="test" autocomplete="off">
                          <div class="row">
                             <div class="col-md-2"></div>
                            <div class="col-md-2 col-md-offset-1">From Date<input type="text"  class="form-control" id="d1from" name="d1from" value="<?php echo $today; ?>"></div>

                            <div class="col-md-2">To Date<input type="text" name="d1to" class="form-control" id="d1to" value="<?php echo $today; ?>"></div>
                               <div class="col-md-1"></div>
                            <div class="col-md-1"><br><button type="button" class="btn btn-success" onclick="getsid1()">Search...<i class="fa fa-search"></i></button></div>

                           <div class="col-md-2"><br><button type="button" class="btn btn-success" onclick="insert_into()">Import <i class=" fa fa-file-import"></i></button></div>


                          </div>
<div id="result1">
      
    </div>
                        </div>

     </form>
                    </div>
                </div>
            </div>

        </div>

    </div>
    <!---   Testform-->
<!-- The Modal-->
<div id="osModal" class="modals">

  <!-- Modal content -->
  <div class="modal-contents">
    <span class="close" onclick="closecust();">&times;</span>
    <br>
 <div class="form-group">

           <form name="testform" id="testform" method="post" autocomplete="off">

             <div class="row">
              
                  <div class="col-lg-10">
                  
                    <h4 class="text-center">New Ledger</h4>   </div>
                    <div class="col-sm-2" style="font-weight: 100;">
                        <input type="checkbox"  name="active" checked="">
                        &nbsp;&nbsp;Active</div></div>
        
           <div id="error"></div>
           <div id="error1"></div>
           <div id="error2"></div>
              <div role="tabpanel">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs" role="tablist">
                        <li role="presentation" class="active"><a href="#Personel_Details" aria-controls="Personel_Details" role="tab" data-toggle="tab">Personel Details</a>

                        </li>
                        <li role="presentation"><a href="#Bank_Details" aria-controls="Bank_Details" role="tab" data-toggle="tab">Bank Details</a>

                        </li>
                        <li role="presentation"><a href="#Other_Details" aria-controls="Other_Details" role="tab" data-toggle="tab">Other Details</a>

                        </li>
                    </ul>
                      <div class="tab-content"><br>
<div role="tabpanel" class="tab-pane active" id="Personel_Details">
                   <div class="row">
                      <div class="col-sm-2" style="font-weight: 100;">Ledger</div>
                                 <div class="col-sm-6">
                                  <span style="color:red; font-size: 10px; display: none;" id="display_checkname">Ledger Already Exist</span>
                                      <input type="text" class="form-control" id="newcustname" placeholder="Ledger Name" required="true"
                                 onchange="coderep(this.value);"  onblur="validate_name(this.value)" name="newcustname" style="text-transform: capitalize;"/></div> 
                           

                    <div class="col-sm-1" style="font-weight: 100;">Code</div>
                             <div class="col-sm-3"> <input type="text" class="form-control" placeholder="Code" required="true"  id="newcode" name="newcode" style="text-transform: uppercase;" readonly /></div>
                                </div>
                                 <br>
                            
                               <div class="row">
                                 <div class="col-sm-2" style="font-weight: 100;">
                           A/C Group</div>
                              <div class="col-sm-6">
                            <select name="accgroup" id="accgroup" required="true"   
                     class="form-control" >
                  <option value="21" selected="true">Sundry Debtors</option>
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

                    <div class="col-sm-1" style="font-weight: 100;">Phone</div>
                             <div class="col-sm-3"><input type="text" class="form-control" placeholder="Phone Number"  name="phoneno" onkeypress="return isNumberKey(event)"/></div>
                                
                             </div>
                          <br>
                          
                              <div class="row">
                    <div class="col-sm-2" style="font-weight: 100;">Address</div>
                            <div class="col-sm-10">  <textarea name="newaddress"  class="form-control"  placeholder="Address"  id="newaddress" rows="1"/></textarea></div>

                       </div>
                   
                                 <!-- <th>Area</th>
                                  <td>
                 <a href=""><i class="fa fa-plus" style="float:right; margin-top:-25px; "></i></a></td>
                              </tr>-->
                              <br>
                              <div class="row">
                                 <div class="col-sm-2" style="font-weight: 100;">Country</div>
                                 <div class="col-sm-3">
                                    <select name="country" id="country" 
                     class="form-control"  onchange="sele_state(this.value)">
 <?php
                  $query = "SELECT * FROM genopt WHERE glist = 'country'";
$statement = $connect->prepare($query);
if($statement->execute())
{
  while($row = $statement->fetch(PDO::FETCH_ASSOC))
  { ?>
    <option value="<?php echo $row['gid']; ?>"><?php echo $row['gcap']; ?></option>
  <?php }
}
?>
                  </select>

            </div>
                                <div class="col-sm-1" style="font-weight: 100;">State</div>
                                 <div class="col-sm-3">
                                    <select name="state" id="state" class="form-control"  >
               
 <?php
                  $query = "SELECT * FROM genopt WHERE glist = 'State'";
$statement = $connect->prepare($query);
if($statement->execute())
{
  while($row = $statement->fetch(PDO::FETCH_ASSOC))
  { ?>
    <option value="<?php echo $row['gid']; ?>"><?php echo $row['gcap']; ?></option>
  <?php }
}
?>
                  </select>



                                 </div>
                                   <div class="col-sm-1" style="font-weight: 100;">Pincode</div>
                                 <div class="col-sm-2"> <input type="number" class="form-control" placeholder="Pin Code"  name="pincode" /></div>
                               </div>
                             
                             <br>
<div class="row">
                                <div class="col-sm-2" style="font-weight: 100;">Mobile</div>
                                <div class="col-sm-2"> <input type="text" class="form-control" name="premobileno" id="premobileno" > </div>
                                 <div class="col-sm-4"> 
                                   <input  class="form-control" placeholder=" Mobile Number" 
                             required="true"  name="newmobileno" id="newmobileno" onchange="phonenumber(this.value,'newmobileno');" onkeypress="return isNumberKey(event)" ondrop="return false;"
onpaste="return false;" type="number" required /></div>
                    <div class="col-sm-1" style="font-weight: 100;">Email</div>
                             
                    <div class="col-sm-3"><input type="email" class="form-control" placeholder="Email Address" ng-model="email" name="email"  onblur="checkEmail(this.value)"  />
                                <span style="color:red"></div>
 
                    </div>
                               </div>  <br>
                                   <div role="tabpanel" class="tab-pane" id="Bank_Details">
                               <div class="row">

                 <div class="col-sm-2" style="font-weight: 100;">HSN Code</div>
                             
                    <div class="col-sm-2"><input type="text" class="form-control" placeholder="HSN Code" ng-model="hsncode" name="hsncode" id="hsncode" />
                                </div>
                 <div class="col-sm-2" style="font-weight: 100;">Credit Days</div>
                             
                    <div class="col-sm-2"><input type="number" class="form-control" placeholder="Credit Days" ng-model="creditdays"   step="1"   onkeypress="return isNumberKey(event)" style="text-align:right"/>
                                </div>

   
                    <div class="col-sm-2"> 
                                 
                    <input type="number" class="form-control" placeholder="Interest(%)"  ng-model="interest" name="interest"  ng-max="100"  prevent-typing-greater step="any" /></div>
<div class="col-sm-2">
<input type="number" class="form-control" placeholder="Discount(%)"  ng-model="disc" name="disc"  ng-max="100"  prevent-typing-greater step="any" />

                      
                                </div></div>


 <br>
                               <div class="row">
                    <div class="col-sm-2" style="font-weight: 100;">Bank</div>
                             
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
                    <div class="col-sm-2" style="font-weight: 100;">A/c No.</div>
                             
                    <div class="col-sm-10">
                     <input type="number" class="form-control" placeholder="Account Number"  name="accnumber"  />
                                </div></div><br>
     <div class="row">
                    <div class="col-sm-2" style="font-weight: 100;">Bank Branch</div>
                                 
                    <div class="col-sm-6"><input type="text" class="form-control" placeholder="Bank Branch "  ng-model="branch" name="branch"  />
                                </div>

                    <div class="col-sm-1" style="font-weight: 100;">IFSC Code</div>
                             
                    <div class="col-sm-3"><input   class="form-control text1" placeholder="IFSC Code" ng-model="ifsc" name="ifsc" style="text-transform: uppercase;"  type="text"  onkeypress="return IsAlphaNumeric(event);" ondrop="return false;"
onpaste="return false;" />                       </div></div>
                              </div>  <br>
  <div role="tabpanel" class="tab-pane" id="Other_Details">
   <div class="row">
                    <div class="col-sm-2" style="font-weight: 100;">GST No</div>
                             
                    <div class="col-sm-6"><input type="text" class="form-control" placeholder="GST No" ng-model="gstno" name="gstno" style="text-transform: uppercase;background-color:lightblue;"  />
                                </div>
                    <div class="col-sm-1" style="font-weight: 100;">PAN No</div>
                                 
                    <div class="col-sm-3"><input type="text" class="form-control text1" placeholder="PAN No"  ng-model="panno" name="panno" style="text-transform: uppercase;"    onkeypress="return IsAlphaNumeric(event);" ondrop="return false;"
onpaste="return false;"/>
                                </div></div>
                                 <br>
                  <div class="row">             
   
                    <div class="col-sm-2" style="font-weight: 100;">Reg. No</div>
                                 
                    <div class="col-sm-6"><input type="text" class="form-control" placeholder="Registration No"  ng-model="regno" name="regno" style="text-transform: uppercase;" />
                                </div>
                           
                             
                                  <div class="col-sm-1" style="font-weight: 100;"> Remarks </div>
                           <div class="col-sm-3"><textarea class="form-control"  ng-model="remarks"  name="remarks" placeholder="Remarks" rows="1" /></textarea></div>
                           </div></div>

                       </div>
                   </div>
                 
          <div class="modal-footer">

              <input type="button" name="submit" id="submit" onclick="insertCust()" class="btn btn-info" value="Save" />

              <button type="button" class="btn btn-default" onclick="closecust();" data-dismiss="modal">Close</button>
            </div>
            
            </form>
  </div>

</div>     
</span></div>


  <!-- Modal -->
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog" style="width: 80%; max-height: 700px; overflow: scroll;">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title"></h4> &nbsp;  
              
     <label style="margin-left: 10px; float: left; "> SEARCH</label>   
     <input type="text"  class="live-search1" style="margin-left: 10px; " onkeyup="liveSerch(1)">
     <input type="text"  class="live-search2" style="margin-left: 10px; " onkeyup="liveSerch(2)">
 
      
        </div>
        <div class="modal-body">
 
      </div>

    <br />

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<style type="text/css">
   .swal-button--cancel
   {
    background-color: #e64942 !important;
    color: #fff !important;
   }
   .swal-button--cancel:hover{
    background-color: #b72c26 !important;
   }
   .swal-button--danger{
        background-color: #0e702e;
   }
   .swal-button--danger:hover{
    background-color: #084e1f !important;
   }
</style>

<script language="javascript">

/*window.onload = function(e){ 
$.ajax({
    url: 'checkosajax.php',
    type: 'post',
    success: function(response){ 
//alert(response);
if(response==0){

// Get the modal
var modal = document.getElementById('osModal');

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks the button, open the modal 

modal.style.display = "block";

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}

span.onclick = function() {
  modal.style.display = "none";
}

}
    }
  });

    
}
function insertos(){
  var openingbalance = document.getElementById('openingbalance').value;
  //alert(openingbalance);
  $.ajax({
    url: 'insertos.php',
    type: 'post',
    data:{'op':openingbalance, 'action':'insertos'},
    success: function(response){
      //alert(response);
    }
  });
}

 function cls() {
 
   window.close();
 }
*/
function sprint(id){
/*if(confirm("Is it Slip Format?"))
    {*/
        window.location.reload();
        printWindow = window.open('/print/print_outward.php?id='+id, '_blank');
        printWindow.print(); 
        //printWindow.close();
   /* }
else{
window.open('/testinvoice/print_sale.php?id='+id, '_blank');
}*/
}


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

 function getsid1()
 {
   var ddfrom = document.getElementById('d1from').value;
   var ddto =  document.getElementById('d1to').value;
   $.ajax({
    url: 'sales_invoiceajax.php',
    type: 'post',
    data: {ddfrom: ddfrom , ddto: ddto},
    success: function(response){
$('#result1').html(response);
     
    }
  });
   
 }

 function insert_into()
 {


          var employee = new Array();
           var ddfrom = document.getElementById('d1from').value;
   var ddto =  document.getElementById('d1to').value;
   var num=0;

    $("#mytable TBODY TR").each(function () {
              var employee = {};
            
            var row = $(this);
            var check = "check1"+num;
            var date = "date" + num;
           var type1 = "type" + num;
            employee.check=   document.getElementById(check).checked;
             employee.date = document.getElementById(date).value;
              employee.type1 = document.getElementById(type1).value;
          
          if(employee.check== true)
          {
          var flag=1;

           $.ajax({

           url:'sales_insert.php',

           method:"POST",

            data:{'date': employee.date,'docno': employee.type1},

           success:function(data){  
            console.log(data);
              if(data==2)
            {
              alert("Successfully Inserted")
            }
            else
             {
             swal({
                          title: "Are you sure?",
                          text: "Do you want to Update ",
                          icon: "warning",
                          buttons: true,
                          dangerMode: true,
                      })
                        .then((willDelete) => {
                          if (willDelete) 
                          {
                            flag=1;
                             $.ajax({
                                  url: 'update_ajax.php',
                                  type: 'post',
                                  data: {'flag': flag,'docno':employee.type1},
                                  success: function(data){
                                   alert("Successfully Updated");
                               
                             //  alert(data);
                             // $('#result1').html(data);
                                   
                                  }
                                });
                            
                          } 
                          else 
                          {
                            flag=0; 
                          }
                                  

                });

            }
           }

          })
         

   }
        num++;



          });

 }
// Item Name Search Button Pressed
       function display(id)
      {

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
      
function dispcode(id)
{
var value = $("#"+id).val();
   $.ajax({
    url: 'sendajaxcode.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
var obj = JSON.parse(response);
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

grandtotalamt(idx);
console.log(obj);
console.log(obj['code']);

    }

  });
    
 }



 function percentcalctax(id1,value)
  {
    
   //alert(value);
    var num = id1.match(/\d+/g);
      var idx = num[0];
     
      
    grossamount = document.getElementById("grossamount"+idx).value;
    taxable = parseFloat(grossamount*value) / 100;
   
     document.getElementById("taxable"+idx).value= taxable.toFixed(2);
     

document.getElementById("ptotal"+idx).value = (parseFloat(taxable)+parseFloat(grossamount)).toFixed(2);
grandtotalamt(idx);
}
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
                //alert(response);
                var obj = JSON.parse(response);
                if( obj['srate'] <= 1 ) 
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

                    if( obj['slastrate'] != '0.00') 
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
                 document.getElementById("tytax"+obj['barid'] ).value =obj['taxrate'] ; 

                document.getElementById("amount"+obj['barid'] ).value = srate.toFixed(2); 

              }
              else
              {


                document.getElementById("amount"+obj['barid'] ).value = obj['srate']; 
                document.getElementById("grossamount"+obj['barid'] ).value = obj['srate'];
                document.getElementById("ptotal"+obj['barid'] ).value =obj['srate']; ; 
                document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;
                 document.getElementById("tytax"+obj['barid'] ).value =0 ; 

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


               document.getElementById("taxable"+obj['barid'] ).value = parseFloat(taxableamt).toFixed(2) ;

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



function runScript(id1) {
        //See notes about 'which' and 'key'
        var num = id1.match(/\d+/g);
        var idx = num[0];
        var idx = parseFloat(idx) + 1;
        $("#barcode"+idx).focus();
      }


function runScript1(e,id) {
    var value = $("#"+id).val();
   if(e.keyCode == 32)
  // var value = this.value;
  {
   $.ajax({
    url: 'ajaxfile.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
      // Add response in Modal body
      $('.modal-body').html(response);

      // Display Modal
      $('#myModal').modal('show'); 
      $('input').removeAttr('onFocus');
      $('input[type="search"]').attr('id','searchdb');
      $('#searchdb').focus();
    }
  });
  } 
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
                                    $('.live-search');

                                    $('.customer-search').hide();
                                     $('.live-search2').hide();
                                    $('#datatablevend_filter label').hide();
                                    $('.live-search1').val(value);

                                    $('.live-search1').focus();
                              })
                          }
                    });
      }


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
           var barid = $("#barcode").val();
           
           $.ajax({
                      url: '../config/ajaxfile.php',

                      type: 'post',

                      data: {userid: value , barid : barid},

                      success: function(response)
                      { 
                            $('.modal-body').html(response);
                             $('#example_filter label').hide();
                            $('.product-search').hide();
                      }
          });
         }
      }

function dispcust(custname)
{
    var custname=document.getElementById("custname").value;//alert(custname);
    if(custname!=''){
   
   $.ajax({
    url: '../config/venddetails.php',
    type: 'post',
    data: {userid: custname },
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
    success: function(data){ //alert(data);
     var modal = document.getElementById('osModal');
     modal.style.display = "none";
     var obj = JSON.parse(data);
     document.getElementById("custname").value=obj['name'];
     document.getElementById("acid").value=obj['id'];
     document.getElementById("contactno").value=obj['phone'];
     document.getElementById("address").value=obj['address'];
     
        }
    });
}
else{
    alert("Fill values");
}
}
var spans = document.getElementsByClassName("close")[0];
// When the user clicks on <span> (x), close the modal
spans.onclick = function() {
    var modal = document.getElementById('osModal');
  modal.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
    var modal = document.getElementById('osModal');
  if (event.target == modal) {
    modal.style.display = "none";
  }
}

function closecust(){
    var modal = document.getElementById('osModal');
  modal.style.display = "none";
  document.getElementById("custname").value = "CASH SALE";
  document.getElementById("acid").value = "185";
}



function findtax(value,id1){
  var r = confirm("update rate?");
  if(r==true){
    update=1;
  }
  if(r==false){
    update=0;
  }
  var num = id1.match(/\d+/g);
  var idx = num[0];
  var itid=document.getElementById("itemid"+idx).value;
  $.ajax({
    url: 'getTaxrate.php',
    type: 'POST',
    data: {id: idx , value: value, itid: itid, update: update },
    success: function(response){ //alert(response);
      document.getElementById("salerate"+idx).value=response;
      findtotal(value,id1,'0');
    }
  });
}
function getOtax(type){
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
  if(value>0){
    $.ajax({
      url: '../config/getTaxrate.php',
      type: 'POST',
      data: {id: id , value: value, type: type, prevalue : value},
      success: function(response){ 
       //alert(response);
       if(type=='oa'){
          document.getElementById("oaamount").value=response;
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

function findtotal(idx) {
var state=document.getElementById("lstat").value;
var gst_no=document.getElementById("gst_no").value;
  var amount=0,grsamt=0,taxable=0,netamt=0,cess1=0;
            var num = idx.match(/\d+/g);
     var ids = num[0];
var qty=document.getElementById("qty"+ids).value;
var enqrate=document.getElementById("enqrate"+ids).value;
var disc=document.getElementById("disc"+ids).value;
amount= qty*enqrate;
document.getElementById("amount"+ids).value=amount.toFixed(2);
var taxtype = document.getElementById("taxtype").value;
if(disc!=0)
{
  var discountamt = (amount * disc) /100 ;
  document.getElementById("discamt"+ids).value=discountamt.toFixed(2);
}
var discamt=document.getElementById("discamt"+ids).value;
var tytax=document.getElementById("tytax"+ids).value;
 grsamt = amount - discamt;
   document.getElementById("grossamount"+ids).value=grsamt.toFixed(2);
   if(taxtype=='43')
   {
    var taxable = 0;
  }
  else
  {
    taxable= (grsamt*tytax)/100;
  }
document.getElementById("taxable"+ids).value=taxable.toFixed(2);

if(state!=13 || state=="")
{
  cess1=0;
  document.getElementById("cess1"+ids).value=cess1.toFixed(2);
  netamt=grsamt+taxable+cess1;
document.getElementById("ptotal"+ids).value=netamt.toFixed(2);
grandtotalamt();
}
else if(state==13 && gst_no!=0)
{
  cess1=0;
  document.getElementById("cess1"+ids).value=cess1.toFixed(2);
  netamt=grsamt+taxable+cess1;
document.getElementById("ptotal"+ids).value=netamt.toFixed(2);
grandtotalamt();
}
else
{
if(taxtype='556')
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
 }
function finddiscount(value,id1)
{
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
var taxtype1 =  document.getElementById("tytax"+idx).value;
if(taxtype1=="? undefined:undefined ?")
{
taxtype1=0;
}

if(document.getElementById("inclusive"+idx ).value==0)
  {
    //var taxamt = parseFloat((grossamt) * igstrate ) / 100 ;
    var taxable =(parseFloat( document.getElementById("grossamount"+idx ).value) * taxtype1) / 100 ;
  }    document.getElementById("taxable"+idx ).value = taxable.toFixed(2);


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
  grandtotalamt(idx);
}
else{
 document.getElementById("discamt"+idx ).value =0.00;
 document.getElementById("disc"+idx ).value =0.00;
}
}
function finddiscountpercent(value,id1)
{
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
     var taxtype1 =  document.getElementById("tytax"+idx).value;

     if(taxtype1=="? undefined:undefined ?")
{
taxtype1=0;
}

if(document.getElementById("inclusive"+idx ).value==0)
  {
    //var taxamt = parseFloat((grossamt) * igstrate ) / 100 ;
    var taxable =(parseFloat( document.getElementById("grossamount"+idx ).value) * taxtype1) / 100 ;
  }
      else{
        var taxable =0.00;
      }
      //var taxable =(parseFloat( document.getElementById("grossamount"+idx ).value) * igst) / 100 ;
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
    grandtotalamt(idx);
  }
}
else{
 document.getElementById("discamt"+idx ).value =0.00;
 document.getElementById("disc"+idx ).value =0.00;
}
}
function findtotalbyqty(value,id1)
{
 var num = id1.match(/\d+/g);
 var idx = num[0];
 var qty =  document.getElementById("mrp"+idx).value;
 document.getElementById("ptotal"+idx ).value = qty *  value ;
grandtotalamt(idx);
}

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
document.getElementById("netamt1").value =roundnet1.toFixed(2);
document.getElementById("netamount").value =Math.round(gtot);
$('#label2').text(gtot.toFixed(2));
document.getElementById("grosstotal").value = grtot.toFixed(2);

document.getElementById("totqty").value =qtot.toFixed(3);
findtotaldiscountamt();
addoaamount();
decreaseamt();

}

function addoaamount()
{
var addamt =parseFloat( document.getElementById("oaamount").value) ;
var totamt = parseFloat(document.getElementById("netamt1").value);
var disc = parseFloat(document.getElementById("totaldiscountamt").value);


var additionamt = parseFloat(addamt) + parseFloat(totamt)-parseFloat(disc) ;
// alert(totamt);
// alert(addamt);
document.getElementById("netamount").value = Math.round(additionamt);
// alert(additionamt);
var roundnet1 = Math.round(additionamt);
$('#label2').text(roundnet1.toFixed(2));

}

function receivedamt()
{
var netamount = parseFloat( document.getElementById("netamount").value) ;
var recamt = parseFloat( document.getElementById("rcvamt").value) ;
var balamt = parseFloat(netamount) - parseFloat(recamt) ;
$('#label1').text(balamt.toFixed(2));
}
function decreaseamt()
{
 
 var decreaseamt = parseFloat( document.getElementById("odamt").value) ;
var totamt = parseFloat(document.getElementById("netamount").value);


var decreaseamt1 = parseFloat(totamt) - parseFloat(decreaseamt);

document.getElementById("netamount").value = Math.round(decreaseamt1);

var roundnet1 = Math.round(decreaseamt1);
$('#label2').text(roundnet1.toFixed(2));
}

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
document.getElementById("totalamt1").value = totamt1.toFixed(2);

var minusvalue = gtot - damt ;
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

document.getElementById("netamount").value = Math.round(netamtfinal);
var roundnet1 = Math.round(netamtfinal);
$('#label2').text(roundnet1.toFixed(2));
//addoaamount();
}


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

document.getElementById("netamount").value = Math.round(netamtfinal);
var roundnet1 = Math.round(netamtfinal);
$('#label2').text(roundnet1.toFixed(2));



}


$(document).on('keyup', 'input', function(e) {
 if(e.keyCode == 13 && e.target.type        !== 'submit') {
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
    //alert("code"+ obj['code'] );
    document.getElementById("qty"+obj['barid'] ).value =1;
    document.getElementById("disc"+obj['barid']).value = 0.00;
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
       document.getElementById("tytax"+obj['barid'] ).value =0 ; 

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



 $(document).on('click', '#datatablevend', function(){ 
         
         var tbl = document.getElementById("datatablevend");
     
   for (var i = 0; i < tbl.rows.length; i++) {
         tbl.rows[i].onclick = function () { 
          
     var person = this.innerHTML;
    var rex = /(<([^>]+)>)/ig;
     var rex1 = person.replace(rex , " ");

str = rex1.replace(/\s{2,}/g,' ');
string = str .split(" ");
//alert(string[1]);

 $.ajax({
    url: '../config/venddisplayfile.php',
    type: 'post',
    data: {userid: string[1] },
    success: function(response){ 
var obj = JSON.parse(response);
console.log(obj);
if(typeof(obj['id']) != 'undefined' )
 {
 document.getElementById("acid").value = obj['id'] ;
}

if(typeof(obj['name']) != 'undefined' )
 {
 document.getElementById("custname").value = obj['name'] ;
}
if(typeof(obj['gst_no']) != 'undefined' )
 {
 document.getElementById("gst_no").value = obj['gst_no'] ;
}

if(typeof(obj['lstate']) != 'undefined' )
 {
 document.getElementById("lstat").value = obj['lstate'];
}


 if(obj['lstate']==13)
 {
   if(obj['gst_no']==0)
   {
   document.getElementById("gst_no_label").style.display = "none";
   document.getElementById("gst_no").style.display = "none";
   document.getElementById("taxtype"). selectedIndex = "4";
   document.getElementById("label_igst").style.display = "none";
   document.getElementById("totaltaxable").style.display = "none";
   document.getElementById("label_cgst").style.display = "block";
  document.getElementById("totalcgst").style.display = "block";
   document.getElementById("label_sgst").style.display = "block";
  document.getElementById("totalsgst").style.display = "block";
  document.getElementById("label_cess_1").style.display = "block";
   document.getElementById("cess_1").style.display = "block";
 }
 else
 {
   document.getElementById("gst_no_label").style.display = "block";
   document.getElementById("gst_no").style.display = "block";
 document.getElementById("taxtype"). selectedIndex = "0";
 document.getElementById("label_igst").style.display = "none";
   document.getElementById("totaltaxable").style.display = "none";
   document.getElementById("label_cess_1").style.display = "none";
   document.getElementById("cess_1").style.display = "none";
   document.getElementById("label_cgst").style.display = "block";
  document.getElementById("totalcgst").style.display = "block";
   document.getElementById("label_sgst").style.display = "block";
  document.getElementById("totalsgst").style.display = "block";
 }
}

 else
 {
  document.getElementById("label_cess_1").style.display = "none";
  document.getElementById("cess_1").style.display = "none";
  document.getElementById("taxtype"). selectedIndex = "0";
   document.getElementById("label_cgst").style.display = "none";
  document.getElementById("totalcgst").style.display = "none";
   document.getElementById("label_sgst").style.display = "none";
  document.getElementById("totalsgst").style.display = "none";
   if(obj['gst_no']==0)
   {
   document.getElementById("gst_no_label").style.display = "none";
   document.getElementById("gst_no").style.display = "none";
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

$(document).ready( function() {
    var now = new Date();
    var today = now.getDate()  + '/' + (now.getMonth() + 1) + '/' + now.getFullYear();
document.getElementById("datePicker").value =today;
    $('#datePicker').val(today);
})

function custpopdis()
{
   venddisplay();
}
$(document).on('keyup', function(e) {
    //alert( e.keyCode) ;
    if(e.keyCode==115){
        var id=document.getElementById("invoiceno").value;
        net = document.getElementById("netamt1").value;
      
            saveinv();
       
       
      
       
    }
    if(e.keyCode==113){
        var id=document.getElementById("invoiceno").value;
        net = document.getElementById("netamt1").value;
        
         saveinvs();
       
         
        
    }
});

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
     // alert(data);
    var obj = JSON.parse(data);
var pid=obj['id'];
if(pid != 0 )
{
        printWindow=window.open('../print/print_outward.php?id='+pid, '_blank');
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

var id=document.getElementById("invoiceno").value;
//alert(id);
 $.ajax({
    url: 'insert.php',
    type: 'POST',
    // data: {email: name,custname:custname},
    data:$("#f1").serialize(),
    success: function(data){
    console.log(data);  
    var obj = JSON.parse(data);
    var invoiceno=obj['invoiceno'];
     var ids=obj['id'];
    if(ids && invoiceno)
    {
      
     alert("Outward No: "+invoiceno+" Sucessfully Saved" );
     window.location.href="index.php";

    }
    else
    {
      alert("Sucessfully Updated");
       window.location.href="index.php";


  }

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

    $code = $items1[$i]['icode'] ;
    if(isset($_GET['f'])){
        $saldetidv = $items1[$i]['id'];
        $srdtid=$items1[$i]['id'];
    }
    else{
        $saldetidv =  $items1[$i]['id'];
        $srdtid=$items1[$i]['id'];
    }
    $qty = $items1[$i]['qty'];
    $fqty = $items1[$i]['qty'];
    $uomid =  $items1[$i]['uomid'];
    
    $amt=  $items1[$i]['amt'];
    $rate1 = $items1[$i]['amt'];
    $discper = $items1[$i]['discper'];
    $discountamt = $items1[$i]['discamt'];
    $tottax = $items1[$i]['tottax'];
    // if(isset($_GET['f'])){
    //     $srdtid = $items1[$i]['id'] ;
    // }
    // else{
    //     $srdtid='0';
    // }
    $cess = $items1[$i]['cess'] ;

    $tamt= $items1[$i]['tamt'];
    $enqrate = $items1[$i]['irate'];
    $ptotal = $items1[$i]['netamt'];
    $sgstamtvalue = $items1[$i]['sgstamt'];
    $cgstamtvalue = $items1[$i]['cgstamt'];

     $taxtyp = $items1[$i]['taxtype'];


    $tqty=$tqty+$fqty;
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
      code: '<?php echo $Code; ?>',
      Code: '<?php echo $code; ?>',
      saldetid :  <?php echo $saldetidv; ?>,
      name: '<?php echo $name; ?>',
      unitmode: '<?php echo $uomid; ?>',
      fqty : <?php echo $fqty; ?>,
      srdtid : <?php echo $srdtid; ?>,
      qty:<?php echo $qty; ?>,
      tqty : <?php echo $tqty; ?>,
      irate : <?php echo $rate1; ?>,
      sgst : <?php echo $sgstper; ?>,
      cgst : <?php echo $cgstper; ?>,   
      sgstamt : <?php echo $sgstamtvalue; ?>,
      cgstamt : <?php echo $cgstamtvalue; ?>,
      bCode:'<?php echo $barcode; ?>',
      barcode:'<?php echo $barcode; ?>',
      amount : <?php echo $amt; ?>,
      descamt: <?php echo $discper; ?>,
      discountamt:<?php echo $discountamt; ?>,
      taxable:<?php echo $tottax; ?>,
      grossamount:<?php echo $tamt; ?>,
       itemid:<?php echo $itemid; ?>,
      mainunit:<?php echo $uomid; ?>,
      ptotal: <?php echo $ptotal; ?>,
      enqrate: <?php echo $enqrate; ?>,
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
  // $scope.invoice.items.splice($index, 1);
    window.alert("Selected Value: "  );
}
      $scope.loadEditForm = function () {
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

//      $scope.delete_row=function(val){
//       var srdtid=document.getElementById("srdtid"+val).value;
     
//         $.ajax({
//     url: 'deleinv.php',
//     type: 'post',
//     data: {srdtid: srdtid},
//     success: function(response){ 
//      alert(response);
//         // if(response==1){
//         //     alert("Record Deleted Successfully");
//         //     //getsid();
//         // }

//         // window.location.reload();
   
        
// }
// });


//     };






// <!--end-->
   

  
  
  $scope.add = function(){
  
   var newItemNo = $scope.invoice.items.length+1;
 
  
 // $scope.choices.push({'id' : 'choice' + newItemNo, 'name' : 'choice' + newItemNo});
  
    $scope.invoice.items.push({
        barcode:'',
      name: '',
      description: '',
      qty: 1,
      price: 0,
      ptotal : 0.00
    });
  },
  
  $scope.onEnterKeyPress = function (event) {
        if (event.charCode == 13) //if enter is hot then call ValidateInputvalue().
        alert("text");
            $scope.add();
}
$scope.remove = function(index){
 var saldetid = document.getElementById("saldetid"+index).value;
if(saldetid=='')
{
$scope.invoice.items.splice(index, 1);

}
else
{
  var r = confirm("Are you sure want to remove this Item?");
    if (r == true) {
     $.ajax({
    url: 'delete.php',
    type: 'post',
    data: {saldetid: saldetid},
    success: function(response){ 
        if(response==1){
            alert("Item Removed Successfully");
}       
}
});
$scope.invoice.items.splice(index, 1);
granddecreaseamt(index);
}
}
  },
  
      // REMOVE SELECTED ROW(s) FROM TABLE.
   
    $scope.total = function(){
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


  $("#d1from").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
  $("#d1to").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });





  $("#currentdate").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });
    $("#docdate").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });


});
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

/*$(document).ready(function () {
   
setTimeout($('barcode0').focus(),3000);
});*/
$(document).ready(function () {
    $('input').removeAttr('onFocus');
  $('#barcode0').focus();
});

</script>
