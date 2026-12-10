<?php
include "config.php";

$id = $_GET["id"];

$slq2 = "SELECT * FROM user2 WHERE id=$id";

$exe = $conn->query($slq2);

$row = $exe->fetch_assoc();

if(isset($_POST['submit'])){
    $name = $_POST["name"]? $_POST["name"] : "";
    $email = $_POST["email"]? $_POST["email"] : "";
    $mobile = $_POST["mobile"]? $_POST["mobile"] : "";
    $password = $_POST["password"]? $_POST["password"] : "";

    $sql = "UPDATE user2 SET name='$name', email='$email', mobile='$mobile', password='$password' WHERE id=$id";

    $result = $conn->query($sql);

    if ($result) {
        echo "user updated successfully";
    }

}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <label for="name">Name</label>
        <input type="text" name="name" id="name" placeholder="name" value="<?php echo $row["name"];?>"><br><br>
        <label for="email">Email</label>
        <input type="text" name="email" id="email" placeholder="email" value="<?php echo $row["email"];?>"><br><br>
        <label for="mobile">Mobile</label>
        <input type="text" name="mobile" id="mobile" placeholder="mobile" value="<?php echo $row["mobile"];?>"><br><br>
        <label for="password">Password</label>
        <input type="text" name="password" id="password" placeholder="password" value="<?php echo $row["password"];?>"><br><br>

        <button type="submit" name="submit">Submit</button>
    </form>

    <div class="contqiner">
        <a href="user.php">View Users</a>
    </div>
</body>
</html>