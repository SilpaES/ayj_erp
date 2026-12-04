<?php 
session_start();
include('config/database_connection.php');

$branch=$_SESSION['branch'];

 if( $_SESSION['role_id'] == 1)
 {
  $branch= $_SESSION['selbranch'] ;
 }
 else
 {
	$branch=$_SESSION['branch'];
 }

date_default_timezone_set('Asia/Kolkata');
$orderdate = explode('-', date("Y-m-d"));
$year = $orderdate[0];
$month   = $orderdate[1];
$date=$year."-".$month."-01";
$c_date=date("Y-m-d");


// ---------Branches ------------
$branch_data = $connect->query("SELECT * FROM branch where id='$branch'");
while ($row = $branch_data->fetch()) 
{
	$branch_id=$row['id'];
	$branch_data2 = $connect->query("SELECT SUM(`netamt`) As `netamt` FROM sal WHERE `edate` >= '$date' AND `edate` <= '$c_date' AND `brid` = '$branch_id'");
	
	$rows = $branch_data2->fetch();
		
			if ($rows['netamt']==NULL) 
			{
				$branch_data3 = $connect->query("SELECT SUM(`netamt`) As `purchase_netamt` FROM pur WHERE `edate` >= '$date' AND `edate` <= '$c_date' AND `brid` = '$branch_id'");
				$rows3 = $branch_data3->fetch();
				if($rows3['purchase_netamt']=="") { $rows3['purchase_netamt'] =0; }
				$new_array[] = array("name"=>$row['name'], "amount"=>0, "purchase_amount"=>$rows3['purchase_netamt']); 
			}
			else
			{
				$branch_data3 = $connect->query("SELECT SUM(`netamt`) As `purchase_netamt` FROM pur WHERE `edate` >= '$date' AND `edate` <= '$c_date' AND `brid` = '$branch_id'");
				$rows3 = $branch_data3->fetch();
				if($rows3['purchase_netamt']=="") { $rows3['purchase_netamt'] =0; }
				$new_array[] = array("name"=>$row['name'], "amount"=>$rows['netamt'], "purchase_amount"=>$rows3['purchase_netamt']); 
			}
			

	
}

// ------------------ Most Selled-----------------------


$branch_data = $connect->query("SELECT * FROM branch LIMIT 3 ");
while ($row = $branch_data->fetch()) 
{
	$branch_id=$row['id'];
	$branch_data2 = $connect->query("SELECT `mst_item`.`name` as `p_name` , MAX(`qty`) AS `qty` FROM `sal` LEFt JOIN `saldet` ON `sal`.`id` =`saldet`.`pid`  LEFt JOIN `mst_item` ON `saldet`.`icode` =`mst_item`.`code` WHERE  `edate` >= '$date' AND `edate` <= '$c_date' AND `sal`.`brid` = '$branch_id' GROUP BY `icode`  ORDER BY qty DESC ");
	
		while ($rows = $branch_data2->fetch()) 
		{
			if ($rows['qty']==NULL) 
			{
				 $most_selled[] = array("branch"=>$row['name'],"p_name"=>"No Products", "most_qty"=>0); 
			}
			else
			{
				$most_selled[] = array("branch"=>$row['name'],"p_name"=>$rows['p_name'], "most_qty"=>$rows['qty']); 
			}
			break;
		}	
		if (empty($rows)) 
		{
			$most_selled[] = array("branch"=>$row['name'],"p_name"=>"No Products", "most_qty"=>0);
		}
		 //echo json_encode($most_selled);
}





//  ------------  Payment mode Cash  -------------------

$mop = $connect->query("SELECT SUM(`netamt`) AS `cod` FROM `sal` WHERE `paymode` =55 AND `edate` >= '$date' AND `edate` <= '$c_date' AND `sal`.`brid` = '$branch' ");
$cod=0;
while ($row = $mop->fetch()) 
{
	if ($row['cod']!= NULL) 
	{
		 $cod=$row['cod'];
	}
	else
	{
		 $cod=0;
	}
}

//  ------------  Payment mode Card  -------------------

$card_pay = $connect->query("SELECT SUM(`netamt`) AS `card` FROM `sal` WHERE `paymode` IN (56,57,58,59)  AND `edate` >= '$date' AND `edate` <= '$c_date' AND `sal`.`brid` = '$branch' ");
$card=0;
while ($row = $card_pay->fetch()) 
{
	if ($row['card']!= NULL) 
	{
		 $card=$row['card'];
	}
	else
	{
		 $card=0;
	}
}


//  ------------  Sales Today  -------------------

$Today_sales = $connect->query("SELECT SUM(`netamt`) AS `today_amount` FROM `sal` WHERE `paymode` IN (55,56,57,58,59)  AND `edate` = '$c_date' AND `sal`.`brid` = '$branch'");
$today_amount=0;
while ($row = $Today_sales->fetch()) 
{
	if ($row['today_amount']!= NULL) 
	{
		 $today_amount=$row['today_amount'];
	}
	else
	{
		 $today_amount=0;
	}
}

// ----------- due amount ----------------------------

$due = $connect->query("SELECT SUM(`balamt`) AS `due_amount` FROM `sal` WHERE `duedate` >= '$c_date' AND `edate` >= '$date' AND `crdays` != 0 AND `sal`.`brid` = '$branch'");
 // print_r($due);
// die();
$due_amount=0;
while ($row = $due->fetch()) 
{
	if ($row['due_amount']!= NULL) 
	{
		 $due_amount=$row['due_amount'];
	}
	else
	{
		 $due_amount=0;
	}
}
 $branch_id = $connect->query("SELECT `name` as `branch_name`  FROM branch WHERE `id`='$branch'");

 while ($row = $branch_id->fetch()) 
{
	$branch_names= $row['branch_name']; 
	
}


$online=$connect->query("SELECT username,`branch`.`name` as branch_name,lastlogindate,last_logout_date FROM mst_user  LEFt JOIN `branch` ON `mst_user`.`branchid` =`branch`.`id` WHERE `mst_user`.`login_status`=1  AND `mst_user`.`lastlogindate` IS NOT NULL  ORDER BY `mst_user`.`lastlogindate` DESC");

 while ($row = $online->fetch()) 
{
	$username[]= array("branch_name"=>$row['branch_name'],"username"=>$row['username'],"login_time"=>$row['lastlogindate'],"logout_time"=>$row['last_logout_date']); 
	
}


$offline=$connect->query("SELECT username,`branch`.`name` as branch_name,username, lastlogindate,last_logout_date FROM mst_user  LEFt JOIN `branch` ON `mst_user`.`branchid` =`branch`.`id` WHERE `mst_user`.`login_status`=0 AND `mst_user`.`lastlogindate` IS NOT NULL   ORDER BY `mst_user`.`lastlogindate` DESC");

 while ($row = $offline->fetch()) 
{
	$offline_u[]= array("branch_name"=>$row['branch_name'],"username"=>$row['username'],"login_time"=>$row['lastlogindate'],"logout_time"=>$row['last_logout_date']); 
	
}

$yesterday=date('Y-m-d',strtotime("-1 days"))." 00:00:00";
$tomorrow=date('Y-m-d',strtotime("+1 days"))." 23:59:59";
$reminders=$connect->query("SELECT * FROM remindr  WHERE rstatus=1 AND rdt BETWEEN '$yesterday' AND '$tomorrow' AND brid='$branch' ORDER BY fdt ASC");
//print_r($reminders);
$count = $reminders->rowCount();
 while ($row = $reminders->fetch()) 
{
	//print_r($row);
	$reminders_data[]= array("reminder"=>$row['remlist'],"rdt"=>$row['rdt'],"remfrom"=>$row['remfrom'],"fdt"=>$row['fdt'],"rstatus"=>$row['rstatus'],"count"=>$count); 
	
}

$menubars=$connect->query("SELECT * FROM `sub_menu`  WHERE `submenu_type`=0 AND `submenu_access` IN(1,2,3)  ORDER BY `submenu_id` ASC ");
?>