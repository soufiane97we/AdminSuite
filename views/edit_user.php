<?php
session_start();
require_once "../config/database.php";
require_once "../auth/check_auth.php";

if (!isset($_GET['id'])) {
    header("Location: users.php");
    exit;
}

$id = $_GET['id'];


$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: users.php?error=Utilisateur introuvable");
    exit;
}

$error = $success = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($name) || empty($email)) {
        $error = "Nom et email obligatoires";
    } else {
      
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email=? AND id != ?");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            $error = "Email déjà utilisé";
        } else {
            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, password=? WHERE id=?");
                $stmt->execute([$name, $email, $hash, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name=?, email=? WHERE id=?");
                $stmt->execute([$name, $email, $id]);
            }
            $success = "Utilisateur modifié avec succès";
            $user['name'] = $name;
            $user['email'] = $email;
        }
    }
}

include "../includes/header.php";
?>

<div class="content-wrapper">
    <h1>Modifier l'utilisateur</h1>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Nom complet *</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
        </div>
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        <div class="form-group">
            <label>Mot de passe (laisser vide pour ne pas changer)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="users.php" class="btn" style="background:#e5e7eb;">Retour</a>
    </form>
</div>

<?php include "../includes/footer.php"; ?>
