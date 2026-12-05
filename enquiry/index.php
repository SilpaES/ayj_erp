
<?php
session_start();
include "../config/database_connection.php";
if (
    empty($_SESSION["userid"]) &&
    empty($_SESSION["role_id"])
) { ?><script type='text/javascript'> alert('Session time out!');
    window.location.href="../logout.php";
    </script>
    <?php alert("Session Time Out Please Login Again");}
?>
<?php
$branch = $_SESSION["branch"];
$role_id = $_SESSION["role_id"];
if ($role_id == 1) {
    $branch = $_SESSION["selbranch"];
} else {
    $branch = $_SESSION["branch"];
}
include "../config/functions.php";
$idno = "";
$itemscount = 0;
if (isset($_GET["type"])) {
    $_SESSION["type_of_enq"] = $_GET["type"];
}
if (isset($_GET["id"]) && !isset($_GET["f"])) {
    $idno = $_GET["id"];
    $_SESSION["billno"] = $idno;
    $output = [];
    $items = [];
    $sql = "SELECT * FROM enq WHERE id=$idno AND brid='" . $branch . "'";
    $xquery = $connect->query($sql);
    $xquery->execute();
    while ($xrow = $xquery->fetch(PDO::FETCH_ASSOC)) {
        $output = $xrow;
    }
    $qr = "SELECT * FROM enqdet where pid = $idno ORDER BY id ASC";
    $smtx1 = $connect->prepare($qr);
    $smtx1->execute();
    $items1 = $smtx1->fetchAll();
    $itemscount = count($items1);
    $sqlfqty =
        "SELECT tqty FROM enq where id='" .
        $idno .
        "' AND brid='" .
        $branch .
        "' ORDER BY id DESC"; //echo $sqlfqty; //die();
    $statementfqty = $connect->prepare($sqlfqty);
    if ($statementfqty->execute()) {
        $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
    }
}
$_SESSION["billno"] = 0;
if (isset($_GET["id"]) && isset($_GET["f"])) {
    $idno = $_GET["id"];
    $_SESSION["billno"] = $idno;
    $output = [];
    $items = [];
    $sql = "SELECT * FROM enq WHERE id=$idno"; //echo $sql;
    $xquery = $connect->query($sql);
    $xquery->execute();
    while ($xrow = $xquery->fetch(PDO::FETCH_ASSOC)) {
        $output = $xrow;
    }
    $qr = "SELECT * FROM enqdet where pid = $idno"; //echo $qr;
    $smtx1 = $connect->prepare($qr);
    $smtx1->execute();
    $items1 = $smtx1->fetchAll();

    $itemscount = count($items1);
    $sqlfqty =
        "SELECT tqty FROM enq where id='" .
        $idno .
        "' AND brid='" .
        $branch .
        "' ORDER BY id DESC"; //echo $sqlfqty; //die();
    $statementfqty = $connect->prepare($sqlfqty);
    if ($statementfqty->execute()) {
        $rowfqty = $statementfqty->fetch(PDO::FETCH_ASSOC);
    }
}
$smt = $connect->prepare(
    "SELECT enqno from `branchfinsrno` where brid='$branch' AND finid='" .
        $_SESSION["finid"] .
        "'"
);
$smt->execute();
$invl = $smt->fetchAll(); // $smt = $connect->prepare("SELECT CONCAT(year(from_date),'-',right(year(to_date),2)) as eno from fin_yr where yact='1'");
$smt = $connect->prepare(
    "SELECT CONCAT(year(from_date),'-',right(year(to_date),2)) as eno from fin_yr where id='" .
        $_SESSION["finid"] .
        "'"
);
$smt->execute();
$inv_finyr = $smt->fetchAll();
include "../config/attached_links.php";
?>
<!--<form>-->
<!--firstheadertable-->
  <title>Enquiry</title>
<body style="font-size: 11px;font-weight: bold;">


<div class="row">
      <div class="col-md-12">
            <div class="panel with-nav-tabs panel-default">
                <div class="panel-heading">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#tab1default" data-toggle="tab" style=" font-style: bold; font-size: 110%;"  class="tabs"> New</a></li> 
                            <li><a href="#tab2default" data-toggle="tab" style="font-style: bold; font-size: 110%;" class="tabs">List</a></li>
                            <span style="padding-left: 33%; font-size: 20px; text-align: right;">Enquiry</span>
                     <button class="btn btn-info btn-md btn-purple-moon btn-rounded" type="button" style="font-size:16px; font-weight : bold; border: none; margin-left: 360px;" onclick="Invpopup()" title="View Reminders">
                      <span><i class="fa fa-bell" ></i>&nbsp;Reminders</span></button>
<span style="float:right;">
<?php include "../header.php"; ?></span>

                 </ul></div>

                <div class="panel-body" style="margin-top: -10px;">
                    <div class="tab-content">
                         
                        <div class="tab-pane fade in active" id="tab1default">
                            
                            <form id="f1" method="post" enctype="multipart/form-data" autocomplete="off">
                            <!-- <div class="container-fluid" style="background-color: #fff"> -->
       
                            <!-- <div style="overflow-x:unset;background-color: #fff" class="header" id="myHeader"> -->
                            <!-- <h3 style="text-align: center;">New invoice</h3> -->
                            <!-- <hr> -->
      
         <div class="row" style="margin-left: -20px">
            <div class="col-md-2">
                <div class="row">
                  <div class="col-md-5"><label class="div-txt">Type : </label></div>
              <div class="col-md-7"><select id="enqtype" name="enqtype"  class=" form-control txtborder">
                 <?php foreach ($enqtype as $enqt): ?>
                    <option <?php if (
                        isset($output["enqtype"]) &&
                        $output["enqtype"] == $enqt["gid"]
                    ) { ?> selected="selected" <?php } ?> value=

                    <?= $enqt["gid"] ?>>
                    <?= $enqt["gcap"] ?>
                  </option>
                <?php endforeach; ?>
                </select></div>
                </div>
            </div>
            
           <div class="col-md-2">
            <div class="row">
              <div class="col-md-5"><label class="div-txt">Enq.No. :</label></div>
              <div class="col-md-7"><input type="text" name="invoiceno" id="invoiceno" readonly
              value="<?php if (isset($output["enqno"]) && $_GET["f"]) {
                  echo $output["enqno"];
              } else {
                  echo ++$invl[0]["enqno"];
              } ?>" align="right" class=" form-control txtborder" style="display: none">
            <input type="text" name="invoiceno1" id="invoiceno1" readonly
              value="<?php if (isset($output["enqno"]) && $_GET["f"]) {
                  echo $output["enqno"];
              } else {
                  echo $inv_finyr[0]["eno"] . "/" . $invl[0]["enqno"];
              } ?>" align="right" class=" form-control txtborder"></div>
            </div>
            <input type="text"  class="form-control" id="idnoo" name="idnoo" value="<?php echo $idno; ?>" style="margin-left: -18px;width:120%;text-align: center;display:none;" >
             <input type="text"  class="form-control" id="type_of_enq" name="type_of_enq" value="<?php echo $_SESSION[
                 "type_of_enq"
             ]; ?>" style="margin-left: -18px;width:120%;text-align: center;display:none;" >
            </div>
            <?php
            $output1 = "";
            if (isset($output["acid"])) {
                $id = $output["acid"];
                $select_cust = "SELECT lstate,lid,name,mobileno,GSTno FROM `accledger` where lid=$id"; //exit;
                //echo $select_cust;
                $xquery = $connect->query($select_cust);

                $xquery->execute();
                while ($xrow = $xquery->fetch(PDO::FETCH_ASSOC)) {
                    $output1 = $xrow;
                    // print_r($output1);
                }
            }
            ?>
            <div class="col-md-1"><label class="div-txt">Customer :</label></div>
           <div class="col-md-3" data-tip="[F8]-> list Customers">
            
                <input type="text" name="custname" id="custname" value="<?php
                if (isset($output1["name"])) {
                    echo $output1["name"];
                }
                if (isset($_GET["name"])) {
                    echo $_GET["name"];
                }
                ?>" style="padding-top:12px;width: 80%;text-align: center;padding: 6px 12px; text-transform: capitalize;" autocomplete="off">

                    <input type="text" name="acid" id="acid"  value="<?php if (
                        isset($output1["lid"])
                    ) {
                        echo $output1["lid"];
                    } ?>" style="display: none" >

                    <input type="text" name="lstat" style="display: none;" id="lstat"  value="<?php if (
                        isset($output1["lstate"])
                    ) {
                        echo $output1["lstate"];
                    } else {
                        echo "13";
                    } ?>"  >



                    <input type="hidden" name="pid" id="pid"  value="<?php if (
                        isset($idno)
                    ) {
                        echo $idno;
                    } ?>"  >
                    <input type="hidden" name="confrm" id="confrm">
                    
                
                    <div class="button button2 search-btn" id="custpopkey" onclick="venddisplay()" style="width: 9%;background-color: transparent;border: none;">
                      <i class="fa fa-search"></i>
                </div>
                 <div class="button button2 plus-btn" id="custpopkey" id="plus_button" onclick="custmerinsert()" style="width: 9%;background-color: transparent;border: none;">
                     <i class="fa fa-plus"></i>
             </div>

                <div id="overLay"></div>
                <div class="popupBox" id="xPopup"></div>
           </div>
           <div class="col-md-3">
            <div class="row">
                 <div class="col-md-5"><label class="div-txt" id="gst_no_label">GST No : </label></div>
           <div class="col-md-7"><input type="text" name="gst_no"  id="gst_no" class="form-control txtborder" readonly="true" style="font-size: 14px; font-weight: bold; width: 125%;"  value="<?php if (
               isset($output1["GSTno"])
           ) {
               echo $output1["GSTno"];
           } ?>"></div>

</div>
</div> 
                   
           <div class="col-md-2">
            
</div>
 
        
           </div>
<div class="row" style="margin-left: -20px">
    <div class="col-md-2">
        <div class="row">
              <div class="col-md-5"><label class="div-txt">Enq.status :</label></div>
              <div class="col-md-7"><select name="enqstatus"  id="enqstatus" class="form-control txtborder" >
               <?php foreach ($enqstatus as $en): ?>
                    <option <?php if (
                        isset($output["enqstatus"]) &&
                        $output["enqstatus"] == $en["gid"]
                    ) { ?> selected="selected" <?php } ?> value=

                    <?= $en["gid"] ?>>
                    <?= $en["gcap"] ?>
                  </option>
                <?php endforeach; ?>
               </select>
           </div>
            </div>
        
        
           
            
             
           </div>
           <div id="ddd"></div>
           <div class="col-md-2">
            
              <div class="row">
                 <div class="col-md-5"><label class="div-txt">Date  : </label></div>
           <div class="col-md-7"><?php
           date_default_timezone_set("Asia/Kolkata");
           $month = date("m");
           $day = date("d");
           $year = date("Y");
           $today = $day . "-" . $month . "-" . $year;
           $due_date = date("Y-m-d", strtotime($today . " + 30 days"));
           ?>
    <input type="text"  class="form-control txtborder" id="currentdate" name="currentdate" value="<?php echo $today; ?>"  >
         </div>

</div>
             
           </div>      
         
         
           <div class="col-md-1"><label class="div-txt">Address : </label></div>
           <div class="col-md-3"><textarea  rows="1" cols="40"  name="address" id="address" class="form-control txtborder" style="resize: none;"><?php if (
               isset($output["acadd"])
           ) {
               echo $output["acadd"];
           } ?></textarea></div>
           
                      <div class="col-md-3">
            <div class="row">
                 <div class="col-md-5"><label class="div-txt"> Phone No :</label></div>
           <div class="col-md-7"><input type="text" name="contactno"  id="contactno" style=" width: 125%;"
           value="<?php if (isset($output["acphno"])) {
               echo $output["acphno"];
           } ?>" class="form-control txtborder"  >
           </div>

</div>
</div> 
         </div>  
      <hr>
      <!-- </div> -->
  <!-- </div> -->


  <div class="container-fluid" style="margin-top: -25px;">

  <section class="row"  ng-app="invoice" ng-controller="InvoiceController">
    <div style="overflow: scroll;height: 400px">
      
      
    <table class="table table-hover" id = "pricetable">
      <thead style="font-size:10px;">
      <tr>
         <th width="1%">Sr. No</th>
        <th width="6%">Barcode</th>
        <th>Item</th>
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
    
      <td class="td-padding" width="6%" data-tip="[F7]->Add New Item" >
         <input type="text" class="form-control table-hight"  placeholder="Search"  id="barcode{{$index}}"  ng-model="item.code" name="barcode[]" maxlength="16" ng-model="item.code" onkeyup="new_itemkey(this.id)" onchange="displayrate(event,this.id)" onfocus="choose_cust()" />
       
      </td>
      <td class="td-padding" width="16%">
         <input type="text" name="saldetid[]" style="display: none;" id="saldetid{{$index}}"  ng-model="item.saldetid" />
         <input type="text" name="code[]"  style="display: none;"  id="code{{$index}}"     ng-model="item.Code" />
        
            <input type="text" name="srdtid[]" style="display: none;" id="srdtid{{$index}}" ng-model="item.srdtid" />
            <input type="text" name="itemid[]" style="display: none;"  id="itemid{{$index}}" ng-model="item.itemid" />
            <input type="number" name="inclusive[]" id="inclusive{{$index}}" style="display: none;" ng-model="item.inclusive" />
             <div style="display: table;" data-tip="[F8]->list Items" >
           
        <input type="text" name="name[]" id="name{{$index}}" ng-model="item.name"  class="form-control table-hight" placeholder="Search by Name" onkeyup="itemkey(this.id)"  autocomplete="off" onfocus="choose_cust()" />
      
         <span class="input-group-addon table-hight">
            <i class="fa fa-search" id="search{{$index}}" onclick= "display(this.id)"></i>
          </span>
           </div>
            <input type="text" name="lnotes[]" id="lnotes{{$index}}"  ng-model="item.lnotes" class="form-control table-hight" placeholder="Enter Remarks" onClick= "addd_descrpt(this.id)" autocomplete="off" />
        <input type="text" name="bcode[]" style="display: none;" id="bcode{{$index}}" ng-model="item.bCode" />
        
        <input type="text" name="sgst[]"  style="display: none" id="sgst{{$index}}"     ng-model="item.sgst" />
        <input type="text" name="cgst[]"  id="cgst{{$index}}"   style="display: none"   ng-model="item.cgst" />
        <input type="text" name="sgstamt[]"  id="sgstamt{{$index}}" style="display: none"    ng-model="item.sgstamt" />
        <input type="text" name="cgstamt[]"  id="cgstamt{{$index}}"  style="display: none"    ng-model="item.cgstamt" />
      </td>
      <td class="td-padding" width="6%">
      


<select id="unitmode{{$index}}"  name="unitmode[]" ng-model="item.unitmode" class="form-control txtborder table-hight" >
                   <?php foreach ($unitmode as $e): ?>
                    <option value=

                    <?= $e["id"] ?> >
                    <?= $e["name"] ?>
                  </option>
                <?php endforeach; ?>
                </select>






        <!-- <input type="text" name="unit[]" id="unit{{$index}}" ng-model="item.unit"    class="form-control table-hight"   /> -->
        <input type="text" name="mainunit[]" style="display: none;" id="mainunit{{$index}}"     ng-model="item.mainunit" />
      </td>
      <td class="td-padding" width="4%"><input type="number" ng-model="item.qty" id="qty{{$index}}" name="qty[]" style="text-align: right;"  onkeyup="findtotal(this.id)" class="form-control table-hight"  min="1"  /></td>
      
      <td class="td-padding" width="6%"><input type="number" id="enqrate{{$index}}" onblur="findtotal(this.id)" ng-model="item.enqrate" name="enqrate[]" style="text-align: right;" class="form-control table-hight"    /></td>
      <input type="hidden" id="salerate{{$index}}" name="salerate[]"  style="text-align: right;" ng-model="item.irate" readonly class="form-control table-hight"  />

      <td class="td-padding" width="6%"><input type="number"  name="amount[]" readonly="readonly" id="amount{{$index}}" ng-model="item.amount" class="form-control table-hight" readonly style="background: #cbcaca;text-align: right;"  /></td>
      <td class="td-padding" width="4%"><input type="number"  id="disc{{$index}}" name="disc[]" onblur="findtotal(this.id)" ng-model="item.descamt" class="form-control table-hight" style="text-align: right;"    /></td>

      <td class="td-padding" width="5%"><input type="number" ng-model="item.discountamt" id="discamt{{$index}}" name="discamt[]" onblur="disc_calc(this.value,this.id)"    class="form-control table-hight" style="text-align: right;"  /></td>

<td class="td-padding" width="8%">

       <select id="tytax{{$index}}"  name="tytax[]" <?php
       if (
           $idno
       ) { ?> ng-model="item.tytax" <?php } else { ?> ng-model="item.tytax" <?php }
       # code...
       ?> onchange="findtotal(this.id)" class="form-control txtborder table-hight" >
            <opton value="">--select Tax Type--</opton>
                   <?php foreach ($typetax as $t): ?>
                    <!-- <option value=

                    <?= $t["id"] ?>>
                    <?= $t["gcap"] ?>
                  </option> -->

                   <option value="<?php echo $t["gval1"]; ?>" ><?php echo $t[
    "gcap"
]; ?></option>
                <?php endforeach; ?>
                </select>
              </td>


      <td class="td-padding" width="7%"><input type="number" ng-model="item.taxable" id="taxable{{$index}}" name="taxable[]"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  /></td>


                <td class="td-padding" width="6%"> <input type="number"   id="cess1{{$index}}" name="cess1[]"  ng-model="item.cess" class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  />



         <input type="number"  ng-model="item.cess" id="cess{{$index}}" name="cess[]"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right; display:none;"  /></td>




      <td class="td-padding" width="10%"><input type="number" ng-model="item.grossamount" id="grossamount{{$index}}" name="grossamount[]" readonly style="background: #cbcaca;text-align: right;"  class="form-control table-hight"  /></td>
      <td class="td-padding" width="9%">
        <input type="number" name="ptotal[]" ng-model="item.ptotal" id="ptotal{{$index}}" readonly="readonly"  style="text-align: right;background: #cbcaca"  value="0.00" class="form-control table-hight" ng-focus="add()"  onfocusout="runScript(this.id)" /> </td>
      <td class="td-padding" width="2%"><button type="button" class="nor_imgclass close-btn" tabindex="1"  ng-click="remove($index)"><i class="fa fa-times" style="color: #fff;"></i></button></td>
      <!--<td><button type="button" class="btn btn-primary" ng-click="add()">+</button></td>-->
    </tr>
    <tr>
     <td><button type="button" class="btn btn-info btn-xs newcol-btn" ng-click="add()">+ New</button></td>
     <td></td>
     <td></td>
     <td style="display: none;">Total : </td>
     <td style="display: none;"><input type="text" value="<?php if (
         isset($output["tgamt"])
     ) {
         echo $output["tgamt"];
     } else {
         echo "0.00";
     } ?>" name="grandtotal" ng-model="grandtotal" id="grandtotal" class="form-control" /> </td>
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
        <td width="6%" style="vertical-align: middle;"><label>Enq.att.by </label></td>
        <td width="12%"><select name="employee" class="form form-control table-hight" disabled>
               
                    <option value=<?= $_SESSION["userid"] ?>>
                    <?= $_SESSION["u_name"] ?>
                  </option>
               
              </select></td>
              <td width="8%"></td>
        <td width="9%" style="vertical-align: middle;text-align: right;"><label>Total Qty </label></td>
        <td width="6%" class="text-right td-padding"><input type="text" name="totqty" id="totqty" readonly value="<?php if (
            isset($rowfqty["tqty"])
        ) {
            echo $rowfqty["tqty"];
        } else {
            echo "0.00";
        } ?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="7%" class="text-right" style="vertical-align: middle;"><label>Total Amount </label></td>
        <td width="9%" class="text-right td-padding"><input type="text" name="totalamt1" id="totalamt1" readonly align="right" value="<?php if (
            isset($output["tamt"])
        ) {
            echo $output["tamt"];
        } else {
            echo "0.00";
        } ?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
        <td width="5%" class="text-right"></td>
         <td width="5%" class="text-right"></td>
         <td width="4%" class="text-right" style="vertical-align: middle;"><label>CESS</label></td>
        <td width="5%" class="text-right"><input type="number"   value="<?php if (
            isset($output["totcess"])
        ) {
            echo $output["totcess"];
        } else {
            echo "0.00";
        } ?>"    id="cess_1{{$index}}" name="cess_1"  class="form-control table-hight"  readonly style="background: #cbcaca;text-align: right;"  /></td>
       
      
        <td width="13%" class="text-right" style="vertical-align: middle;"><label>Net Amount</label></td>
        <td width="10%" class="text-right td-padding"><input type="text" name="netamt1" id="netamt1" value="<?php if (
            isset($output["netamt"])
        ) {
            echo $output["netamt"];
        } else {
            echo "0.00";
        } ?>" style="text-align: right;background: #cbcaca" class=" form-control form table-hight" readonly></td>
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
    <li><a data-toggle="tab" href="#Settings">File Info</a></li>
    <li><a data-toggle="tab" href="#Terms">Terms & Conditions</a></li>
    
    </ul>
<div style="padding-bottom:12px;padding-right: 2px;padding-left:2px;">
  <div id="General" class="tab-pane fade in active" style="padding-top:10px;padding-right: 8px;">
    <div style="overflow-x:unset;">
     
 <div style="display:none">
     
     
    <select id="taxtype"  name="taxtype" class="form-control txtborder">
                       <?php foreach ($etype as $e): ?>
                        <option <?php if (
                            isset($output["etype"]) &&
                            $output["etype"] == $e["id"]
                        ) { ?> selected="selected" <?php } ?>  value=
    
                        <?= $e["id"] ?>>
                        <?= $e["gcap"] ?>
                      </option>
                    <?php endforeach; ?>
                    </select> 
     
     <div class="row">
  <div class="col-md-2"><label>GrossTotal : </label></div>
  <div class="col-md-3"><input type="text" name="grosstotal" id="grosstotal" value="<?php if (
      isset($output["tgamt"])
  ) {
      echo $output["tgamt"];
  } else {
      echo "0.00";
  } ?>" readonly="readonly" style="text-align: right;width: 60%;background: #cbcaca" class=" form-control" readonly></div>
  <div class="col-md-2"> <label>Other Add : </label></div>
  <div class="col-md-4"><input type="number" name="oaamount" id="oaamount" value="<?php if (
      isset($output["oaamt"])
  ) {
      echo $output["oaamt"];
  } else {
      echo "0.00";
  } ?>" onblur="addoaamount()" style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 40%;padding: 6px 12px;">
          <input type="text" name="oadesc" value="<?php if (
              isset($output["oadesc"])
          ) {
              echo $output["oadesc"];
          } else {
              echo "";
          } ?>"  id="oadesc" style="padding-top:9px;text-align: left;width: 58%;height: 34px;border-radius:4px;padding: 6px 12px;"></div>
</div>
          
         <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Total Discount : </label></div>
           <div class="col-md-3"><input type="number" name="tdamount" id="tdamount" value="<?php if (
               isset($output["tdamt"])
           ) {
               echo $output["tdamt"];
           } else {
               echo "0.00";
           } ?>" style="text-align: right;width: 60%;background: #cbcaca" class="form-control txtborder" readonly></div>
           <div class="col-md-2"><label>Other Ded : </label></div>
           <div class="col-md-4"><input type="number" name="odamt" id="odamt" value="<?php if (
               isset($output["odamt"])
           ) {
               echo $output["odamt"];
           } else {
               echo "0.00";
           } ?>" onblur="decreaseamt()"  style="height: 34px;border-radius:4px;padding-top: 9px;text-align: right;width: 40%;padding: 6px 12px;">
          <input type="text" name="oddesc" id="oddesc" value="<?php if (
              isset($output["oddesc"])
          ) {
              echo $output["oddesc"];
          } else {
              echo "";
          } ?>"  style="padding-top:9px;text-align: left;width: 58%;height: 34px;border-radius:4px;padding: 6px 12px;">
          <?php if (isset($_GET["f"])) { ?>
          <input type="text" name="f"  style="display: none;"  id="f" value="<?php echo $_GET[
              "f"
          ]; ?>" />
          <input type="text" name="hdnsrid"  style="display: none;"  id="hdnsrid" value="<?php echo $_GET[
              "id"
          ]; ?>" />
          <?php } ?>
          </div>
         </div>
          
                   <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Total Taxable : </label></div>
           <div class="col-md-3"><input type="number" name="totaltaxable" id="totaltaxable" value="<?php if (
               isset($output["tigst"])
           ) {
               echo $output["tigst"];
           } else {
               echo "0.00";
           } ?>" style="text-align: right;width: 60%;background: #cbcaca" class="form-control txtborder" readonly></div>
           <div class="col-md-2"></div>
           <div class="col-md-3"></div>
         </div>

          <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Discount : </label></div>
           <div class="col-md-3">
            <input type="number" name="discountper" id="discountper" onblur="findtotaldiscountamt()" style="width:20%;padding-top: 9px;text-align: right;height: 34px;padding: 6px 12px;" value="<?php if (
                isset($output["docdiscper"])
            ) {
                echo $output["docdiscper"];
            } else {
                echo "0.00";
            } ?>" placeholder="%">
            <input type="number" name="totaldiscountamt" id="totaldiscountamt"  onblur="findtotaldiscountpercent()" style="padding-top:9px;width: 78%;text-align: right;height: 34px;padding: 6px 12px;" value="<?php if (
                isset($output["docdiscamt"])
            ) {
                echo $output["docdiscamt"];
            } else {
                echo "0.00";
            } ?>" placeholder="Value">
           </div>
           <div class="col-md-2"><label id="labelamt">Net Amount : </label></div>
           <div class="col-md-4">
</d>            <input type="number" name="netamount" class=" form-control txtborder" id="netamount" value="<?php if (
    isset($output["netamt"])
) {
    echo $output["netamt"];
} else {
    echo "0.00";
} ?>" style="text-align: right;height: 34px;border-radius:4px;background: #cbcaca" readonly>
           </div>
         </div>
</div>
                  <div class="row" style="padding-top: 5px">
           <div class="col-md-2"><label>Remarks : </label></div>
           <div class="col-md-3"><input type="text" value="<?php if (
               isset($output["remarks"])
           ) {
               echo $output["remarks"];
           } else {
               echo "";
           } ?>" name="remarks" id="remarks" class=" form-control" ></div>
           <div class="col-md-2"><label>Terms : </label></div>
           <div class="col-md-4"><input type="text" name="sterms" id="sterms" value="<?php if (
               isset($output["sterms"])
           ) {
               echo $output["sterms"];
           } else {
               echo "";
           } ?>" class=" form-control" ></div>
         </div>

    </div>
  </div>

<div id="Settings" class="tab-pane fade" style="">
          
       <div class="col-md-1">     <label>File : &nbsp;</label>
          </div>
          <div class="col-md-5">   <input type="file" name="file_up" id="file_up" class="form-control txtborder"
          onchange="upload_file();">
           </div>
           <div class="col-md-5">
          <input type="hidden" name="filename" id="filename" value="<?php if (
              isset($output["file_name"])
          ) {
              echo $output["file_name"];
          } ?>" />
          <a href="<?php if (isset($output["filename"])) { ?>
          
           uploads/<?php echo $output[
               "filename"
           ]; ?> <?php } ?>" target="blank" id="fileview">view</a> 
          </div>
  </div>
   <div id="Terms" class="tab-pane fade" style="padding-top:37px;">
    
    <?php
    $sqltm =
        "SELECT gtxt1 FROM `genopt` WHERE glist='Termncond' ORDER BY `genopt`.`id` DESC";
    $statementtm = $connect->prepare($sqltm);
    if ($statementtm->execute()) {
        $rowtm = $statementtm->fetch(PDO::FETCH_ASSOC);
    }
    ?>
 <textarea id="myArea1" style="height: 100px; width:760px; border: 1px solid #000;" name="tcond">
  <?php if (isset($output["tcond"])) {
      echo $output["tcond"];
  } else {
      echo $rowtm["gtxt1"];
  } ?>
  </textarea><br>
  <button onClick="toggleArea1();" class="btn btn-info btn-xs" type="button">Change</button>

<script src="../nicEdit.js" type="text/javascript"></script>

<script type="text/javascript">
   
  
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
  <div class="col-sm-4" style="">
       
       <div class="row">
        <div class="col-md-6 col-sm-6 text-danger h4"><label   class="div-txt" style="color: #C0392B;">Net Amount</label></div>
         <div class="col-md-6 col-sm-6 text-danger h4" ><label  id="label2" class="div-txt" style="text-align: left;"><?php if (
             isset($output["netamt"])
         ) {
             echo $output["netamt"];
         } else {
             echo "0.00";
         } ?></label></div>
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
                         </form>
                         </div>

                        <div class="tab-pane fade" id="tab2default">
<form name="test"><br>
                          <div class="row" >
                            <div class="col-md-2 col-md-offset-1">From Date<input type="text" class="form-control" id="dfrom" name="dfrom" value="<?php echo $today; ?>"></div>
                            <div class="col-md-2">To Date<input type="text" name="dto" class="form-control" id="dto" value="<?php echo $today; ?>"></div>
                           <div class="col-md-2">Search By<select id="searchby"  name="searchby" class="form-control">
                            <option value="3">Customer Name</option>
                            <option value="1">Bill Type</option>
                            <option value="2">Enquiry No</option>
                            <option value="4">Employee Name</option>
                </select></div>

                            <div class="col-md-2" style="width: 25%;">Value<input type="text" name="searchby_value"  id="searchby_value" class="form-control"></div>
                            <div class="col-md-1 "></div>
                            <div class="col-md-2"><button type="button" class="btn searchB" onclick="getsid()">Search...<i class="fa fa-search"></i></button></div>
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
  
  
 
<div id="rmyModal" class="rmodal">

  <!-- Modal content -->
  <div class="rmodal-content">
    <div class="rmodal-header">
      <span class="rclose">&times;</span>
      <h4 style="margin-top: 6px; margin-bottom: 4px; text-align : center;">Reminders<a href="../remainder/"  target="_blank"><span style="text-align:right; float:right; padding-right:8%; color: #e0dcdc;"><i class="fas fa-arrow-right"></i></span></a></h4>
      
    </div>
    <div class="rmodal-body">
      
      
     <?php
     $sql =
         "SELECT r.Id, r.rdt, r.remfrom, r.remlist, r.rstatus, r.fdt, r.cdt, r.qid, r.enqid, r.fdet, e.enqno, q.entno FROM `remindr` r 
    LEFT JOIN enq e ON r.enqid=e.id LEFT JOIN quot q ON r.qid=q.id WHERE rstatus!=3 AND r.brid='" .
         $branch .
         "' AND remfrom='ENQ'ORDER BY r.Id DESC LIMIT 25"; // echo $sql; //echo $sql; //die();
     $statement = $connect->prepare($sql);
     if ($statement->execute()) {
         $count = $statement->rowCount(); ?> 

<table class="table table-striped table-bordered" cellspacing="0" width="100%" id="result">
          <thead>
          <tr>
                <th style="font-size: 11px; text-align:center; background-color: #fff; color: #000000; padding: 2px; font-weight: 800;">Date</th>
                <th style="font-size: 11px; background-color: #fff; color: #000000; padding: 2px; font-weight: 800;">From</th>
                <th style="font-size: 11px; background-color: #fff; color: #000000; padding: 2px; text-align:center; font-weight: 800;">Entry No.</th>
                <th style="font-size: 11px; background-color: #fff; color: #000000; padding: 2px; font-weight: 800;">List</th>
                <th style="font-size: 11px; text-align:center; background-color: #fff; color: #000000; padding: 2px; font-weight: 800;">Status</th>
                <th style="font-size: 11px; text-align:center; background-color: #fff; color: #000000; padding: 2px; font-weight: 800;">Follow up date</th>
                <th style="font-size: 11px; background-color: #fff; color: #000000; padding: 2px; font-weight: 800;">Follow up details</th>

            </tr>
            </thead>    
        

    <?php if ($count > 0) {
        $i = 0;
        while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {

            $i++;
            $enqno = $row["entno"];
            if ($enqno == "") {
                $enqno = $row["enqno"];
            }
            $smt = $connect->prepare(
                "select id, gid, gcap from  genopt WHERE glist='ENQSTATUS' AND gid='" .
                    $row["rstatus"] .
                    "'"
            );
            $smt->execute();
            $enqstatus = $smt->fetch(PDO::FETCH_ASSOC);
            if ($enqstatus["gcap"] == "Next Followup") {
                continue;
            }
            ?>
          <tr>
                <td style="text-align:center; padding: 2px;">
                    <a href="../remainder/index.php?id=<?php echo $row[
                        "Id"
                    ]; ?>"  target="_blank"><?php echo date(
    "d-m-Y",
    strtotime($row["rdt"])
); ?></td>
                <td style="padding: 2px; text-align: left;"> 
                    <a href="../remainder/index.php?id=<?php echo $row[
                        "Id"
                    ]; ?>"  target="_blank"><?php echo $row["remfrom"]; ?></td>
                <td style="padding: 2px; text-align: center;">
                    <a href="../remainder/index.php?id=<?php echo $row[
                        "Id"
                    ]; ?>"  target="_blank"><?php echo $enqno; ?></td>
                <td style="padding: 2px; text-align: left;"><a href="../remainder/index.php?id=<?php echo $row[
                    "Id"
                ]; ?>"  target="_blank"><?php echo $row["remlist"]; ?></a></td>
                <td style="text-align:center; padding: 2px;"><a href="../remainder/index.php?id=<?php echo $row[
                    "Id"
                ]; ?>"  target="_blank"><?php echo $enqstatus["gcap"]; ?></td>
                <td style="text-align:center; padding: 2px;"><a href="../remainder/index.php?id=<?php echo $row[
                    "Id"
                ]; ?>"  target="_blank"><?php
$fdte = date("d-m-Y", strtotime($row["fdt"]));
if ($row["rstatus"] == "2") {
    echo $fdte;
}
?></td>
                <td style="padding: 2px; text-align: left;"><a href="../remainder/index.php?id=<?php echo $row[
                    "Id"
                ]; ?>"  target="_blank"><?php echo $row["fdet"]; ?></a></td>
                
                       
            </tr>
            
            <!--onclick="sprint(<?php
            //echo $row['id']
            ?>);">-->
          
          <!-- The Modal -->

          <?php
        }
    }
     }
     if ($count == 0) {
         echo '<tr><td colspan="12" style="text-align:center">No Data Found..</td></tr>';
     }
     ?>
      
 </table>     
      
      
      
    </div>
    <div class="rmodal-footer">
    </div>
  </div>

</div> 
  
  
    
<!-- The Modal-->
<div id="osModal" class="modals">

  <!-- Modal content -->
  <div class="modal-contents">
    <span class="close" onclick="closecust();">&times;</span>
    <br>
 <div class="form-group">

           <form name="testform" id="testform" method="post">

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
                                  
                                      <input type="text" class="form-control" id="newcustname" placeholder="Ledger Name" required="true"
                                 onfocusout="coderep(this.value);"  onblur="validate_name(this.value)" name="newcustname" style="text-transform: capitalize;"/><span style="color:red; font-size: 10px; display: none;" id="display_checkname">Ledger Already Exist</span></div> 
                           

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
                  if ($statement->execute()) {
                      while ($row = $statement->fetch(PDO::FETCH_ASSOC)) { ?>
    <option value="<?php echo $row["id"]; ?>"><?php echo $row[
    "groupname"
]; ?></option>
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
 if ($statement->execute()) {
     while ($row = $statement->fetch(PDO::FETCH_ASSOC)) { ?>
    <option value="<?php echo $row["gid"]; ?>"><?php echo $row[
    "gcap"
]; ?></option>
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
 if ($statement->execute()) {
     while ($row = $statement->fetch(PDO::FETCH_ASSOC)) { ?>
    <option value="<?php echo $row["gid"]; ?>"><?php echo $row[
    "gcap"
]; ?></option>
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
                                <div class="col-sm-2" > <input type="text" class="form-control" name="premobileno" id="premobileno" > </div>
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
                    if ($statement->execute()) {
                        while ($row = $statement->fetch(PDO::FETCH_ASSOC)) { ?>

    <option value="<?php echo $row["lid"]; ?>"><?php echo $row[
    "name"
]; ?></option>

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
<!-- item modal end -->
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
     <input type="text"  class="live-search1" style="margin-left: 10px; " onkeyup="liveSerch(1)" onclick="onMouseKeyDown()">
     <input type="text"  class="live-search2" style="margin-left: 10px; " onkeyup="liveSerch(2)" onclick="demo()">
  
     <!-- <input type="text" id="noo" class="no"  style="margin-left: 10px; "> -->
        <div class="modal-body">
 
      </div>
</div>
</div></div>

    <br />

<script type="text/javascript">
  function hello() {
  $('#crudmodal').modal('show');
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

  var input_str; //store input
  var text_input; //store input after beging trim()med
  var output_html=""; //store output
  var counter;
 var pos = document.getElementById("pos").value;
 var input_str = document.getElementById("detail").value;
  text_input=input_str.trim(); //trim() input
  if(text_input.length > 0){
    output_html+="<p>"; //begin by creating paragraph
    for(counter=0; counter < text_input.length; counter++){
      switch (text_input[counter]){
        case '\n':
          if (text_input[counter+1]==='\n'){
            output_html+="</p>\n<p>";
            counter++;
          }
          else output_html+="<br>";     
          break;
        
        case ' ':
          if(text_input[counter-1] != ' ' && text_input[counter-1] != '\t')
            output_html+=" ";                           
          break;
          
        case '\t':
          if(text_input[counter-1] != '\t')
            output_html+=" ";
          break;
        
        case '&':
          output_html+="&amp;";
          break;
        
        case '"':
          output_html+="&quot;";
          break;
        
        case '>':
          output_html+="&gt;";
          break;
        
        case '<':
          output_html+="&lt;";
          break;        
        
        default:
          output_html+=text_input[counter];
          
      }
          
    }
    output_html+="</p>"; //finally close paragraph
  }

 document.getElementById("lnotes"+pos).value = output_html;
$('#descrpt_Modal').modal('hide');
}





</script>

<!-- item Modal -->
<div class="modal fade" id="crudmodal" style="margin-top: 30px">

  <!-- Modal content -->
  <div class="modal-contents">
      <h4 class="text-center">New Item</h4> 
    <span class="close" data-dismiss="modal">&times;</span>
    <br>
 <div class="form-group">

           <form name="testform_item" id="testform_item" method="post">

             <div class="row">
              
                  <div class="col-lg-10">
                  
                    </div>
                    </div>
        
           <div id="error"></div>
           <div id="error1"></div>
           <div id="error2"></div>
             <div class="row">
         <div class="col-sm-12">
            <div class="col-sm-3">
               <div class="form-group">
                 Category
<select name="catid" id="catid" class="form-control" onchange="catgencode()" >
<option value="0">-Choose Category-</option>
<?php
$query = "SELECT * FROM `mst_category`";
$statement = $connect->prepare($query);
$statement->execute();
while ($row = $statement->fetch(PDO::FETCH_ASSOC)) { ?>
    <option value="<?php echo $row["id"]; ?>"><?php echo $row[
    "name"
]; ?></option>
<?php }
?>
</select>
                 
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                 Code
                  <input type="text" name="code" id="code" class="form-control" readonly  />
                 
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                Name
                  <input type="text" name="name" id="name" class="form-control" autocomplete="off"  />
                  
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                 Main Unit
<select name="mainunit" id="mainunit" class="form-control" >
<option value="0">-Choose Unit-</option>
 <?php
 $query = "SELECT * FROM `mst_unit`";
 $statement = $connect->prepare($query);
 $statement->execute();
 while ($row = $statement->fetch(PDO::FETCH_ASSOC)) { ?>
    <option value="<?php echo $row["id"]; ?>"><?php echo $row[
    "name"
]; ?></option>
<?php }
 ?>
</select>
               </div>
            </div>
         </div>
      </div>
      <div class="row">
         <div class="col-sm-12">
            <div class="col-sm-3">
               <div class="form-group">
                  Purchase Rate
                  <input type="number" name="prate" id="prate"  class="form-control" step="any" style="text-align:right;" />
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                   Selling price
                  <input type="number" name="srate" id="srate" class="form-control" step="any" style="text-align:right;" />
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                  MRP 
                  <input type="number" name="mrp" id="mrp" class="form-control" step="any" style="text-align:right;"/>
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                 HSN Code
                  <input type="text" name="hsncode" id="hsncode" class="form-control" />
               </div>
            </div>
         </div>
      </div>
      <div class="row">
         <div class="col-sm-12">
            <div class="col-sm-3">
               <div class="form-group">
                  Barcode
                  <input type="text" id="barcode" name="barcode"  class="form-control" />
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                 Rack
                  <input type="text"  id="rack"  name="rack" class="form-control"/>
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                  R.O.L
                  <input type="number" name="rol" id="rol" class="form-control" />
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                   Q.O.H
                  <input type="number" name="qoh"  id="qoh" class="form-control" style="text-align:right;" />
               </div>
            </div>
         </div>
      </div>
      <div class="row">
         <div class="col-sm-12">
            <div class="col-sm-3">
               <div class="form-group">
                Tax Type
                  <select onchange="change()" required="true"   id="tax" class="form-control" name="tax">
                     <option value="0">--Choose TaxType--</option>
 <?php
 $query = "SELECT * FROM `genopt` WHERE glist='taxtype'";
 $statement = $connect->prepare($query);
 $statement->execute();
 while ($row = $statement->fetch(PDO::FETCH_ASSOC)) { ?>
    <option value="<?php echo $row["id"]; ?>"><?php echo $row[
    "gcap"
]; ?></option>
<?php }
 ?>
</select>
               </div>
            </div>
             <div class="col-sm-2">
               <div class="form-group">
                 IGST(%)
                  <input type="text"  class="form-control" placeholder="0.00" step="any" name="igstper" style="text-align:right;" readonly="true" id="igstper" />  
                </div>
              </div>
              <div class="col-sm-1">
               <div class="form-group">
                 Cess
                  <input type="text"  class="form-control" placeholder="0.00" step="any" name="cess" style="text-align:right;" readonly="true" id="cess"  />
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                  CGST(%)
                  <input type="number" class="form-control" placeholder="0.00" id="cgstper" name="cgstper"  max="50"  step="any" prevent-typing-greater  style="text-align:right;" readonly="true"/>
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                  SGST(%)
                  <input type="number" 
                     class="form-control" placeholder="0.00" step="any"  id="sgstper" name="sgstper" readonly="true" style="text-align:right;"/>
               </div>
            </div>
           
         </div>
      </div>
      <div class="row">
         <div class="col-sm-12">
            <div class="col-sm-3">
               <div class="form-group">
                 Inclusive of Tax
                  <br>
                  <br>
                  <input type="checkbox" name ="staxincl"  />&nbsp;Sales&nbsp; 
                  <input type="checkbox" name="ptaxincl"  />Purchase
               </div>
            </div>
            <div class="col-sm-2">
               <div class="form-group">
                 In Stock Item
                  <br>
                  <input type="checkbox"   name="stockitem1" />&nbsp; Yes &nbsp;  
               </div>
            </div>
            <div class="col-sm-2">
               <div class="form-group">
                  Lock Sale rate
                  <br>
                  <input type="checkbox"  name="locksrate1" />&nbsp;&nbsp; Yes&ensp; &ensp; &ensp; 
               </div>
            </div>
            <div class="col-sm-3">
               <div class="form-group">
                   Non-Quantity Item
                  <br><br>
                  <input type="checkbox"  name="nonqty"  />&nbsp;&nbsp; Yes&ensp; &ensp; &ensp; 
               </div>
            </div>
            <div class="col-sm-2">
               <div class="form-group">
                   Item Weight (Kg)
                  <input type="number" name="item_wt" class="form-control" placeholder="0.00" step="any" style="text-align:right;"/>
               </div>
            </div>

         </div>
      </div>
      <div class="modal-footer" >
         <input type="submit" name="submit" id="submit" class="btn btn-info" value="Save" onclick="insert_New_Item()" />
         <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
</form>
</div>  
            </form>
  </div>

</div>     
</span></div>
<?php include "../footer.php"; ?>
<!-- item modal end -->
<script type="text/javascript" src="../config/functionality.js"></script>
<script type="text/javascript">

  $('#slide-homeback').click(function()
  {
      if($(this).prop("checked") == true)
      {
          closeNav()
      }
      else if($(this).prop("checked") == false)
      {
        
       closeNav();
      }
    });


//print button presses save and show print 
    function saveinv(){

      var r = confirm("Add this Enquiry to Remainder?");
      if (r == true) {
        document.getElementById("confrm").value=1;
      }
      else{
        document.getElementById("confrm").value=0;
      }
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
        printWindow=window.open('../print/print_enq_a4.php?id='+pid, '_blank');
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



//save button presses save 
function saveinvs(){ 
  var r = confirm("Add this Enquiry to Remainder?");
  if (r == true) {
    document.getElementById("confrm").value=1;
  }
  else{
    document.getElementById("confrm").value=0;
  }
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
    //data: data,
    // data: {email: name,custname:custname},
    data:$("#f1").serialize(),
    success: function(data){ 
     var obj = JSON.parse(data);
     var invoiceno=obj['invoiceno'];
     var id=obj['id'];
     if(invoiceno && id)
     {
      alert("Enquiry No: "+invoiceno+" Sucessfully Saved" );
       window.location.href='index.php?type=<?php echo $_SESSION[
           "type_of_enq"
       ]; ?>';
    }
    else
    {
      alert("Sucessfully Updated");
      window.location.href='index.php?type=<?php echo $_SESSION[
          "type_of_enq"
      ]; ?>';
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

<?php if ($itemscount > 0) { ?>
 
 $scope.invoice = {
         

    items: [
<?php for ($i = 0; $i < $itemscount; $i++) {

    $tqty = 0;
    $barcode = $items1[$i]["ibarcode"];
    $Code = $items1[$i]["ibarcode"];
    $itemid = $items1[$i]["itemid"];
    $code = $items1[$i]["icode"];
    $cess = $items1[$i]["cess"];
    $tytax = $items1[$i]["taxtype"];
    if (isset($_GET["f"])) {
        $saldetidv = $items1[$i]["id"];
        $srdtid = $items1[$i]["id"];
    } else {
        $saldetidv = $items1[$i]["id"];
        $srdtid = $items1[$i]["id"];
    }
    $qty = $items1[$i]["qty"];
    $fqty = $items1[$i]["qty"];
    $uomid = $items1[$i]["uomid"];
    $amt = $items1[$i]["amt"];
    $rate1 = $items1[$i]["amt"];
    $discper = $items1[$i]["discper"];
    $discountamt = $items1[$i]["discamt"];
    $tottax = $items1[$i]["tottax"];
    if (isset($_GET["f"])) {
        $srdtid = $items1[$i]["id"];
    } else {
        $srdtid = "0";
    }
    $tamt = $items1[$i]["tamt"];
    $enqrate = $items1[$i]["enqrate"];
    $ptotal = $items1[$i]["netamt"];
    $sgstamtvalue = $items1[$i]["sgstamt"];
    $cgstamtvalue = $items1[$i]["cgstamt"];
    $tqty = $tqty + $fqty;
    $smt13 = $connect->prepare(
        "select name,cgstper,sgstper from  mst_item where id ='$itemid'"
    );
    $smt13->execute();
    $namevalue = $smt13->fetchAll();
    $namescount = count($namevalue);
    if ($namescount > 0) {
        $name = $namevalue[0]["name"];
        $cgstper = $namevalue[0]["cgstper"];
        if ($cgstper == "") {
            $cgstper = 0.0;
        }
        $sgstper = $namevalue[0]["sgstper"];
        if ($sgstper == "") {
            $sgstper = 0.0;
        }
    } else {
        $resultname = substr($code, 0, 4);
        if ($resultname == 9991) {
            $name = "Vegitables & Fruits";
            $cgstper = 0;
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
       tytax: '<?php echo $tytax; ?>',
       cess: <?php echo $cess; ?>,
    },

  <?php
} ?>
]



  };
  
<?php } else { ?>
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
 <?php } ?>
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


</body>
</html>

