<?php
$pageTitle = "Utilisateurs";
require_once "../config/database.php";
require_once "../auth/check_auth.php"; 
include "../includes/header.php";


$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>

<div class="content-wrapper">
    <h1 style="margin-bottom: 20px;">Gestion des utilisateurs</h1>

   
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
    <?php endif; ?>

    
    <div class="form-card" style="margin-bottom: 40px;">
        <h2>Ajouter un utilisateur</h2>
        <form method="POST" action="../actions/add_user.php">
            <div class="form-group">
                <label>Nom complet *</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Mot de passe *</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Enregistrer
            </button>
        </form>
    </div>

    
    <?php if (empty($users)): ?>
        <div style="text-align:center; padding:40px; background:#fff; border-radius:10px;">
            <i class="fas fa-users" style="font-size:40px; color:#ccc;"></i>
            <p style="margin-top:15px;">Aucun utilisateur trouvé</p>
        </div>
    <?php else: ?>
        <div class="data-table">
            <table style="width:100%;">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['name']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                            <td>
                                <a href="edit_user.php?id=<?= $user['id'] ?>" class="btn btn-sm" style="background:#e5e7eb;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="../actions/delete_user.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-danger"
                                   onclick="return confirm('Supprimer cet utilisateur ?')">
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
