<?php
$pageTitle = "Dashboard";
require_once "../config/database.php";
include "../includes/header.php";


$users_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$projects_count = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
?>

<div class="content-wrapper">
    <h1 style="margin-bottom: 30px;">Tableau de bord</h1>
    
   
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Utilisateurs</h3>
            <p><?php echo $users_count; ?></p>
            <a href="users.php" class="btn btn-primary btn-sm">Voir tous</a>
        </div>
        
        <div class="stat-card">
            <h3>Projets</h3>
            <p><?php echo $projects_count; ?></p>
            <a href="projects.php" class="btn btn-primary btn-sm">Voir tous</a>
        </div>
        
        <div class="stat-card">
            <h3>Admin connecté</h3>
            <p><?php echo htmlspecialchars($_SESSION['admin_email']); ?></p>
        </div>
    </div>
    
    

<?php include "../includes/footer.php"; ?>