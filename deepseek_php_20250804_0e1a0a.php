<header>
    <div class="container header-container">
        <div class="logo">
            <i class="fas fa-chart-line"></i>
            Journal<span>Trade</span>
        </div>
        <nav>
            <ul>
                <li><a href="?page=trade-form" class="nav-link <?= ($_GET['page'] ?? '') === 'trade-form' ? 'active' : '' ?>"><i class="fas fa-plus-circle"></i> Nouveau Trade</a></li>
                <li><a href="?page=trade-history" class="nav-link <?= ($_GET['page'] ?? '') === 'trade-history' ? 'active' : '' ?>"><i class="fas fa-history"></i> Historique</a></li>
                <li><a href="?page=dashboard" class="nav-link <?= ($_GET['page'] ?? '') === 'dashboard' ? 'active' : '' ?>"><i class="fas fa-chart-bar"></i> Dashboard</a></li>
                <li><a href="?page=admin-panel" class="nav-link <?= ($_GET['page'] ?? '') === 'admin-panel' ? 'active' : '' ?>"><i class="fas fa-cog"></i> Admin</a></li>
            </ul>
        </nav>
        <div class="user-info">
            <span id="welcome-user"><i class="fas fa-user"></i> Bienvenue, <?= htmlspecialchars($_SESSION['user_firstname'] ?? 'Trader') ?></span>
            <button class="btn btn-logout"><i class="fas fa-sign-out-alt"></i> Déconnexion</button>
        </div>
    </div>
</header>