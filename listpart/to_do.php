<?php
include "./db.php";
if (isset($_POST["add"])) {
    $todo = $_POST["myTodo"];
    $statement = "INSERT INTO users (title) VALUES('$todo')";
    $query = mysqli_query($con, $statement);

    if ($query) {
    $msg = "added succesful";
    }
}else{
    echo mysqli_error($con);
}

if (isset($_POST["delete"])) {
    $id = $_POST["id"];
    echo $id;

    $statement = "DELETE FROM users WHERE id='$id'";
    $query = mysqli_query($con, $statement);
    if ($query) {
        echo "todo item succesfully delete";
    }
}
$edited = null;
if (isset($_POST["update"])) {
    $id = $_POST["id"];
    $title = $_POST["title"];
    $statement = "UPDATE users SET title='$title' WHERE id='$id'";
    $query = mysqli_query($con, $statement);
    if ($query) {
        $msg = "updated succesful";
    }
}

$fecthtodostatement =" SELECT * FROM users";
$todosQuery= mysqli_query($con, $fecthtodostatement);

$todos = mysqli_fetch_all($todosQuery, MYSQLI_ASSOC);

mysqli_close($con);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TODO APP</title>
    <link rel="stylesheet" href="bootstrap.css">
</head>
<body>
    <form action="" method="post" class="container justify-content-center">
        <input type="text" placeholder="my todo" name="myTodo" class="form-control w-50 justify-content-center">
        <input type="submit" value="add" name="add" class="form-control w-25 align-item-center mt-4">
        <php echo $msg ;?>
    </form>

    <?php echo $edited ?>

    <h1>MY TODOS</h1>
    <div class="row">
        <div class="col-3"></div>
        <table border="1" class="col-6">
            <?php foreach($todos as $todo) { ?>
                <tr class="border align-items-center">
                    <td>
                        <?php if ($edited == $todo["id"]){?>

                        <form action="" method="post"> <input type="text" name="id" hidden value="<?php echo $todo["id"] ?>"><input type="text" name="title" value="<?php echo $todo["title"]?>"><input type="submit" hidded name="update" value="update"></form>
                        <?php } else {
                            echo $todo["title"];
                        }?>
                    </td>
                    <td><form action="" method="post"><input type="text" name="id" hidden value="<?php echo $todo["id"]?>"><input type="submit" value="Edit" name="edit"></form></td>
                    <td><form action="" method="post"><input type="text" name="id" hidden value="<?php echo $todo["id"] ?>">      <input type="submit" value="delete" name="delete" class="form-control align-center d-flex btn btn-danger align-items-center mt-4"></form></td>
                </tr>
                <?php } ?>
        </table>
    </div>
    <link rel="stylesheet" href="bootstrap.js">
</body>
</html>