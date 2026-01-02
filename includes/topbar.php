<header class="topbar">
    <div>
        <h1 style="font-size: 24px; color: #333;">
            <?php 
            $page = basename($_SERVER['PHP_SELF']);
            switch($page) {
                case 'dashboard.php': echo 'Dashboard'; break;
                case 'projects.php': echo 'Projets'; break;
                case 'users.php': echo 'Utilisateurs'; break;
                case 'add_project.php': echo 'Ajouter un projet'; break;
                case 'edit_project.php': echo 'Modifier le projet'; break;
                case 'add_user.php': echo 'Ajouter un utilisateur'; break;
                case 'edit_user.php': echo 'Modifier l\'utilisateur'; break;
                default: echo 'AdminSuite';
            }
            ?>
        </h1>
        <p style="color: #666; margin-top: 5px;">
            <i class="far fa-calendar"></i> <?php echo date('d/m/Y'); ?>
        </p>
    </div>
    
    <div class="user-info">
        <div class="user-avatar">
            <?php echo strtoupper(substr($_SESSION['admin_email'], 0, 1)); ?>
        </div>
        <div>
            <p style="font-weight: 500;"><?php echo htmlspecialchars($_SESSION['admin_email']); ?></p>
        </div>
    </div>
</header>