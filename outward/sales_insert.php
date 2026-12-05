<?php
include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
 $servertime = date("Y-m-d h:i:s"); 
 $date_in=date("Y-m-d");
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

$finyr=$_SESSION['finyr'];
$role_id=$_SESSION['role_id'];
$id = $_REQUEST['date'];
$docno = $_REQUEST['docno'];

 $branch_sele="SELECT ono FROM branch WHERE id=".$branch." ";
				$statement_branch = $connect->prepare($branch_sele);
				$statement_branch->execute();
				$branch_ono= $statement_branch->fetchAll();
				foreach ($branch_ono as $ke) {
					$brnch=$ke['ono']+1;
	# code...
		        	}
$sel_sql="SELECT entno FROM sal WHERE id=".$id."";
$statement_sel = $connect->prepare($sel_sql);
$row=$statement_sel->execute();
$custid= $statement_sel->fetchAll();
foreach($custid as $cust_iout)
{
	$cust=$cust_iout['entno'];
}
//echo $cust;

$iout_sql="SELECT docno FROM iout WHERE docno=".$cust."";
$statement_iout = $connect->prepare($iout_sql);
$row1=$statement_iout->execute();
$custid_iout1= $statement_iout->fetchAll();

if(!$custid_iout1)
{
//echo "htl";
	$iout_sql="SELECT docno FROM iout";
	$statement_iout = $connect->prepare($iout_sql);
	$row1=$statement_iout->execute();
	$custid_iout= $statement_iout->fetchAll();



    $branch_sele="SELECT sprfx,ono FROM branch WHERE id=".$branch." ";
				$statement_branch = $connect->prepare($branch_sele);
				$statement_branch->execute();
				$branch_ono= $statement_branch->fetchAll();
				foreach ($branch_ono as $ke) {
					$brnch=$ke[0]['ono'];
					$sprfx = $ke[0]['sprfx'];
					$b = $sprfx."/".$brnch;
	# code...
		        	}

				$sql="INSERT INTO iout(entno,edt,docno,docdt,etype,acid, acadd,acphno,tamt,tigst,tcgst,tsgst,tdamt,tgamt,docdiscper,docdiscamt,odamt,oaamt,netamt,empid,lnotes,brid,yrid,transno,oadesc,oddesc,usrid,adate,doctype,tqty)
				SELECT '".$b."','".$date_in."',entno,'".$date_in."',etype,acid,acadd,acphno,tamt,tigst,tcgst,tsgst,tdamt,tgamt,docdiscper,docdiscamt,odamt,oaamt,netamt,empid,lnotes,brid,yrid,transno,oadesc,oddesc,usrid,'".$servertime."',doctype,tqty FROM sal WHERE id=".$id."";
          
				$statement = $connect->prepare($sql);
               // echo $sql;
				if($statement->execute())
				{
					$sele_pid="SELECT id FROM iout WHERE entno=".$b."";
					$fetch_id = $connect->prepare($sele_pid);
					$fetch_id->execute();

					$branch_id= $fetch_id->fetchAll();
					foreach ($branch_id as $kee) {
						$brnch1=$kee['id'];
	# code...
					}



					$sql2="INSERT INTO ioutdet(pid,ibarcode,icode,qty,uomid ,irate,amt,discper,discamt, igstamt, cgstamt,sgstamt,tamt,netamt,brid,yrid,tottax,adate,taxtype,itemid)
					SELECT ".$brnch1.",ibarcode , icode, qty, uomid, irate, amt, discper, discamt, igstamt, cgstamt, sgstamt, tamt, netamt, brid, yrid, tottax, '".$servertime."', taxtype,itemid FROM saldet WHERE pid=".$id."";
					//echo $sql2;
					$statement1 = $connect->prepare($sql2);
					if($statement1->execute())
					{
						echo 2;
						$brnch=$brnch+1;
						$brnch_update="UPDATE branch SET ono=".$brnch." WHERE id=".$branch."";

						$stat= $connect->prepare($brnch_update);
						$stat->execute();
					}
				}






}
else
{
	//echo "hii";
	$custid_iout=$custid_iout1;
	echo $brnch;

}










?>