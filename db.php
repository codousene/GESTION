<?php
$host = "localhost";
$dbname = "taches_db";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
   // -> pour acceder aux fonction ::pour acceder aux objet
} 
catch (PDOException $e) {
    die("Erreur connexion : " . $e->getMessage());
}
?>
