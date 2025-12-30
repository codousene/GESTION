<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id_user'];
$role = $_SESSION['user']['role'];

if (isset($_POST['action'])) {
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $statut = $_POST['statut'] ?? 'en cours';
    if (!in_array($statut, ['en cours','terminée'])) $statut = 'en cours';

    if ($_POST['action'] === 'ajouter' && $titre !== '') {
        $pdo->prepare(
            "INSERT INTO taches (titre, description, statut, user_id) VALUES (?,?,?,?)"
        )->execute([$titre, $description, $statut, $user_id]);
        header("Location: index.php"); exit;
    }

    if ($_POST['action'] === 'modifier' && $titre !== '') {
        if ($role === 'admin') {
            $pdo->prepare(
                "UPDATE taches SET titre=?, description=?, statut=? WHERE id=?"
            )->execute([$titre, $description, $statut, $_POST['id']]);
        } else {
            $pdo->prepare(
                "UPDATE taches SET titre=?, description=?, statut=? WHERE id=? AND user_id=?"
            )->execute([$titre, $description, $statut, $_POST['id'], $user_id]);
        }
        header("Location: index.php"); exit;
    }
}


if (isset($_GET['supprimer'])) {
    $id = (int)$_GET['supprimer'];
    if ($role === 'admin') {
        $pdo->prepare("DELETE FROM taches WHERE id=?")->execute([$id]);
    } else {
        $pdo->prepare("DELETE FROM taches WHERE id=? AND user_id=?")->execute([$id, $user_id]);
    }
    header("Location: index.php"); exit;
}

$tache_a_modifier = null;
if (isset($_GET['modifier'])) {
    $id = (int)$_GET['modifier'];
    $stmt = $role === 'admin'
        ? $pdo->prepare("SELECT * FROM taches WHERE id=?")
        : $pdo->prepare("SELECT * FROM taches WHERE id=? AND user_id=?");
    $stmt->execute($role === 'admin' ? [$id] : [$id, $user_id]);
    $tache_a_modifier = $stmt->fetch();
}

$stmt = $role === 'admin'
    ? $pdo->query("SELECT * FROM taches ORDER BY id DESC")
    : $pdo->prepare("SELECT * FROM taches WHERE user_id=? ORDER BY id DESC");
if ($role !== 'admin') $stmt->execute([$user_id]);
$taches = $stmt->fetchAll();
