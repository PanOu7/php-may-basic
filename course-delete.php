<?php
$conn = mysqli_connect("127.0.0.1", "root", "admin", "wad_may", 3306);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$id= $_GET["row_id"];

$sql="DELETE FROM courses  WHERE id = $id ";

//working stage
$query=mysqli_query($conn,$sql);

if($query){
header("Location:course-list.php");
}

?>