<?php

session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}






$cena = '';
$komunikat = '';


if(isset($_GET['stan']) && isset($_GET['cena']) && isset($_GET['komunikat'])) {
    if((int) $_GET['stan'] == 1) {
        $cena = $_GET['cena'];
        $komunikat = $_GET['komunikat'];
    } else {
        $komunikat = $_GET['komunikat'];
    }
}


?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KASA SAMOOBSŁUGOWA</title>
    <style>
        body {
            margin: 0;
            background-color: #fefeff;
            width: 100vw;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Roboto Condensed', sans-serif;
            user-select: none;

        }
        .container {
            border: 1px solid #9c9595;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 2px 2px 5px #c4bdbd;
            width: 500px;
        }
        a {
            background-color: #072297;
            color: white;
            padding: 5px 35px;
            font-size: 30px;
            border-radius: 12px;
            font-weight: 800;
            border: none;
            outline: none;
            text-decoration: none;
            display: inline-block;
        }
        div div {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        h1, h2, h3 {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Podsumowanie</h1>
        <h2 id="kwota">
            <?php
                if(!empty($cena)) {
                    echo "Kwota końcowa: ".$cena."PLN";
                }
            ?>
        </h2>
        <h3>
            <?php
                if(!empty($komunikat)) {
                    echo $komunikat;
                }
            ?>
        </h3>
        <div><a href="kasa-index.html">EKRAN STARTOWY</a></div>
    </div>
<?php

session_destroy();

?>
</body>
</html>

