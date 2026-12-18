<?php
require_once 'auth_csrf.php';
// deklaracja że to json
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';

$stmt = $pdo->prepare('SELECT * FROM magazyn WHERE ilosc > 0');
$stmt->execute();
$productsInStorage = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stmt = $pdo->prepare('SELECT * FROM produkty');
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);





$toreturn = [];

foreach ($productsInStorage as $wartosc) {
    
    $index = array_search($wartosc['id_produktu'], array_column($products, 'id'));
    $name =  $products[$index]['nazwa'];

    $toreturn[] = [
        'id' => $wartosc['id'],
        'nazwa' => $name, 
        'ilosc' => (int)$wartosc['ilosc']
    ];
}


echo json_encode($toreturn, JSON_UNESCAPED_UNICODE);