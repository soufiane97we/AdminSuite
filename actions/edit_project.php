<?php
require_once "../config/database.php";
require_once "../auth/check_auth.php";


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../views/projects.php");
    exit;
}


$id = (int) ($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');


if ($id <= 0 || empty($name)) {
    header("Location: ../views/projects.php?error=Données invalides");
    exit;
}


$stmt = $pdo->prepare("UPDATE projects SET name = ?, description = ? WHERE id = ?");
if ($stmt->execute([$name, $description, $id])) {
    header("Location: ../views/projects.php?success=Projet modifié avec succès");
    exit;
} else {
    header("Location: ../views/projects.php?error=Erreur lors de la modification");
    exit;
}
