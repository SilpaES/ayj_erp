<?php
include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
session_start();
$roleid =$_SESSION['role_id'];
$usrid=$_SESSION['userid'];
$finyr=$_SESSION['finid'];
if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {
    ?>
    <script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
    exit;
}
 if( $roleid == 1)
 {
 $branch= $_SESSION['selbranch'] ;
 }
 else
 {
$branch=$_SESSION['branch'];
}
?>
	  <style>
      .del{
          width:100%;
          text-align: center;
          text-decoration: underline;
	  }
	  .bold{
	      font-weight:bold;
	  }
      .logo{
        float:left;
        text-align: left;
        width:30%;
      }
      .address{
        float:right;
        text-align: right;
        width:60%;
        font-size: 10px;
      }
	  div{
	      padding-top:3px;
	      padding-bottom:4px;
	      font-size:15px;
	  }
	  .underline{
	      text-decoration: underline;
	  }
	  .company{
	      text-transform: uppercase;
	  }
	  .square {
          background-color: #fff;
          border:1px solid;
          padding: 2px 16px;
      }
      .left{
	     float:left;
	  	 width:50%;
	  }
	  .right{
	     float:right;
	  	 width:49%;
	  }
	  .text-right{
	      text-align: right;
	  }
	  .text-left{
	      text-align: left;
	  }
	  .no{
	      padding-left: 111px;
	      clear:both;
	  }
	  .clear{
	      clear:both;
	  }
	  .invno{
	      padding-left: 67px;
	  }
	  .line{
            width: 35%;
            height: 15px;
            border-bottom: 1px solid black;
            position: absolute;
        }

        .line1{
            width: 25%;
            height: 15px;
            border-bottom: 1px solid black;
            position: absolute;
        }

        .dline{
            width: 35%;
            height: 15px;
            border-bottom: 1px solid black;
        }
        .companyadd{
          font-size:12px;
      }
      #footer {
    display: table-footer-group;
    position: fixed;
    bottom: 0;
    width: 100%;
}
	  </style>
	  <script type="text/javascript">
	  		window.print();
	  </script>
	  <title>Service Report</title>
<body>
	    <?php
	$query_com = "SELECT * FROM `company` WHERE id='".$_SESSION['company']."'";
	$statement_company = $connect->prepare($query_com);
	if($statement_company->execute())
	{
		$row_com = $statement_company->fetch(PDO::FETCH_ASSOC);
      	$query_branch = "SELECT * FROM `branch` WHERE id='".$branch."'";
		$statement_branch = $connect->prepare($query_branch );
		if($statement_branch ->execute())
		{
		  $row_branch = $statement_branch ->fetch(PDO::FETCH_ASSOC);		 
		}
		$id=$_GET['id'];
}
		  ?>
          <div class="logo">
                    <img src="../uploads/logo.png" width="180px">
                </div>
                <div class="address companyadd">
                    <label><b style="font-size: 14px;"><?php echo $row_com['name']; ?></b></label>
                    <br>
                    <span class="companyadd"><?php echo $row_branch['address'];?></span><br>
                    <span class="companyadd">Email : <?php echo $row_branch['email'];?></span>
                    <span class="companyadd">Web : <?php echo $row_branch['website'];?></span><br>
                    <span class="companyadd">Tel(Off) : <?php echo $row_branch['tel'];?></span>
                    <span class="companyadd">Mob : <?php echo $row_branch['mobile'];?></span>
                </div>
                <br>
                <br>
	    <h3 class="clear del" style="text-align: center;"><br>SERVICE REPORT</h3>
	    <?php
	    $query_inv = "SELECT serv.*,accledger.name as ledger, mst_item.name as item, emp.ename as ename,emp.mobno as no FROM `serv` LEFT JOIN accledger ON serv.acid=accledger.lid LEFT JOIN mst_item ON serv.itemid=mst_item.id LEFT JOIN emp ON serv.empid=emp.emp_id WHERE serv.id='".$id."'";
		$statement_inv = $connect->prepare($query_inv);
		if($statement_inv->execute())
		{
		  $row_inv = $statement_inv->fetch(PDO::FETCH_ASSOC);
		}
		  ?>
		   <br>
                <br>
	    <center><table border="1" width="80%">
	    	<tr><td colspan="2">NAME : <?php echo $row_inv['ledger'] ?></td>
	    		<td colspan="3">JOB NO : <?php echo $row_inv['entno'] ?></td></tr>
	    	<tr><td colspan="2"> SERIAL NUMBER : <?php echo $row_inv['docno'] ?>
	    		<br> MODEL : <?php echo $row_inv['item'] ?>
	    	</td>
	    		<td colspan="3">ORDER NO : <?php echo $row_inv['id'] ?><br>
	    		<br>PURCHASE DATE : <?php echo $row_inv['pudate'] ?><br>
	    		<br>DATE : <?php echo date('d-m-Y', strtotime($row_inv['edate'])); ?>
	    		</td></tr>
	    		<tr>
	    			<td rowspan="3" colspan="2">WARRANTY : <?php if($row_inv['warrenty']==1) { echo "YES"; } else { echo "NO"; }?></td>
	    			<td colspan="3">MACHINE NAME : <br><?php echo $row_inv['item'] ?></td></tr>
	    			<tr>
	    				<td colspan="3">TECHNICIAN : <br><?php echo $row_inv['ename'] ?></td></tr>
	    				<tr><td colspan="3">CONTACT NO : <?php echo $row_inv['no'] ?></td>
	    			</tr>
	    			<tr><td colspan="2">DETAILS OF WORK DONE : <br><?php echo $row_inv['work_details'] ?></td>
	    		<td colspan="3">PROBLEM : <?php echo $row_inv['pblm'] ?></td></tr>
	    		<tr>
	    			<th>PARTS </th><th align="right">QUANTITY</th><th align="right">COST</th><th colspan="2">DESCRIPTION </th></tr>

	    		<?php
	    		$query_inv1 = "SELECT * FROM servdet WHERE pid='".$id."'";
		$statement_inv1 = $connect->prepare($query_inv1);
		if($statement_inv1->execute())
		{
		  while($row_inv1 = $statement_inv1->fetch(PDO::FETCH_ASSOC))
		  	{
		  		?>
<tr>
	<td><?php echo $row_inv1['name']?> </td> 
	<td align="right"><?php echo $row_inv1['qty']?></td>
	<td align="right"><?php echo $row_inv1['tamt']?> </td>
	<td><?php echo $row_inv1['lnotes']?> </td>
</tr>
</tr>
		  		<?php
		  	}
		  }
		?>
<tr><td colspan="2">TIME IN  :<br> <?php echo $row_inv['time_in'] ?></td>
<td colspan="3">TIME OUT : <br><?php echo $row_inv['time_out'] ?></td></tr>

<tr><td colspan="2">CUSTOMER REMARKS <br>AFTER SERVICE  : <?php echo $row_inv['lnotes'] ?>
	<br>
	SIGNATURE : 
</td>
<td colspan="3">NAME OF TECHNICIAN : <?php echo $row_inv['ename'] ?>
	<br>SIGNATURE :
	<br>DEPARTMENT HEAD :<img src='../uploads/seal.png'>
</td></tr>
	    </table>
<div  id="footer">
    <img src="../uploads/a4.png">
    </div> 