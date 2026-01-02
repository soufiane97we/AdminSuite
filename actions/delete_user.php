<?php
require_once "../config/database.php";
require_once "../auth/check_auth.php"; 

if (!isset($_GET['id'])) {
    header("Location: ../views/users.php");
    exit();
}

$user_id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$user_id]);

header("Location: ../views/users.php?success=Utilisateur supprimé avec succès !");
exit();
