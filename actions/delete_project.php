<?php
require_once "../config/database.php";
require_once "../auth/check_auth.php"; 

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: ../views/projects.php?error=Projet introuvable");
    exit;
}

$project_id = (int) $_GET['id'];


$stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
if ($stmt->execute([$project_id])) {
    header("Location: ../views/projects.php?success=Projet supprimé avec succès");
    exit;
} else {
    header("Location: ../views/projects.php?error=Erreur lors de la suppression");
    exit;
}
