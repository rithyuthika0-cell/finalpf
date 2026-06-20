<?php
include "config.php";
$query = mysqli_query($conn, "SELECT * from user");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <center><h1 style="margin-top: 100px;">Clients list</h1></center>
    <div class="container">
        <a style="background-color: lightskyblue; color: black; border: 1px solid black;" href="add.php">Add New Clients</a>
        <table>
            <tr>
                <th>No.</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
            <?php
            $no = 1;
            while ($user = mysqli_fetch_assoc($query)) :  ?>


                <tr>
                    <td> <?= $no++ ?> </td>
                    <td> <?= $user['name'] ?> </td>
                    <td> <?= $user['email'] ?></td>
                    <td> <?= $user['phone'] ?></td>
                    <td> <?= $user['address'] ?></td>
                    <td>
                        <a style="background-color: green;" href="edit.php?id=<?= $user['id'] ?>">Update</a>
                        <a style="color: white;" class="btn-delete"  href="action.php?id=<?= $user['id'] ?>" >Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>

</html>