<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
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
    <title>Aplikacja żuczek+</title>
    <style>
        :root {
            --font: 'Roboto Condensed', sans-serif;
            --white: #fefeff;
            --blue: #072297;
            --grey: #9c9595;
        }

        * {
            box-sizing: border-box;
            margin: 0;
        }

        body {
            margin: 0;
            width: 100dvw;
            height: 100dvh;
            background-color: var(--white);
            font-family: var(--font);
        }

        .container {
            width: 100dvw;
            height: 100dvh;
            display: flex;
            flex-wrap: wrap;
        }

        #box {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 5px;
            gap: 8px;
            width: 100%;
            height: 80%;
            align-content: flex-start;
            overflow-y: auto;
            border-radius: 12px;
        }

        .coupon {
            background-color: #fdfcfc;
            width: 95%;
            display: flex;
            justify-content: space-between;
            border: 1px solid #fdfcfc;
            border-radius: 12px;
            padding: 4px;
            box-shadow: 2px 2px 5px #d4d4d4;
        }

        img {
            width: 150px;
            height: 150px;
        }

        .right {
            display: flex;
            flex-directions: column;
            justify-content: flex-end;
            align-items: flex-end;
            flex-wrap: wrap;
            padding: 12px;
        }


        button {
            padding: 10px 10px;
            font-size: 18px;
            border-radius: 12px;
            font-weight: 600;
            border: none;
            outline: none;
            text-decoration: none;
            background-color: var(--blue);
            color: white;
            text-align: center;
        }

        p {
            font-weight: 600;
            padding: 3px;
        }

        .button {
            background-color: var(--white);
            height: 20%;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .button button {
            padding: 25px;
        }


    </style>
</head>
<body>
    <div class="container">
        <div class="coupon-box" id="box"></div>
        <div class="button"><button onclick="kod()">Pokaż kod klienta</button></div>
    </div>


    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        //funckja pobrania kuponów
        async function getCoupons() {
            try {
                const response = await fetch('./kupony.php', {
                    method: 'POST', 
                    headers: {
                        'X-CSRF-Token': csrfToken
                    }
                });

                if (!response.ok) {
                    throw new Error(`Błąd HTTP: ${response.status}`);
                }

                const data = await response.json();
                return data;

            } catch (error) {
                console.error('Wystąpił błąd podczas pobierania danych:', error);
            }
        }

        async function renderCoupons() {
            const list = await getCoupons();
            const parent = document.getElementById('box');
            list.forEach(element => {
                const discount = Number(element.cenaProduktu) * (Number(element.rabatWProcentach) / 100);
                const newPrice = (Number(element.cenaProduktu) - discount).toFixed(2);
                const content = `
                        <div class="left">
                            <img src="${element.sciezkaProduktu}" alt="produkt">
                            <p>${element.nazwaProduktu}</p>
                        </div>
                        <div class="right">
                            <p>Nowa cena: ${newPrice}</p>
                            <form action='./aktywuj_kupon.php' method="POST">
                                <input type="hidden" value="${element.idKuponu}" name="kupon-id">
                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                <button type="submit">Aktywuj kupon</button>
                            </form>
                        </div>`
                const box = document.createElement('div');
                box.classList.add('coupon');
                box.innerHTML = content;
                parent.appendChild(box);
            });
        }

        function kod() {
            window.location.href = "kod.php";
        }



        renderCoupons();

    </script>
</body>
</html>