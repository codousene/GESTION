<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Accès refusé");
}

if (isset($_POST['ajouter'])) {
    $login = trim($_POST['login']);
    $password = trim($_POST['password']);
    $role_user = $_POST['role'] ?? 'user';

    if ($login && $password && in_array($role_user, ['admin','user'])) {
        $pdo->prepare(
            "INSERT INTO utilisateurs (login,password,role) VALUES (?,?,?)"
        )->execute([$login, sha1($password), $role_user]);
       // sert à ne pas stocker les mots de passe en clair dans la base de donnée
        header("Location: users.php"); exit;
    }
}


if (isset($_GET['supprimer'])) {
    $id = (int)$_GET['supprimer'];
    if ($id != $_SESSION['user']['id']) {
        $pdo->prepare("DELETE FROM utilisateurs WHERE id=?")->execute([$id]);
        header("Location: users.php"); exit;
    }
}


$users = $pdo->query("SELECT * FROM utilisateurs ORDER BY id DESC")->fetchAll();
?>
