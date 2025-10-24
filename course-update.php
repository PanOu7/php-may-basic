
<?php


$conn = mysqli_connect("localhost", "root", "admin", "wad_may");



$id=$_POST["id"];
$name=$_POST["name"];
$fees=$_POST["fees"];

$sql = "UPDATE courses SET name='$name', fees='$fees' WHERE id=$id";
//working stage
$query=mysqli_query($conn,$sql);

if($query){
header("Location:course-list.php");
}

if (!$conn) {
    die(mysqli_connect_error());
}
?>