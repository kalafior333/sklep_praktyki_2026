<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}


?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kod klienta</title>
    <style>
        :root {
            --font: 'Roboto Condensed', sans-serif;
            --white: #fefeff;
            --blue: #072297;
            --grey: #9c9595;
        }

        * {
            margin: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            display: flex;
            width: 100dvw;
            height: 100dvh;
            background-color: var(--white);
            justify-content: center;
            font-family: var(--font);
            flex-wrap: wrap;
            align-items: flex-start;
        }

        h1 {
            width: 80%;
            text-align: center;  
            padding-top: 60px;   
        }

        p {
            width: 80%;
            text-align: center;
            font-size: 50px;
            padding: 5px;
            border-radius: 12px;
            border: 1px solid var(--grey);
        }

        a {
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
    <h1>Kod klienta do przepisania</h1>
    <p>
    <?php
    if(isset($_SESSION['user_kod'])) {
        echo $_SESSION['user_kod'];
    }
    ?>
    </p>
    <a href="klient.php">Powrót do aplikacji</a>
</body>
</html>