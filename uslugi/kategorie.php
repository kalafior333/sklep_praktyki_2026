<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php';
require_once 'auth_csrf.php';

$stmt = $pdo->prepare('SELECT * FROM kategorie');
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$toreturn = [];

foreach ($categories as $wartosc) {
    
    $toreturn[] = [
        'id' => $wartosc['id'],
        'nazwa' => $wartosc['nazwa'],
        'sciezka' => $wartosc['sciezka'] 
    ];
}
echo json_encode($toreturn, JSON_UNESCAPED_UNICODE);