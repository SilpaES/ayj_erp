<?php
include('../config/database_connection.php');
session_start();
if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {
    ?><script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
   //header('Location:../login.php');
   exit;
}

?>
<?php

$branch=$_SESSION['branch'];
$role_id=$_SESSION['role_id'];
if( $role_id == 1)
{
    $branch= $_SESSION['selbranch'];
}
else
{
    $branch=$_SESSION['branch'];
}
include('../config/database_connection.php');
include('../config/functions.php');
if(isset($_GET['id'])&&!isset($_GET['f'])){
$idno=$_GET['id'];
$_SESSION['billno'] = $idno;
$output = array();
$items= array();
$sql= "SELECT * FROM quot WHERE id=$idno AND brid='".$branch."'"; 

$xquery = $connect->query($sql);
$xquery->execute();
while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
{
$output= $xrow;
}
$qr = "SELECT * FROM quotdet where pid = '".$idno."' AND brid='".$branch."'";
//echo $qr;
$smtx1 = $connect->prepare($qr);
$smtx1->execute();
$items1= $smtx1->fetchAll();
$itemscount = count($items1);

$sqlfqty="SELECT tqty FROM quot where id='".$idno."' AND brid='".$branch."' ORDER BY id DESC";
//echo $sqlfqty;
//die();

$statementfqty = $connect->prepare($sqlfqty);

if($statementfqty->execute())
{
    $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
}
if($itemscount<=0) {
    ?><script type='text/javascript'> alert('Item does not exist!');
    window.location.replace("index.php");
    </script>
    <?php
   
   exit;
}
//echo $itemscount;
}
if(isset($_GET['id'])&&isset($_GET['f'])){
$idno=$_GET['id'];
$_SESSION['billno'] = $idno;
$output = array();
$items= array();
$sql= "SELECT * FROM dpo WHERE id=$idno";
//echo $sql;      
$xquery = $connect->query($sql);
$xquery->execute();
  while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
  {
    $output= $xrow;
  }
$qr = "SELECT * FROM dpodet WHERE pid = $idno AND brid='".$branch."' ORDER BY id ASC";
//echo $qr;
$smtx1 = $connect->prepare($qr);
$smtx1->execute();
$items1= $smtx1->fetchAll();
$itemscount = count($items1);


$sqlfqty="SELECT tqty FROM dpo where id='".$idno."' AND brid='".$branch."' ORDER BY id DESC";
//echo $sqlfqty;
//die();

$statementfqty = $connect->prepare($sqlfqty);

if($statementfqty->execute())
{
    $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
}
if($itemscount<=0) {
    ?><script type='text/javascript'> alert('Item does not exist!');
    window.location.replace("index.php");
    </script>
    <?php
   
   exit;
}

}
//echo $itemscount;
?>
<head>
  <title>D.P.O</title>
 <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
<script src="https://code.jquery.com/jquery-3.4.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>
<link rel="stylesheet" href="bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="custom-style.css"> 
<!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">-->
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
  
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
   
    
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
   
  <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <script type="text/javascript" src="../config/functionality.js"></script>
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
    $page_id=7;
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

#fileview {
  background-color: #279e88;
  color: white;
  padding: 1em 1.5em;
  position: relative;
  text-decoration: none;
  text-transform: uppercase;
  top: 10px;
}

#fileview:hover {
  background-color: #0a7d68;
  cursor: pointer;
}


</style>
<style>

/* The Modal (background) */
.modals {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: 50px; /* Location of the box */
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
  min-height: 35%;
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
#error,#error1,#error2{
    color:red;
    font-size:11px;
    text-align:center;
    width:100%;
}

</style>

<?php 



$date = date("Y/m/d");


$smt = $connect->prepare('select emp_id, ename from emp WHERE deptid=17' );
$smt->execute();
$dataemp = $smt->fetchAll();

$smt = $connect->prepare("select id , gcap from  genopt where glist='Etype'");
$smt->execute();
$etype = $smt->fetchAll();

$smt = $connect->prepare("select id , gcap from  genopt where glist='PAYMODE'");
$smt->execute();
$paymode = $smt->fetchAll();

$smt = $connect->prepare("select id , gcap , gval1 from  genopt where glist='taxtype'");
$smt->execute();
$typetax = $smt->fetchAll();

$smt = $connect->prepare("select id, gid, gcap from  genopt where glist='ORDTYPE'");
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
$taxrate = $taxvalue[0]['gval1'];

$smt = $connect->prepare("SELECT dpono from `branchfinsrno` where brid='$branch' AND finid='".$_SESSION['finid']."'");
$smt->execute();
$invl = $smt->fetchAll();

$smt = $connect->prepare("SELECT CONCAT(year(from_date),'-',right(year(to_date),2)) as eno from fin_yr where id='".$_SESSION['finid']."'");
$smt->execute();
$inv_finyr = $smt->fetchAll();

?>
<!--<form>-->
<!--firstheadertable-->

</head>
<body style="font-size: 11px;font-weight: bold;"  >
  
 <form id="f1" enctype="multipart/form-data" autocomplete="off">
<div class="row">
      <div class="col-md-12">
            <div class="panel with-nav-tabs panel-default">
                <div class="panel-heading">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#tab1default" data-toggle="tab" style=" font-style: bold; font-size: 110%; "  class="tabs"> New</a></li> 
                            <li><a href="#tab2default" data-toggle="tab" style="font-style: bold; font-size: 110%; " class="tabs">List</a></li> 
                            <span style="padding-left: 33%; font-size: 20px; text-align: right;">D.Purchase Order</span>
                            <span style="padding-left:33%;">
                            <?php

                            include("../header.php");
                            include("../config/sidenavbar.php");
                            ?></span>


                        </ul>
                </div>
                <div class="panel-body" style="margin-top: -11px">
                    <div class="tab-content">
                         
                        <div class="tab-pane fade in active" id="tab1default">
      
         <div class="row" style="margin-left: -20px " >
            <div class="col-md-2">
                <div class="row">
                  <div class="col-md-5"><label class="div-txt">Tax&nbsp; :</label></div>
                  <div class="col-md-7"><select id="taxtype"  name="taxtype" class="form-control txtborder">
                       <?php foreach($etype as $e): ?>
                        <option <?php if(isset($output['etype'])&&$output['etype']==$e['id']){?> selected="selected" <?php } ?>  value=
    
                        <?= $e['id']; ?>>
                        <?= $e['gcap']; ?>
                      </option>
                    <?php endforeach; ?>
                    </select></div>
                </div>
            </div>
           <div class="col-md-3">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Entry No. :</label></div>
              <div class="col-md-6">
                
     <input type="text" name="invoiceno" id="invoiceno" readonly
              value="<?php if(isset($output['entno'])&&$_GET['f']){ echo $output['entno'];}else{ echo ++$invl[0]['dpono']; }?>" align="right" class=" form-control txtborder" style="display: none">
            <input type="text" name="invoiceno1" id="invoiceno1" readonly
              value="<?php if(isset($output['entno'])&&$_GET['f']){ echo $output['entno'];}else{ echo $inv_finyr[0]['eno']."/".$invl[0]['dpono']; }?>" align="right" class=" form-control txtborder" style="margin-left: -18px;width:120%;text-align: center;" >

              </div>
            </div>
             <input type="text"  class="form-control" id="idnoo" name="idnoo" value="<?php echo $idno; ?>" style="margin-left: -18px;width:120%;text-align: center;display:none;" >
            
            </div>
            <?php
          //  print_r($output);
            //echo $output['acid'];
            if(isset($output['acid'])){
             $id=$output['acid'];
            $select_cust="SELECT lid,name,phoneno,lstate,GSTno FROM `accledger` where lid=$id";
           // echo $select_cust;
            //exit;
            $xquery = $connect->query($select_cust);
            $xquery->execute();
            while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
              {
                     $output1= $xrow;
                     $val=$output1['name'];
                    
              }
            
            }
            ?>
            <div class="col-md-1"><label class="div-txt">Customer:</label></div>
            <div class="col-md-3" data-tip="[F8]-> list Customers">
                <input type="text" name="custname" id="custname" value="<?php if(isset($output1['name'])) echo $val; ?>" style="padding-top:12px;width: 80%;text-align: center;padding: 6px 12px; text-transform: capitalize;" autofocus="true">


                      <input type="text" name="acid" id="acid" style="display: none;" value="<?php if(isset($output1['lid'])) { echo $output1['lid']; } else { echo ""; } ?>"  >



                    <input type="text" name="lstat"  style="display: none;"  id="lstat"  value="<?php if($output1['lstate'] || $output1['lstate']=="") { echo $output1['lstate']; } else { echo "13"; }  ?>"  >

                    <input type="hidden" name="pid" id="pid"  value="<?php if(isset($idno))echo $idno ?>"  >
                    <input type="hidden" name="confrm" id="confrm">
                
                    <div class="button button2 search-btn" id="custpopkey" onclick="venddisplay()" style="width: 9%;background-color: transparent;border: none;">
                  <i class="fa fa-search-plus" aria-hidden="true"></i>
                </div>
                  <div class="button button2 plus-btn" id="custpopkey" id="plus_button" onclick="custmerinsert()" style="width: 9%;background-color: transparent;border: none; margin-left: 0px;">
                 <label><i class="fa fa-plus" id="plus_button" style="color: #111 ; "></i></label></div>

                <div id="overLay"></div>
                <div class="popupBox" id="xPopup"></div>
           </div>
           <div class="col-md-3">
            <div class="row">
                 <div class="col-md-3"><label class="div-txt" id="gst_no_label">GST No : </label></div>
           <div class="col-md-9">
              <input type="text" name="gst_no"  id="gst_no" class="form-control txtborder" readonly="true" style="font-size: 14px; font-weight: bold;"  value="<?php if($output1['GSTno']) { echo $output1['GSTno']; } ?>">
            </div></div>
           </div>
           </div>
<div class="row" style="margin-left: -20px">
    <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Qtn No. : </label></div>
              <div class="col-md-7">
                  <select name="qtnid" id="qtnid" class=" form-control txtborder" onchange="Quotation(this.value);">
                   <option value="">Select</option>
               <?php
              $sqlc="SELECT DISTINCT id,entno,l.name as customer FROM `quot` LEFT JOIN accledger l ON quot.acid=l.lid where brid=$branch  AND quot_enttype=2 ORDER BY id DESC";
                $statementc = $connect->query($sqlc);
                $statementc->execute();
                while($rowc=$statementc->fetch(PDO::FETCH_ASSOC))
                {
                        ?> 
                        <option
                        <?php if(isset($output['qtnid'])&&$output['qtnid']==$rowc['id']){ ?> selected="selected" <?php }
                        
                        ?><?php if(isset($_GET['id'])&&$output['id']==$rowc['id']){ ?> selected="selected" <?php }
                        
                        ?>
                        value="<?php echo $rowc['id']; ?>" >
                       <?php echo $rowc['entno']." ".substr($rowc['customer'],0,10); ?></option>
                        <?php
                }
                ?>
                </select></div>
            </div>
            <div id="ddd"></div>
             
           </div>
           <div class="col-md-3">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Doc No./ Date  : </label></div>
              <div class="col-md-3"><input type="text" name="docno" id="docno" value="<?php if(isset($output['docno'])) echo $output['docno']?>" class="form-control txtborder" style="margin-left: -18px;width:120%;text-align: center;" ></div>
            
              <div class="col-md-3"><?php 

              $month = date('m');
              $day = date('d');
              $year = date('Y');
              $today = $day . '-' . $month . '-' . $year;
              $due_date= date('Y-m-d', strtotime($today. ' + 30 days'));
              ?>
<input type="text"  class="form-control" id="currentdate" name="currentdate" value="<?php echo $today; ?>" style="margin-left: -33px;width:180%;text-align: center;" >
           </div>
           
            
             
           </div>      
          </div>
         
           <div class="col-md-1"><label class="div-txt">Address : </label></div>
           <div class="col-md-3"><textarea  rows="1" cols="40"  name="address" id="address" class="form-control txtborder" style="resize: none;"><?php if(isset($output['acadd'])) echo $output['acadd']?></textarea></div>
           
           <div class="col-md-3">
            <div class="row">
                 <div class="col-md-3"><label class="div-txt">Tel No : </label></div>
           <div class="col-md-9"><input type="text" name="contactno"  id="contactno" value="<?php if(isset($output['acphno'])) echo $output['acphno']?>" class="form-control txtborder" ></div>

</div>
</div>
         
 <!-- <div class="row" style="margin-left: 0px">
    <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Doc No : </label></div>
              <div class="col-md-7">
                 
                  <input type="text" name="docno" id="docno" value="<?php if(isset($output['docno'])) echo $output['docno']?>" class="form-control txtborder" style="margin-left: 0px;width:100%;text-align: right;" ></div>
                  </div> </div>
                  <div class="col-md-3"></div>
                   <div class="col-md-1"><label class="div-txt" id="gst_no_label">GST No : </label></div>
           <div class="col-md-2"><input type="text" name="gst_no"  id="gst_no" class="form-control txtborder" readonly="true" style="font-size: 14px; font-weight: bold;"></div>
                  </div> -->    
           
         </div>  
       
      <hr>
      <!-- </div> -->
  <!-- </div> -->


  <div class="container-fluid" style="margin-top: -30px;">

  <section class="row"  ng-app="invoice" ng-controller="InvoiceController">
    <div style="overflow: scroll;height: 240px">
      
      
    <table class="table table-hover" id = "pricetable" >
                 <thead style="font-size:10px;">
      <tr>
         <th width="1%">Sr. No</th>
        <th width="7%">Barcode</th>
        <th>Item</th>
        <th width="6%">Unit</th>
        <th width="7%" class="text-right">Qty</th>
        <th width="8%" class="text-right">Rate</th>
        <th width="8%" class="text-right">Amount</th>
        <th width="4%" class="text-right">Disc%</th>
        <th width="5%" class="text-right">Disc.Amt</th>
        <th width="7%" class="text-center"><span id="igst123" > TaxType - GST</span>   
       <span id="igst456" style="display: none;"> TaxType - IGST</span> </th>
         
      <th width="6%" class="text-right">Tax</th><th width="5%" class="text-right">Cess</th>
        <th width="10%" class="text-right">Gr.Amt</th>
        <th width="10%" class="text-right">Total</th>
        <th width="1%">Delete</th>
                              
      </tr>
      </thead>
      <tbody>
        <tr ng-repeat="item in invoice.items" >
      <td width="1%">{{$index + 1}}</td>
    
      <td class="td-padding" width="10%">
     
           
          <input type="text" class="form-control table-hight"
          placeholder="Search"  id="barcode{{$index}}"   ng-model="item.code" name="barcode[]" maxlength="16" ng-model="item.code" onchange="displayrate(event,this.id)"  onfocus="choose_cust()"/>
         
        </div>
      </td>
      <td class="td-padding" width="14%">
         <input type="text" name="saldetid[]" style="display: none;" id="saldetid{{$index}}"  ng-model="item.saldetid" />
         <input type="text" name="code[]"  style="display: none;"  id="code{{$index}}"     ng-model="item.Code" />
        
            <input type="text" name="srdtid[]" style="display: none;" id="srdtid{{$index}}" ng-model="item.srdtid" />
            <input type="text" name="itemid[]" style="display: none;"  id="itemid{{$index}}" ng-model="item.itemid" />
            <input type="number" name="inclusive[]" id="inclusive{{$index}}" style="display: none;" ng-model="item.inclusive" />
               <div style="display: table;" data-tip="[F8]->list Items">
        <input type="text" name="name[]" id="name{{$index}}" ng-model="item.name" onkeyup="itemkey(this.id);"   class="form-control table-hight"  placeholder="Search By Name" onfocus="choose_cust()"/>
        <input type="text" name="bcode[]" style="display: none;" id="bcode{{$index}}" ng-model="item.bCode" />
        
        <input type="text" name="sgst[]"  style="display: none" id="sgst{{$index}}"     ng-model="item.sgst" />
        <input type="text" name="cgst[]"  id="cgst{{$index}}"   style="display: none"   ng-model="item.cgst" />
        <input type="text" name="sgstamt[]"  id="sgstamt{{$index}}" style="display: none"    ng-model="item.sgstamt" />
        <input type="text" name="cgstamt[]"  id="cgstamt{{$index}}"  style="display: none"    ng-model="item.cgstamt" />
         <span class="input-group-addon table-hight">
            <i class="fa fa-search" id="search{{$index}}" onclick="display(this.id)"></i>
          </span></div>
          <input type="text" name="lnotes[]" id="lnotes{{$index}}"  ng-model="item.lnotes" class="form-control table-hight" placeholder="Enter Remarks" onClick= "addd_descrpt(this.id,this.value)" autocomplete="off" />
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






        <!-- <input type="text" name="unit[]" id="unit{{$index}}" ng-model="item.unit"    class="form-control table-hight"   /> -->
        <input type="text" name="mainunit[]" style="display: none;" id="mainunit{{$index}}"     ng-model="item.mainunit" />
      </td>
      <td class="td-padding" width="4%"><input type="number" ng-model="item.qty" id="qty{{$index}}" name="qty[]" style="text-align: right;"  onkeyup="findtotal(this.id);" class="form-control table-hight"    /></td>
      <td class="td-padding" width="6%"><input type="number" id="enqrate{{$index}}" onkeyup="findtotal(this.id);" ng-model="item.enqrate" name="enqrate[]" style="text-align: right;" class="form-control table-hight"    /></td>
      <input type="hidden" id="salerate{{$index}}" name="salerate[]"  style="text-align: right;" ng-model="item.irate" readonly class="form-control table-hight"  />

      <td class="td-padding" width="6%"><input type="number"  name="amount[]" readonly="readonly" id="amount{{$index}}" ng-model="item.amount" class="form-control table-hight" readonly style="background: #cbcaca;text-align: right;"  /></td>
      <td class="td-padding" width="4%"><input type="number"  id="disc{{$index}}" name="disc[]" onkeyup="findtotal(this.id);" ng-model="item.descamt" class="form-control table-hight" style="text-align: right;"    /></td>

      <td class="td-padding" width="5%"><input type="number" ng-model="item.discountamt" id="discamt{{$index}}" name="discamt[]" onblur="disc_calc(this.value,this.id)"    class="form-control table-hight" style="text-align: right;"  /></td>

<td class="td-padding" width="8%">

       <select id="tytax{{$index}}"  name="tytax[]" <?php if($idno) { ?> ng-model="item.taxtyp" <?php } ?> onchange="findtotal(this.id);" class="form-control txtborder table-hight" >
            <opton value="">--select Tax Type--</opton>
                   <?php foreach($typetax as $t): ?>
                    <!-- <option value=

                    <?= $t['id']; ?>>
                    <?= $t['gcap']; ?>
                  </option> -->

                   <option value="<?php echo $t['gval1']; ?>" ><?php echo substr_replace($t['gcap'], "",-3); ?></option>
                <?php endforeach; ?>
                </select>
              </td>
  <td class="td-padding" width="7%"><input type="number" ng-model="item.taxable" id="taxable{{$index}}" name="taxable[]"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  /></td>

                <td class="td-padding" width="6%"> <input type="number"   id="cess1{{$index}}" name="cess1[]"  ng-model="item.cess" class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  />



         <input type="number"  ng-model="item.cess" id="cess{{$index}}" name="cess[]"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right; display:none;"  /></td>



    
      <td class="td-padding" width="10%"><input type="number" ng-model="item.grossamount" id="grossamount{{$index}}" name="grossamount[]" readonly style="background: #cbcaca;text-align: right;"  class="form-control table-hight"  /></td>
      <td class="td-padding" width="9%"><input type="number" name="ptotal[]" ng-model="item.ptotal" id="ptotal{{$index}}" readonly="readonly"  style="text-align: right;background: #cbcaca"  value="0.00" class="form-control table-hight" 
        ng-focus="add()"  onfocusout="runScript(this.id)"/> </td>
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
    <!--<div>
       <button ng-click="submit()">Submit Data</button>   
       <button ng-click="removeRow()">Remove Row</button>
    </div>-->

     <table class="table" >
      <tr>
        <td width="6%" style="vertical-align: middle;"><label>Enter By </label></td>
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
       
          <td width="4%" class="text-right" style="vertical-align: middle;"><label>CESS</label></td>
        <td width="5%" class="text-right"><input type="number"   value="<?php if(isset($output['totcess'])) echo $output['totcess']; else echo "0.00";?>"    id="cess_1{{$index}}" name="cess_1"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  /></td>
        <td width="5%" class="text-right"></td>
      
        <td width="13%" class="text-right" style="vertical-align: middle;"><label>Net Amount</label></td>
        <td width="10%" class="text-right td-padding"><input type="text" name="netamt1" id="netamt1" value="<?php if(isset($output['netamt'])) echo $output['netamt']; else echo "0.00";?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="1%"></td>
                              
      </tr>
     
     

     
    </table>
  
  </section>
 
</div>


<div class="container-fluid">
  <div class="row" style="margin-top: -15px;">
    
    <div class="col-sm-8">
    <ul class="nav nav-tabs navbar-expand-md" data-toggle="collapse" >
    <li class="active"><a data-toggle="tab" href="#General">Bill Details</a></li>
    <li><a data-toggle="tab" href="#Settings">File Info</a></li>
    
    </ul>
<div class="tab-content" style="padding-bottom:12px;padding-right: 2px;padding-left:2px;">
  <div id="General" class="tab-pane fade in active" style="padding-top:10px;padding-right: 8px;">
    <div style="overflow-x:unset;">
     

     <div class="row">
  <div class="col-md-2"><label>GrossTotal : </label></div>
  <div class="col-md-3"><input type="text" name="grosstotal" id="grosstotal" value="<?php if(isset($output['tgamt'])) echo $output['tgamt']; else echo "0.00";?>" readonly="readonly" style="text-align: right;width: 60%;background: #cbcaca" class=" form-control" readonly></div>
  <div class="col-md-2"> <label>Other Add : </label></div>
  <div class="col-md-5"><input type="text" name="oaamount" id="oaamount" value="<?php if(isset($output['oaamt'])) echo $output['oaamt']; else echo "0.00";?>" style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 20%;padding: 6px 12px;" onchange="getOtax('oa');">
          <input type="text" name="oadesc" id="oadesc" value="<?php if($output['oadesc']){ echo $output['oadesc']; } else { echo ""; } ?>" style="padding-top:9px;text-align: left;width: 38%;height: 34px;border-radius:4px;padding: 6px 12px;">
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
           <div class="col-md-5"><input type="text" name="odamt" id="odamt" value="<?php if(isset($output['odamt'])) echo $output['odamt']; else echo "0.00";?>"  style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 20%;padding: 6px 12px;" onchange="getOtax('od');">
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
           <div class="col-md-3"><input type="text" value="<?php if(isset($output['lnotes'])) echo $output['lnotes']; else echo "";?>" name="remarks" id="remarks" class=" form-control" ></div>
           <div class="col-md-2"><label>Terms : </label></div>
           <div class="col-md-4"><input type="text" name="sterms" id="sterms" value="<?php if(isset($output['sterms'])) echo $output['sterms']; else echo "";?>" class=" form-control" ></div>
         </div>

    </div>
  </div>

<div id="Settings" class="tab-pane fade" style="padding-top:37px;">
          
       <div class="col-md-1">     <label>File : &nbsp;</label>
          </div>
          <div class="col-md-5">   <input type="file" name="file_up" id="file_up" class="form-control txtborder"
          onchange="upload_file();">
           </div>
           <div class="col-md-5">
          <input type="hidden" name="filename" id="filename" value="<?php if(isset($output['file_name'])) echo $output['file_name'];?>" />
          <a href="<?php if(isset($output['file_name'])) { ?>
          
           uploads/<?php echo $output['file_name'];?> <?php
          }
          ?>" target="blank" id="fileview">view</a> 
          </div>
  </div>
  </div></div>
  <div class="col-sm-4" style="margin-top: -8px;">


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

<div style="height:100px;">
<div class="container-fluid">
    

    

    

    
   
</div>
</div>
                        
                         </div>

                        <div class="tab-pane fade" id="tab2default"> 
                          <br>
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
                            <div class="col-md-1"></div>    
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
 </form>   

  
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



<!-- The Modal -->
<div id="calModal" class="modals">

  <!-- Modal content -->
  <div class="modal-contents" style="width:50%; background-color: #e6f1f9;">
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

<!-- The Modal -->
<div id="osModals" class="modals">

  <!-- Modal content -->
  <div class="modal-contents">
    <span class="close">&times;</span>
    <br>
    <label style="text-align: left">Opening Balance</label>
    <input type="number" name="openingbalance" id="openingbalance" class="form-control" />
    <button style="float: right; margin-top: 20px; margin-top: 20px;" type="button" class="btn btn-info btn-sm" id="osinsertbtn" name="osinsertbtn"  onclick="insertos();">
     Save</button>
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
      
        </div>
        &nbsp;  
              
     <label style="margin-left: 10px; float: left; "> SEARCH</label>   
     <input type="text"  class="live-search1" style="margin-left: 10px; " onkeyup="liveSerch(1)">
     <input type="text"  class="live-search2" style="margin-left: 10px; " onkeyup="liveSerch(2)">
        <div class="modal-body">
 
      </div>
</div>
</div></div>
    <br />

<script type="text/javascript" src="../config/functionality.js"></script>

<script type="text/javascript">
//Add Remarks below item name onclick popup
function addd_descrpt(id1)
{
      var num = id1.match(/\d+/g);
      var idx = num[0];
      $('#descrpt_Modal').modal('show');
      document.getElementById("pos").value = idx;
      document.getElementById("detail").value = document.getElementById("lnotes"+idx).value;
    

}

//Save description

function save_descrpt()
{
 var pos = document.getElementById("pos").value;
 var detail = document.getElementById("detail").value;
 document.getElementById("lnotes"+pos).value = detail;
$('#descrpt_Modal').modal('hide');
}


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


   $(document).on('click', '#example', function(){ 
     var barid = document.getElementById("barcode").value;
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
    if( obj['srate'] < 0 ) 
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

    if(typeof(obj['phoneno']) != 'undefined' )
    {
     document.getElementById("contactno").value = obj['phoneno'] ;
    }


    if(typeof(obj['lstate']) != 'undefined' )
    {
      //alert(obj['lstate'] );
      document.getElementById("lstat").value = obj['lstate'] ;
    }
    if(document.getElementById("lstat").value!=13)
                    {
document.getElementById("igst456").style.display="block";
  document.getElementById("igst123").style.display="none";                  
                    } 
                     else
                     {
          document.getElementById("igst456").style.display="none";
  document.getElementById("igst123").style.display="block"; 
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
       // alert(today);
       document.getElementById("datePicker").value =today;
       $('#datePicker').val(today);
     })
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
    success: function(data){ //alert(data);
      // $('#ddd').html(data);
       
    var obj = JSON.parse(data);
var pid=obj['id'];
if(pid != 0 )
{

var invoiceno=obj['invoiceno'];
//alert("Invoice No: "+invoiceno+" Sucessfully Saved" );
   /*if(confirm("Is it Slip Format?"))
    {*/
        printWindow=window.open('../print/print_dpo_a4.php?id='+pid, '_blank');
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
//alert($("#f1").serialize());
 $.ajax({
    url : 'insert.php',
    type : 'POST',
    data : $("#f1").serialize(),
    success: function(data){ 
        console.log(data);

        var obj = JSON.parse(data);
    var invoiceno=obj['invoiceno'];
     var ids=obj['id'];

    if(ids && !invoiceno)
    {
       alert("Purchase Order No: "+ids+" Sucessfully Updated" );
     
    }
    else if(ids && invoiceno)
    {
    alert("Purchase Order No: "+invoiceno+" Sucessfully Saved" );
    }  
     window.location.href="index.php";
 
    }

  });

 }
</script>
     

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
        $lnotes = $items1[$i]['lnotes'] ;
    $Code = $items1[$i]['ibarcode'] ;
    $itemid=$items1[$i]['itemid'] ;
    $code = $items1[$i]['icode'] ;
    if(isset($_GET['f'])){
        $saldetidv = $items1[$i]['id'];
    }
    else{
        $saldetidv =  $items1[$i]['id'];
    }
    $qty = $items1[$i]['qty'];
    $fqty = $items1[$i]['qty'];
    $uomid =  $items1[$i]['uomid'];
    if(isset($items1[$i]['fqty']))
    $fqty = $items1[$i]['fqty'];
    $taxtyp=$items1[$i]['taxtype'];
    $amt=  $items1[$i]['amt'];
    $rate1 = $items1[$i]['irate'];
    $cess= $items1[$i]['cess'];
    $discper = $items1[$i]['discper'];
    $discountamt = $items1[$i]['discamt'];
    $tottax = $items1[$i]['tottax'];
    if(isset($_GET['f'])){
        $srdtid = $items1[$i]['id'] ;
        $enqrate=$items1[$i]['quotrate'];
    }
    else{
        $srdtid='0';
        $enqrate=$items1[$i]['quotrate'];
    }
    $tamt= $items1[$i]['tamt'];
    $ptotal = $items1[$i]['netamt'];
    $sgstamtvalue = $items1[$i]['sgstamt'];
    $cgstamtvalue = $items1[$i]['cgstamt'];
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
      //sgst : <?php echo $sgstper; ?>,
      // cgst : <?php echo $cgstper; ?>,   
      // sgstamt : <?php echo $sgstamtvalue; ?>,
      // cgstamt : <?php echo $cgstamtvalue; ?>,
      bCode:'<?php echo $barcode; ?>',
      taxtyp:'<?php echo $taxtyp; ?>',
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
      cess:<?php echo $cess ?>,
       lnotes: '<?php echo $lnotes ?>',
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
//alert($scope);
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
// <!--end-->
   

  
  
  $scope.add = function(){
  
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
        if (event.charCode == 13) //if enter is hot then call ValidateInputvalue().
        alert("text");
            $scope.add();
}
 $scope.remove = function(index){
 var saldetid = document.getElementById("saldetid"+index).value;
if(saldetid=='')
{
$scope.invoice.items.splice(index, 1);
granddecreaseamt(index);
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

<!-- Modal -->
  <div class="modal fade" id="descrpt_Modal">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">

        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title">Add Description</h4>
            </div>

          <div class="form-group">
            <div class="col-sm-12">
               <input type="text" id="pos" style="display: none" >
            <textarea ng-model="detail" id="detail" class="form-control" ng-required="true" rows="8" placeholder="Type Here"></textarea>
         </div> </div>

            <div class="modal-footer"> <br>
              <button type="button" onclick="save_descrpt();" class="btn btn-info" name="save">SAVE</button>
              <button type="button" ID="mod_cls" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
      </div>
    </div>
</div>





