<link rel="stylesheet" href="testy.css">
<?php 
    session_start();
    if(!isset($_POST['login']) || !isset($_POST['haslo']))
        {
            header('Location: index.php');
            exit();
        }

    require_once "connect.php";

    $polonczenie = @new mysqli($host, $db_username, $db_password, $db_name);

    if($polonczenie->connect_errno!=0){
        echo "Error: ".$polonczenie->connect_errno;
    }
    
    else 
    {
        $login = $_POST['login'];
        $haslo = $_POST['haslo'];
        
        $login = htmlentities($login, ENT_QUOTES, "UTF-8");
        $haslo = htmlentities($haslo, ENT_QUOTES, "UTF-8");

       $sql = @$polonczenie->query(
            sprintf("SELECT * FROM uzytkownicy WHERE user='%s' AND pass='%s'",
            mysqli_real_escape_string($polonczenie,$login),
            mysqli_real_escape_string($polonczenie,$haslo)));

        
       if($rezultat = @$polonczenie->query($sql))
        {
            $ilu_userow = $rezultat->num_rows;
            if($ilu_userow>0)
                {
                    $_SESSION['zalogowany'] = true;
                    $wiersz = $rezultat->fetch_assoc();
                    $_SESSION['id'] = $wiersz['id'];
                    $_SESSION['user'] = $wiersz['user'];
                    $_SESSION['drewno'] = $wiersz['drewno'];
                    $_SESSION['kamien'] = $wiersz['kamien'];
                    $_SESSION['zboze'] = $wiersz['zboze'];
                    $_SESSION['email'] = $wiersz['email'];
                    $_SESSION['dnipremium'] = $wiersz['dnipremium'];

                    unset($_SESSION['blad']);
                    $rezultat->free_result();
                    header('Location: gra.php');
                }else{
                    $_SESSION['blad'] = '<span style="color:red">Nieprawidłowy login lub hasło!</span>';
                    header('Location: index.php');
                }
        } 
           
        

       $polonczenie->close();
    }    
    
?>