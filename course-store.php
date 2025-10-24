<?php
// ----------------------
// Database connection
// ----------------------
$conn = mysqli_connect("127.0.0.1", "root", "admin", "wad_may", 3306);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


$name=$_POST['name'];
$fees=$_POST['fees'];

print_r($_POST);

$sql="INSERT INTO courses (name,fees) VALUES ('$name','$fees')";

//working stage
$query=mysqli_query($conn,$sql);

if($query){
header("Location:course-list.php");
}

?>