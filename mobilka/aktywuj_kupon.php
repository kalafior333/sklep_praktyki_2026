<?php
require_once 'auth_csrf.php';
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_SESSION['user_id']) && isset($_POST['kupon-id'])) {
        $id_coupon = $_POST['kupon-id'];
        $id_user = $_SESSION['user_id'];

        $checkStmt = $pdo->prepare('SELECT 1 FROM klientkupon WHERE id_kuponu = :id_kuponu AND id_uzytkownika = :id_uzytkownika');
        $checkStmt->execute([
            'id_kuponu' => $id_coupon,
            'id_uzytkownika' => $id_user
        ]);

        if ($checkStmt->fetch()) {
            header("Refresh: 2; url=klient.php");
            echo "<p style='font-size: 55px; text-align: center; font-weight: 800;'>Ten kupon jest już aktywny na Twoim koncie! <br> Za 2 sekundy wrócisz do aplikacji...</p>";
            exit;
        }

        $insertStmt = $pdo->prepare('INSERT INTO klientkupon (id_kuponu, id_uzytkownika, czy_użyty) VALUES (:id_kuponu, :id_uzytkownika, :czy_uzyty)');
        $insertStmt->execute([
            'id_kuponu' => $id_coupon,
            'id_uzytkownika' => $id_user,
            'czy_uzyty' => 0 
        ]);

        header("Refresh: 2; url=klient.php");
        echo "<p style='font-size: 55px; text-align: center; font-weight: 800;'>Kupon aktywowany!  <br> Za 2 sekundy wrócisz do aplikacji...</p>";
        exit;

    } else {
        echo 'nie dziala';
    }
}
