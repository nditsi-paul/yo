<?php
include "config.php";


$sql = "SELECT * FROM user2";

$result = $conn->query($sql);


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Password</th>
            <th colspan="2">Action</th>
        </tr>
        <?php if ($result->num_rows>0):?>
        <?php while($row = $result->fetch_assoc()):?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['mobile']; ?></td>
                <td><?php echo $row['password']; ?></td>
                <td><a href="edit.php?id=<?php echo $row['id'];?>">edit</a></td>
                <td><a href="delete.php?id=<?php echo $row['id'];?>">delete</a></td>
            </tr>
        <?php endwhile;?>
        <?php endif;?>
        <?php $conn->close();?>
    </table>
    <div class="container">
        <a href="index.php">add user</a>
    </div>
</body>
</html>