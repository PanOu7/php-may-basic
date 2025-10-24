<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table,
        th,
        td {
            border: 1px solid black;
        }
    </style>
</head>

<body>
    <table style="width:50%">
        <thead>

            <tr>
                <th>
                    Id
                </th>
                <th>
                    Name
                </th>
                <th>
                    Fees
                </th>
                <th>
                    Created At
                </th>
                <th>
                    Action
                </th>

            </tr>


        </thead>
        <tbody>

            <?php

            $conn = mysqli_connect("localhost", "root", "admin", "wad_may");

            if (!$conn) {
                die(mysqli_connect_error());
            }

            $sql = "SELECT * FROM courses";

            $query = mysqli_query($conn, $sql);

            while ($row = mysqli_fetch_assoc($query)):

            ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['fees'] ?></td>
                    <td><?= date("h : m A", strtotime($row['created_at'])) ?></td>
                    <td>
                        <a href="course-delete.php?row_id=<?= $row['id'] ?>">
                            <button>Delete</button>
                        </a>
                         <a href="course-edit.php?row_id=<?= $row['id'] ?>">
                            <button>Edit</button>
                        </a>
                    </td>
                    
                </tr>


            <?php endwhile ?>
        </tbody>
    </table>
</body>

</html>