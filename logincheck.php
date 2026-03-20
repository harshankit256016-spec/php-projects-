<?php
session_start();
$userid=$_POST['userid'];
$pass=$_POST['password'];
include "db.php";
$sql="select * form admin where userid='$user' and password='$pass'";
$q=mysqli_query($connect,$sql);

$x=mysqli_num_rows($q);
if($x==1){
   $_SESSION['user']=$user ;
   header("location:dashboard.php");


} 





?>

