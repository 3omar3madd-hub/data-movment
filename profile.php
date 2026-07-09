<?php session_start();?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<h2>super global app</h2>
<p> id: <?php  echo $_SESSION['user']['id'];?></p>
<p>name:<?php  echo $_SESSION['user']['name'];?></p>
<p>email:<?php  echo $_SESSION['user']['email'];?></p>
<p>language:<?php  echo $_SESSION['user']['lang'];?></p>
<img src="uploads/<?php  echo $_SESSION['user']['image'];?>" alt="">
</body>
</html>