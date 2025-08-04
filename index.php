<?php
error_reporting(0);
$server = "localhost";
$username = "root";
$password ="";
$database = "crod";
$con = mysqli_connect($server, $username, $password, $database);
if ($con) {
    // echo "connected";   
}
$fullname = $_POST['fullname'];
$username = $_POST['username'];
$password = $_POST['pass'];
$button = $_POST['register'];


if (isset($button)) {
    $username = htmlspecialchars($username);
    $fullname = htmlspecialchars($fullname);
    $password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = "INSERT INTO users_data (fullname, username, password) VALUES ('$fullname', '$username', '$password')";
    $query = mysqli_query($con, $stmt);

    if ($query) {
        $message ="registration succesful";
        header("refresh:3; url=./index.php");
    }else{
        echo mysqil_error($con);
    }
    mysqli_close($con);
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
        <div class="">
            <input type="text" placeholder="full name" name="fullname">
        </div>
        <div class="">
            <input type="text" placeholder="user name" name="username">
        </div>
        <div class="">
            <input type="password" placeholder="password" name="pass">
        </div>
        <div class="">
            <input type="submit" placeholder="register" name="register">
            <input type="reset" placeholder="cancel">
        </div>
        <div class="">
            <h2 style='color:green;'><?php echo $message; ?></h2>
        </div>
    </form>
    
</body>
</html>