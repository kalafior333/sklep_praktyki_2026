<?php
session_start();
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
    <title>APLIKACJA</title>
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
        form {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }
        h1, h4 {
            text-align: center;
            color: #072297;
            text-weight: 800;
        }
        h3 {
            text-align: center;
        }
        button {
            background-color: #072297;
            color: white;
            padding: 5px 35px;
            font-size: 30px;
            border-radius: 12px;
            font-weight: 800;
            border: none;
            outline: none;
            text-decoration: none;
        }


        input {
            box-sizing: border-box;
            display: block;
            padding: 10px 25px;
            font-size: 25px;
            width: 100%;
            background-color: #f0eded;
            border-radius: 5px;
            border: none;
            outline: none;
            text-decoration: none;
        }
        .buttons div {
            display: inline-block;
            padding: 5px;
            background-color: #fefeff;
            border-radius: 10px;
            color: #000000;
            margin: 5px;
            font-size: 30px;
            width: 40px;
            height: 40px;
            text-align: center;
            line-height: 40px;
            border: 1px solid #9c9595;
        }
        .buttons {
            margin-left: auto;
            margin-right: auto;
            padding: 15px;
            
        }
        .btn-con {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hidden-input {
            display: none;
        }
        h4 {
            width: 100%;
        }
        p {
            background-color: #c9c9c9;
            height: 50px;
            width: 100%;
            border-radius: 10px;
            box-sizing: border-box;
            text-align: center;
            font-size: 35px;
            
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>KOD KLIENTA</h1>
        <h3>Wprowadź kod klienta z aplikacji mobilnej, aby aktywować kupony</h3>
        <form action="./uslugi/kup.php" method="post">
            <p id="screen"></p>
            <?php
                echo "<input type='text' value='{$_SESSION['temp_user']}' class='hidden-input' name='temp-user-name'>";
            ?>
            <input type="text" name="app-client-code" class="hidden-input" id="app-code">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <div class="buttons">
                <div onclick="setNumber(1)">1</div>
                <div onclick="setNumber(2)">2</div>
                <div onclick="setNumber(3)">3</div>
                <br>
                <div onclick="setNumber(4)">4</div>
                <div onclick="setNumber(5)">5</div>
                <div onclick="setNumber(6)">6</div>
                <br>
                <div onclick="setNumber(7)">7</div>
                <div onclick="setNumber(8)">8</div>
                <div onclick="setNumber(9)">9</div>
                <br>
                <div onclick="setNumber(0)">0</div>
                <div onclick="setNumber(11)">&larr;</div>
            </div>
            <div class="btn-con">
                <button type="submit">Potwierdź</button>
            </div>
            <h4>Jeśli nie masz aplikacji nie wprowadzaj kodu, a następnie kliknij POTWIERDŹ</h4>
        </form>
    </div>
    <script>
        function setNumber(number) {
            const numberToSet = Number(number);
            const screen = document.getElementById('screen');
            const screenOldValue = screen.textContent;
            let screenNewValue = '';
            if (numberToSet == 11) {
                screenNewValue = screenOldValue.slice(0, -1);
            } else {
                screenNewValue = screenOldValue + String(number);
            }
            screen.textContent = screenNewValue;

            //ukryty input
            const input = document.getElementById('app-code');
            input.value = screenNewValue;
        }
    </script>
</body>
</html>