<aside class="sidebar">
    <div class="sidebar-header">
        <h1><i class="fas fa-cube"></i> AdminSuite</h1>
    </div>
    
    <nav>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="../views/dashboard.php" class="nav-link">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="../views/projects.php" class="nav-link">
                    <i class="fas fa-project-diagram"></i> Projets
                </a>
            </li>
            <li class="nav-item">
                <a href="../views/users.php" class="nav-link">
                    <i class="fas fa-users"></i> Utilisateurs
                </a>
            </li>
        </ul>
    </nav>
    
    <div style="position: absolute; bottom: 20px; left: 20px; right: 20px;">
        <div class="user-info">
            <div class="user-avatar">
                <?php echo strtoupper(substr($_SESSION['admin_email'], 0, 1)); ?>
            </div>
            <div>
                <p style="color: white; font-size: 14px;"><?php echo htmlspecialchars($_SESSION['admin_email']); ?></p>
                <a href="../auth/logout.php" style="color: #ccc; font-size: 12px; text-decoration: none;">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            </div>
        </div>
    </div>
</aside>