<?php
session_start();

if(isset($_SESSION['user_id'])) {
    header('Location: klient.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikacja żuczek+</title>
    <style>
        :root {
            --font: 'Roboto Condensed', sans-serif;
            --white: #fefeff;
            --blue: #072297;
            --grey: #9c9595;
        }

        body {
            margin: 0;
            display: flex;
            width: 100dvw;
            height: 100dvh;
            background-color: var(--white);
            justify-content: center;
            align-items: center;
            font-family: var(--font);
        }

        img {
            width: 250px;
            height: 250px;
        }

        .header-box {
            padding: 10px;
            border-radius: 15px;
            border: 2px solid var(--grey);
        }

        .header {
            text-align: center;
            padding: 10px;
            font-weight: 800;
            font-size: 50px;
            color: var(--blue);
        }

        .button {
            padding: 20px 45px;
            font-size: 25px;
            border-radius: 12px;
            font-weight: 600;
            border: none;
            outline: none;
            text-decoration: none;
            background-color: var(--blue);
            color: white;
            text-align: center;
            margin-top: 10px;

        }


    </style>
</head>
<body>
    <div class="container">
        <div class="header-box">
            <img src="./../zdjęcia/logo.png" alt="logo">
            <div class="header">Żuczek+</div>
        </div>
        <div class="button" onclick="redirect()">Zaloguj się</div>
    </div>


    <script>
        function redirect() {
            window.location.href = "login.php"
        }
    </script>
</body>
</html>