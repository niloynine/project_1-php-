<!DOCTYPE html>
<html lang="en">
<head>
   <title>Document</title>
    <?php include ('client/commonFiles.php') ?>
</head>
<body>
    <?php 
    session_start();
    include ('client/header.php') ;
   if(isset($_GET['login']) && $_GET['login']==true)
        include ('client/login.php') ;
    else if(isset($_GET['signup']) && $_GET['signup']==true && !$_SESSION["user"] ?? true)
    include ('client/signup.php') ;
else
    //include ('client/home.php') ;
    ?>
</body>
</html>