<?php

require_once "../config/database.php";
require_once "../auth/check_auth.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../views/projects.php");
    exit;
}


$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');


if (empty($name)) {
    header("Location: ../views/projects.php?error=Le nom du projet est obligatoire");
    exit;
}


$stmt = $pdo->prepare(
    "INSERT INTO projects (name, description) VALUES (?, ?)"
);

if ($stmt->execute([$name, $description])) {
    header("Location: ../views/projects.php?success=Projet ajouté avec succès");
    exit;
} else {
    header("Location: ../views/projects.php?error=Erreur lors de l'ajout du projet");
    exit;
}
