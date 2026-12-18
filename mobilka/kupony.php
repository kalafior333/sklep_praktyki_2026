<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';
require_once 'auth_csrf.php';

$stmt = $pdo->prepare('SELECT * FROM kupony');
$stmt->execute();
$promoCods = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stmt2 = $pdo->prepare('SELECT * FROM produkty');
$stmt2->execute();
$products = $stmt2->fetchAll(PDO::FETCH_ASSOC);


$toreturn = [];

foreach ($promoCods as $wartosc) {
    $searchProductId = $wartosc['id_produktu'];
    $productKey = array_search($searchProductId, array_column($products, 'id'));

    if ($productKey!== false) {
        $findProduct = $products[$productKey];
        $toreturn[] = [
            'idKuponu' => $wartosc['id'],
            'idProduktu' => $findProduct['id'],
            'idKategorii' => $findProduct['id_kategorii'],
            'nazwaProduktu' => $findProduct['nazwa'],
            'sciezkaProduktu' => $findProduct['zdj'],
            'cenaProduktu' => $findProduct['cena'],
            'rabatWProcentach' => $wartosc['przecena']
        ];
    }

}
echo json_encode($toreturn, JSON_UNESCAPED_UNICODE);