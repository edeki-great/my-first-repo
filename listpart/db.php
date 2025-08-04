<?php
$server = "localhost";
$username = "root";
$password ="";
$database = "todo_app";
$con = mysqli_connect($server, $username, $password, $database);
if ($con) {
    echo "connected";
}
?>
