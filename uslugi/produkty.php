<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'auth_csrf.php';
require_once 'db.php';


$json = file_get_contents('php://input');
$dataFromFetch = json_decode($json, true);

$productId = $dataFromFetch['id'] ?? '';

$toreturn = [];

if(!empty($productId)) {
    $stmt = $pdo->prepare('SELECT * FROM produkty WHERE id_kategorii = :id');
    $stmt->execute(['id' => $productId]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if($products) {
        foreach ($products as $wartosc) {
            $toreturn[] = [
                'id' => $wartosc['id'],
                'nazwa' => $wartosc['nazwa'], 
                'opis' => $wartosc['opis'],
                'cena' => $wartosc['cena'],
                'sciezka' => $wartosc['zdj']
            ];
        }
    }


}
echo json_encode($toreturn, JSON_UNESCAPED_UNICODE);
