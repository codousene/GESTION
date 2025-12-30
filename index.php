<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'action.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id_user'];
$role = $_SESSION['user']['role'];

$recherche = trim($_GET['recherche'] ?? '');
$statut_filtre = $_GET['statut_filtre'] ?? '';

$sql = "SELECT * FROM taches WHERE 1";
$params = [];

if ($role !== 'admin') {
    $sql .= " AND user_id=?";
    $params[] = $user_id;
}

if ($recherche !== '') {
    $sql .= " AND titre LIKE ?";
    $params[] = "%$recherche%";
}

if ($statut_filtre === 'en cours' || $statut_filtre === 'terminée') {
    $sql .= " AND statut=?";
    $params[] = $statut_filtre;
}

$sql .= " ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$taches = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion de Tâches</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-3">
    <div class="text-end mb-3">
         <strong><?= htmlspecialchars($_SESSION['user']['login']) ?></strong>
        <a href="logout.php" class="btn btn-danger">Déconnexion</a>
    </div>

    <h1 class="text-center mb-4">Gestion des Tâches</h1>

    <div class="card mb-4 col-md-6 offset-md-3">
        <div class="card-header bg-primary text-white">
            <?= $tache_a_modifier ? "Modifier une tâche" : "Ajouter une tâche" ?>
        </div>
        <div class="card-body">
            <form method="POST" action="action.php">
                <input type="hidden" name="action" value="<?= $tache_a_modifier ? "modifier" : "ajouter" ?>">
                <?php if ($tache_a_modifier): ?>
                    <input type="hidden" name="id" value="<?= $tache_a_modifier['id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" class="form-control" name="titre" required
                           value="<?= $tache_a_modifier['titre'] ?? '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3"><?= $tache_a_modifier['description'] ?? '' ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Statut</label>
                    <select class="form-select" name="statut">
                        <option value="en cours" <?= isset($tache_a_modifier) && $tache_a_modifier['statut'] == "en cours" ? "selected" : "" ?>>En cours</option>
                        <option value="terminée" <?= isset($tache_a_modifier) && $tache_a_modifier['statut'] == "terminée" ? "selected" : "" ?>>Terminée</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">
                    <?= $tache_a_modifier ? "Enregistrer" : "Ajouter la tâche" ?>
                </button>

                <?php if ($tache_a_modifier): ?>
                    <a href="index.php" class="btn btn-secondary">Annuler</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    
    <?php if($role === 'admin'): ?>
    <div class="card mb-4">
        <div class="card-header bg-success text-white">Tableau de bord</div>
        <div class="card-body row text-center">
            <?php
            $total = $pdo->query("SELECT COUNT(*) FROM taches")->fetchColumn();
            $en_cours = $pdo->query("SELECT COUNT(*) FROM taches WHERE statut='en cours'")->fetchColumn();
            $terminee = $pdo->query("SELECT COUNT(*) FROM taches WHERE statut='terminée'")->fetchColumn();
            ?>
            <div class="col-md-4"><strong>Total tâches :</strong> <?= $total ?></div>
            <div class="col-md-4"><strong>En cours :</strong> <?= $en_cours ?></div>
            <div class="col-md-4"><strong>Terminées :</strong> <?= $terminee ?></div>
        </div>
    </div>
    <?php endif; ?>

    
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="recherche" class="form-control" placeholder="Rechercher par titre"
                   value="<?= htmlspecialchars($_GET['recherche'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <select name="statut_filtre" class="form-select">
                <option value="">Tous statuts</option>
                <option value="en cours" <?= (($_GET['statut_filtre'] ?? '') == 'en cours') ? 'selected' : '' ?>>En cours</option>
                <option value="terminée" <?= (($_GET['statut_filtre'] ?? '') == 'terminée') ? 'selected' : '' ?>>Terminée</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">Filtrer</button>
        </div>
    </form>

    <div class="row">
        <?php foreach ($taches as $tache): ?>
            <div class="col-md-4">
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">

                        <h5 class="card-title"><?= htmlspecialchars($tache['titre']) ?></h5>
                        <p class="card-text"><?= htmlspecialchars($tache['description']) ?></p>
                        <span class="badge bg-<?= $tache['statut'] == "terminée" ? "success" : "warning" ?>">
                            <?= $tache['statut'] ?>
                        </span>

                        <hr>
                        <a href="index.php?modifier=<?= $tache['id'] ?>" class="btn btn-sm btn-primary">Modifier</a>
                        <a href="action.php?supprimer=<?= $tache['id'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Supprimer cette tâche ?');">Supprimer</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
