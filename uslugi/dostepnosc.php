<?php

header('Content-Type: application/json; charset=utf-8');

require_once 'db.php';
require_once 'auth_csrf.php';

//odebranie id porduktu i ilości od js
$json = file_get_contents('php://input');
$dataFromFetch = json_decode($json, true);
//id produktu w zmiennej
$productId = $dataFromFetch['id'] ?? '';
$productAmount = $dataFromFetch['howmuch'] ?? '';


$toreturn = [];
$newTempUserId = '';

if(!empty($productId) && !empty($productAmount)) {
    if(isset($_SESSION['temp_user'])) {
        //sprawdzenie czy mamy już takiego usera
        $stmt = $pdo->prepare('SELECT * FROM zamowienia WHERE temp_user = :user');
        $stmt->execute(['user' => $_SESSION['temp_user']]);
        $tempUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if(!$tempUser) {
            $insertStmt = $pdo->prepare('INSERT INTO zamowienia (temp_user) VALUES (:user)');
            $insertStmt->execute(['user' => $_SESSION['temp_user']]);
            $newTempUserId = $pdo->lastInsertId();
        }

        //sprawdzenie dostępności produktu
        $stmt = $pdo->prepare('SELECT * FROM magazyn WHERE id_produktu = :id');
        $stmt->execute(['id' => $productId]);
        $productInStorage = $stmt->fetch(PDO::FETCH_ASSOC);

        //jak nie mam w ogóle to od razu wywalamy lub gdy nie ma tyle ile chcemy
        if (!$productInStorage || $productInStorage['ilosc'] < $productAmount) {
            $toreturn = [
                'stan' => false,
                'ilosc' => 0,
                'komunikat' => 'Brak takiej ilości produktów w magazynie'
            ];
        } else if ($productInStorage['ilosc'] >= $productAmount) {

            $userId = '';
            if (!empty($newTempUserId)) {
                $userId = $newTempUserId;
            } else {
                $userId = $tempUser['id'];
            }
            
            //wstawienie rekordu z tym produktem
           try {
                //sprawdzamy, czy produkt jest już w tym zamówieniu
                $checkStmt = $pdo->prepare('SELECT id, ilosc FROM pozycja WHERE id_zamowienia = :id_zamowienia AND id_produktu = :id_produktu');
                $checkStmt->execute([
                    'id_zamowienia' => $userId,
                    'id_produktu' => $productInStorage['id_produktu']
                ]);
                $existingPosition = $checkStmt->fetch(PDO::FETCH_ASSOC);


                if ($existingPosition) {
                    // sumujemy ilosc
                    $newAmount = $existingPosition['ilosc'] + $productAmount;

                    
                    $updateStmt = $pdo->prepare('UPDATE pozycja SET ilosc = :ilosc WHERE id = :id');
                    $success = $updateStmt->execute([
                        'ilosc' => $newAmount,
                        'id' => $existingPosition['id']
                    ]);

                    if ($success) {
                        $toreturn = [
                            'stan' => true,
                            'ilosc' => $newAmount,
                            'komunikat' => 'Zaktualizowano ilość produktu w koszyku'
                        ];
                    }

                           
                } else {
                    // Produktu jeszcze nie ma w koszyku -> robimy INSERT
                    $insertStmt = $pdo->prepare('INSERT INTO pozycja (id_zamowienia, id_produktu, ilosc) VALUES (:id_zamowienia, :id_produktu, :ilosc)');
                    $success = $insertStmt->execute([
                        'id_zamowienia' => $userId,
                        'id_produktu' => $productInStorage['id_produktu'],
                        'ilosc' => $productAmount
                    ]);

                    if ($success && $insertStmt->rowCount() > 0) {
                        $toreturn = [
                            'stan' => true,
                            'ilosc' => $productAmount,
                            'komunikat' => 'Dodano produkt do koszyka'
                        ];

                    } else {
                        $toreturn = [
                            'stan' => false,
                            'ilosc' => 0,
                            'komunikat' => 'Nie udało się dodać produktu, spróbuj ponownie!'
                        ];
                    }
                }



            } catch (PDOException $e) {
                $toreturn = [
                    'stan' => false,
                    'ilosc' => 0,
                    'komunikat' => 'Nie udało się dodać produktu, spróbuj ponownie!'
                ];
            }


            
        }


        //usunięcie z magazynu 
        if($toreturn['stan'] == true) {
            $stmtOldStorage = $pdo->prepare('SELECT * FROM magazyn WHERE id_produktu = :id_produktu');
            $stmtOldStorage->execute(['id_produktu' => $productId]);
            $oldrow = $stmtOldStorage->fetch(PDO::FETCH_ASSOC);

            $newNumber = $oldrow['ilosc'] - $productAmount;
            $updateStmt = $pdo->prepare('UPDATE magazyn SET ilosc = :ilosc WHERE id_produktu = :id_produktu');
            $updateStmt->execute([
                'id_produktu' => $productId, 
                'ilosc' => $newNumber
            ]);
        }


    }

    
    
    
}










echo json_encode($toreturn, JSON_UNESCAPED_UNICODE);