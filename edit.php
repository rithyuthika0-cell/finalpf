<?php
include "config.php";
$id= $_GET['id'];
$query = mysqli_query($conn, "SELECT * from user WHERE id=$id");
$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit clients</title>

     <style>
        .btn-box a{
            color: white;
            background-color: red;
            border: 0;
        }
        .bn button{
            height:35px;
            width: 100px;
            background-color: green;
            margin-left: 15px;
            border-radius: 5px;
            border: none;
            
        }
        .bn{
            display: flex;
            justify-content: start;
            column-gap: 10px;
        }
    </style>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="wrapper">
        <div class="form-wrapper">
            <h1>Edit client</h1>
            <form method="post" action="action.php?id=<?=$id?>">
                <input type="text" name="name" placeholder="Name" require value="<?= $user['name'] ?>" id="">
                <input type="email" name="email" placeholder="Email" require value="<?= $user['email'] ?>" id="">
                <input type="text" name="phone" placeholder="Phone" require value="<?= $user['phone'] ?>" id="">
                <textarea name="address" placeholder="Address" require id=""><?= $user['address'] ?></textarea>
                <div class="bn">
                    <button type="submit" name="update">update</button>

                    <a href="home_page.php"   >cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>