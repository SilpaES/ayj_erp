<?php
include('../config/database_connection.php');
session_start();
if(empty($_SESSION['userid'])&&(empty($_SESSION['role_id']))) {
    ?>
    <script type='text/javascript'> alert('Session time out!');
    window.location.href="../login.php";
    </script>
    <?php
    exit;
}
$finyr=$_SESSION['finyr'];
$branch=$_SESSION['branch'];
$role_id=$_SESSION['role_id'];
$usrid=$_SESSION['userid'];
if( $role_id == 1)
{
    $branch= $_SESSION['selbranch'] ;
}
else
{
    $branch=$_SESSION['branch'];
}
$id=$_POST['id'];
$type=$_POST['type'];
if($type=='ENQ'){
    $sqlc="SELECT e.enqno, e.acphno, a.name, a.phoneno FROM `enq` e LEFT JOIN accledger a ON e.acid=a.lid  WHERE brid='".$branch."' AND e.id='$id' ORDER BY e.id DESC";
    $statementc = $connect->query($sqlc);
    $statementc->execute();
    $rowc=$statementc->fetch(PDO::FETCH_ASSOC);
    $entno=$rowc['enqno'];
    $name=$rowc['name'];
    $phno=$rowc['acphno'];
    if($phno==''){
       $phno=$rowc['phoneno']; 
    }
}
if($type=='QTN'){
    $sqlc="SELECT q.entno, q.acphno, a.name, a.phoneno FROM `quot` q LEFT JOIN accledger a ON q.acid=a.lid  WHERE q.brid='".$branch."' AND q.id='$id' ORDER BY q.id DESC";
    $statementc = $connect->query($sqlc);
    $statementc->execute();
    $rowc=$statementc->fetch(PDO::FETCH_ASSOC);
    $entno=$rowc['entno'];
    $name=$rowc['name'];
    $phno=$rowc['acphno'];
    if($phno==''){
       $phno=$rowc['phoneno']; 
    }
}
if($type=='INW'){
    $sqlc="SELECT q.entno, q.acphno, a.name, a.phoneno FROM `inw` q LEFT JOIN accledger a ON q.acid=a.lid  WHERE q.brid='".$branch."' AND q.id='$id' ORDER BY q.id DESC";
    $statementc = $connect->query($sqlc);
    $statementc->execute();
    $rowc=$statementc->fetch(PDO::FETCH_ASSOC);
    $entno=$rowc['entno'];
    $name=$rowc['name'];
    $phno=$rowc['acphno'];
    if($phno==''){
       $phno=$rowc['phoneno']; 
    }
}
if($type=='SALES'){
    $sqlc="SELECT q.entno, q.acphno, a.name, a.phoneno FROM `sal` q LEFT JOIN accledger a ON q.acid=a.lid  WHERE q.brid='".$branch."' AND q.id='$id' ORDER BY q.id DESC";
    $statementc = $connect->query($sqlc);
    $statementc->execute();
    $rowc=$statementc->fetch(PDO::FETCH_ASSOC);
    $entno=$rowc['entno'];
    $name=$rowc['name'];
    $phno=$rowc['acphno'];
    if($phno==''){
       $phno=$rowc['phoneno']; 
    }
}

echo $type.' no.'.$entno.'  Name: '.$name.', Ph.no.'.$phno;
?>