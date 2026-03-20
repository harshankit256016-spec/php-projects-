<?php
// echo "Hello" ;
// echo "<br>" ;
// $name="Harshankit" ;
//echo $name ;
//echo $name=$_POST['n1'];
//echo $name=$GET['n1'];
 $name=$_REQUEST['n1'];
$email=$_REQUEST['email'];
$pass=$_REQUEST['pwd'];
 $city=$_REQUEST['city'];
 $branch=$_REQUEST['branch'];

include "db.php";
 $sql="insert into user(name,email,pass) values ('$name','$email','$pass')";
mysqli_query($connect,$sql);
?>


<script>
    alert("user registered.");
    window.location="index.php";
</script>