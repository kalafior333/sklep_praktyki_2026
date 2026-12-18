<?php 
require_once 'db.php';
require_once 'auth_csrf.php';



if($_SERVER['REQUEST_METHOD'] == 'POST') { 
    if(isset($_POST['produkt']) && isset($_POST['liczba'])) {
        $product_id = $_POST['produkt'];
        $number = (int)$_POST['liczba'];

        
        $stmt = $pdo->prepare('SELECT * FROM magazyn WHERE id_produktu = :id_produktu');
        $stmt->execute(['id_produktu' => $product_id]);
        $oldrow = $stmt->fetch(PDO::FETCH_ASSOC);

        if($oldrow) {
            $oldNumber = $oldrow['ilosc'];
            $newNumber = $oldNumber + $number;
            $updateStmt = $pdo->prepare('UPDATE magazyn SET ilosc = :ilosc WHERE id_produktu = :id_produktu');
            $updateStmt->execute([
                'id_produktu' => $product_id, 
                'ilosc' => $newNumber
            ]);
        } else {
            $insertStmt = $pdo->prepare('INSERT INTO magazyn (id_produktu, ilosc) VALUES (:id_produktu, :ilosc)');
            $insertStmt->execute([
                'id_produktu' => $product_id,
                'ilosc' => $number
            ]);
        }
    }
}



if (isset($_SESSION['user_id'])) {
   header('Location: ./../panel.php');
} else {
    header('Location: ./../magazyn-logowanie.php');
}



