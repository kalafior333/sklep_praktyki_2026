<?php
require_once 'db.php';
require_once 'auth_csrf.php';

$finalPrice = 0;

$stmt = $pdo->query('SELECT id, cena FROM produkty');
$productsRaw = $stmt->fetchAll(PDO::FETCH_ASSOC);
$products = array_column($productsRaw, null, 'id');

if (isset($_POST['temp-user-name'])) {
    $user = $_POST['temp-user-name'];

    $stmt2 = $pdo->prepare('SELECT * FROM zamowienia WHERE temp_user = :name');
    $stmt2->execute(['name' => $user]);
    $temp_user = $stmt2->fetch(PDO::FETCH_ASSOC);

    if ($temp_user) {
        $cart_id = $temp_user['id'];
        $stmt3 = $pdo->prepare('SELECT * FROM pozycja WHERE id_zamowienia = :id');
        $stmt3->execute(['id' => $cart_id]);
        $productsInCart = $stmt3->fetchAll(PDO::FETCH_ASSOC);

        if ($productsInCart) {

            $userCouponsByProduct = [];

            if (!empty($_POST['app-client-code'])) {
                $client_code = $_POST['app-client-code'];
                $stmtApp = $pdo->prepare('SELECT id FROM uzytkownicy WHERE kod = :kod');
                $stmtApp->execute(['kod' => $client_code]);
                $app_user = $stmtApp->fetch(PDO::FETCH_ASSOC);

                if ($app_user) {

                    $stmtCp = $pdo->prepare('
                        SELECT k.id_produktu, k.przecena 
                        FROM klientkupon kk
                        JOIN kupony k ON kk.id_kuponu = k.id
                        WHERE kk.id_uzytkownika = :id_usera
                    ');
                    $stmtCp->execute(['id_usera' => $app_user['id']]);
                    $couponsRaw = $stmtCp->fetchAll(PDO::FETCH_ASSOC);
                    

                    $userCouponsByProduct = array_column($couponsRaw, null, 'id_produktu');
                }
            }

            foreach ($productsInCart as $product) {
                $productId = $product['id_produktu'];
                
  
                if (!isset($products[$productId])) {
                    continue;
                }

                $basePrice = (float) $products[$productId]['cena'];
                $price = $basePrice;

                if (isset($userCouponsByProduct[$productId])) {
                    $discountPercent = (int) $userCouponsByProduct[$productId]['przecena'];
                    $toReduce = $basePrice * ($discountPercent / 100);
                    $price = round($basePrice - $toReduce, 2);
                }

                $amount = (int) $product['ilosc'];
                $finalPrice += $amount * $price;
            }

        
            $stmtDelPos = $pdo->prepare('DELETE FROM pozycja WHERE id_zamowienia = :id');
            $stmtDelPos->execute(['id' => $cart_id]);

            $stmt4 = $pdo->prepare('DELETE FROM zamowienia WHERE id = :id');
            $stmt4->execute(['id' => $cart_id]);

            $toreturn = [
                'stan' => 1,
                'cena' => number_format($finalPrice, 2, '.', ''),
                'komunikat' => 'Postępuj zgodnie z instrukcjami na terminalu'
            ];

            if (session_status() === PHP_SESSION_ACTIVE) {
                session_destroy();
            }

            header("Location: ./../podsumowanie.php?" . http_build_query($toreturn));
            exit;

        } else {
            $toreturn = [
                'stan' => 0,
                'cena' => 0,
                'komunikat' => 'Brak produktów w koszyku'
            ];
            header("Location: ./../podsumowanie.php?" . http_build_query($toreturn));
            exit;
        }
    } else {
        $toreturn = [
            'stan' => 0,
            'cena' => 0,
            'komunikat' => 'Problem z autoryzacją zakupu - brak produktów w koszyku'
        ];
        header("Location: ./../podsumowanie.php?" . http_build_query($toreturn));
        exit;
    }
}
?>
