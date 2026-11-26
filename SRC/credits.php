<?php
session_start();

// Sécurité : Redirection si l'utilisateur n'est pas connecté
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main class="main-content main-content--page">
    <div class="page-container">
        <a href="index.php" class="back-link"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Tableau de bord</a>
        <header class="page-heading">
            <h1>À propos de StageRadar</h1>
            <p>SAÉ S2.01 — suivi du cycle de vie des conventions de stage.</p>
        </header>

        <section class="about-panel">
            <div class="about-copy">
                <h2>Sources suivies</h2>
                <p>Le projet rapproche les dépôts Moodle des étapes de convention dans Esup-Stage pour le suivi par le référent.</p>
                <a class="text-link" href="https://github.com/Clementt24/Stage-Radar" target="_blank" rel="noopener noreferrer">Voir le projet sur GitHub <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
            </div>
            <div class="about-details">
                <div><span>FORMATION</span><strong>BUT Informatique</strong></div>
                <div><span>ÉTABLISSEMENT</span><strong>IUT de Villetaneuse</strong></div>
                <div><span>UNIVERSITÉ</span><strong>Sorbonne Paris Nord</strong></div>
                <div><span>PLATEFORMES CONCERNÉES</span><strong>Moodle <i class="fa-solid fa-arrow-right" aria-hidden="true"></i> Esup-Stage</strong></div>
            </div>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>