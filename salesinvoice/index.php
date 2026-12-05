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
    ?>
    <script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
   //header('Location:../login.php');
   exit;
}
include('../config/database_connection.php');
include('../config/functions.php');

//Edit Mode Sales Invoice
if(isset($_GET['id']))
{
 ?>
 <style type="text/css">
  #print
  {
    display: none;
  }
 </style> 
 <?php 
$idno=$_GET['id'];
$_SESSION['billno'] = $idno;
$output = array();
$items= array();
$sql= "select * FROM sal WHERE id=$idno AND brid='".$branch."'"; //not use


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

$sqlfqty="SELECT sum(qty) as tqty FROM saldet where pid='".$idno."' AND brid='".$branch."' ORDER BY id DESC";


$statementfqty = $connect->prepare($sqlfqty);

if($statementfqty->execute())
{
    $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
}
}
//cpo update
if(isset($_GET['type'])&&($_GET['type']=='cpo')&&isset($_GET['id'])){
  
$idno=$_GET['id'];
$_SESSION['billno'] = $idno;
$output = array();
$items= array();
$sql= "SELECT * FROM cpo WHERE id=$idno AND brid='".$branch."'"; 
$xquery = $connect->query($sql);
$xquery->execute();
while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
{
$output= $xrow;
}
$qr = "SELECT * FROM cpodet where pid = '".$output['id']."' AND brid='".$branch."'";
$smtx1 = $connect->prepare($qr);
$smtx1->execute();
$items1= $smtx1->fetchAll();
// print_r($items1);
$itemscount1 = count($items1);
$sqlfqty="SELECT tqty FROM cpo where id='".$idno."' AND brid='".$branch."' ORDER BY id DESC";

$statementfqty = $connect->prepare($sqlfqty);

if($statementfqty->execute())
{
    $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
}
$qrtax = "SELECT SUM(tottax) as tottax FROM cpodet where pid = '".$output['id']."' AND brid='".$branch."'";
$smtx1tax = $connect->prepare($qrtax);
$smtx1tax->execute();
$rowtottax= $smtx1tax->fetchAll();
$itemscount = count($rowtottax);

$totax=$rowtottax[0]['tottax'];
if($itemscount<=0) {
    ?><script type='text/javascript'> alert('Item does not exist!');
    window.location.replace("index.php");
    </script>
    <?php
   
   exit;
}
}

if(isset($_GET['type'])&&($_GET['type']=='dpo')&&isset($_GET['id'])){

$idno=$_GET['id'];
$_SESSION['billno'] = $idno;
$output = array();
$items= array();
$sql= "SELECT * FROM salor WHERE id=$idno AND brid='".$branch."'"; 
$xquery = $connect->query($sql);



$xquery->execute();
while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
{
$output= $xrow;
}
$qr = "SELECT * FROM salordet where pid = '".$output['id']."' AND brid='".$branch."'";
$smtx1 = $connect->prepare($qr);
$smtx1->execute();
$items1= $smtx1->fetchAll();

$qrtax = "SELECT SUM(tottax) as tottax FROM salordet where pid = '".$output['id']."' AND brid='".$branch."'";
$smtx1tax = $connect->prepare($qrtax);
$smtx1tax->execute();
$rowtottax= $smtx1tax->fetchAll();
$totax=$rowtottax[0]['tottax'];

$itemscount1 = count($items1);

$sqlfqty="SELECT tqty FROM salor where id='".$idno."' AND brid='".$branch."' ORDER BY id DESC";

$statementfqty = $connect->prepare($sqlfqty);

if($statementfqty->execute())
{
    $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
}
if($itemscount1<=0) {
    ?><script type='text/javascript'> alert('Item does not exist!');
    window.location.replace("index.php");
    </script>
    <?php
   
   exit;
}
}
if(isset($_GET['type'])&&($_GET['type']=='quot')&&isset($_GET['id'])){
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
$qr = "SELECT * FROM quotdet where pid = '".$output['id']."' AND brid='".$branch."'";
$smtx1 = $connect->prepare($qr);
$smtx1->execute();
$items1= $smtx1->fetchAll();

$qrtax = "SELECT SUM(tottax) as tottax FROM quotdet where pid = '".$output['id']."' AND brid='".$branch."'";
$smtx1tax = $connect->prepare($qrtax);
$smtx1tax->execute();
$rowtottax= $smtx1tax->fetchAll();
$totax=$rowtottax[0]['tottax'];

$itemscount1 = count($items1);

$sqlfqty="SELECT tqty FROM quot where id='".$idno."' AND brid='".$branch."' ORDER BY id DESC";
$statementfqty = $connect->prepare($sqlfqty);

if($statementfqty->execute())
{
    $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
}
if($itemscount1<=0) {
    ?><script type='text/javascript'> alert('Item does not exist!');
    window.location.replace("index.php");
    </script>
    <?php
   
   exit;
}
}
if(isset($_GET['id'])&&isset($_GET['f'])){
$idno=$_GET['id'];
$_SESSION['billno'] = $idno;
$output = array();
$items= array();
$sql= "SELECT * FROM sal WHERE id=$idno";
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


$sqlfqty="SELECT tqty FROM sal where id='".$idno."' AND brid='".$branch."' ORDER BY id DESC";


$statementfqty = $connect->prepare($sqlfqty);

if($statementfqty->execute())
{
    $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
}
if($itemscount<=0) {
    ?><script type='text/javascript'> 
    alert('Item does not exist!');
    window.location.replace("index.php");
    </script>
    <?php
   
   exit;
}
}

if(!isset($_GET['type'])&&($_GET['type']=="")&&isset($_GET['id'])){

$sqlsal="SELECT * FROM sal WHERE id='".$idno."'";


$statementsal = $connect->prepare($sqlsal);

if($statementsal->execute())
{
    $rowsal= $statementsal->fetch(PDO::FETCH_ASSOC);
    $output=$rowsal;
}

$qry_saldet = "SELECT * FROM saldet where pid = $idno";
$stmnt = $connect->prepare($qry_saldet);
$stmnt->execute();
$items1= $stmnt->fetchAll();
$itemscount1 = count($items1);



}
if(isset($_GET['id'])&&isset($_GET['c'])){
$idno=$_GET['id'];
$_SESSION['billno'] = $idno;
$output = array();
$output_det = array();
$items= array();
$sql= "SELECT * FROM sal WHERE id=$idno";
//echo $sql;      
$xquery = $connect->query($sql);
$xquery->execute();
  while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
  {
    $output= $xrow;
  }
$qr = "SELECT * FROM saldet where pid = $idno";
//echo $qr;
$smtx1 = $connect->prepare($qr);
$smtx1->execute();
$items1= $smtx1->fetchAll();
$itemscount = count($items1);

$sqlfqty="SELECT tqty FROM sal where id='".$idno."' AND brid='".$branch."' ORDER BY id DESC";
//echo $sqlfqty;
//die();

$statementfqty = $connect->prepare($sqlfqty);

if($statementfqty->execute())
{
    $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
}
}


 //print_r($items1);
?>
<head>
  <title>Sales Invoice</title>
 
  
<?php 

include("../config/attached_links.php");
$smt = $connect->prepare("SELECT CONCAT(year(from_date),'-',right(year(to_date),2)) as eno from fin_yr where id='".$_SESSION['finid']."'");
$smt->execute();
$inv_finyr = $smt->fetchAll();

$smt = $connect->prepare("select gid , gval1 from  genopt where glist='InTaxper'");
$smt->execute();
$taxvalue = $smt->fetchAll();
$taxrate = $taxvalue[0]['gval1'];
 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}


$smt = $connect->prepare("SELECT sprfx,sno from `branchfinsrno` where brid='$branch' AND finid='".$_SESSION['finid']."'");

$smt->execute();
$invl = $smt->fetchAll();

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
                            <span style="padding-left: 35%; font-size: 23px; text-align: right;">Sales</span>
                            
                            <span style="padding-left:32%;">
                            <?php

                            include("../header.php");

                            ?></span>
                            <!--<a style=" color: #000000; font-size:16px; border: none; margin-left: 85%" onclick="Invpopup()">
                      <span><i class="fa fa-search-plus" aria-hidden="true" title="View Last Invoice Bill?"></i></span></a>-->
                      <span style="float:right;"><button class="btn btn-info btn-md btn-purple-moon btn-rounded " type="button" style="font-size:16px; width: 100% !important; border: none; margin-top: -25px;" onclick="Invpopup()" title="View Last Invoice Bill?">
                      <span>Last Bill</span></button></span></h3>
                        </ul><br>
                </div>
                
                <div class="panel-body" style="margin-top: -15px;">
                    <div class="tab-content">
                        <div class="tab-pane fade in active" id="tab1default">
                          <!-- <div class="container-fluid" style="background-color: #fff"> -->
       
      <!-- <div style="overflow-x:unset;background-color: #fff" class="header" id="myHeader"> -->
         <!-- <h3 style="text-align: center;">New invoice</h3> -->
         <!-- <hr> -->
      
         <div class="row" style="margin-left: -20px">
           <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt" title="Non Editable">Tax :</label></div>
              <div class="col-md-7">
           
             <select id="taxtype"  name="taxtype" class="form-control txtborder" onchange="invoice_generate(this.value)">
           
                   <?php foreach($etype as $e): ?>
                 <option <?php if(isset($output['etype'])&&$output['etype']==$e['id']){?> selected="selected" <?php } ?>  value=<?= $e['id']; ?>>
                    <?= $e['gcap']; ?>
                  </option>
                  <?php
                
                   endforeach; ?>
                </select>
              

              </div>
            </div>
            
            
           </div>

           <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Invoice No.:</label></div>
              <div class="col-md-7">
              <input type="text" name="invoiceno1" id="invoiceno1" value="<?php  if(isset($_GET['c'])){ echo  $invl[0]['sprfx'].'/'.++$invl[0]['sno']; } 
              else if(isset($output['entno'])&& !$_GET['type'] && $_GET['id']){  echo $output['entno'];}
               else { echo $invl[0]['sprfx'].'/'.++$invl[0]['sno']; }?>" align="right" class=" form-control txtborder"  readonly="readonly"  style="margin-left: -18px;width:120%;text-align: right; ">

                <input type="text" name="invoiceno" id="invoiceno" value="<?php  if(isset($_GET['c'])){ echo $invl[0]['sno']; } else if(isset($output['entno'])&& !$_GET['type'] && $_GET['id']){ $a = explode("/", $output['entno']); echo $a[1]; } else{ echo $invl[0]['sno']; }?>" align="right" class=" form-control txtborder"  readonly="readonly"  style="margin-left: -18px;width:120%;text-align: right; display: none;">

                


              </div>
            </div>
            <input type="text"  class="form-control" id="c" name="c" value="<?php echo $_GET['c']; ?>" style="margin-left: -18px;width:120%;text-align: center; display: none" >
            <input type="text"  class="form-control" id="idnoo" name="idnoo" value="<?php if(!isset($_GET['type'])) { echo $idno; } ?>" style="margin-left: -18px;width:120%;text-align: center; display: none" >
            
            
           </div>
            <?php
           // echo $output['acid'];
            if(isset($output['acid'])){
             $id=$output['acid'];
            
            $select_cust="SELECT lid,name,phoneno,lstate,GSTno FROM `accledger` where lid=$id";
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
           <div class="col-md-2" data-tip="[F8]-> list Customers">
            
                <input type="text" name="custname" id="custname" value="<?php if(isset($output1['name'])) { echo $output1['name']; } else { echo ""; }?>" onblur="dispcust(this.value)" style="padding-top:12px;width: 75%;text-align: center;padding: 6px 12px; text-transform: capitalize;" autofocus="true">
                  <input type="text" style="display:none;" name="acid" id="acid" value="<?php if(isset($output1['lid'])) { echo $output1['lid']; } ?>"  >
                    <input type="hidden" name="pid" id="pid"  value="<?php if(isset($idno))echo $idno ?>"  >  

                     <input type="text" name="lstat" style="display:none;"  id="lstat"  value="<?php if(isset($output1['lstate'])) { echo $output1['lstate']; }   ?>"  >
                    <input type="hidden" name="confrm" id="confrm">

                    <div class="button button2 search-btn" id="custpopkey" onclick="venddisplay()" style="width: 10.5%;background-color: transparent;border: none;">
                      <i class="fa fa-search"></i>
                </div>

                    <div class="button button2 plus-btn" id="custpopkey" id="plus_button" onclick="custmerinsert()" style="width: 10.5%;background-color: transparent;border: none;">
                     <i class="fa fa-plus"></i>
             </div>
                
                <div id="overLay"></div>
                <div class="popupBox" id="xPopup"></div>
           </div>

           <div class="col-md-1"><label class="div-txt" id="gst_no_label">GST No : </label></div>
           <div class="col-md-2">
             <input type="text" name="gst_no"  id="gst_no" class="form-control txtborder" readonly="true" style="font-size: 14px; font-weight: bold;" value="<?php if(isset($output1['GSTno'])) { echo $output1['GSTno']; }   ?>">
           </div>

           <div class="col-md-2">
             <div class="row">
              <div class="col-md-5"><label class="div-txt">MOP : </label></div>
              <div class="col-md-7" ><select name="payment"  id="mop" class="form-control txtborder" onchange="set_crdays(this.value)" style="width: 113px;">
                 <?php foreach($paymode as $p): ?>
                    <option  <?php if(isset($output['paymode'])&&$output['paymode']==$p['id']){?> selected="selected" <?php } ?> value=

                    <?= $p['id']; ?>>
                    <?= $p['gcap']; ?>
                  </option>
                <?php endforeach; ?>
                </select></div>

                </div>
           </div>
         </div>
         
         <div class="row" style="margin-left: -20px">
           <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Qtn.No. : </label></div>
              <div class="col-md-7"> <select name="qtnid" id="qtnid" class=" form-control txtborder" onchange="Quotationtype(this.value);">
                   <option value="0">Select</option>
               <?php
               $sqlc="SELECT DISTINCT id,entno,l.name as customer FROM `quot` LEFT JOIN accledger l ON quot.acid=l.lid where brid=$branch AND quot_enttype=1 ORDER BY id DESC";
                $statementc = $connect->query($sqlc);
                $statementc->execute();
                while($rowc=$statementc->fetch(PDO::FETCH_ASSOC))
                {
                        ?> 
                        <option
                        <?php if(isset($output['qtnid'])&&$output['qtnid']==$rowc['id']){ ?> selected="selected" <?php }
                        
                        ?><?php if(isset($_GET['id'])&&$output['id']==$rowc['id'] && $_GET['type']=="quot"){ ?> selected="selected" <?php }
                        
                        ?>
                        value="<?php echo $rowc['id']; ?>" >
                       <?php echo $rowc['entno']." ".substr($rowc['customer'],0,10); ?></option>
                        <?php
                }
                ?>
              
                
                </select></div>
            </div>
            
             
           </div>

           <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Date  : </label></div>
              <div class="col-md-7"><?php 

              $month = date('m');
              $day = date('d');
              $year = date('Y');
              $today = $day . '-' . $month . '-' . $year;
              $due_date= date('d-m-Y', strtotime($today. ' + 1 days'));
              ?>
<input type="text"  class="form-control" id="currentdate" name="currentdate" value="<?php if(isset($output['edate'])){ echo date('d-m-Y',strtotime($output['edate']));}else{ echo $today; }?>"  style="margin-left: -18px;width:120%;text-align: center;" >
           </div>
            </div>
            
             
           </div>

           <div class="col-md-1"><label class="div-txt">Address : </label></div>
           <div class="col-md-2"><textarea  rows="1" cols="40"  name="address" id="address" class="form-control txtborder" style="resize: none; padding: 8.5px;">
               <?php if(isset($output['acadd'])) echo $output['acadd']?>
           </textarea></div>

           <div class="col-md-1"><label class="div-txt">Tel No : </label></div>
           <div class="col-md-2"><input type="text" name="contactno"  id="contactno" class="form-control txtborder" value=" <?php if(isset($output['acphno'])) echo $output['acphno']?>" ></div>


           <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Due Date :</label></div>
              <div class="col-md-7"><input type="text" name="duedate" id="duedate" readonly value="<?php if(isset($output['duedate'])){ echo date('d-m-Y',strtotime($output['duedate']));}else{ echo $due_date; }?>"  class="form-control txtborder due-width" value="0" ></div>
            </div>
            
            </div>
            </div>
           
         <div class="row" style="margin-left: -20px">
           <div class="col-md-2">
            <div class="row">
                <div class="col-md-5"><label class="div-txt">Order : </label></div>
                <div class="col-md-7">
                    <select id="order_type" name="order_type" class="form-control txtborder" onchange="Quotation(this.value);">
                    <option value="">Select</option>
                    <option value="cpo" <?php if(isset($output['ordtype'])&&$output['ordtype']=='cpo'){?> selected="selected" <?php }
                    if(isset($_GET['type'])&&$_GET['type']=='cpo') { ?> selected="selected" <?php }?>>
                    Sales Order</option>
                    <option value="dpo" <?php if(isset($output['ordtype'])&&$output['ordtype']=='dpo'){?> selected="selected" <?php }
                    if(isset($_GET['type'])&&$_GET['type']=='dpo') { ?> selected="selected" <?php }?>>
                    Proforma</option>
                </select>
                </div>
                 
            </div></div> 
            <div class="col-md-2">
            <div class="row">
               
               <div class="col-md-5"><label class="div-txt">Order No. : </label></div>
                 <div class="col-md-7">
                <select name="order_id" id="order_id" onchange="Quotation(this.value);" class="form-control txtborder" style="margin-left: -18px;width:120%;text-align: center;">
                <option value="0">Select</option>
                <?php
                if(isset($_GET['type'])&&!isset($_GET['f'])&&!isset($_GET['id'])){
                if(isset($_GET['type'])&&$_GET['type']=='cpo'){
                    $sqlqtn="SELECT id,entno,l.name as customer FROM cpo LEFT JOIN accledger l ON cpo.acid=l.lid  where id not in(select ordid from sal WHERE ordtype='cpo') AND brid='".$branch."'  ORDER BY id DESC";
                    $statementqtn = $connect->prepare($sqlqtn);
                
                if($statementqtn->execute())
                {
                    while($rowqtn = $statementqtn->fetch(PDO::FETCH_ASSOC)){
                 
              
               ?>
               <option <?php if(isset($rowqtn['id'])==$_GET['id']){ ?> selected <?php } ?> value="<?php echo $rowqtn['id']; ?>"><?php echo $rowqtn['entno']." ".substr($rowqtn['customer'],0,10); ?></option>
               
               <?php
                }
                }
                }
                if(isset($_GET['type'])&&$_GET['type']=='dpo'){
                  $sqlqtn="SELECT id,entno,l.name as customer FROM salor LEFT JOIN accledger l ON salor.acid=l.lid where id not in(select ordid from sal WHERE ordtype='dpo') AND brid='".$branch."'  ORDER BY id DESC"; 
                  $statementqtn = $connect->prepare($sqlqtn);
                
                if($statementqtn->execute())
                {
                    while($rowqtn = $statementqtn->fetch(PDO::FETCH_ASSOC)){
                 
              
               ?>
               <option <?php if(isset($rowqtn['id'])==$_GET['id']){ ?> selected <?php } ?> value="<?php echo $rowqtn['id']; ?>"><?php echo $rowqtn['entno']." ".substr($rowqtn['customer'],0,10); ?></option>
               
               <?php
                }
                }
                }
                
                }
                if(isset($_GET['type'])&&!isset($_GET['f'])&&isset($_GET['id'])){
                if(isset($_GET['type'])&&$_GET['type']=='cpo'){
                     $sqlqtn="SELECT id,entno,l.name as customer FROM cpo LEFT JOIN accledger l ON cpo.acid=l.lid  where brid='".$branch."'  ORDER BY id DESC";
                     $statementqtn = $connect->prepare($sqlqtn);
                
                if($statementqtn->execute())
                {
                     while($rowqtn = $statementqtn->fetch(PDO::FETCH_ASSOC)){
                  
              
               ?>
               <option <?php if(isset($rowqtn['id'])==$_GET['id']){ ?> selected <?php } ?> value="<?php echo $rowqtn['id']; ?>"><?php echo $rowqtn['entno']." ".substr($rowqtn['customer'],0,10); ?></option>
               
               <?php
                } 
                }
                }
                if(isset($_GET['type'])&&$_GET['type']=='dpo'){
                   $sqlqtn="SELECT id,entno,l.name as customer FROM salor LEFT JOIN accledger l ON salor.acid=l.lid where brid='".$branch."'  ORDER BY id DESC";  
                   $statementqtn = $connect->prepare($sqlqtn);
                
                if($statementqtn->execute())
                {
                     while($rowqtn = $statementqtn->fetch(PDO::FETCH_ASSOC)){
                  
              
               ?>
               <option <?php if(isset($rowqtn['id'])==$_GET['id']){ ?> selected <?php } ?> value="<?php echo $rowqtn['id']; ?>"><?php echo $rowqtn['entno']." ".substr($rowqtn['customer'],0,10); ?></option>
               
               <?php
                } 
                }
                }
                
                }
                if(isset($_GET['f'])){
                if(isset($output['ordtype'])&&$output['ordtype']=='cpo'){
                   $sqlqtn="SELECT id,entno,l.name as customer FROM cpo LEFT JOIN accledger l ON cpo.acid=l.lid  where brid='".$branch."'  ORDER BY id DESC";
                    $statementqtn = $connect->prepare($sqlqtn);
                
                if($statementqtn->execute())
                {
                     while($rowqtn = $statementqtn->fetch(PDO::FETCH_ASSOC)){
                
               ?>
               <option <?php if(isset($rowqtn['id'])==$output['order_id']){ ?> selected <?php } ?> value="<?php echo $rowqtn['id']; ?>"><?php echo $rowqtn['entno']." ".substr($rowqtn['customer'],0,10); ?></option>
               
               <?php
                }
                } 
                }
                if(isset($output['order_type'])&&$output['order_type']=='dpo'){
                   $sqlqtn="SELECT id,entno,l.name as customer FROM salor LEFT JOIN accledger l ON salor.acid=l.lid where brid='".$branch."'  ORDER BY id DESC"; 
                    $statementqtn = $connect->prepare($sqlqtn);
                
                if($statementqtn->execute())
                {
                     while($rowqtn = $statementqtn->fetch(PDO::FETCH_ASSOC)){
                
               ?>
               <option <?php if(isset($rowqtn['id'])==$output['order_id']){ ?> selected <?php } ?> value="<?php echo $rowqtn['id']; ?>"><?php echo $rowqtn['entno']." ".substr($rowqtn['customer'],0,10); ?></option>
               
               <?php
                }
                } 
                }
                 
                }
                 if(isset($_GET['id'])){
                if(isset($output['ordtype'])&&$output['ordtype']=='cpo'){
                   $sqlqtn="SELECT id,entno,l.name as customer FROM cpo LEFT JOIN accledger l ON cpo.acid=l.lid  where brid='".$branch."'  ORDER BY id DESC";
                 $statementqtn = $connect->prepare($sqlqtn);
                 if($statementqtn->execute())
                {
                     while($rowqtn = $statementqtn->fetch(PDO::FETCH_ASSOC)){
                
               ?>
               <option <?php if(isset($rowqtn['id'])==$output['ordid']){ ?> selected <?php } ?> value="<?php echo $rowqtn['id']; ?>"><?php echo $rowqtn['entno']." ".substr($rowqtn['customer'],0,10); ?></option>
               
               <?php
                }
                }
             }
                if(isset($output['ordtype'])&&$output['ordtype']=='dpo'){
                   $sqlqtn="SELECT id,entno,l.name as customer FROM salor LEFT JOIN accledger l ON salor.acid=l.lid where brid='".$branch."'  ORDER BY id DESC"; 
                   $statementqtn = $connect->prepare($sqlqtn);
                 if($statementqtn->execute())
                {
                     while($rowqtn = $statementqtn->fetch(PDO::FETCH_ASSOC)){
                
               ?>
               <option <?php if(isset($rowqtn['id'])==$output['ordid']){ ?> selected <?php } ?> value="<?php echo $rowqtn['id']; ?>"><?php echo $rowqtn['entno']." ".substr($rowqtn['customer'],0,10); ?></option>
               
               <?php
                }
                }
                }
               
                
                   
                }
                ?>
                </select>
                </div> 
            </div>
           </div>
          <div class="col-md-1"><label class="div-txt" style="display: none;">Qtn.No. : </label></div>
           <div class="col-md-2">

           </div>
            <div class="col-md-1"><!-- <label class="div-txt" id="gst_no_label">GST No : </label> --></div>
           <div class="col-md-2"><!-- <input type="text" name="gst_no"  id="gst_no" class="form-control txtborder" readonly="true" style="font-size: 14px; font-weight: bold;"> --></div>
          <div class="col-md-2">
             <div class="row">
              <div class="col-md-5"><label class="div-txt">Cr.Days :</label></div>
              <div class="col-md-7"><input type="text" name="crdays" id="crdays" onkeyup="crfunction(this.value)" class="form-control txtborder due-width" value="1" style="text-align: center;"></div>

                </div>
           </div></div>

          
         
                
              
       
      <hr>
     

  <section class="row"  ng-app="invoice" ng-controller="InvoiceController" style="margin-top: -30px;">
    <div style="overflow:auto;height: 400px; ">
      
      
    <table class="table table-hover" id = "pricetable" >
<thead style="font-size:10px;">
     <tr>
         <th width="1%">Sr. No</th>
        <th width="6%">Barcode</th>
        <th>Item</th>
        <th width="6%">Unit</th>
         <th width="6%" class="text-right">Qty</th>
        <th width="7%" class="text-right">Rate</th>
        <th width="7%" class="text-right">Amount</th>
        <th width="4%" class="text-right">Disc%</th>
        <th width="5%" class="text-right">Disc.Amt</th>
        <th width="7%" class="text-center">TaxType</th>
         <th width="6%" class="text-right">Tax</th>
         <th width="6%" class="text-right">Cess</th>

        <th width="10%" class="text-right">Gr.Amt</th>
        <th width="10%" class="text-right">Total</th>
        <th width="1%">Delete</th>
                              
      </tr>
      </thead>
      <tbody >
          
        <tr ng-repeat="item in invoice.items">
      <td width="1%"><label style="padding-top: 6px">{{$index + 1}}</label></td>
    
      <td width="7%" >
        
          <input type="text" class="form-control table-hight"
          placeholder="Search"  id="barcode{{$index}}" onkeyup="new_itemkey(this.id);" autofocus="autofocus"  ng-model="item.barcode" name="barcode[]" maxlength="16" ng-model="order" onchange="displayrate(event,this.id);" onfocus="choose_cust(this.id)"/>
          <input type="text" name="code[]"   id="code{{$index}}" ng-model="item.code"  class="form-control table-hight" readonly="" />
          
    </td>
      
      <td  class="td-padding" width="14%">
         <input type="text" name="saldetid[]" id="saldetid{{$index}}" style="display: none;"   ng-model="item.saldetid" />
    
        
        <div style="display: table;" data-tip="[F8]->list Items">
           
        <input type="text" name="name[]" id="name{{$index}}" ng-model="item.name"  class="form-control table-hight" placeholder="Search by Name" onkeyup="itemkey(this.id);" onfocus="choose_cust(this.id)"/>
         <span class="input-group-addon table-hight">
            <i class="fa fa-search" id="search{{$index}}" onclick="display(this.id)"></i>
          </span>
           </div>
 <input type="text" name="lnotes[]" id="lnotes{{$index}}"  ng-model="item.lnotes" class="form-control table-hight" placeholder="Enter Remarks" onClick= "addd_descrpt(this.id)" autocomplete="off" />
        <input type="text" name="itemid[]" id="itemid{{$index}}" style="display: none;" ng-model="item.id" />
        <input type="text" name="bcode[]" id="bcode{{$index}}" style="display: none;" ng-model="item.bCode" />
        <input type="text" name="sgst[]" id="sgst{{$index}}" style="display: none;" ng-model="item.sgst" />
        <input type="text" name="cgst[]" id="cgst{{$index}}" style="display: none;" ng-model="item.cgst" />
        <input type="number" name="inclusive[]" id="inclusive{{$index}}" style="display: none;" ng-model="item.inclusive" />
      </td>
      <td class="td-padding" width="6%">
      


<select id="unitmode{{$index}}" ng-selected="true" ng-model="item.unitmode" name="unitmode[]" class="form-control txtborder table-hight" onchange="getUnit(this.value,this.id);">
                   <?php foreach($unitmode  as $e): ?>
                    <option value=<?php echo $e['id']; ?>>
                    <?php echo $e['name']; ?>
                  </option>
                <?php endforeach; ?>
                </select>






        <!--<input type="text" name="unit[]" id="unit{{$index}}" ng-model="item.unitmode"    class="form-control table-hight"   /> -->
        <input type="text"  name="mainunit[]" style="display: none;" id="mainunit{{$index}}" ng-model="item.mainunit" />
        
      </td>
      <td class="td-padding" width="4%"><input type="number" ng-model="item.qty"   id="qty{{$index}}"  name="qty[]" style="text-align: right;"  onchange="findtotal(this.id)"   class="form-control table-hight"    /></td>
      <td class="td-padding" width="6%">
        <div style="display: table;">
          <input type="number" id="enqrate{{$index}}" onchange="findtotal(this.id)" ng-model="item.enqrate" name="enqrate[]" style="text-align: right;" class="form-control table-hight" />
      <input type="number" id="salerate{{$index}}" name="salerate[]"  style="text-align: right;display: none;" ng-model="item.salerate"  class="form-control table-hight"  />
          
        </div>
      </td>

      <td class="td-padding" width="6%"><input type="number"  ng-model="item.amount"  name="amount[]" readonly="readonly" id="amount{{$index}}"  class="form-control table-hight" readonly style="background: #cbcaca;text-align: right;"  /></td>

      <td class="td-padding" width="4%"><input type="number" ng-model="item.disc" id="disc{{$index}}" name="disc[]" onkeyup="findtotal(this.id)" class="form-control table-hight" style="text-align: right;"    /></td>

      <td class="td-padding" width="5%"><input type="number" ng-model="item.discamt" id="discamt{{$index}}" name="discamt[]" onchange="disc_calc(this.value,this.id)"    class="form-control table-hight" style="text-align: right;"  value="0" /></td>
      
       <td class="td-padding" width="8%">
       <select id="tytax{{$index}}" <?php if($idno) { ?> ng-model="item.types" <?php } ?> name="tytax[]"  onchange="findtotal(this.id)" class="form-control txtborder table-hight" >
            <opton value="">--select Tax Type--</opton>
                   <?php foreach($typetax as $t): ?>
                    <option value=

                    <?= $t['gval1']; ?>>
                    <?= $t['gcap']; ?>
                  </option>
                <?php endforeach; ?>
        </select>
        </td>




      



         <td class="td-padding" width="7%"><input type="number" ng-model="item.taxable" id="taxable{{$index}}" name="taxable[]"  class="form-control table-hight" readonly style="background: #cbcaca;text-align: right;" /></td>
         
  <td> <input type="number"   id="cess1{{$index}}" name="cess1[]"  ng-model="item.cess" class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  />



         <input type="number"  ng-model="item.cess" id="cess{{$index}}" name="cess[]"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right; display:none;"  /></td>


      <td class="td-padding" width="10%"><input type="number" ng-model="item.grossamount" id="grossamount{{$index}}" name="grossamount[]" readonly style="background: #cbcaca;text-align: right;"  class="form-control table-hight"  /></td>
      <td class="td-padding" width="9%"><input type="number" name="ptotal[]" ng-model="item.ptotal" id="ptotal{{$index}}" readonly="readonly"  style="text-align: right;background: #cbcaca"  value="0.00" class="form-control table-hight" ng-focus="add()"  onfocusout="runScript(this.id)" / ></td>
      <td class="td-padding" width="2%"><button type="button" class="nor_imgclass close-btn" tabindex="1"  ng-click="remove($index)"><i class="fa fa-times" style="color: #fff;"></i></button></td>
      <!--<td><button type="button" class="btn btn-primary" ng-click="add()">+</button></td>-->
    </tr>
    <tr>
     <td><button type="button" class="btn btn-info btn-xs newcol-btn" ng-click="add()">+ New</button>
     </td>  
     <td></td>
     <td></td>
     <td style="display: none;">Total : </td>
     <td style="display: none;"><input type="text" name="grandtotal" ng-model="grandtotal" id="grandtotal" class="form-control" /> </td>
   </tr>

 </tbody>
    </table>
    <div id="history_item" style="width: 500px; float: right;"></div>
  </div>
  

<!--purchase test-->
<table class="table" >
      <tr>
  <td width="8%" style="vertical-align: middle;"><label>Transportation No</label></td>
       <td width="7%" class="text-right td-padding">
                 
                     <input list="transno" name="transno" value="<?php if($idno) { echo $output['transno']; } ?>" style="text-transform: uppercase;" class=" form-control form table-hight">
                      <?php
            $bb = $connect->prepare("SELECT DISTINCT transno from `sal`");

$bb->execute();
$bbb = $bb->fetchAll();
?>
  <datalist id="transno">
      <?php foreach($bbb as $b): ?>
    <option value=" <?= $b['transno']; ?>">
     <?php endforeach; ?>
  </datalist></td>
  
        <td width="4%" style="vertical-align: middle;text-align: right;"><label>T.Qty </label></td>
         <td width="5%" class="text-right td-padding"><input type="text" name="totqty" id="totqty" readonly value="<?php if(isset($output['tqty']))echo $output['tqty']; else echo "0.00";?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>

       <td width="4%" class="text-right" style="vertical-align: middle;"><label>T.Amount </label></td>
         <td width="8%" class="text-right td-padding"><input type="text" name="totalamt1" id="totalamt1" readonly align="right" value="<?php if(isset($output['tamt'])) echo $output['tamt']; else echo "0.00";?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>

        <td width="4%" class="text-right" colspan="2"><label id="label_cgst">CGST</label></td>

        <td  width="7%" class="text-right" colspan="2">
          <input type="number" name="totalcgst" value="<?php if(isset($output['cgstamt'])) echo $output['cgstamt']; else echo "0.00";?>" id="totalcgst"  style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly>
        </td>

         <td width="4%"> <label id="label_sgst">SGST</label></td>
        <td width="7%"><input type="number" name="totalsgst" id="totalsgst" value="<?php if(isset($output['sgstamt'])) echo $output['sgstamt']; else echo "0.00";?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>

        <td width="4%"><label id="label_igst">IGST</label>
        <td  width="8%"><input type="number" name="totaltaxable" id="totaltaxable" value="<?php if(isset($output['igstamt'])) echo $output['igstamt']; else echo "0.00";?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
      <td width="4%"><label id="label_cess_1">CESS</label></td>
             <td  width="7%"> <input type="number"   value="<?php if(isset($output['totcess'])) echo $output['totcess']; else echo "0.00";?>"    id="cess_1{{$index}}" name="cess_1"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  /></td>

<td width="6%" class="text-right" style="vertical-align: middle;"><label>Net Amount</label></td>
        <td width="10%" class="text-right td-padding"><input type="text" name="netamt1" id="netamt1" value="<?php if(isset($output['netamt'])) echo $output['netamt']; else echo "0.00";?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="1%"></td>
                              
      </tr>
    
    
      <tr>
       <td style="margin-right: -30px;"><label>Enter By </label></td>

        <td colspan="2"><select name="employee" class="form form-control table-hight" disabled>
               
                    <option value=<?= $_SESSION['userid']; ?>>
                    <?= $_SESSION['u_name']; ?>
                  </option>
               
              </select></td>
              <td colspan="2"></td>
            <td colspan="4">  
        <label class="div-txt">Cash Recieved :</label></td>
     <td colspan="2"> <input type="number" name="rcvamt" id="rcvamt" onblur="receivedamt()" onkeyup="receivedamt()" value="<?php if(isset($output['rcvamt'])) echo $output['rcvamt']; else echo "0.00";?>" style="text-align: right;width: 100%" class=" form-control txtborder">
      </td>
        <td>
        <label  class="div-txt">Balance</label></td>
         <td><label id="label1"  class="div-txt" style="text-align: left;"><?php if(isset($output['balamt'])) echo round($output['balamt']); else echo "0.00";?></label></td>
       </div>
            </tr>
          </table>




<div class="container-fluid">
  <div class="row" style="margin-top: -30px;">
    
    <div class="col-sm-8">
    <ul class="nav nav-tabs navbar-expand-md" data-toggle="collapse"  id="tab_make">
    <li class="active"><a data-toggle="tab" href="#General">Bill Details</a></li>
    <li><a data-toggle="tab" href="#Settings">Dealers Info</a></li>
    <li><a data-toggle="tab" href="#Terms">Terms & Conditions</a></li>
    
    </ul>
<div class="tab-content" style="padding-bottom:12px;padding-right: 2px;padding-left:2px;">
  <div id="General" class="tab-pane fade in active" style="padding-top:10px;padding-right: 8px;">
    <div style="overflow-x:unset;">
     

     <div class="row" style="padding-top: 6px;">
  <div class="col-md-2"><label>GrossTotal : </label></div>
  <div class="col-md-3"><input type="text" name="grosstotal" id="grosstotal" value="<?php if(isset($output['tgamt'])) echo $output['tgamt']; else echo "0.00";?>" readonly="readonly" style="text-align: right;width: 60%;background: #cbcaca" class=" form-control" readonly ></div>
  <div class="col-md-2"> <label>Other Add : </label></div>
  <div class="col-md-5"><input type="number" name="oaamount" id="oaamount" value="<?php if(isset($output['oaamt'])) echo $output['oaamt']; else echo "0.00";?>" style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 20%;padding: 6px 12px;" onchange="getOtax('oa');">
          <input type="text" name="oadesc" id="oadesc" value="<?php if(isset($output['oadesc'])) echo $output['oadesc']; else echo "";?>" style="padding-top:9px;text-align: left;width: 38%;height: 34px;border-radius:4px;padding: 6px 12px;">
<select type="text" name="oataxtype" id="oataxtype" style="padding-top:9px;text-align: left;width: 38%;height: 34px;border-radius:4px;padding: 6px 12px;" onchange="getOtax('oa');">
            <option value="0">--Select Tax Type--</option>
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
          <input type="text" name="oddesc" id="oddesc" value="<?php if(isset($output['oddesc'])) echo $output['oddesc']; else echo "";?>" style="padding-top:9px;text-align: left;width: 38%;height: 34px;border-radius:4px;padding: 6px 12px;">
          <select type="text" name="odtaxtype" id="odtaxtype" style="padding-top:9px;text-align: left;width: 38%;height: 34px;border-radius:4px;padding: 6px 12px;" onchange="getOtax('od');">
            <option value="0">--Select Tax Type--</option>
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
           <div class="col-md-3"><input type="number" name="totaltaxable" id="totaltaxable" value="<?php if(isset($totax)) echo $totax; else echo "0.00";?>" style="text-align: right;width: 60%;background: #cbcaca" class="form-control txtborder" readonly></div>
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
           <div class="col-md-2"><label>Sell Terms : </label></div>
           <div class="col-md-4"><input type="text" name="sterms" id="sterms" class=" form-control"  value="<?php if(isset($output['sterms'])) echo $output['sterms']; else echo "50% ADVANCE 50% ON DELIVERY";?>"  ></div>
         </div>

    </div>
  </div>
<div id="Settings" class="tab-pane fade" style="padding-top:37px;">
          <table>
    <tbody style="font-size:11px;font-weight:400;">
        <tr>
          <td>
          <label>Delivered By: &nbsp;</label>
          </td>
          <td>
          <input type="text" name="delvby" id="delvby" value="<?php if(isset($output['delvby'])) echo $output['delvby']; else echo "";?>"  class=" form-control txtborder">
          </td>
          <td>
          <label>Received By: &nbsp;</label>
          </td>
          <td>
          <input type="text" name="recvby" id="recvby" value="<?php if(isset($output['recvby'])) echo $output['recvby']; else echo "";?>"  class=" form-control txtborder">
          </td>
          
          
        </tr>
      </tbody>
    </table>
  </div>
  
  
   <div id="Terms" class="tab-pane fade" style="padding-top:37px;">
    
    <?php
$sqltm="SELECT gtxt2 FROM `genopt` WHERE glist='Termncond' ORDER BY `genopt`.`id` DESC";
$statementtm = $connect->prepare($sqltm);
if($statementtm->execute())
{
    $rowtm = $statementtm->fetch(PDO::FETCH_ASSOC);
    
}
?>
   
    
 
    
  <textarea id="myArea1" style="height: 100px; width:760px; border: 1px solid #000;" name="tcond">
 
  </textarea><br>
  <button onClick="toggleArea1();" class="btn btn-info btn-xs" type="button">Change</button>

<script src="../nicEdit.js" type="text/javascript"></script>
<script>
  // window.addEventListener('beforeunload', function (e) {  
// e.preventDefault();  
// e.returnValue = 'http://erp.ayjsoft.com/';  
// });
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
  
  
  
  
  </div>
</div>
  <div class="col-sm-4" style="margin-top: -55px;"><br>
       
     
      
       <div class="row">
        <div class="col-md-6 col-sm-6 text-danger h4"><label   class="div-txt" style="color: #C0392B;">Net Amount</label></div>
         <div class="col-md-6 col-sm-6 text-danger h4" ><label  id="label2" class="div-txt" style="text-align: left;"><?php if(isset($output['netamt'])) echo $output['netamt']; else echo "0.00";?></label></div>
       </div>
       <div class="row">
            <div class="col-md-2 col-sm-2">
        <!--   <button type="button" class="print-btn" style="width: 100%" id="print" title="Save & Print">
             <i class="fa fa-print" style="margin-top: -9%"></i>&nbsp;
          </button> -->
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
    
</div>

     </form>



                        

<div class="tab-pane fade" id="tab2default"> 
                           
                       
<form name="test" autocomplete="off">
                          <div class="row">
                            <div class="col-md-2 col-md-offset-1"><label style="text-align: left;">From Date</label><input type="text"  class="form-control" id="dfrom" name="dfrom" value="<?php echo $today; ?>"></div>
                            <div class="col-md-2"><label style="text-align: left;">To Date</label><input type="text" name="dto" class="form-control" id="dto" value="<?php echo $today; ?>"></div>
                           <div class="col-md-2"><label style="text-align: left;">Search By</label><select id="searchby"  name="searchby" class="form-control">
                             <option value="3">Customer Name</option>
                  <option value="1">Bill Type</option>
                  <option value="2">Invoice No</option>
                 <option value="4">Employee Name</option>
                </select></div>

                            <div class="col-md-3"><label style="text-align: left;">Description</label><input type="text" name="searchby_value"  id="searchby_value" class="form-control"></div>
                            <div class="col-md-2"><button type="button" class="btn searchB" onclick="getsid()">Search...<i class="fa fa-search"></i></button></div>
                           </div> <br><br> 
                            <div class="col-md-2 col-md-offset-1">
                           <input type="checkbox" id="decln" onclick="gets_decln()">&ensp;<b>Show Declaration Only</b></div>
                        
<div id="result">
      
    </div>
                        </div>

     </form>

                    </div>
                    

 <!-- The Modal -->
 <div id="rmyModal" class="rmodal">

  <!-- Modal content -->
  <div class="rmodal-content">
    <div class="rmodal-header">
      <span class="rclose">&times;</span>
      <h4 style="margin-top: 6px; margin-bottom: 4px; text-align : center;">Remainders<a href="../remainder/"  target="_blank"><span style="text-align:right; float:right; padding-right:10%; color: #e0dcdc;"><i class="fas fa-arrow-right"></i></span></a></h4>
      
    </div>
    <div class="rmodal-body">
    <?php
    $rem_today =  date('Y-m-d');
   $sql="SELECT r.Id, r.rdt, r.remfrom, r.remlist, r.rstatus, r.salid, s.entno FROM `remindr` r 
    LEFT JOIN sal s ON r.salid=s.id WHERE r.rdt>='$rem_today' AND rstatus!=3 AND r.brid='".$branch."' AND remfrom='SALES' ORDER BY r.Id DESC LIMIT 25";
  

$statement = $connect->prepare($sql);

if($statement->execute())
{
 $count = $statement->rowCount();



?> 

<table class="table table-striped table-bordered" cellspacing="0" width="100%" id="result">
          <thead>
          <tr>
                <th style="font-size: 11px; text-align:center; background-color: #fff; color: #000000; padding: 2px; font-weight: 800;">Date</th>
                <th style="font-size: 11px; background-color: #fff; color: #000000; padding: 2px; font-weight: 800;">From</th>
                <th style="font-size: 11px; background-color: #fff; color: #000000; padding: 2px; text-align:center; font-weight: 800;">Entry No.</th>
                <th style="font-size: 11px; background-color: #fff; color: #000000; padding: 2px; font-weight: 800;">List</th>
                <th style="font-size: 11px; text-align:center; background-color: #fff; color: #000000; padding: 2px; font-weight: 800;">Status</th>
           </tr>
            </thead>    
        

    <?php 
    if($count>0){
    $i=0;
    while($row = $statement->fetch(PDO::FETCH_ASSOC))
    {
        $i++;
       
        $smt = $connect->prepare("select id, gid, gcap from  genopt WHERE glist='ENQSTATUS' AND gid='".$row['rstatus']."'");
        $smt->execute();
        $enqstatus= $smt->fetch(PDO::FETCH_ASSOC);
       
            
        ?>
           <tr>
                <td style="text-align:center; padding: 2px;"><?php echo date('d-m-Y', strtotime($row['rdt']));  ?>
               </td>
                <td style="padding: 2px; text-align: left;"><?php echo $row['remfrom'] ?></td>
                <td style="padding: 2px; text-align: center;"><?php echo $row['salid']; ?></td>
                <td style="padding: 2px; text-align: left;"><?php echo $row['remlist'] ?></td>
                <td style="text-align:center; padding: 2px;"><?php echo $enqstatus['gcap']; ?></td>         
            </tr>
            
          
          <?php

        }
      }}

?>
      
 </table>     
      
      
      
    </div></div></div>
<div id="InvModal" class="modals">

  <!-- Modal content -->
  <div class="modal-contents">
    <span class="close" onclick="closecust">&times;</span>
    <br>
   
  <?php 
 //print_r($_SESSION);
$query_com = "SELECT * FROM `company` WHERE id='".$_SESSION['company']."'";
$statement_company = $connect->prepare($query_com);
if($statement_company->execute())
{
  $row_com = $statement_company->fetch(PDO::FETCH_ASSOC);
  //print_r($row_com);
  ?>
  <div id="printMe" style="width:100%; font-size:14px;">
      
        

          <div  style="font-size:18px; float: center;
      text-align: center;"><b>
            <?php echo $row_com['name']; ?></b><br>
            <span style="font-size:15px; padding-top: 15px; float: center;
      text-align: center;">
      
 <?php     
$query_branch = "SELECT * FROM `branch` WHERE id='".$branch."'";
$statement_branch = $connect->prepare($query_branch );
if($statement_branch ->execute())
{
  $row_branch = $statement_branch ->fetch(PDO::FETCH_ASSOC);
  //print_r($row_com);
echo $row_branch ['name']; 

}
?>
          </span>
                        
          </div>
          
      <div style="float: center;text-align: center;">
          <div style="font-size:14px;">
          <?php echo $row_branch['address']; ?>
          </div>
          <div style="font-size:14px;">
            <?php echo $row_branch['email']; ?>,
            </span><?php echo $row_branch['website']; ?><br>
            Phone:<span  style="font-weight: bold;"><?php echo $row_branch['tel']; ?></span><br>
            GST.No.:<span  style="font-weight: bold;"><?php echo $row_branch['GSTNO']; ?></span>
        </div>
      </div>

<!--<div style="font-weight: bold; font-size:14px; ">GST.No.:<?php echo $row_branch['GSTNO']; ?></div>-->
<?php
}
$query_invb = "SELECT MAX(id) as sno FROM `sal`";
$statement_invb = $connect->prepare($query_invb);
if($statement_invb->execute())
{
  $rowinvbranch = $statement_invb->fetch(PDO::FETCH_ASSOC);
}

$bid=$rowinvbranch['sno'];
$query_inv = "SELECT * FROM `sal` WHERE id='".$bid."'";

$statement_inv = $connect->prepare($query_inv);
if($statement_inv->execute())
{
  $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
  //print_r($row_inv);
  ?>



      <div  style="text-align:center; width:100%; margin-top: 5px; float:center; font-size:14px;">CASH BILL</div>
      
        
        <div style="float:left;
     
      text-align:left; font-size: 14px;">Inv.No.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo $row_inv['entno']; ?></div>


      <?php
      $originalDate = $row_inv['edate'];
  $newDate = date("d/m/Y", strtotime($originalDate));
      ?>

        <div style="float:right; font-size: 14px;

      text-align:right;">Date : <?php echo $newDate; ?></div><br>
        <div style="float:left; font-size: 14px;
     
      text-align:left;">Customer:

          <?php
            $query_custs = "SELECT * FROM `accledger` WHERE lid='".$row_inv['acid']."'";
            //echo $query_custs;
            $statement_custs = $connect->prepare($query_custs);
            if($statement_custs->execute())
            {
              //echo "sdfsad";
              $row_custs = $statement_custs->fetch(PDO::FETCH_ASSOC);
              echo $row_custs['name'];
            }
          ?>

    </div>
      <div  style="float:center; font-size: 14px;
     
      text-align:right;">User : 
      <?php
            $query_user = "SELECT * FROM `mst_user` WHERE userid='".$row_inv['usrid']."'";
            //echo $query_user;
            $statement_user = $connect->prepare($query_user );
            if($statement_user ->execute())
            {
              $row_user = $statement_user ->fetch(PDO::FETCH_ASSOC);
              echo $row_user ['username'];
            }
          ?></div>
      


      <table style="width: 100%; margin-top: 5px; font-size: 14px;">
        <thead>

          <tr>
            <th style="font-size: 14px; padding:5px;">Sr.</th>
            <th style="text-align: left; font-size: 14px; padding:5px;">Item</th>
            <th style="text-align: right; font-size: 14px; padding:5px;">Qty</th>
            <th style="text-align: right; font-size: 14px; padding:5px;">Rate</th>
            <th style="text-align: right; font-size: 14px; padding:5px;">Amt</th>
            <th style="text-align: right; font-size: 14px; padding:5px;">&nbsp;Tax(%)</th>
            <th style="text-align: right; font-size: 14px; padding:5px;">Net Amt</th>
          </tr>
        </thead>
        <tbody>

<?php
$pid= $row_inv['id'];
$query_itm = "SELECT * FROM `saldet` WHERE pid='".$pid."'";
$statement_itm = $connect->prepare($query_itm);
if($statement_itm->execute())
{
$i=1;
 while( $row_itm = $statement_itm->fetch(PDO::FETCH_ASSOC))
 { //print_r($row_inv);
  ?>

          <tr>
            <td style="font-size: 14px; padding:5px;"><?php echo $i++; ?></td>
            <td style="font-size: 14px; padding:5px; text-align: left;">
            <?php
            if($row_itm['icode']==100)
            {
              $str="Vegitables & Fruits";  
            }
            else{
            $query_itmn = "SELECT * FROM `mst_item` WHERE barcode='".$row_itm['ibarcode']."'";
            $statement_itmn = $connect->prepare($query_itmn);
            if($statement_itmn->execute())
            {
              $row_itmn = $statement_itmn->fetch(PDO::FETCH_ASSOC);
              $str=$row_itmn['name'];
              if (strlen($str) > 10){
              $str = substr($str, 0, 10);
            }
            }
            }
              echo $str;
            
             ?>
            </td>
            <td style="text-align: right; font-size: 14px; padding:5px;">
            <?php echo $row_itm['qty']; ?>
            <span style="font-size: 14px;"><?php
            $query_unit = "SELECT * FROM `mst_unit` WHERE id='".$row_itmn['mainunit']."'";
            $statement_unit = $connect->prepare($query_unit);
            if($statement_unit->execute())
            {
              $row_unit = $statement_unit->fetch(PDO::FETCH_ASSOC);
              $unit=$row_unit['name'];
              if($unit!=''){
              echo '('.$row_unit['name'].')';
            }
          }
             ?></span></td>
            <td style="text-align: right; font-size: 14px; padding:5px;"><?php echo $row_itm['irate']; ?></td>
            <td style="text-align: right; font-size: 14px; padding:5px;"><?php echo $row_itm['amt']; ?></td>
            <td style="text-align: right; font-size: 14px; padding:5px;"><?php echo $row_itmn['igstper']; ?>%</td>
            <td style="text-align: right; font-size: 14px; padding:5px;"><?php echo $row_itm['netamt']; ?></td>
          </tr>
<?php
}
}
?>
        </tbody>
      </table>
      
         
          <div style="width:45%; margin-top: 5px; float: left; text-align: right; font-size: 14px;">Tot.Qty:<?php echo $row_inv['tqty']; ?></div>
          
          <div style="font-size: 14px; margin-top: 5px; text-align: right; float:left; width:30%;">Tot.Amt.&nbsp;:</div><div style="font-size: 14px; margin-top: 5px; text-align: right; float:right; width:25%;"><?php echo $row_inv['tamt']; ?></div><br>
         <div style="font-size: 14px; text-align: right; float:left; width:75%;">Disc.Amt.&nbsp;:</div><div style="font-size: 14px; text-align: right; float:right; width:25%;"><?php if($row_inv['docdiscamt']=='') { ?>0.00 <?php } else { echo $row_inv['docdiscamt']; } ?></div><br>
          
          <div style="font-size: 14px; text-align: right; float:left; width:75%;">Tax.Amt.&nbsp;:</div><div style="font-size: 14px; text-align: right; float:right; width:25%;">
            <?php if($row_inv['tigst']=='') { ?>0.00 <?php } else { echo $row_inv['tigst']; } ?></div><br>
          
          <div style="font-size: 14px; text-align: right; float:left; width:75%;">CGST&nbsp;:</div><div style="font-size: 14px; text-align: right; float:right; width:25%;">
            <?php if($row_inv['tcgst']=='') { ?>0.00 <?php } else { echo $row_inv['tcgst']; } ?></div><br>
          
          <div style="font-size: 14px; text-align: right; float:left; width:75%;">SGST&nbsp;:
           </div><div style="font-size: 14px; text-align: right; float:right; width:25%;"> <?php if($row_inv['tsgst']=='') { ?>0.00 <?php } else { echo $row_inv['tsgst']; } ?></div><br>


            <div style="font-size: 14px; text-align: right; float:left; width:75%;">CESS&nbsp;:</div><div style="font-size: 14px; text-align: right; float:right; width:25%;">
            <?php if($row_inv['totcess']=='') { ?>0.00 <?php } else { echo $row_inv['totcess']; } ?></div><br><br>
         
          <div style="float: left; text-align: left; font-size: 14px;">Received Amount.:<?php echo $row_inv['rcvamt']; ?></div><br>
          
          <div style="float: left; text-align: left; font-size: 14px;">Balance Amount:<?php echo $row_inv['balamt']; ?></div>
          <div style="float: right; text-align: right; font-size: 18px;">Net.Amt.:
            <?php echo round($row_inv['netamt']); ?></div>
         
<?php
}
?>  
<br>
<div style="float: left; text-align: left; font-size: 14px;">
<?php 
$date = date_default_timezone_set('Asia/Kolkata');
echo $today = date("d/m/Y g:i a");
 ?></div>
   <br><br>
    <div style="text-align: center; font-size: 12px;"><b>"Thank You Visit Again"</b></div>

    </div>
   <!-- end print -->
  </div>

</div>     
<!-- The Modal -->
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



<!-- The Modal -->
<!-- <div id="calModal" class="modals">

 Modal content -->
<!--   <div class="modal-contents" style="width:55%; background-color: #e6f1f9;">
    <span class="close" onclick="closecal();">&times;</span>
    <h3><b><u>Tax Calculation</u></b></h3><br>
    <div class="col-md-1">
    <label style="text-align: left">Amt&nbsp;:</label></div>
    <div class="col-md-2">
    <input type="number" name="taxamnt" id="taxamnt" value="0.00" class="form-control" "/>
  </div>
    <div class="col-md-1">
    <label style="text-align: left">Tax&nbsp;%:</label></div>
    <div class="col-md-2">
    <input type="number" name="taxper" id="taxper" max="100" maxlength="5" oninput="maxLengthCheck(this.value)" value="0.00" class="form-control"  />
  </div>
  
  <div class="col-md-6" style="padding-bottom: 200px;">
      <label style="text-align: right"><div class="col-md-6">Inclusive Tax : </div><div class="col-md-6" id="intax" style="font-weight: bold; color:red; text-align: right; float: right;">0.00</div></label><br>
      <label style="text-align: right"><div class="col-md-6">Exclusive Tax : </div><div class="col-md-6" id="exctax" style="font-weight: bold; color:red; text-align: right; float: right;">0.00</div></label>
  </div>
  </div>

</div>  -->

  <!-- Modal -->
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog" style="width: 80%; max-height: 700px; overflow: scroll;">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
        
      
        </div>
        &nbsp;  
              
     <label style="margin-left: 10px; float: left; "> SEARCH</label>   
     <input type="text"  class="live-search1" style="margin-left: 10px; " onkeyup="liveSerch(1)">
     <input type="text"  class="live-search2" style="margin-left: 10px; " onkeyup="liveSerch(2)">
        <div class="modal-body">
 
      </div>

  

<script language="javascript">
  // validate ledger name

    function validate_name(name)

    {
      $('#display_checkname').hide();
      

       $.ajax({

        url: '../config/validate_name.php',

        type: 'post',

        data: {name:name},

        success: function(response){ 
          //alert(response);

      if(response==0)

      {

         $('#display_checkname').hide();

      

    }

     if(response==1)

      {

      $('#display_checkname').show();

      document.getElementById("newcustname").focus();
      document.getElementById("submit").style.disabled="true";
      

     }

      }

      });

    
}
  function cls()
  {
    window.close();
  }
window.onload = function(e){  
if(<?php echo $count ?>!=0)
{
// When the user clicks the button, open the modal 
var rmyModal = document.getElementById('rmyModal');

  rmyModal.style.display = "block";

// When the user clicks on <span> (x), close the modal

}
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

  function set_crdays(mop)
  {
if(mop==55)
{
  document.getElementById("crdays").value=2;
  crfunction(2);
}
else if(mop==56)
{
 document.getElementById("crdays").value=30;
 crfunction(30);
}
else
{
  document.getElementById("crdays").value=0;
   crfunction(0);
}
  }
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
$("#taxper").keyup(function(e){
  match = (/(\d{0,2})[^.]*((?:\.\d{0,4})?)/g).exec(this.value.replace(/[^\d.]/g, ''));
    this.value = match[1] + match[2];
});
function closecal(){
  var modal = document.getElementById('calModal');
  modal.style.display = "none";
}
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
        acronym=acronym+'00';
      }
      else if(acronym.length==2)
      {
        acronym=acronym+0;
      }
      else if(acronym.length==3)
      {
        acronym = acronym;
      }
      else if(acronym.length>3)
      {
      acronym=acronym.substring(0, 3);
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


function Invpopup(){ 

// Get the modal
var modal = document.getElementById('InvModal');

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
function closecust(){
    var modal = document.getElementById('InvModal');
  modal.style.display = "none";

}
function Quotation(no){
    order_id=document.getElementById("order_id").value;  
    order_type=document.getElementById("order_type").value;  
    if(order_type != ''&&order_id == 0){ 
        window.location.href="index.php?type="+order_type;
    }
    if(order_type != ''&&order_id != 0){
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

function invoice_generate(taxtypeid)
{
  if(taxtypeid==553 || taxtypeid==561)
  {
  $.ajax({
    url: 'invoice_generate.php',
    type: 'post',
    data: {taxtypeid:taxtypeid},
    success: function(response){
 document.getElementById("invoiceno1").value = response;
  document.getElementById("invoiceno").value = response;

}
});
} 
else
{
  window.location.reload();
}
}
function gets_decln()
 {
   if(document.getElementById("decln").checked==true)
   {
   var ddfrom = document.getElementById('dfrom').value;
   var ddto =  document.getElementById('dto').value;
   var searchby =  document.getElementById('searchby').value;
 var searchby_value= document.getElementById('searchby_value').value;
$.ajax({
    url: 'invoiceajax_decln.php',
    type: 'post',
    data: {ddfrom: ddfrom , ddto: ddto,searchby:searchby,searchby_value:searchby_value},
    success: function(response){ 
//alert(response);
$('#result').html(response);
     
    }
  });
  }
 else
 {
  getsid();
 }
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

function crfunction(value)
{

var now = new Date();

now.setDate(now.getDate() +parseFloat( value));
var mon1= now.getMonth() +  1 ;
var date =now.getDate() + '-' + mon1 + '-' + now.getFullYear();
// var date = mon1 + '/' +now.getDate() + '/' + now.getFullYear();
 document.getElementById('duedate').value = date ;
 
     
}

function choose_cust(id)
       {
        if(document.getElementById("acid").value=="")
        {
          alert("Choose Customer First");
          $("#custname").focus();
        }
        else
        {
       var num = id.match(/\d+/g);
       var idx = num[0];

       value = $("#itemid"+idx).val();
      $.ajax({
        url: '../config/fetch_item_history.php',
        type: 'post',
        data: {itemid: value},
        success: function(response){ 
        $("#history_item").html(response);
          }
        });
        }
       }

       $("#custname").focus();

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
                if( obj['srate'] <= -1 ) 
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


function getUnit(value,id1){
  var num = id1.match(/\d+/g);
  var idx = num[0];
  document.getElementById("mainunit"+idx).value=value;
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
    url: '../config/getTaxrate.php',
    type: 'POST',
    data: {id: idx , value: value, itid: itid, update: update },
    success: function(response){ //alert(response);
      document.getElementById("salerate"+idx).value=response;
            document.getElementById("enqrate"+idx).value=response;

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
  //alert(value);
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
debugger;


document.getElementById("amount"+ids).value=amount;

var tytax=document.getElementById("tytax"+ids).value;
var taxtype = document.getElementById("taxtype").value;
if(tytax=="? undefined:undefined ?")
{
  tytax=0;
}
grsamt = amount - val;
document.getElementById("grossamount"+ids).value=grsamt.toFixed(2);
if(taxtype=='43'){
  var taxable = 0;
}
else
{
taxable= (grsamt*tytax)/100;
}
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
if(taxtype=='556')
  {
cess1=(grsamt*data)/100;
}
else
{
 cess1=0;
  }
document.getElementById("cess1"+ids).value=cess1.toFixed(2);

netamt=grsamt+taxable+cess1;

document.getElementById("ptotal"+ids).value=netamt.toFixed(2);


grandtotalamt();
}
  });
}
  }

  

function findtotal(idx) {
    var num = idx.match(/\d+/g);
     var ids = num[0];

var qty=document.getElementById("qty"+ids).value;
if(qty!=""){
var state=document.getElementById("lstat").value;
var gst_no=document.getElementById("gst_no").value;
  var amount=0,grsamt=0,taxable=0,netamt=0,cess1=0;


var enqrate=document.getElementById("enqrate"+ids).value;


var disc=document.getElementById("disc"+ids).value;

amount= qty*enqrate;
document.getElementById("amount"+ids).value=amount.toFixed(2);
//alert(disc);
var taxtype = document.getElementById("taxtype").value;
if(disc!=0)
{
  //alert(amount); 
  var discountamt = (amount * disc) /100 ;
  
  document.getElementById("discamt"+ids).value=discountamt.toFixed(2);
}

var discamt=document.getElementById("discamt"+ids).value;


var tytax=document.getElementById("tytax"+ids).value;
if(tytax=="? undefined:undefined ?")
{
  tytax=0;
}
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
//alert(taxable);
document.getElementById("taxable"+ids).value=taxable.toFixed(2);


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


if(taxtype=='556' || gst_no==0)
{
  cess1=(grsamt*data)/100;
}
else
{
  cess1 = 0;
}
document.getElementById("cess1"+ids).value=cess1.toFixed(2);

netamt=grsamt+taxable+cess1;

document.getElementById("ptotal"+ids).value=netamt.toFixed(2);


grandtotalamt();
}

  });
}
   //Give serial no.  to each item 
   // plz comment no need serial no tab generation
  // var new_name = document.getElementById("code"+ids).value;
  //  var itemid = document.getElementById("itemid"+ids).value;
  //  var idnoo = document.getElementById("idnoo").value;
  //  if(idnoo!="")
  // {
  // var itemid = document.getElementById("itemid"+ids).value;
  // $('#'+new_name).empty();
  // for(i=0;i<qty;i++)
  // {
  // $('#'+new_name).append("<input type='text' id='text_"+new_name+i+"' name='text_"+new_name+i+"' onblur='check_serial(this.id,this.value)'>&ensp;");
  // }
  // if($("#" + new_name).length == 0) {
  //     var cfm = confirm("Change Serial No. ?");
  //   if(cfm==true)
  //     {
  //       $('.tab-content').append("<div id='"+new_name+"' class='tab-pane fade' style='padding-top:10px;padding-right: 8px;'></div>");

  //        $('#tab_make').append("<li id='list_"+new_name+"'><a data-toggle='tab' href='#"+new_name+"' >"+new_name+"</a></li>"); 
         
       
  //      $('#'+new_name).empty();
  //        $('#'+new_name).append("<input type='text' id='tabitemid' name='tabitemid' style='display:none'>&ensp;");
  //        for(i=0;i<qty;i++)
  //       {
  //         $('#'+new_name).append("<input type='text' id='text_"+new_name+i+"' name='text_"+new_name+i+"' onblur='check_serial(this.value)'>&ensp;");
  //       }
  //       }
  //     }
   
  // $.ajax({
  //     url: '../purchase/load_serials.php',
  //     type: 'POST',
  //     data: {val: itemid, qty:qty,idnoo:idnoo,temp:1},
  //     success: function(data){ 
  //       var obj = JSON.parse(data);
  //       console.log(obj);

  //       for(j=0; j<obj.length; j++){
  //         $("#tabitemid").val(obj[j]['ItemID']);
  //        $("#text_"+new_name+j).val(obj[j]['serial_no']);
  //       }
      
  //     }
  //        });
  //  }
  //  else
  //  {
  // $('#'+new_name).empty();
  // for(i=0;i<qty;i++)
  // {
  // $('#'+new_name).append("<input type='text' id='text_"+new_name+i+"' name='text_"+new_name+i+"' onblur='check_serial(this.id,this.value)'>&ensp;");
  // }
  //   if($("#" + new_name).length == 0) {
  //  var cfm = confirm("Change Serial No. ?");
  //   if(cfm==true)
  //     {

  //        $('.tab-content').append("<div id='"+new_name+"' class='tab-pane fade' style='padding-top:10px;padding-right: 8px;'></div>");

  //        $('#tab_make').append("<li id='list_"+new_name+"'><a data-toggle='tab' href='#"+new_name+"' >"+new_name+"</a></li>");      
  //         $('#'+new_name).empty();
  //         $('#'+new_name).append("<input type='text' id='tabitemid' name='tabitemid' style='display:none'>&ensp;");
  // for(i=0;i<qty;i++)
  // {
  // $('#'+new_name).append("<input type='text' id='text_"+new_name+i+"' name='text_"+new_name+i+"' onblur='check_serial(this.id,this.value)'>&ensp;");
  // }
  //     }
  //   }
  //    $.ajax({
  //     url: '../purchase/load_serials.php',
  //     type: 'POST',
  //     data: {val: itemid, qty:qty,idnoo:0},
  //     success: function(data){ 
  //       var obj = JSON.parse(data);
  //       console.log(obj);
  //       for(j=0; j<obj.length; j++){
  //         $("#tabitemid").val(obj[j]['ItemID']);
  //        $("#text_"+new_name+j).val(obj[j]['serial_no']);
  //       }
      
  //     }
  //        });
  //  }
}
}
// function check_serial(id,value)
// {
//   var tab_itemid = document.getElementById("tabitemid").value;
//    $.ajax({
//       url: 'check_serial.php',
//       type: 'POST',
//       data: {val:value,tab_itemid:tab_itemid},
//       success: function(data){ 
//       if(data==0)
//         {
//           // alert("Input Correct Serial No.");
//           // $("#id").val("");
//           // $("#id").style.focus();
//         }      
//       }
//          });
   
// }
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
document.getElementById("totalcgst").value = (parseFloat(tottax)/2).toFixed(2);
document.getElementById("totalsgst").value = (parseFloat(tottax)/2).toFixed(2);
document.getElementById("tdamount").value = discamt.toFixed(2);

document.getElementById("totalamt1").value =atot.toFixed(2);
var roundnet1 = Math.round(gtot);
document.getElementById("netamt1").value =gtot.toFixed(2);
document.getElementById("netamount").value =Math.round(gtot);
$('#label2').text(roundnet1.toFixed(2));
document.getElementById("grosstotal").value = grtot.toFixed(2);

document.getElementById("totqty").value =qtot.toFixed(3);
findtotaldiscountamt();
addoaamount();
decreaseamt();

}
function addoaamount()
{
//findtotaldiscountamt();
debugger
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
//alert(recamt);
var balamt = parseFloat(netamount) - parseFloat(recamt) ;
//alert(balamt);
$('#label1').text(balamt.toFixed(2));
//document.getElementById("balamt").value =balamt.toFixed(2);

}

function decreaseamt()
{
debugger;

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

document.getElementById("netamt1").value = Math.round(netamt1);
//document.getElementById("netamt1").value = neta.toFixed(2);
document.getElementById("netamount").value =Math.round(neta);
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
                url: 'searchcode.php',
                type: 'post',
                data: {userid: string[1] , barid: idx},
                success: function(response){ 
                  var obj = JSON.parse(response);
    //alert("code"+ obj['code'] );
    document.getElementById("qty"+obj['barid'] ).value =1;
    document.getElementById("disc"+obj['barid']).value = 0.00;
    document.getElementById("discamt"+obj['barid']).value = 0.00;
    if( obj['srate'] < -1 ) 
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
    if(typeof(obj['lnotes']) != 'undefined' )
     {
       document.getElementById("lnotes"+obj['barid'] ).value =obj['lnotes'] ;
     }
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
 //alert(response);
var obj = JSON.parse(response);


if(typeof(obj['id']) != 'undefined' )
 {
 document.getElementById("acid").value = obj['id'] ;
}

if(typeof(obj['name']) != 'undefined' )
 {
 document.getElementById("custname").value = obj['name'] ;
}

if(typeof(obj['lstate']) != 'undefined' )
 {
 document.getElementById("lstat").value = obj['lstate'];
}


if(typeof(obj['address']) != 'undefined' )
 {
 document.getElementById("address").value = obj['address'] ;
}

if(typeof(obj['mobileno']) != 'undefined' )
 {
 document.getElementById("contactno").value = obj['mobileno'] ;
}
if(typeof(obj['gst_no']) != 'undefined' )
 {
 document.getElementById("gst_no").value = obj['gst_no'] ;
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

  document.getElementById("mop").selectedIndex= 6;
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
        taxtype = document.getElementById("taxtype").value;
        if(taxtype==553)
        {
           saveinv();
        }
        else
        {
        // if(net!=0){
             saveinv();
        // }
        // else{
        //     alert("Item details must be specified!");
        // }
      }
    }
    if(e.keyCode==113){
        var id=document.getElementById("invoiceno").value;
        net = document.getElementById("netamt1").value;
        taxtype = document.getElementById("taxtype").value;
      if(taxtype==553)
      {
          saveinv();
      }
      else
      {
        // if(net!=0){
          saveinvs();
        // }
        // else{
        //   alert("Item details must be specified!");
        // }
      }
    }
});
 $(document).on('click', '#print', function(){ 

    

      net = document.getElementById("netamt1").value;
    acid = document.getElementById("acid").value;
     taxtype = document.getElementById("taxtype").value;
      if(taxtype==553)
      {
          saveinv();
      }
      else
      {
              if(acid=="")
              {
                alert("Choose Customer");
                document.getElementById("custname").focus();
              }
              else
              {
                // if(net!=0){



                  saveinv();

                 

                // }

                // else{

                //   alert("Item details must be specified!");

                // }
         }       
    }



      });



// id save buttn pressess
$(document).on('click', '#save', function(){ 



    net = document.getElementById("netamt1").value;
    var acid = document.getElementById("acid").value;
    taxtype = document.getElementById("taxtype").value;
        if(taxtype=='553')
        {
           saveinvs();
        }
        
        else
        {

                if(acid=="")
                {
                  alert("Choose Customer");
                  document.getElementById("custname").focus();
                }
                else

                {
                // if(net!=0){



                  saveinvs();

                 

                // }

                // else{

                //   alert("Item details must be specified!");

                // }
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
//alert(name);

var id=document.getElementById("invoiceno").value;

 $.ajax({
    url: 'insert.php',
    type: 'POST',
   // data: {email: name,custname:custname},
     data:$("#f1").serialize(),
    success: function(data){ 
    var obj = JSON.parse(data);
    
    var invoiceno=obj['inv_numbr'];
     var pid=obj['pid'];
       alert("Invoice No: "+invoiceno+" Sucessfully Saved" );
if(pid != 0 )
{

var invoiceno=obj['inv_numbr'];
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
     printWindow=window.open('../print/print_sale.php?id='+pid, '_blank');
        printWindow.print();
        window.location.href="index.php";
       // 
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
var order_type=document.getElementById("order_type").value;
var order_id=document.getElementById("order_id").value;
// if(order_type != '' && order_type != 0 && order_id != '' && order_id != 0)
// {


var id=document.getElementById("invoiceno").value;
 $.ajax({
    url: 'insert.php',
    type: 'POST',
    // data: {email: name,custname:custname},
    data:$("#f1").serialize(),
    success: function(data){ 
      console.log(data);
    var obj = JSON.parse(data);
    console.log(obj);
    var invoiceno=obj['inv_numbr'];
    alert("Invoice No: "+invoiceno+" Sucessfully Saved" );
    var r = confirm("Want New Bill?");
    if (r == true) {
        window.location.href="index.php";
    }
    else{
        window.close();
    }
    }

  });
// }
// else
// {
//       alert("Choose Order Type And Order No");
//       document.getElementById("order_type").focus();
//  }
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
    $code = $items1[$i]['icode'] ;
    $amt=  $items1[$i]['amt'];
    $cess=$items1[$i]['cess'];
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
    $rate1 = $items1[$i]['irate'];
    $discper = $items1[$i]['discper'];
    $discountamt = $items1[$i]['discamt'];
    $tottax = $items1[$i]['tottax'];
    $typ=$items1[$i]['taxtype'];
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
    $smt13 = $connect->prepare("select id,name,cgstper,sgstper, staxincl, srate from mst_item where id ='".$itemid."'");
    $smt13->execute();
    $namevalue = $smt13->fetchAll();
    
    $namescount = count($namevalue);
    if($namescount > 0)
    {
   
    $itemid=$items1[$i]['itemid'];
    $lnotes=$items1[$i]['lnotes'];
    $iname = $namevalue[0]['name'];
    $cgstper = $namevalue[0]['cgstper'];
    $staxincl = $namevalue[0]['staxincl'];
    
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
      Code: <?php echo $code; ?>,
      saldetid :  <?php echo $saldetidv; ?>,
      name: '<?php echo $iname; ?>',
      unitmode: '<?php echo $uomid; ?>',
      types: '<?php echo $typ; ?>',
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
      disc: <?php echo $discper; ?>,
      discamt:<?php echo $discountamt; ?>,
      taxable:<?php echo $tottax; ?>,
      grossamount:<?php echo $tamt; ?>,
      itemid:<?php echo $itemid; ?>,
       id:<?php echo $itemid; ?>,
       inclusive:<?php echo $staxincl; ?>,
       mainunit:<?php echo $mainunit; ?>,
       ptotal: <?php echo $ptotal; ?>,
       salerate: <?php echo $salerate; ?>,
       enqrate: <?php echo $salerate; ?>,
       cess : <?php echo $cess; ?>,
      // lnotes : '<?php echo $lnotes; ?>'
      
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
 var saldetid = document.getElementById("saldetid"+index).value;
 var new_name = document.getElementById("code"+index).value;
$('#'+new_name).empty();
$('#list_'+new_name).remove();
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

  $("#currentdate").datepicker({
    minDate: new Date((2015 - 1), 12, 1),
    dateFormat: 'dd-mm-yy',
    maxDate: new Date(currentYear, currentMonth, currentDay)
  });


});

// function removeinv(id,inv){
//     var r = confirm("Are you sure want to delete this Inv.No."+inv);
//     if (r == true) {
//      $.ajax({
//     url: 'removeinv.php',
//     type: 'post',
//     data: {id: id},
//     success: function(response){ 
//         if(response==1){
//             alert("Record Deleted Successfully");
//             getsid();
//         }
   
        
// }
// });
// }
// else{
//            // alert("Record Not Deleted!");
            
//         }
// }


</script>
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
