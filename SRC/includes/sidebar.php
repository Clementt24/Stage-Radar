<button class="sidebar-backdrop" id="menuBackdrop" type="button" aria-label="Fermer le menu" aria-hidden="true" tabindex="-1"></button>
<aside class="sidebar" id="sidebar" role="dialog" aria-modal="true" aria-label="Navigation principale" aria-hidden="true" inert>
    <div class="sidebar-header">
        <div>
            <p class="eyebrow">STAGERADAR</p>
            <h2>Navigation</h2>
        </div>
        <button class="close-btn" id="closeMenu" type="button" aria-label="Fermer le menu">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </div>

    <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
    <?php if (!isset($_SESSION['user_id'])): ?>
        <div class="sidebar-section">
            <p class="menu-category">Découvrir</p>
            <ul>
                <li><a href="index.php" <?php echo $currentPage === 'index.php' ? 'aria-current="page"' : ''; ?>><i class="fa-solid fa-house" aria-hidden="true"></i> Accueil</a></li>
                <li><a href="faq.php" <?php echo $currentPage === 'faq.php' ? 'aria-current="page"' : ''; ?>><i class="fa-regular fa-circle-question" aria-hidden="true"></i> Foire aux questions</a></li>
            </ul>
        </div>
        <div class="sidebar-bottom">
            <a href="index.php#connexion" class="btn-primary sidebar-login">Se connecter <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
    <?php else: ?>
        <div class="sidebar-profile">
            <span class="profile-mark"><i class="fa-solid fa-user-tie" aria-hidden="true"></i></span>
            <span><strong>Espace référent</strong><small>Session active</small></span>
        </div>
        <div class="sidebar-section">
            <p class="menu-category">Espace de travail</p>
            <ul>
                <li><a href="index.php" <?php echo $currentPage === 'index.php' ? 'aria-current="page"' : ''; ?>><i class="fa-solid fa-house" aria-hidden="true"></i> Vue d’ensemble</a></li>
                <li><a href="suivi.php" <?php echo $currentPage === 'suivi.php' ? 'aria-current="page"' : ''; ?>><i class="fa-solid fa-user-graduate" aria-hidden="true"></i> Suivi des étudiants</a></li>
                <li><a href="statistiques.php" <?php echo $currentPage === 'statistiques.php' ? 'aria-current="page"' : ''; ?>><i class="fa-solid fa-chart-pie" aria-hidden="true"></i> Statistiques</a></li>
            </ul>
        </div>
        <div class="sidebar-section">
            <p class="menu-category">Le projet</p>
            <ul>
                <li><a href="faq.php" <?php echo $currentPage === 'faq.php' ? 'aria-current="page"' : ''; ?>><i class="fa-regular fa-circle-question" aria-hidden="true"></i> Foire aux questions</a></li>
                <li><a href="credits.php" <?php echo $currentPage === 'credits.php' ? 'aria-current="page"' : ''; ?>><i class="fa-regular fa-compass" aria-hidden="true"></i> À propos</a></li>
                <li><a href="https://github.com/Clementt24/Stage-Radar" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-github" aria-hidden="true"></i> Dépôt GitHub</a></li>
            </ul>
        </div>
        <div class="sidebar-bottom">
            <a href="logout.php" class="btn-quiet"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i> Déconnexion</a>
        </div>
    <?php endif; ?>
</aside>