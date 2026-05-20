<?php
    session_start();
    if(!isset($_SESSION['zalogowany']))
        {
        header('Location: index.php');
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gra</title>
    <link rel="stylesheet" href="testy.css">
</head>
<body>

    <?php 
        echo "<p>Witaj w grze ".$_SESSION['user']."!"; 
        echo "<br><br><a href='logout.php'>Wyloguj się</a></p>";   
        echo "<p><b>Drewno:</b> <br>".$_SESSION['drewno']."<br><br>";
        echo "<b>Kamienie:</b> <br>".$_SESSION['kamien']."<br><br>";
        echo "<b>Zboże:</b> <br>".$_SESSION['zboze']."<br><br>";
        echo "<b>Email:</b> <br>".$_SESSION['email']."<br><br>";
        echo "<b>Dni premium:</b> <br>".$_SESSION['dnipremium']."</p>";
    ?>

</body>
</html>