<?php
include('../config/database_connection.php');
date_default_timezone_set('Asia/Kolkata');
$servertime = date("Y-m-d h:i:s"); 
session_start();
$roleid =$_SESSION['role_id'];
if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {
    ?><script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
   //header('Location:../login.php');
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
<title>Email History</title>
 <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css">


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.3.1.js"></script>
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap.min.js"></script>

<style type="text/css">
    .col-sm-6{
        width:100%!Important;
    }
    div.dataTables_wrapper div.dataTables_filter{
        text-align: left!Important;
        float:left;
        width:100%!Important;
        margin-left: 5%;
        font-size: 12px;

    }
    #example_length,#example_info{
        display: none;
    }
    thead{
        background-color: #1582dc;
        color: #eff8ff;
    }
    #example{
        margin-left: auto;
        margin-right: auto;
    }
    #example_paginate{
        margin-right: 9%;
    }
    td,th{
        padding:2px!Important;
        font-size: 14px;
    }
    a{
        padding:4px!Important;
        font-size: 14px;
    }

</style>


<span style="padding-left: 40%; font-size: 20px; text-align: right;">Email History</span>
                            
                            <span style="padding-left:35%;">
                            <?php

                            include("../header.php");
                            include("../config/sidenavbar.php");
                            ?></span>


<body style="font-size: 11px;font-weight: bold;" >

<table id="example" class="table table-striped table-bordered" style="width:90%">

        <thead>
            <tr>
                <th>Date</th>
                <th>Email To</th>
                <th>Emailed</th>
                <th>View</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql="SELECT `edt`, `emailto`, `emailed`,`qtn_file` FROM `emailhist` ORDER BY Id DESC";
        $statement = $connect->prepare($sql);
        if($statement->execute())
        {
            while($row = $statement->fetch(PDO::FETCH_ASSOC))
            {
                $path="../quotation/uploads/";
                ?>   
                <tr>
                    <td><?php echo date('d/m/Y h:i:s', strtotime($row['edt'])); ?></td>
                    <td><?php echo $row['emailto']; ?></td>
                    <td><?php echo $row['emailed']; ?></td>
                     
                       <?php 
                       if($row['qtn_file']=="0")
                                {
                                    ?>
                              <td><center>  <i class="fa fa-eye" style="color: red;" title="Disabled" ></i>  </center>  </td> </tr>
                              <?php
                                }
                        else
                        {

                       ?>
                    <td><center>      <a href="../quotation/uploads/<?php echo $row['qtn_file'] ?>" target="_new"><i class="fa fa-eye" style="color: blue;" title="view"></i></a></center>  </td> </tr>

                            <?php
                        }
                        ?>
            
                <?php
            }
        }
        ?>
        </tbody>
        
    </table>
<script>
$(document).ready(function() {
    $('#example').DataTable( {
        //"order": [[ 0, "desc" ]],
        "order": false
    } );
} );
</script>
<script src="http://code.jquery.com/ui/1.11.4/jquery-ui.js"></script>
  <link rel="stylesheet" href="http://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
  <!-- ------- Actived User in chat box------------- -->

<!-- ------- End Actived User in chat box------------- -->