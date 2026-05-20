<?php 
    session_start();
    if(isset($_SESSION['zalogowany']) && $_SESSION['zalogowany']==true){
        header('Location: gra.php');
       exit();
    }  
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Osadnicy</title>
    <link rel="stylesheet" href="testy.css">
</head>
<body>
    <h1>Witaj w grze Osadnicy!</h1>
    <form action="zaloguj.php" method="post">
        <input type="text" name="login" placeholder="Login"><br><br>
        <input type="password" name="haslo" placeholder="Hasło"><br><br>
        <input type="submit" value="Zaloguj się">
    </form>
<?php 
    if(isset($_SESSION['blad']))  echo $_SESSION['blad'];

    
 ?>
</body>
</html>