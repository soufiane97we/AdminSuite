<?php
$pageTitle = "Modifier projet";
require_once "../config/database.php";
require_once "../auth/check_auth.php";
include "../includes/header.php";


if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: projects.php");
    exit;
}

$project_id = (int) $_GET['id'];


$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$project_id]);
$project = $stmt->fetch();

if (!$project) {
    header("Location: projects.php?error=Projet introuvable");
    exit;
}
?>

<div class="content-wrapper">
    <h1>Modifier le projet</h1>

    <form method="POST" action="../actions/edit_project.php">
        <input type="hidden" name="id" value="<?= $project['id'] ?>">

        <div class="form-group">
            <label>Nom du projet *</label>
            <input type="text" name="name" class="form-control" required
                   value="<?= htmlspecialchars($project['name']) ?>">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($project['description']) ?></textarea>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Enregistrer
            </button>
            <a href="projects.php" class="btn" style="background:#e5e7eb;">Retour</a>
        </div>
    </form>
</div>

<?php include "../includes/footer.php"; ?>
