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
     exit;
  }
include('../config/database_connection.php');
include('../config/functions.php');
if(isset($_GET['id']))
{
 $idno= $_GET['id'];

$_SESSION['billno'] = $idno;
$output = array();
$items= array();
$sql= "SELECT *,DATE_FORMAT(time_in,'%Y-%m-%dT%H:%i') as time_in,DATE_FORMAT(time_out,'%Y-%m-%dT%H:%i') as time_out FROM serv WHERE id=$idno AND brid='".$branch."'";
$xquery = $connect->prepare($sql);
$xquery->execute();
while($xrow=$xquery->fetch(PDO::FETCH_ASSOC))
{
$output= $xrow;
}
$qr = "SELECT * FROM servdet where pid = $idno AND brid='".$branch."'";

$smtx1 = $connect->prepare($qr);
$smtx1->execute();
$items1= $smtx1->fetchAll();
$itemscount = count($items1);

$sqlfqty="SELECT sum(qty) as tqty FROM servdet where pid='".$idno."' AND brid='".$branch."' ORDER BY id DESC";


$statementfqty = $connect->prepare($sqlfqty);

if($statementfqty->execute())
{
    $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
}
}
$smt = $connect->prepare("SELECT servno from `branch` where id = $branch");

$smt->execute();
$invl = $smt->fetchAll();

?>
<head>
  <title>Service Invoice</title>
 <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
<script src="https://code.jquery.com/jquery-3.4.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>
<link rel="stylesheet" href="bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="custom-style.css"> 
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<script type="text/javascript" charset="utf8" src="http://ajax.aspnetcdn.com/ajax/jquery.dataTables/1.9.4/jquery.dataTables.min.js"></script>
<script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
<link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js" type="text/javascript"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>  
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
    padding-left: 0.1 !important;
    padding-right: 1 !important;
  }
 <?php
    $page_id=1;
    include '../theme/set-theme.php'; ?>
    body{
      background-color: <?php echo $theme_colour; ?>
    }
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
  max-width: 60%;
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
#error,#error1,#error2{
    color:red;
    font-size:11px;
    text-align:center;
    width:100%;
}
/* The Modal (background) */
.rmodal,.Mmodal {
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
.rmodal-content {
  position: relative;
  background-color: #fefefe;
  margin: auto;
  padding: 0;
  border: 1px solid #888;
  width: 80%;
  box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2),0 6px 20px 0 rgba(0,0,0,0.19);
  -webkit-animation-name: animatetop;
  -webkit-animation-duration: 0.4s;
  animation-name: animatetop;
  animation-duration: 0.4s
}

/* Add Animation */
@-webkit-keyframes animatetop {
  from {top:-300px; opacity:0} 
  to {top:0; opacity:1}
}

@keyframes animatetop {
  from {top:-300px; opacity:0}
  to {top:0; opacity:1}
}

/* The Close Button */
.rclose {
  color: white;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.rclose:hover,
.rclose:focus {
  color: #000;
  text-decoration: none;
  cursor: pointer;
}

.rmodal-header {
  padding: 2px 16px;
  background-color: #186bce;
  color: white;
}

.rmodal-body {padding: 2px 16px;}

.rmodal-footer {
  padding: 2px 16px;
  background-color: #186bce;
  color: white;
}
</style>

<script>
$(document).ready( function() {
 $('select').chosen({  });
});
</script>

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
                            <span style="padding-left: 35%; font-size: 23px; text-align: right;">Service Invoice</span>
                            
                            <span style="margin-top: -10px">
                            <?php

                            include("../header.php");

                            ?></span>

                </div>
                <br>
                <div class="panel-body" style="margin-top: -25px;">
                    <div class="tab-content">
                        <div class="tab-pane fade in active" id="tab1default">
      
         <div class="row">
           <div class="col-md-3">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Job No.# :</label></div>
              <div class="col-md-7">
    <input type="text" name="jobno" id="jobno" align="right" class=" form-control txtborder" style="text-align: right;" value="<?php if(isset($output['entno'])) { echo $output['entno']; }  else { echo $invl[0]['servno']+1;}  ?>">
              </div>
            </div>
            
             <input type="text" name="id" id="id" align="right" class=" form-control txtborder" style="text-align: right; display: none" value="<?php if(isset($output['id'])) { echo $output['id']; } else { echo 0;} ?>">
           </div>
<?php
$smt1 = $connect->prepare("select lid , name from  accledger");
$smt1->execute();
$etype1 = $smt1->fetchAll();
?>
           <div class="col-md-3">
            <div class="row">
              <div class="col-md-4"><label class="div-txt">Customer </label></div>
  <div class="col-md-8">
<select id="customer" name="customer" class=" form-control txtborder" >
  <option value="0">---Select customer---</option>
  <?php foreach($etype1 as $e): ?>
                 <option <?php if(isset($output['acid'])&&$output['acid']==$e['lid']){?> selected="selected" <?php } ?> value=<?= $e['lid']; ?>><?= $e['name']; ?></option>
                  <?php
                
                   endforeach; ?>
      </select>
              </div>
            </div>
   
           </div>
 <div class="col-md-3">
            <div class="row">
           <div class="col-md-4"><label class="div-txt">Technician :</label></div>
           <div class="col-md-8">
             <?php
$smt2 = $connect->prepare("select emp_id , ename from emp");
$smt2->execute();
$etype2 = $smt2->fetchAll();
?>  
<select id="technician" name="technician" class=" form-control txtborder" >
  <option value="0">---Select ---</option>
  <?php foreach($etype2 as $e): ?>
                 <option <?php if(isset($output['empid'])&&$output['empid']==$e['emp_id']){?> selected="selected" <?php } ?> value=<?= $e['emp_id']; ?>><?= $e['ename']; ?></option>
                  <?php
               endforeach; ?>
            </select> 
            </div>
           </div>
</div>
 <div class="col-md-3">
            <div class="row">
           <div class="col-md-4"><label class="div-txt" id="gst_no_label">Pur.Date </label></div>
           <div class="col-md-8">
             <input type="date" name="purdate"  id="purdate" class="form-control txtborder" value="<?php if(isset($output['purdate'])) { echo $output['purdate']; }  else { echo date("Y-m-d"); } ?>">
           </div>
</div>
</div></div>
 <div class="row" >
           <div class="col-md-3">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Date  : </label></div>
              <div class="col-md-7">
<input type="date"  class="form-control" id="currentdate" name="currentdate" value="<?php if(isset($output['edate'])) { echo $output['edate']; }  else { echo date("Y-m-d"); } ?>">
           </div>
            </div>
            
             
           </div>
<?php
$smt3 = $connect->prepare("select id ,code, name from mst_item");
$smt3->execute();
$etype3 = $smt3->fetchAll();
?> 
 <div class="col-md-6">
            <div class="row">
              <div class="col-md-2"><label class="div-txt">Product </label></div>
           <div class="col-md-10"><select id="item" name="item" class=" form-control txtborder" >
  <option value="0">---Select ---</option>
  <?php foreach($etype3 as $e): ?>
                 <option <?php if(isset($output['itemid'])&&$output['itemid']==$e['id']){?> selected="selected" <?php } ?> value=<?= $e['id']; ?>><?= $e['name']; ?></option>
                  <?php
               endforeach; ?>
            </select> </div>
          </div></div>
 <div class="col-md-3">
            <div class="row">
              <div class="col-md-4">
          <label class="div-txt">Serial No. </label></div>
           <div class="col-md-8"><input type="text"  class="form-control" id="serno" name="serno" value="<?php if(isset($output['docno'])) { echo $output['docno']; } ?>"></div>
</div>
</div>

</div>
<div class="row" >
           <div class="col-md-3">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Problem : </label></div>
              <div class="col-md-7">
<input type="text"  class="form-control" id="pblm" name="pblm" value="<?php if(isset($output['pblm'])) { echo $output['pblm']; } ?>">
           </div>
            </div>
            
             
           </div>
 <div class="col-md-3">
            <div class="row">
              <div class="col-md-4">
          <label class="div-txt">Work Details </label></div>
           <div class="col-md-8"><input type="text"  class="form-control" id="work_details" name="work_details" value="<?php if(isset($output['work_details'])) { echo $output['work_details']; } ?>"></div>
</div>
</div> 
 <div class="col-md-3">
            <div class="row">
              <div class="col-md-4"><label class="div-txt">Warrenty </label></div>
           <div class="col-md-8"><select id="warrenty" name="warrenty" class=" form-control txtborder" >
 <option <?php if(isset($output['warrenty'])&&$output['warrenty']==1){?> selected="selected" <?php } ?> value="1">YES</option>
 <option <?php if(isset($output['warrenty'])&&$output['warrenty']==0){?> selected="selected" <?php } ?>  value="0">NO</option>
            </select> </div>
          </div></div>
 <div class="col-md-3">
            <div class="row">
              <div class="col-md-4"><label class="div-txt"> Status </label></div>
           <div class="col-md-8"><select id="status" name="status" class=" form-control txtborder" >
 <option <?php if(isset($output['warrenty'])&&$output['warrenty']==0){?> selected="selected" <?php } ?> value="0">Closed</option>
 <option <?php if(isset($output['warrenty'])&&$output['warrenty']==1){?> selected="selected" <?php } ?>  value="1">Open</option>
 <option <?php if(isset($output['warrenty'])&&$output['warrenty']==2){?> selected="selected" <?php } ?>  value="2">In Progress</option>
            </select> </div>
          </div></div>
</div>         
 
      <hr>
     

  <section class="row"  ng-app="invoice" ng-controller="InvoiceController" style="margin-top: -30px;">
    <div style="overflow:auto;height: 240px; ">
      
      
    <center><table class="table table-hover" id = "pricetable" style="width: 90%; border-radius: 20%">
<thead style="font-size:10px;">
     <tr>
         <th width="1%">Sr.No</th>
        <th width="25%">Parts</th>
         <th width="7%" class="text-right">Qty</th>
        <th width="8%" class="text-right">Rate</th>
        <th width="10%" class="text-right">Amount</th>
        <th width="12%" class="text-right">Total</th>
         <th style="text-align: center">Description</th>
        <th width="1%">Delete</th>
                              
      </tr>
      </thead>
      <tbody >
        <tr ng-repeat="item in invoice.items">
      <td width="1%"><label style="padding-top: 6px">{{$index + 1}}</label></td>
      
      <td  class="td-padding" width="14%">
         <input list="name" name="name[]" class=" form-control" required="true" autocomplete="off"  ng-model="item.name" id="name{{$index}}" onchange="displayrate(this.id, this.value)" style="height: 25px">
  <datalist id="name" >
  <?php foreach($etype3 as $e): ?>
    <option value="<?= $e['name']; ?>"></option>
     <?php endforeach; ?>
  </datalist>
           </div>
              <input type="text" ng-model="item.code"   id="code{{$index}}"  name="code[]" style="display: none"/>
                 <input type="text" ng-model="item.barcode"   id="barcode{{$index}}"  name="barcode[]" style="display: none"/>
           <input type="text" ng-model="item.itemid"   id="itemid{{$index}}"  name="itemid[]" style="display: none"/>
         
           <input type="text" ng-model="item.saldetid"   id="saldetid{{$index}}"  name="saldetid[]" style="display: none"/>
      </td>

      <td class="td-padding" width="4%"><input type="number" ng-model="item.qty"   id="qty{{$index}}"  name="qty[]" style="text-align: right;"  onkeyup="findtotal(this.id);"   class="form-control table-hight"    /></td>
      <td class="td-padding" width="6%">
        <div style="display: table;">
      <input type="number" id="salerate{{$index}}" name="salerate[]"  onkeyup="findtotal(this.id)" style="text-align: right;" ng-model="item.salerate"  class="form-control table-hight"  />
          
        </div>
      </td>

      <td class="td-padding" width="6%"><input type="number"  ng-model="item.amount"  name="amount[]" readonly="readonly" id="amount{{$index}}"  class="form-control table-hight" readonly style="background: #cbcaca;text-align: right;"  /></td>

     
      <td class="td-padding" width="9%"><input type="number" name="ptotal[]" ng-model="item.ptotal" id="ptotal{{$index}}" readonly="readonly"  style="text-align: right;background: #cbcaca"  value="0.00" class="form-control table-hight" ng-focus="add()"  onfocusout="runScript(this.id)" /> </td>

      <td> <input type="text" name="lnotes[]" id="lnotes{{$index}}" ng-model="item.lnotes"  class="form-control table-hight" placeholder="Enter Notes" />
      </td>
      <td class="td-padding" width="2%"><button class="nor_imgclass close-btn" tabindex="1"  ng-click="remove($index)"><i class="fa fa-times" style="color: #fff;"></i></button></td>
    </tr>
    <tr>
     <td><button type="button" class="btn btn-info btn-xs newcol-btn" ng-click="add()">+ New</button></td>
     <td></td>
     <td></td>
     <td style="display: none;">Total : </td>
     <td style="display: none;"><input type="text" name="grandtotal" ng-model="grandtotal" id="grandtotal" class="form-control" /> </td>
   </tr>
 </tbody>
    </table>
  </div>
    
<table class="table" >
      <tr>

       <td width="8%"><label>Enter By </label></td>

        <td width="20%"><select name="employee" id="employee" class="form form-control table-hight" readonly>
               
                    <option value=<?= $_SESSION['userid']; ?>>
                    <?= $_SESSION['u_name']; ?>
                  </option>
               
              </select></td>
    <td width="4%"></td>
        <td width="4%" style="vertical-align: middle;text-align: right;"><label>T.Qty </label></td>
         <td width="10%" class="text-right td-padding"><input type="text" name="totqty" id="totqty" readonly value="<?php if(isset($output['tqty']))echo $output['tqty']; else echo "0.00";?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>

       <td width="4%" class="text-right" style="vertical-align: middle;"><label>T.Amount </label></td>
         <td width="15%" class="text-right td-padding"><input type="text" name="totalamt" id="totalamt" readonly align="right" value="<?php if(isset($output['tamt'])) echo $output['tamt']; else echo "0.00";?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>

       

<td width="6%" class="text-right" style="vertical-align: middle;"><label>Net Amount</label></td>
        <td width="20%" class="text-right td-padding"><input type="text" name="netamt" id="netamt" value="<?php if(isset($output['netamt'])) echo $output['netamt']; else echo "0.00";?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="1%"></td>
                              
      </tr>
  
          </table>

 <div class="col-sm-8">
    <div class="row">
       <div class="col-sm-3">Time In
<input type="datetime-local" name="timein" id="timein" class="form-control" value="<?php if(isset($output['time_in'])) { echo $output['time_in']; } ?>">
       </div>
        <div class="col-sm-3">Time Out
<input type="datetime-local" name="timeout" id="timeout" class="form-control" value="<?php if(isset($output['time_in']))  { echo $output['time_out']; } ?>">
       </div>
        <div class="col-sm-6">
          Customer Remarks
          <textarea name="remarks" id="remarks" class="form-control"><?php if(isset($output['lnotes'])) { echo 
            $output['lnotes']; }?></textarea>
        </div>
    </div> 
 </div>
  <div class="col-sm-4">
       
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


    


     </form>


                        

<div class="tab-pane fade" id="tab2default"> 
                           
                       
<form name="test" autocomplete="off">
                          <div class="row">
                            <div class="col-md-2 col-md-offset-1"><label style="text-align: left;">From Date</label><input type="date"  class="form-control" id="dfrom" name="dfrom" value="<?php echo date('d-m-Y') ?>"></div>
                            <div class="col-md-2"><label style="text-align: left;">To Date</label><input type="date" name="dto" class="form-control" id="dto" value="<?php echo date('d-m-Y') ?>"></div>
                         

                            <div class="col-md-3"><label style="text-align: left;">Description</label><input type="text" name="searchby_value"  id="searchby_value" class="form-control" placeholder="Search by Customer Name"></div>
                            <div class="col-md-2" style="margin-top: -0.5%;"><br><button type="button" class="btn searchB" onclick="getsid()">Search...<i class="fa fa-search"></i></button></div>
                           </div> <br><br> 
                            <div class="col-md-2 col-md-offset-1">
                         </div>
                        
<div id="result">
      
    </div>
                        </div>

</form>



  </div>

</div>     

  

<script language="javascript">
function getsid()
 {
 
   var ddfrom = document.getElementById('dfrom').value;
   var ddto =  document.getElementById('dto').value;
 var searchby_value= document.getElementById('searchby_value').value;


   $.ajax({
    url: 'invoiceajax.php',
    type: 'post',
    data: {ddfrom: ddfrom , ddto: ddto,searchby_value:searchby_value},
    success: function(response){ 
$('#result').html(response);
     
    }
  });
   
}
    function displayrate(e,id)
    {
      var num = e.match(/\d+/g);
      var idx = num[0];

     var value = $("#"+e).val();
     if(value != '')
     {
      mystring = value.substring(0, 4);

      if(mystring != 9991)
      {
        $.ajax({
          url: 'load_code.php',
          type: 'post',
          data: {userid: value , barid: e},
          success: function(response){ 
                var obj = JSON.parse(response);
                console.log(obj);
                  document.getElementById("itemid"+idx).value =obj['id'];
                  document.getElementById("qty"+idx).value = 1;  
                  var srate = obj['srate'];
                  document.getElementById("code"+idx).value =obj['code'];
               document.getElementById("barcode"+idx).value = obj['barcode'];
                document.getElementById("salerate"+idx).value =parseFloat(srate).toFixed(2);
               document.getElementById("amount"+idx).value = parseFloat(srate).toFixed(2); 
              document.getElementById("ptotal"+idx).value =parseFloat(srate).toFixed(2);
            findtotal(idx);
              }
               
              
            });
    }

    }
    }  

function findtotal(idx) {

  var amount=0,grsamt=0,taxable=0,netamt=0,cess1=0;
  var num = idx.match(/\d+/g);
  var ids = num[0];

var qty=document.getElementById("qty"+ids).value;

var salerate=document.getElementById("salerate"+ids).value;

amount= qty*salerate;
document.getElementById("amount"+ids).value=amount.toFixed(2);

document.getElementById("ptotal"+ids).value=amount.toFixed(2);


grandtotalamt();
}


function grandtotalamt()
{
var qtot = 0;
var atot = 0;
var gtot = 0;

var names = document.getElementsByName('ptotal[]');
var grandtotal = document.getElementsByName('ptotal[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
 // alert(names[i].value);
   if(names[i].value != '')
       {
        gtot +=  parseFloat(names[i].value) ;
       }
     
  }
var names = document.getElementsByName('qty[]');
 for (var i = 0, iLen = names.length; i < iLen; i++) {
  if((names[i].value) != 0 )
 {
    
        qtot +=  parseFloat(names[i].value) ;
     
  }
}

var names = document.getElementsByName('amount[]');
  for (var i = 0, iLen = names.length; i < iLen; i++) {
       if(names[i].value != 0)
       {
        atot +=  parseFloat(names[i].value) ;
       }
     
  }
document.getElementById("totqty").value =parseFloat(qtot).toFixed(3);
document.getElementById("totalamt").value =parseFloat(atot).toFixed(2);
var roundnet1 = Math.round(gtot);
document.getElementById("netamt").value =parseFloat(gtot).toFixed(2);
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
 


});



 

$(document).ready( function() {
    var now = new Date();
    var today = now.getDate()  + '/' + (now.getMonth() + 1) + '/' + now.getFullYear();
   // alert(today);
document.getElementById("datePicker").value =today;
    $('#datePicker').val(today);
})


$(document).on('keyup', function(e) {

    if(e.keyCode==115){
           saveinv();      
      }
    if(e.keyCode==113){
        saveinvs();
     }
});
 $(document).on('click', '#print', function(){ 

                 saveinv();

      });



// id save buttn pressess
$(document).on('click', '#save', function(){ 
      saveinvs();

    });

function saveinv(){

 $.ajax({
    url: 'insert.php',
    type: 'POST',
   // data: {email: name,custname:custname},
     data:$("#f1").serialize(),
    success: function(data){ 
    var obj = JSON.parse(data);
    
    var invoiceno=obj['invoiceno'];
    var pid=obj['id'];
       alert("Invoice No: "+invoiceno+" Sucessfully Saved" );

     printWindow=window.open('print.php?id='+pid, '_blank');
        printWindow.print();
        window.location.href="index.php";

    }

  });
}


function saveinvs(){ 
 $.ajax({
    url: 'insert.php',
    type: 'POST',
     data:$("#f1").serialize(),
    success: function(data){ 
    var obj = JSON.parse(data);
    console.log(obj);
    var invoiceno=obj['invoiceno'];
    if(obj['id']==null)
    {
       alert("Job No: "+invoiceno+" Successfully Updated" );
    }
      else
      {

       alert("Job No: "+invoiceno+" Sucessfully Saved" );
      }
    
 var r = confirm("Want New Bill?");
    if (r == true) {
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
    $saldetidv =  $items1[$i]['id'];
    $barcode = $items1[$i]['ibarcode'] ;
    $code = $items1[$i]['icode'] ;
    $itemid=$items1[$i]['itemid'] ;
    $name=$items1[$i]['name'] ;
    $amt =  $items1[$i]['amt'];
   
    $qty = $items1[$i]['qty'];
   $rate1 = $items1[$i]['irate'];
   $tamt= $items1[$i]['tamt'];
    $lnotes= $items1[$i]['lnotes'];

 ?>

{
      code: <?php echo $code; ?>,
      barcode: <?php echo $barcode; ?>,
      saldetid :  <?php echo $saldetidv; ?>,
      name: '<?php echo $name; ?>',
      qty:<?php echo $qty; ?>,
      salerate : <?php echo $rate1; ?>,
      amount : <?php echo $amt; ?>,
      itemid:<?php echo $itemid; ?>,
      ptotal: <?php echo $tamt; ?>,
      lnotes: '<?php echo $lnotes; ?>',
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
        lnotes: '',
        qty: 1,
        salerate : 0,
        amount : 0,
        ptotal: 0.00,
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
// <!--end-->
   

  
  
  $scope.add = function(){
  if(document.getElementById("id").value==0)
  {
   var newItemNo = $scope.invoice.items.length+1;
  
    $scope.invoice.items.push({
        barcode:'',
      name: '',
      description: '',
      qty: 1,
      price: 0,
      ptotal : 0.00
    });
  }
  else
  {
    alert("New Item can't be Added...Update Only!");
  }
  },
  
  $scope.onEnterKeyPress = function (event) {
        if (event.charCode == 13) //if enter is hot then call ValidateInputvalue().
        alert("text");
            $scope.add();
}
  $scope.remove = function(index){
//  var saldetid = document.getElementById("saldetid"+index).value;
// if(saldetid=='')
// {
$scope.invoice.items.splice(index, 1);
granddecreaseamt(index);
// }
// else
// {
//   var r = confirm("Are you sure want to remove this Item?");
//     if (r == true) {
//      $.ajax({
//     url: 'delete.php',
//     type: 'post',
//     data: {saldetid: saldetid},
//     success: function(response){ 
//         if(response==1){
//             alert("Item Removed Successfully");
// }       
// }
// });
// $scope.invoice.items.splice(index, 1);
// granddecreaseamt(index);
 // }
// }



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
