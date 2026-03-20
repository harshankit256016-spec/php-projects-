<?php
include "db.php" ;
$sql="select * from user order by id desc" ;


$q=mysqli_query($connect,$sql);

// $data=mysqli_fetch_assoc($q);
// // $data=mysql_fetch_array($q);
// // $data=mysql_fetch_objects($q);
// echo $data['id'];
// echo $data['name'];
// echo $data['email'];
// echo $data['pass'];

while($data=mysqli_fetch_assoc($q)){
    echo $data['name'];

}

