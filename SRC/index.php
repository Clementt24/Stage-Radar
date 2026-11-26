<?php 
session_start(); 
include 'includes/header.php'; 
include 'includes/sidebar.php'; 
?>

<main class="main-content <?php echo isset($_SESSION['user_id']) ? 'main-content--dashboard' : 'main-content--landing'; ?>">
    <?php if(!isset($_SESSION['user_id'])): ?>
        <div class="landing-layout">
            <section class="landing-intro">
                <p class="eyebrow">STAGERADAR</p>
                <h1>Suivi des conventions<br>de stage</h1>
                <p class="landing-description">
                    Dépôts Moodle et avancement des conventions Esup-Stage.
                </p>
                <div class="source-flow" aria-label="Sources de données : Moodle et Esup-Stage">
                    <div class="source-item">
                        <span><small>DÉPÔTS</small><strong>Moodle</strong></span>
                    </div>
                    <span class="source-connector" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>
                    <div class="source-item">
                        <span><small>CONVENTIONS</small><strong>Esup-Stage</strong></span>
                    </div>
                </div>
            </section>

            <section class="login-card" id="connexion" aria-labelledby="login-title">
                <div class="login-card-top">
                    <p class="eyebrow">ESPACE RÉFÉRENT</p>
                </div>
                <h2 id="login-title">Connexion</h2>
                <p class="login-intro">Identifiez-vous pour accéder au tableau de bord.</p>

                <?php if (isset($_SESSION['login_error'])): ?>
                    <p class="error-msg" role="alert"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <?php echo htmlspecialchars($_SESSION['login_error'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php unset($_SESSION['login_error']); ?>
                <?php endif; ?>

                <form action="login.php" method="POST" class="login-form">
                    <div class="form-group">
                        <label for="username">Identifiant</label>
                        <input type="text" id="username" name="username" required autocomplete="username" placeholder="Votre identifiant">
                    </div>
                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Votre mot de passe">
                    </div>
                    <button type="submit" class="btn-primary login-submit">Se connecter <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
                </form>
                <p class="login-footnote"><i class="fa-solid fa-lock" aria-hidden="true"></i> Accès réservé à l’espace référent.</p>
            </section>
        </div>
    <?php else: ?>
        <div class="page-container dashboard-container">
            <header class="dashboard-heading">
                <div>
                    <h1>Tableau de bord</h1>
                    <p>Connecté en tant que <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            </header>
            <section class="modules-grid" aria-label="Modules StageRadar">
                <a href="suivi.php" class="module-card">
                    <div class="module-card-top">
                        <span class="module-icon"><i class="fa-solid fa-user-graduate" aria-hidden="true"></i></span>
                        <span class="module-status"><span></span> En préparation</span>
                    </div>
                    <h3>Suivi des étudiants</h3>
                    <p>Liste des étudiants, dépôts Moodle et avancement des conventions.</p>
                    <span class="module-link">Voir le suivi <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </a>
                <a href="statistiques.php" class="module-card module-card--accent">
                    <div class="module-card-top">
                        <span class="module-icon"><i class="fa-solid fa-chart-pie" aria-hidden="true"></i></span>
                        <span class="module-status"><span></span> En préparation</span>
                    </div>
                    <h3>Statistiques</h3>
                    <p>Couverture de la promotion, délais de validation et semaines de stage.</p>
                    <span class="module-link">Voir les indicateurs <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </a>
            </section>
        </div>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>