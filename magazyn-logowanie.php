<?php
    //init sesji
    session_start();
    if(isset($_SESSION['user_id'])) {
        header('Location: panel.php');
    }


    $login = '';
    $haslo = '';
    
    $komunikat = '';


    require_once './uslugi/db.php';

  

    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        //odczyt hasła i loginu
        if(isset($_POST['login']) && isset($_POST['haslo'])) {
            $login = $_POST['login'] ?? '';
            $haslo = $_POST['haslo'] ?? '';
        }

        $stmt = $pdo->prepare('SELECT id, haslo FROM pracownicy WHERE login_pracownika = :login');
        $stmt->execute(['login' => $login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($haslo, $user['haslo'])) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: panel.php');
        } else {
            $komunikat = "Nie udało się zalogować, spróbuj wpisać dane ponownie!";
        }


    }

    
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAGAZYN</title>
    <link rel="shortcut icon" href="icons8-box-128.png" type="image/x-icon">
    <style>
        body {
            margin: 0;
            font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
            background-color: #f6f8fd;
            width: 100vw;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        * {
            margin: 0;
            padding: 0;
        }
        form {
            border: 1px solid black;
            border-radius: 12px;
            padding: 30px;
            background-color: #e8ecf1;
             box-shadow: 2px 2px 9px #a4a6aa;
        }
        h2 {
            text-align: center;
        }
        label {
            display: block;
            text-align: center;
            padding: 15px;
        }
        input {
            margin: 0 auto;
            display: block;
            padding: 5px;
        }
        input[type="submit"] {
            font-size: 18px;
        }
        p {
            padding: 8px;
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <form action="" method="POST">
            <h2>Zaloguj się do systemu E-Magazyn</h2>
            <label for="login">Login pracownika</label>
            <input type="text" name="login" required id="login">
            <label for="haslo">Hasło</label>
            <input type="password" name="haslo" required id="haslo"> <br>
            <input type="submit" value="Zaloguj">
            <?php
                echo("<p>".$komunikat."</p>");
            ?>
        </form>
    
    </div>


</body>
</html>