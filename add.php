<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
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
            color: white;
            
        }
        .bn{
            display: flex;
            justify-content: start;
            column-gap: 10px;}
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="form-wrapper">
           <center><h1>Add clinets</h1></center>
            <form method="post" action="action.php">
                <input type="text" name="name" placeholder="Name" require id="name">
                 <input type="email" name="email" placeholder="Email" require id="email">
                  <input type="text" name="phone" placeholder="Phone" require id="phone">
                  <textarea name="address" placeholder="Address" require id="address"></textarea>
                  <div class="bn">
                    <button type="submit" name="add" >Submit</button>
                 
                  <a href="home_page.php" >cancel</a></div>
            </form>
        </div>
    </div>
</body>
</html>