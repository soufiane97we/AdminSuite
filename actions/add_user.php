<?php
require_once "../config/database.php";
require_once "../auth/check_auth.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($name) || empty($email) || empty($password)) {
        header("Location: ../views/users.php?error=Tous les champs sont obligatoires");
        exit();
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        header("Location: ../views/users.php?error=Cet email existe déjà");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    if ($stmt->execute([$name, $email, $hashed_password])) {
        header("Location: ../views/users.php?success=Utilisateur ajouté avec succès !");
        exit();
    } else {
        header("Location: ../views/users.php?error=Erreur lors de l'ajout de l'utilisateur");
        exit();
    }
} else {
    header("Location: ../views/users.php");
    exit();
}
