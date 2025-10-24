
<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
</head>
<body>
    <h2>Add New Course</h2>

  
   <form method="post" action="course-store.php">

        <label>Course Name</label><br>
        <input type="text" name="name" required><br><br>

        <label>Course Fees</label><br>
        <input type="number" name="fees" required><br><br>

        <button type="submit">Submit</button>
    </form>
</body>
</html>
