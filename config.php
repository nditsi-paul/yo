<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "crud_operation";

$conn = new mysqli($host,$user,$pass,$db);

if(!$conn){
    echo "Not conected";
}

?>