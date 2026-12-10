<?php 
include 'config.php';

$id = $_GET["id"];

$sql = "DELETE FROM user2 WHERE id=$id";

$exe = $conn->query($sql);

if ($exe) {
    header('location: index.php');
    exit();
}

?>