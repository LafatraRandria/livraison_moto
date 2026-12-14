<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=livraison_moto;charset=utf8mb4', 'root', '');
    $nb = $pdo->query('SELECT COUNT(*) FROM moto')->fetchColumn();
    echo "Connexion OK : $nb motos\n";
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "\n";
}
?>