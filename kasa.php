<?php
    session_start();
    
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    
    if(!isset($_SESSION['temp_user'])) {
        $timestamp = date('mdHis');
        $random = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);

        $tempUserName = $timestamp.$random;

        $_SESSION['temp_user'] = $tempUserName;
    }

?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KASA SAMOOBSŁUGOWA</title>
    <link rel="stylesheet" href="kasa2.css">
</head>
<body>
    <div class="left">
        <header>
            <h1>Lista artykułów</h1> 
            <div id="product-counter"></div>
        </header>
        <div class="product-list" id="product-list">
            <p class="pusty-koszyk">Brak produktów w koszyku</p>
        </div>
        <footer>
            <h1 id="suma-ostateczna"></h1>
            <p>SUMA</p>
        </footer>
    </div>
    <div class="right">
        <div class="right-high">
            <div class="buttons">
                <div class="language">
                    POLSKI
                </div>
                <div class="help">
                    POMOC
                </div>
            </div>
            <p><span id="info-select">Wybierz kategorię, żeby wprowadzić produkt </span><span class="return return-hide" id="return-btn">Powrót</span></p>
        </div>
        <div class="right-low">
            <div class="categories-list" id="categories-list">
            </div>
        </div>
    </div>
    <a class="pay" href="aplikacja.php">Zapłać</a>
    <script src="kasa.js"></script>

</body>
</html>