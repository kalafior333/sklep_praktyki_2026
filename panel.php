<?php
    //init sesji
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header('Location: magazyn-logowanie.php');
        exit;
    }

    if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }


?>


<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?>">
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
            box-sizing: border-box;
        }
        .container {
            width: 95vw;
            height: 85vh;
            border: 1px solid black;
            border-radius: 12px;
            display: flex;
        }
        .section {
            height: 100%;
            width: 50%;
            padding: 15px;
            display: flex;
            flex-direction: column;
        }
        h2 {
            text-align: center;
        }
        .logout {
            position: fixed;
            top: 5px;
            right: 5px;
        }
        ul {
            overflow-y: auto;
            flex-grow: 1;
            scrollbar-width: none;
        }
        li {
            list-style-type: none;
            background-color: #c9c8c8;
            border-radius: 12px;
            margin: 5px;
            padding: 10px;
        }
        #delivery-form-container {
            display: flex;
            align-items: center;
            text-align: center;
        }
        input[type="submit"] {
            margin: 5px;
        }

        
    </style>
</head>
<body>
    <div class="container">
        <div class="section" style="border-right: 1px solid black;">
            <h2>Obecny stan magazynu</h2>
            <h4>Wyświetla tylko produkty, których ilość jest większa od 1</h4>
            <ul id="ul">
                <span id="info"></span>
            </ul>
        </div>
         <div class="section" id="delivery-form-container">
            <h2>Wprowadź dostawę</h2>
            <form action="./uslugi/dostawa.php" method="post">
                <label for="kategoria">Wybierz kategorię</label><br>
                <select name="kategoria" id="kategoria">
                    <option value="">Wybierz kategorię</option>
                </select>

                <br>
                
                <label for="haslo">Wybierz produkt</label><br>
                <select name="produkt" id="produkt">
                    <option value="">Najpierw wybierz kategorię</option>
                </select>

                <br>
                <input type="number" name="liczba" min="1"><br>
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <input type="submit" value="Dodaj do magazynu">
            </form>
            <div class="alert"></div>
            
        </div>
    </div>
    <form action="./uslugi/wyloguj.php" method="post">
        <input type="submit" value="Wyloguj się" class="logout">
    </form>


    <script src="magazyn.js"></script>
</body>
</html>