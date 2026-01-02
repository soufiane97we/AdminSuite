<?php
$pageTitle = "Projets";
require_once "../config/database.php";
require_once "../auth/check_auth.php";
include "../includes/header.php";


$stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
$projects = $stmt->fetchAll();
?>

<div class="content-wrapper">

    <h1 style="margin-bottom: 20px;">Gestion des projets</h1>

 
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($_GET['error']) ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_GET['success']) ?>
        </div>
    <?php endif; ?>

    
    <div class="form-card" style="margin-bottom: 40px;">
        <h2>Ajouter un projet</h2>

        <form method="POST" action="../actions/add_project.php">
            <div class="form-group">
                <label>Nom du projet *</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Enregistrer
            </button>
        </form>
    </div>

    
    <?php if (empty($projects)): ?>
        <div style="text-align:center; padding:40px; background:#fff; border-radius:10px;">
            <i class="fas fa-folder-open" style="font-size:40px; color:#ccc;"></i>
            <p style="margin-top:15px;">Aucun projet trouvé</p>
        </div>
    <?php else: ?>
        <div class="data-table">
            <table style="width:100%;">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $project): ?>
                        <tr>
                            <td><?= htmlspecialchars($project['name']) ?></td>
                            <td><?= htmlspecialchars($project['description']) ?></td>
                            <td><?= date('d/m/Y', strtotime($project['created_at'])) ?></td>
                            <td>
                              <a href="edit_project.php?id=<?= $project['id'] ?>"
   class="btn btn-sm" style="background:#e5e7eb;">
    <i class="fas fa-edit"></i>
</a>

                                <a href="../actions/delete_project.php?id=<?= $project['id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Supprimer ce projet ?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

</div>

<?php include "../includes/footer.php"; ?>
