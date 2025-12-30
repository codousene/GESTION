<?php
session_start();
include 'db.php';
$erreur = '';

if (isset($_POST['login'], $_POST['password'])) {
    $login = trim($_POST['login']);
    $password = sha1(trim($_POST['password']));

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE login=? AND password=?");
    $stmt->execute([$login, $password]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user'] = $user;
        header("Location: index.php");
        exit;
    } else {
        $erreur = "Login ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card col-md-4 offset-md-4 p-4 shadow-sm">
        <h3 class="text-center mb-3">Connexion</h3>
        <?php if ($erreur): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <input name="login" class="form-control" placeholder="Login" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Connexion</button>
        </form>
    </div>
</div>
<style>
    .container {
        background-color: ;
    }
</style>
</body>
</html>
