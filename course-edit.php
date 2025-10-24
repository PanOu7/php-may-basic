<?php
$conn = mysqli_connect("127.0.0.1", "root", "admin", "wad_may", 3306);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$id= $_GET["row_id"];

$sql="SELECT * FROM courses  WHERE id = $id ";

//working stage
$query=mysqli_query($conn,$sql);

$row=mysqli_fetch_assoc($query);

// if($query){
// header("Location:course-update.php");
// }

// print_r($row);

?>

  <form method="post" action="course-update.php">

  <input type="hidden" name="id" value="<?= $row['id']?>" />

        <label>Course Name</label><br>
        <input type="text" name="name" value="<?= $row['name']?>" ><br><br>

        <label>Course Fees</label><br>
        <input type="number" name="fees" value="<?= $row['fees']?>"><br><br>

        <button type="submit">Update</button>
    </form>