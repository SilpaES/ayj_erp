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
 else
 {
$branch=$_SESSION['branch'];
}

if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {
    ?><script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
   //header('Location:../login.php');
   exit;
}
include('../config/database_connection.php');

if(isset($_GET['id']))
{

$idno=$_GET['id'];
$_SESSION['billno'] = $idno;
$output = array();
$items= array();
$sql= "SELECT * FROM sal WHERE id=$idno AND brid='".$branch."'"; 
$xquery = $connect->query($sql);
$xquery->execute();
while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
{
$output= $xrow;
}
$qr = "SELECT * FROM saldet where pid = $idno AND brid='".$branch."'";

$smtx1 = $connect->prepare($qr);
$smtx1->execute();
$items1= $smtx1->fetchAll();
$itemscount = count($items1);
// $itemscount1=count($items1);
$sqlfqty="SELECT sum(qty) as tqty FROM saldet where pid='".$idno."' AND brid='".$branch."' ORDER BY id DESC";
$statementfqty = $connect->prepare($sqlfqty);
if($statementfqty->execute())
{
    $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
}
}

if(isset($_GET['f'])&&isset($_GET['id'])){
  
 $idno=$_GET['id'];
$_SESSION['billno'] = $idno;
$sqlsal="SELECT * FROM salret WHERE id='".$idno."'";
//echo $sqlsal;
$statementsal = $connect->prepare($sqlsal);

if($statementsal->execute())
{
    $rowsal= $statementsal->fetch(PDO::FETCH_ASSOC);
    $output=$rowsal;
    $rowfqty=$rowsal;
}
$qry_saldet = "SELECT * FROM salretdet where pid = $idno";
//echo $qry_saldet;
$stmnt = $connect->prepare($qry_saldet);
$stmnt->execute();
$items1= $stmnt->fetchAll();
$itemscount1 = count($items1);
}

?>
<head>
  <title>Sales Return</title>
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
    $page_id=3;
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
  padding-top: 10px; /* Location of the box */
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
  max-width: 80%;
  font-size: 16px;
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

$smt = $connect->prepare("select id , gcap , gval1 from  genopt where glist='taxtype'");
$smt->execute();
$typetax = $smt->fetchAll();

$smt = $connect->prepare("select id , name from  mst_unit ");
$smt->execute();
$unitmode = $smt->fetchAll();

$smt = $connect->prepare("select id, gid , gval1 from  genopt where glist='taxtype'");
$smt->execute();
$taxper = $smt->fetchAll();

$smt = $connect->prepare("select gid , gval1 from  genopt where glist='InTaxper'");
$smt->execute();
$taxvalue = $smt->fetchAll();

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
$smt = $connect->prepare("SELECT srno from `branchfinsrno` where brid='$branch' AND finid='".$_SESSION['finid']."'");

$smt->execute();
$invl = $smt->fetchAll();

?>
<!--<form>-->
<!--firstheadertable-->

</head>
<body style="font-size: 11px;font-weight: bold;" >
  
  <form id="f1" autocomplete="off">
<div class="row">
      <div class="col-md-12">
            <div class="panel with-nav-tabs panel-default">
                <div class="panel-heading">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#tab1default" data-toggle="tab" style=" font-style: bold; font-size: 110%; "  class="tabs"> New</a></li> 
                            <li><a href="#tab2default" data-toggle="tab" style="font-style: bold; font-size: 110%; " class="tabs">List</a></li>
                            <span style="padding-left: 37%; font-size: 20px; text-align: right;">Sales Return</span>
                            
                            <span style="padding-left:33%;">
                            <?php

                            include("../header.php");

                            ?></span>
                            <!--<a style=" color: #000000; font-size:16px; border: none; margin-left: 85%" onclick="Invpopup()">
                      <span><i class="fa fa-search-plus" aria-hidden="true" title="View Last Invoice Bill?"></i></span></a>-->
                     <!--  <span style="float:right;"><button class="btn btn-info btn-md" type="button" style="font-size:16px; font-weight : bold; border: none;" onclick="Invpopup()" title="View Last Invoice Bill?">
                      <span>Last Bill</span></button></span> -->

                    </h3>
                        </ul>
                </div>
                <div class="panel-body">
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
              <div class="col-md-5"><label class="div-txt">Entry No # :</label></div>
              <div class="col-md-7">

                  <input type="text" name="invoiceno" id="invoiceno" value="<?php if(isset($output['entno'])&& !$_GET['type'] && $_GET['id']){ echo $output['entno']; }else{ echo ++$invl[0]['srno']; }?>" align="right" class=" form-control txtborder"  readonly="readonly"  style="margin-left: -18px;width:120%;text-align: right; display: none;">

                  <input type="text" name="invoiceno1" id="invoiceno1" readonly
              value="<?php if(isset($output['entno'])&&$_GET['f']){ echo $output['srno'];}else{ echo $inv_finyr[0]['eno']."/".$invl[0]['srno']; }?>" align="right" class=" form-control txtborder" style="margin-left: -18px;width:120%;text-align: right;">


              </div>
            </div>
             <input type="text"  class="form-control" id="idnoo" name="idnoo" value="<?php echo $idno; ?>" style="margin-left: -18px;width:120%;text-align: center;display:none;" >
            
            
           </div>


            <?php
          //  print_r($output);
            //echo $output['acid'];
            if(isset($output['acid'])){
             $id=$output['acid'];
            
            $select_cust="SELECT lid,name,phoneno,lstate FROM `accledger` where lid=$id";
           // echo $select_cust;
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
           <div class="col-md-2" data-tip="[F8]-> list Customers">
            
                <input type="text" name="custname" id="custname" value="<?php if(isset($output1['name'])) { echo $output1['name']; } else { echo "CASH SALE"; }?>" onblur="dispcust(this.value)" style="padding-top:12px;width: 80%;text-align: center;padding: 6px 12px; text-transform: capitalize;">
                 
                  <input type="text" name="acid" id="acid" style="display:none; " value="<?php if(isset($output1['lid'])) { echo $output1['lid']; } else { echo "185"; } ?>"  >
                    <input type="hidden" name="pid" id="pid"  value="<?php if(isset($idno))echo $idno ?>"  > 

                     <input type="text" name="get_f" id="get_f" style="display: none;" value="<?php if(isset($_GET['f'])) { echo 1; } else { echo 0; } ?>"  >
                    <input type="hidden" name="pid" id="pid"  value="<?php if(isset($idno))echo $idno ?>"  >



                     <input type="text" name="lstat" id="lstat"style="display:none; "  value="<?php if(isset($output1['lstate'])) { echo $output1['lstate']; } else { echo "13"; }  ?>"  >
                
                   <div class="button button2 search-btn" id="custpopkey" onclick="venddisplay()" style="width: 12%;background-color: transparent;border: none;">
                      <i class="fa fa-search"></i>
                </div>  
                
                <div id="overLay"></div>
                <div class="popupBox" id="xPopup"></div>
           </div>

           <div class="col-md-1"><label class="div-txt">MOP : </label></div>
           <div class="col-md-2">
             <select name="payment"  id="mop" class="form-control txtborder">
                 <?php foreach($paymode as $p): ?>
                    <option value=

                    <?= $p['id']; ?>>
                    <?= $p['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select>
           </div>

          <!--cr.days -->
         </div>
         
         <div class="row" style="margin-left: -20px">
        

         <div class="col-md-2"></div>



     <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Date  : </label></div>
              <div class="col-md-7"><?php 

              $month = date('m');
              $day = date('d');
              $year = date('Y');
              $today = $day . '-' . $month . '-' . $year;
              $due_date= date('d-m-Y', strtotime($today. ' + 30 days'));
              ?>
<input type="text"  class="form-control" id="currentdate" name="currentdate" value="<?php echo $today; ?>" style="margin-left: -18px;width:120%;text-align: center;" >
              </div>
            </div>
            
            
           </div>
           <div class="col-md-1"><label class="div-txt">Tel No :</label></div>
           <div class="col-md-2">  <input type="text" name="contactno"  id="contactno" class="form-control txtborder" ></div>






           
           <div class="col-md-1"><label class="div-txt">Sales Inv.No. : </label></div>
           <div class="col-md-2">
               <select name="salid" id="salid" onchange="getInvId(this.value);" class="form-control">
                <option value="">Select</option>
                <?php
                    $sqlinv= "SELECT DISTINCT entno, id FROM sal WHERE brid='".$branch."' ORDER BY id DESC"; 
                    //echo $sqlinv;
                    $invquery = $connect->query($sqlinv);
                    $invquery->execute();
                    while($invrow=$invquery->fetch(PDO::FETCH_ASSOC))
                    {
                      $sqlinv1= "SELECT DISTINCT saleinv_id FROM salret WHERE id='".$idno."'"; 
                       $invquery1 = $connect->query($sqlinv1);
                      $invquery1->execute();
                    $invrow1=$invquery1->fetch(PDO::FETCH_ASSOC);
                        ?>
                     <option <?php if($invrow['id']==$invrow1['saleinv_id']) { ?>selected="selected"<?php }else if($idno==$invrow['id'] && !$_GET['f']){?> selected="selected" <?php } ?> value=

                    <?php echo $invrow['id']; ?>>
                    <?php echo $invrow['entno']; ?>
                  </option>
                  <?php
                    }
                    ?>
               </select>


            </div>
           </div>

          
         
                
              
       
      <hr>
      <!-- </div> -->
  <!-- </div> -->


  <div class="container-fluid">

  <section class="row"  ng-app="invoice" ng-controller="InvoiceController">
    <div style="overflow: scroll;height: 400px">
      
      
      
    <table class="table table-hover" id = "pricetable" >
                 <thead style="font-size:10px;">
      <tr>
         <th width="1%">Sl. No</th>
        <th width="7%">Barcode</th>
        <th>Item</th>
        <th width="6%">Unit</th>
        <th width="7%" class="text-right">Qty</th>
        <th width="8%" class="text-right">Rate</th>
        <th width="8%" class="text-right">Amount</th>
        <th width="4%" class="text-right">Disc%</th>
        <th width="5%" class="text-right">Disc.Amt</th>
        <th width="7%" class="text-right">Tax Type</th>
        <th width="6%" class="text-right">Tax</th>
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
          placeholder="Search"  id="barcode{{$index}}" onkeyup="itemkey(this.id);" autofocus="true"  ng-model="item.code" name="barcode[]" maxlength="16" ng-model="item.code" onchange="displayrate(event,this.id)"     />
          
      </td>
      <td class="td-padding" width="14%">
         <input type="text" name="saldetid[]" style="display: none;" id="saldetid{{$index}}"  ng-model="item.saldetid" />
         <input type="text" name="code[]"  style="display: none;"  id="code{{$index}}"     ng-model="item.Code" />
        
            <input type="text" name="srdtid[]" style="display: none;" id="srdtid{{$index}}" ng-model="item.srdtid" />
            <input type="text" name="itemid[]" style="display: none;" id="itemid{{$index}}" ng-model="item.itemid" />
            <input type="number" name="inclusive[]" style="display: none;"  id="inclusive{{$index}}"  ng-model="item.inclusive" />
         
         <div style="display: table;" data-tip="[F8]->list Items">

                <input type="text" name="name[]" id="name{{$index}}" ng-model="item.name" onblur="dispitemname(this.id)"   class="form-control table-hight" onkeyup="itemkey(this.id);" />

                    <span class="input-group-addon table-hight">

                            <i class="fa fa-search" id="search{{$index}}" onclick=display(this.id)></i>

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






        <!-- <input type="text" name="unit[]" id="unit{{$index}}" ng-model="item.unit"    class="form-control table-hight"   /> -->
        <input type="text" name="mainunit[]" style="display: none;" id="mainunit{{$index}}"     ng-model="item.mainunit" />
      </td>
      <td class="td-padding" width="4%"><input type="number" ng-model="item.qty" id="qty{{$index}}" name="qty[]" style="text-align: right;" onblur="checkQuantity(this.value,this.id)" onchange="findtotal(this.id)" class="form-control table-hight"    /></td>
      <td class="td-padding" width="6%"><input type="number" id="enqrate{{$index}}" onchange="findtotal(this.id)" ng-model="item.enqrate" name="enqrate[]" style="text-align: right;" class="form-control table-hight"    /></td>
      <input type="hidden" id="salerate{{$index}}" name="salerate[]"  style="text-align: right;" ng-model="item.irate"  class="form-control table-hight"  />

      <td class="td-padding" width="6%"><input type="number"  name="amount[]" readonly="readonly" id="amount{{$index}}" ng-model="item.amount" class="form-control table-hight" readonly style="background: #cbcaca;text-align: right;"  /></td>
      <td class="td-padding" width="4%"><input type="number"  id="disc{{$index}}" name="disc[]" onchange="findtotal(this.id)" ng-model="item.descamt" class="form-control table-hight" style="text-align: right;"    /></td>

      <td class="td-padding" width="5%"><input type="number" ng-model="item.discountamt" id="discamt{{$index}}" name="discamt[]"   onchange="disc_calc(this.value,this.id)" class="form-control table-hight" style="text-align: right;"  /></td>

<td class="td-padding" width="6%">

       <select id="tytax{{$index}}"  name="tytax[]" <?php if($idno) { ?> ng-model="item.tytax" <?php } ?>   class="form-control txtborder table-hight" onchange="findtotal(this.id)">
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
         <td class="td-padding" width="6%">

       <input type="number"   id="cess1{{$index}}" name="cess1[]"  ng-model="item.cess" class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  />



         <input type="number"  ng-model="item.cess" id="cess{{$index}}" name="cess[]"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right; display:none;"  />

              </td>


      <td class="td-padding" width="8%"><input type="number" ng-model="item.grossamount" id="grossamount{{$index}}" name="grossamount[]" readonly style="background: #cbcaca;text-align: right;"  class="form-control table-hight"  /></td>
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
    <!--<div>
       <button ng-click="submit()">Submit Data</button>   
       <button ng-click="removeRow()">Remove Row</button>
    </div>-->

     <table class="table" >
      <tr>
        <td width="6%" style="vertical-align: middle;"><label>Sales Man </label></td>
        <td width="12%"><select name="employee" class="form form-control table-hight" disabled>
               
                    <option value=<?= $_SESSION['userid']; ?>>
                    <?= $_SESSION['u_name']; ?>
                  </option>
               
              </select></td>
              <td width="8%"></td>
        <td width="9%" style="vertical-align: middle;text-align: right;"><label>Total Qty </label></td>


        <td width="6%" class="text-right td-padding"><input type="text" name="totqty" id="totqty" readonly value="<?php if(isset($rowfqty['tqty']) && $_GET['f'])echo $rowfqty['tqty']; else echo "0.00";?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="7%" class="text-right" style="vertical-align: middle;"><label>Total Amount </label></td>

        <td width="9%" class="text-right td-padding"><input type="text" name="totalamt1" id="totalamt1" readonly align="right" value="<?php if(isset($output['tamt'])&& $_GET['f']) echo $output['tamt']; else echo "0.00";?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        
        <td width="5%" class="text-right"></td>
      
        <td width="7%" class="text-right" style="vertical-align: middle;"><label>CESS</label></td>
        <td width="5%" class="text-right"><input type="number"   value="<?php if(isset($output['totcess']) && $_GET['f']) echo $output['totcess']; else echo "0.00";?>"    id="cess_1{{$index}}" name="cess_1"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  /></td>
      
        <td width="13%" class="text-right" style="vertical-align: middle;"><label>Net Amount</label></td>
        <td width="10%" class="text-right td-padding"><input type="text" name="netamt1" id="netamt1" value="<?php if(isset($output['netamt']) && $_GET['f'] ) echo $output['netamt']; else echo "0.00";?>" style="text-align: right;background: #cbcaca" class="form-control form table-hight" readonly></td>
        <td width="1%"></td>
                              
      </tr>
     
     

     
    </table>
  
  </section>
 
</div>


<div class="container-fluid">
  <div class="row" style="padding-bottom:20px;">
    
    <div class="col-sm-8">
    <ul class="nav nav-tabs navbar-expand-md" data-toggle="collapse" >
    <li class="active"><a data-toggle="tab" href="#General">Bill Details</a></li>
    <li><a data-toggle="tab" href="#Settings">Card Info</a></li>
    <li><a data-toggle="tab" href="#Terms">Terms & Conditions</a></li>
    
    </ul>
<div class="tab-content" style="padding-bottom:12px;padding-right: 2px;padding-left:2px;">
  <div id="General" class="tab-pane fade in active" style="padding-top:10px;padding-right: 8px;">
    <div style="overflow-x:unset;">
     

     <div class="row">
  <div class="col-md-2"><label>GrossTotal : </label></div>
  <div class="col-md-3"><input type="text" name="grosstotal" id="grosstotal" value="<?php if(isset($output['tgamt']) && $_GET['f']) echo $output['tgamt']; else echo "0.00";?>" readonly="readonly" style="text-align: right;width: 60%;background: #cbcaca" class=" form-control" readonly ></div>
  <div class="col-md-2"> <label>Other Add : </label></div>
  <div class="col-md-5"><input type="text" name="oaamount" id="oaamount" value="<?php if(isset($output['oaamt']) && $_GET['f']) echo $output['oaamt']; else echo "0.00";?>" style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 20%;padding: 6px 12px;" onchange="getOtax('oa');">
          <input type="text" name="oadesc" id="oadesc" value="<?php if(isset($output['oadesc']) && $_GET['f']) echo $output['oadesc']; else echo "";?>" style="padding-top:9px;text-align: left;width: 38%;height: 34px;border-radius:4px;padding: 6px 12px;">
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
           <div class="col-md-3"><input type="number" name="tdamount" id="tdamount" value="<?php if(isset($output['tdamt']) && $_GET['f']) echo $output['tdamt']; else echo "0.00";?>" style="text-align: right;width: 60%;background: #cbcaca" class="form-control txtborder" readonly></div>
           <div class="col-md-2"><label>Other Ded : </label></div>
           <div class="col-md-5"><input type="text" name="odamt" id="odamt" value="<?php if(isset($output['odamt']) && $_GET['f']) echo $output['odamt']; else echo "0.00";?>"  style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 20%;padding: 6px 12px;" onchange="getOtax('od');">
          <input type="text" name="oddesc" id="oddesc" value="<?php if(isset($output['oddesc']) && $_GET['f']) echo $output['oddesc']; else echo "";?>" style="padding-top:9px;text-align: left;width: 38%;height: 34px;border-radius:4px;padding: 6px 12px;">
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
           <div class="col-md-3"><input type="number" name="totaltaxable" id="totaltaxable" value="<?php if(isset($totax) && $_GET['f']) echo $totax; else echo "0.00";?>" style="text-align: right;width: 60%;background: #cbcaca" class="form-control txtborder" readonly></div>
           <div class="col-md-2"></div>
           <div class="col-md-3"></div>
         </div>

          <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Discount : </label></div>
           <div class="col-md-3">
            <input type="number" name="discountper" id="discountper" onblur="findtotaldiscountamt()" style="width:20%;padding-top: 9px;text-align: right;height: 34px;padding: 6px 12px;" value="<?php if(isset($output['docdiscper']) && $_GET['f']) echo $output['docdiscper']; else echo "0.00";?>" placeholder="%">
            <input type="number" name="totaldiscountamt" id="totaldiscountamt"  onblur="findtotaldiscountpercent()" style="padding-top:9px;width: 78%;text-align: right;height: 34px;padding: 6px 12px;" value="<?php if(isset($output['docdiscamt']) && $_GET['f']) echo $output['docdiscamt']; else echo "0.00";?>" placeholder="Value">
           </div>
           <div class="col-md-2"><label id="labelamt">Net Amount : </label></div>
           <div class="col-md-4">
            <input type="number" name="netamount" class=" form-control txtborder" id="netamount" value="<?php if(isset($output['netamt'])&&$_GET['f']) echo $output['netamt']; else echo "0.00";?>" style="text-align: right;height: 34px;border-radius:4px;background: #cbcaca" readonly>
           </div>
         </div>

                  <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Remarks : </label></div>
           <div class="col-md-3"><input type="text" value="<?php if(isset($output['lnotes'])) echo $output['lnotes']; else echo "";?>" name="remarks" id="remarks" class=" form-control" ></div>
           <div class="col-md-2"><label>Sell Terms : </label></div>
           <div class="col-md-4"><input type="text" name="sterms" id="sterms" class=" form-control"  value="<?php if(isset($output['sterms'])) echo $output['sterms']; else echo "";?>" ></div>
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
  
  
   <div id="Terms" class="tab-pane fade" style="padding-top:37px;">
    
    <?php
$sqltm="SELECT gtxt1 FROM `genopt` WHERE glist='Termncond' ORDER BY `genopt`.`id` DESC";
$statementtm = $connect->prepare($sqltm);
if($statementtm->execute())
{
    $rowtm = $statementtm->fetch(PDO::FETCH_ASSOC);
    
}
?>
   
    
 
    
  <textarea id="myArea1" style="height: 100px; width:760px; border: 1px solid #000;" name="tcond">
  <?php if(isset($output['tcond'])) { echo $output['tcond']; } else { echo $rowtm['gtxt1']; } ?>
  </textarea><br>
  <button onClick="toggleArea1();" class="btn btn-info btn-xs" type="button">Change</button>

<script src="../nicEdit.js" type="text/javascript"></script>
<script>
 
var area1, area2;

function toggleArea1() {
  if(!area1) {
    area1 = new nicEditor({fullPanel : true}).panelInstance('myArea1',{hasPanel : true});
  } else {
    area1.removeInstance('myArea1');
    area1 = null;
  }
}


bkLib.onDomLoaded(function() { toggleArea1(); });
</script>
    
   
    </div>
  
  
  
  
  </div></div>
  

  <div class="col-sm-4"><br>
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
     </form>

                     <div class="tab-pane fade" id="tab2default"> 
                           <h3 style="text-align: center;">List Sales Return</h3>
                          <hr>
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

                            <div class="col-md-2">Value<input type="text" name="searchby_value"  id="searchby_value" class="form-control"></div>
                            <div class="col-md-2"><br><button type="button" class="btn searchB" onclick="getsid()">Search...<i class="fa fa-search"></i></button></div>
                          </div>
<div id="result">
      
    </div>
                        </div>
          
          
          
                </div>
            </div>

        </div>

    </div>
 
 
 <!-- The Modal -->


</div>  
 
 <!-- The Modal -->

    
<!-- The Modal -->
<div id="osModal" class="modals">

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
      
        </div>&nbsp;  
              
     <label style="margin-left: 10px; float: left; "> SEARCH</label>   
     <input type="text"  class="live-search1" style="margin-left: 10px; " onkeyup="liveSerch(1)">
     <input type="text"  class="live-search2" style="margin-left: 10px; " onkeyup="liveSerch(2)" onclick="demo()">
     <!-- <input type="text" id="noo" class="no"  style="margin-left: 10px; "> -->
     
        <div class="modal-body">
 
      </div>

    <br />

    <script type="text/javascript" src="../config/functionality.js"></script>

 <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script language="javascript">
$("#taxper").keyup(function(e){
  match = (/(\d{0,2})[^.]*((?:\.\d{0,4})?)/g).exec(this.value.replace(/[^\d.]/g, ''));
    this.value = match[1] + match[2];
});

function historygo()
{
  window.location.href="index.php";
}

  


// function Invpopup(){ 

// // Get the modal
// var modal = document.getElementById('InvModal');

// // Get the <span> element that closes the modal
// var span = document.getElementsByClassName("close")[0];

// // When the user clicks the button, open the modal 

// modal.style.display = "block";

// // When the user clicks anywhere outside of the modal, close it
// window.onclick = function(event) {
//   if (event.target == modal) {
//     modal.style.display = "none";
//   }
// }

// span.onclick = function() {
//   modal.style.display = "none";
// }
// }
function Quotation(no){
    order_id=document.getElementById("order_id").value;  
    order_type=document.getElementById("order_type").value;  
    if(order_type != ''&&order_id == ''){ 
        window.location.href="index.php?type="+order_type;
    }
    if(order_type != ''&&order_id != ''){
        window.location.href="index.php?id="+order_id+'&type='+order_type;
    }
}
function Quotationtype(no){
    order_id=no;  
    order_type='quot';  
    if(order_type != ''&&order_id == ''){ 
        window.location.href="index.php?type="+order_type;
    }
    if(order_type != ''&&order_id != ''){
        window.location.href="index.php?id="+order_id+'&type='+order_type;
    }
}
// function sprint(id){
// /*if(confirm("Is it Slip Format?"))
//     {*/
//         window.location.reload();
//         printWindow = window.open('/print/print_srn.php?id='+id, '_blank');
//         printWindow.print(); 
//         //printWindow.close();
//    /* }
// else{
// window.open('/testinvoice/print_sale.php?id='+id, '_blank');
// }*/
// }


function crfunction(value)
{

var now = new Date(); 
now.setDate(now.getDate() +parseFloat( value));
var mon1= now.getMonth() +  1 ;
var date =now.getDate() + '-' + mon1 + '-' + now.getFullYear();
// var date = mon1 + '/' +now.getDate() + '/' + now.getFullYear();
 document.getElementById('duedate').value = date ;
 
     
}


function dispitemname(id)
{
    
var value = $("#"+id).val();
  // alert(value);
 if(value != 'Vegitables & Fruits')
 {
   $.ajax({
    url: 'sendajaxitemname.php',
    type: 'post',
    data: {userid: value , barid: id},
    success: function(response){ 
     // debugger;
  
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
 document.getElementById("enqrate"+obj['barid'] ).value =obj['srate'] ;
}
else
{
 document.getElementById("enqrate"+obj['barid'] ).value ="" ;   
}
//alert(obj['mainunit']);
if(typeof(obj['mainunit']) != 'undefined' )
 {
 document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;
}
else
{
document.getElementById("unitmode"+obj['barid'] ).value ="" ;   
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
document.getElementById("enqrate"+obj['barid'] ).value =srate.toFixed(2);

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

var totper = parseFloat(obj['sgstper']) + parseFloat(obj['cgstper']) + 100 ;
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
    if(event.which==119){
        venddisplay();
        //$('div.dataTables_filter input').focus();
    }
});



function dispcust(custname)
{
    if(custname!=''){

   $.ajax({
    url: '../config/venddetails.php',
    type: 'post',
    data: {userid: custname },
    success: function(response){ 
   
if ( response.length == 0 ) {
alert("No Data Found")
}
else
{
    
var obj = JSON.parse(response);

if(typeof(obj['name']) != 'undefined' )
 {
 document.getElementById("custname").value = obj['name'] ;
}
else
{
alert("No data Found");
}

// if(typeof((obj['address'])) != 'undefined' )
//  {
//  document.getElementById("address").value = obj['address'] ;
// }

if(typeof(obj['phoneno']) != 'undefined' )
 {
 document.getElementById("contactno").value = obj['phoneno'] ;
}
document.getElementById("acid").value = obj['id'] ;

if(typeof(obj['discper']) != 'undefined' )
 {
 document.getElementById("discountper").value = obj['discper'] ;
}



}

    }
  });
  
}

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
  //alert(value);
  if(value>0){
    $.ajax({
      url: 'getTaxrate.php',
      type: 'POST',
      data: {id: id , value: value, type: type, prevalue : prevalue},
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

function cess_val(val,id)
{
   var ids = id[id.length -1];



}


function checkQuantity(value,id1)
{
  var num = id1.match(/\d+/g);
  var idx = num[0];
  if (value=="" || value==0) 
  {
    swal("Qty cannot be blank or Zero " ,"","error");
    //---- call to clear all textboxes --
    clearTextBoxes(idx);
    
  }
}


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
   var salesinvoice_id =  document.getElementById('salid').value;
str = rex1.replace(/\s{2,}/g,' ');
string = str .split(" ");
  $.ajax({
    url: '../salesinvoice/searchcode.php',
    type: 'post',
    data: {userid: string[1] , barid: idx, salesinvoice_id:salesinvoice_id},
    success: function(response){
    debugger;
  //document.getElementById("sterms").value=response;
var obj = JSON.parse(response);
//alert(obj['saldet_qty']);
//code"+ obj['code'] );
document.getElementById("qty"+obj['barid'] ).value =1;
document.getElementById("disc"+obj['barid']).value = 0.00;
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
if(typeof(obj['name']) != 'undefined' )
 {
 document.getElementById("name"+obj['barid'] ).value =obj['name'] ;
}
if(typeof(obj['srate']) != 'undefined' )
 {
 document.getElementById("salerate"+obj['barid'] ).value =obj['srate'] ;
  document.getElementById("enqrate"+obj['barid'] ).value =obj['srate'] ;

}
//alert(obj['mainunit']);
if(typeof(obj['mainunit']) != 'undefined' )
 {
 document.getElementById("unitmode"+obj['barid'] ).value =obj['mainunit'] ;
 document.getElementById("mainunit"+obj['barid'] ).value =obj['mainunit'] ;
}

taxtype =  document.getElementById("taxtype").value;

document.getElementById("cess1"+obj['barid']).value=0;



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
document.getElementById("inclusive"+obj['barid'] ).value=obj['staxincl'];

if(obj['staxincl'] == 0)
{
var devide1 =  parseFloat(obj['taxrate']) + 100;
var srateamt = parseFloat(obj['srate']) * parseFloat(obj['taxrate']) / devide1 ;
var srate1 = parseFloat(srate) - parseFloat(srateamt);
document.getElementById("salerate"+obj['barid'] ).value =srate1.toFixed(2);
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
if( obj['saldet_qty'] == 0)
{
  swal("Warning","Saled Item Already Returned" ,"warning");

  //

clearTextBoxes(idx);
}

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
 //alert(response);
var obj = JSON.parse(response);
//alert("lstate"+ obj['lstate'] );

if(typeof(obj['id']) != 'undefined' )
 {
 document.getElementById("acid").value = obj['id'] ;
}

if(typeof(obj['lstate']) != 'undefined' )
 {
  //alert(obj['lstate'] );
 document.getElementById("lstat").value = obj['lstate'] ;
}

if(typeof(obj['name']) != 'undefined' )
 {
 document.getElementById("custname").value = obj['name'] ;
}

// if(typeof(obj['address']) != 'undefined' )
//  {
//  document.getElementById("address").value = obj['address'] ;
// }

if(typeof(obj['phoneno']) != 'undefined' )
 {
 document.getElementById("contactno").value = obj['phoneno'] ;
}


if(typeof(obj['discper']) != 'undefined' )
 {
 document.getElementById("discountper").value = obj['discper'] ;
}
else{
  document.getElementById("discountper").value = 0.00;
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
   // alert(today);
document.getElementById("datePicker").value =today;
    $('#datePicker').val(today);
})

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


$( "#custname" ).on( "keydown", function( event ) {
    //alert(event.which);
    if(event.which==119 || event.which==13){
        venddisplay();
        //$('div.dataTables_filter input').focus();
    }
});


function itemkey(searchid){
     //alert();
       // alert(event.which);
        if(event.which==119 || event.which==13){
            display('search'+searchid);
            //$('div.dataTables_filter input').focus();
        }
    
}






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
//alert();
net = document.getElementById("netamt1").value;
if(net!=0){

 saveinv();
 
}
else{
  alert("Item details must be specified!");
}

 });
$(document).on('click', '#save', function(){ 
//alert();
net = document.getElementById("netamt1").value;
if(net!=0){

 saveinvs();
 
}
else{
  alert("Item details must be specified!");
}

 });
function clearTextBoxes(idx)
{
  document.getElementById("name"+idx ).value ="" ; 
   document.getElementById("barcode"+idx ).value ="" ; 
   document.getElementById("qty"+idx ).value =1 ; 
  document.getElementById("salerate"+idx ).value ="" ; 
  document.getElementById("enqrate"+idx ).value ="" ; 
  document.getElementById("unitmode"+idx ).value ="" ; 
  document.getElementById("amount"+idx ).value ="" ; 
  document.getElementById("taxable"+idx ).value ="" ; 
  document.getElementById("cess"+idx ).value ="" ; 
  document.getElementById("cess1"+idx ).value ="" ; 
  document.getElementById("grossamount"+idx ).value ="" ; 
  document.getElementById("ptotal"+idx ).value ="" ;
  document.getElementById("code"+idx ).value ="" ;
  document.getElementById("itemid"+idx ).value ="" ;
  document.getElementById("bcode"+idx ).value ="" ;
  document.getElementById("sgst"+idx ).value ="" ;
  document.getElementById("cgst"+idx ).value ="" ;
  document.getElementById("mainunit"+idx ).value ="" ; 
 
  grandtotalamt();
  return  0;
}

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
    //alert(data);
    var obj = JSON.parse(data);
var pid=obj['id'];
if(pid != 0 )
{

var invoiceno=obj['invoiceno'];
alert("Invoice No: "+invoiceno+" Sucessfully Saved" );
   /*if(confirm("Is it Slip Format?"))
    {*/
    var r = confirm("Want New Bill?");
    if (r == true) {
        window.location.href="index.php";
    }
    else{
        window.close();
    }
        printWindow=window.open('/print/print_srn.php?id='+pid, '_blank');
        printWindow.print(); 
        window.location.href="index.php";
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
    // alert(data);

    // document.getElementById("sterms").value=data;
    var obj = JSON.parse(data);
    var invoiceno=obj['invoiceno'];

    if(invoiceno)
    {
    alert("Invoice No: "+invoiceno+" Sucessfully Saved" );
  
  }
  else 
  {
    alert("Sucessfully Updated");
    
  }
  window.location.href="index.php";
   
  
   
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

if($itemscount1 >0)
{
 ?>
 
 $scope.invoice = {
         

    items: [
<?php 
for($i=0;$i<$itemscount1;$i++)
{
  //print_r($items1[$i]);
    $tqty=0;
    $barcode = $items1[$i]['ibarcode'] ;
    $Code = $items1[$i]['ibarcode'] ;
    $itemid=$items1[$i]['itemid'] ;
    $codes = $items1[$i]['icode'] ;
    $amt=  $items1[$i]['amt'];
    if(isset($_GET['f'])){
        $saldetidv = $items1[$i]['id'];
        $itemid=$items1[$i]['itemid'];
    }
    else{
        $saldetidv =  $items1[$i]['id'];
    }
    $qty = $items1[$i]['qty'];
    $fqty = $items1[$i]['qty'];
    $uomid =  $items1[$i]['uomid'];
    if(isset($items1[$i]['mainunit'])){
    $mainunit =  $items1[$i]['mainunit'];}
  else {$mainunit=$uomid;}
    if(isset($items1[$i]['saldetqty']))
    $fqty = $items1[$i]['saldetqty'];

  $tytax= $items1[$i]['taxtype'];
    
     $cess = $items1[$i]['cess'] ;
    $rate1 = $items1[$i]['irate'];
    $discper = $items1[$i]['discper'];
    $discountamt = $items1[$i]['discamt'];
    $tottax = $items1[$i]['tottax'];
    //$tottax = '0';
    if(isset($_GET['f'])){
        $srdtid = $items1[$i]['id'] ;
    }
    else{
        $srdtid='0';
        
    }
    $salerate=$rate1;
    $tamt= $items1[$i]['tamt'];
    $ptotal = $items1[$i]['netamt'];
    $sgstamtvalue = $items1[$i]['sgstamt'];
    $cgstamtvalue = $items1[$i]['cgstamt'];
    $tqty=$tqty+$fqty;
    $smt13 = $connect->prepare("select id,name,cgstper,sgstper,srate,staxincl from mst_item where id ='".$itemid."'");
    $smt13->execute();
    $namevalue = $smt13->fetchAll();
    
    $namescount = count($namevalue);
    if($namescount > 0)
    {
   
    $itemid=$items1[$i]['itemid'];
    $staxincl = $namevalue[0]['staxincl'];
   // $salerate=$namevalue[0]['srate'];
    $iname = $namevalue[0]['name'];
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
      code: <?php echo $Code; ?>,
      Code: <?php echo $codes; ?>,
      saldetid :  <?php echo $saldetidv; ?>,
      name: '<?php echo $iname; ?>',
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
      bCode:<?php echo $barcode; ?>,
      barcode:<?php echo $barcode; ?>,
      amount : <?php echo $amt; ?>,
      descamt: <?php echo $discper; ?>,
      discountamt:<?php echo $discountamt; ?>,
      taxable:<?php echo $tottax; ?>,
      grossamount:<?php echo $tamt; ?>,
      itemid:<?php echo $itemid; ?>,
      inclusive:<?php echo $staxincl; ?>,
       id:<?php echo $itemid; ?>,
       mainunit:<?php echo $mainunit; ?>,
       ptotal: <?php echo $ptotal; ?>,
      salerate: <?php echo $salerate; ?>,
       enqrate:  <?php echo $salerate; ?>,
       tytax:  '<?php echo $tytax; ?>',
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
        disc : 0,
        taxable : 0,
        grossamount : 0,
        discountamt : 0,
        descamt : 0,
        amount : 0,
        srdtid : 0,
        fqty : 0,
        sgst:0,
        cgst:0,
        price: 5.5,
        ptotal: 0.00,
        quotrate: 0.00
      }]
    };  
 <?php   
}

?>
   /* $scope.invoice = {
    items: [{
      barcode:'' ,   
      name: '',
      description: '',
      qty: 1,
      price: 5.5,
      ptotal: 0.00
    }]
  };*/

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
    granddecreaseamt(index); 
    $scope.invoice.items.splice(index, 1);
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
    $('input').removeAttr('onFocus');
  $('#barcode0').focus();
});

</script>