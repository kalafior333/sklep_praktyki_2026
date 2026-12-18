<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';
require_once 'auth_csrf.php';

$stmt = $pdo->prepare('SELECT * FROM kategorie');
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);


$stmt = $pdo->prepare('SELECT * FROM produkty');
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);


$toreturn = [];

foreach ($products as $wartosc) {
    
    $index = array_search($wartosc['id_kategorii'], array_column($categories, 'id'));
    $nameCategory =  $categories[$index]['nazwa'];

    $toreturn[] = [
        'id' => $wartosc['id'],
        'nazwa' => $wartosc['nazwa'], 
        'kategoria' => $nameCategory
    ];
}


echo json_encode($toreturn, JSON_UNESCAPED_UNICODE);


