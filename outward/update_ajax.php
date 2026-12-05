<?php 

include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
$date_in = date("Y-m-d"); 

session_start();
$roleid =$_SESSION['role_id'];
$userid =$_SESSION['userid'];
 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}

$docno=$_REQUEST['docno'];
//echo "hii";
//echo $docno;
$query = $connect->prepare("SELECT entno,edate,docno,edate,etype,acid,acadd,acphno,tamt,tcgst,tsgst,tigst,tdamt,tgamt,docdiscper,docdiscamt,odamt,oaamt,netamt,empid,lnotes,brid,yrid,transno,oadesc,oddesc,usrid,adate,doctype   FROM sal WHERE entno=".$docno."");
//echo $query;
  $query->execute(array($user,$pass));

  $row = $query->fetch(PDO::FETCH_BOTH);

$sql="UPDATE iout
SET
   
    edt = '".$date_in ."',
    docno = ".$row['entno'].",

    docdt= '".$date_in ."',
    etype = ".$row['etype'].",
    acid =".$row['acid'].",

      acadd= '".$row['acadd']."',
    acphno = '".$row['acphno']."',
    tamt = ".$row['tamt'].",

    tdamt= ".$row['tdamt'].",
    tgamt = ".$row['tgamt'].",
    docdiscper = '".$row['docdiscper']."',


    docdiscamt= ".$row['docdiscamt'].",
    odamt = ".$row['odamt'].",
    oaamt = ".$row['oaamt'].",
    tcgst=".$row['tcgst'].",
     tigst=".$row['tigst'].",
      tsgst=".$row['tsgst'].",


    netamt= ".$row['netamt'].",
    empid = ".$row['empid'].",
    lnotes = '".$row['lnotes']."',

    brid= ".$row['brid'].",
    yrid = ".$row['yrid'].",
    transno = '".$row['transno']."',

    oadesc= '".$row['oadesc']."',
    empid = ".$row['empid'].",
    usrid = ".$row['usrid'].",

    adate = '".$servertime."',
    doctype = ".$row['doctype']."

WHERE
  docno=".$docno."";

   $up_iout = $connect->prepare($sql);
                    $up_iout->execute();
//echo $sql;


             $sele_pid="SELECT id FROM sal WHERE  entno=".$docno."";
                    $fetch_id = $connect->prepare($sele_pid);
                    $fetch_id->execute();

                    $branch_id= $fetch_id->fetchAll();
                    foreach ($branch_id as $kee) {
                        $brnch1=$kee['id'];
    # code...
                    }


             $sele_pid4="SELECT id FROM iout WHERE  docno=".$docno."";
             //echo $sele_pid4;
                    $fetch_id4 = $connect->prepare($sele_pid4);
                    $fetch_id4->execute();

                    $branch_id4= $fetch_id4->fetchAll();
                    foreach ($branch_id4 as $kee4) {
                        $brnch14=$kee4['id'];
    # code...
                    }




$query1="SELECT ibarcode , icode, qty, uomid, irate, amt, discper, discamt, igstamt, cgstamt, sgstamt, tamt, netamt, brid, yrid, tottax, taxtype FROM saldet WHERE pid='".$brnch1."'";
//echo $brnch14;

  $fetch_id1 = $connect->prepare($query1);

   $res=$fetch_id1->execute();
 
   $row1 = $fetch_id1->fetch(PDO::FETCH_BOTH);
      //print_r($rows);
// print_r($row1);
  $sql1="UPDATE ioutdet
SET
    ibarcode= ".$row1['ibarcode'].",
     icode= ".$row1['icode'].",
      qty= ".$row1['qty'].",
       uomid= ".$row1['uomid'].",

        irate= ".$row1['irate'].",
     amt= ".$row1['amt'].",
      discper= ".$row1['discper'].",
       discamt= ".$row1['discamt'].",

        igstamt= ".$row1['igstamt'].",
     cgstamt= ".$row1['cgstamt'].",
      sgstamt= ".$row1['sgstamt'].",
       tamt= ".$row1['tamt'].",

       netamt= ".$row1['netamt'].",
     brid= ".$row1['brid'].",
      yrid= ".$row1['yrid'].",
       tottax= ".$row1['tottax'].",

         adate= '".$servertime."',
       taxtype= ".$row1['taxtype']."
   

WHERE
  pid=".$brnch14."";
   $up_ioutdet = $connect->prepare($sql1);
                    $up_ioutdet->execute();

?>