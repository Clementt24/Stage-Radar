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
            <h1>Suivi des étudiants</h1>
            <p>Dépôts Moodle et avancement des conventions de stage.</p>
        </header>

        <section class="work-in-progress">
            <div class="work-copy">
                <span class="status-tag"><span></span> En préparation</span>
                <h2>Données de suivi</h2>
                <p>La vue consolidée présentera la liste de référence des étudiants, leurs dépôts de documents et les étapes de validation de leur convention.</p>
                <div class="feature-list">
                    <span><i class="fa-solid fa-check" aria-hidden="true"></i> Dépôts CV et bordereau</span>
                    <span><i class="fa-solid fa-check" aria-hidden="true"></i> Avancement Esup-Stage</span>
                    <span><i class="fa-solid fa-check" aria-hidden="true"></i> Repérage des dossiers à compléter</span>
                </div>
            </div>
        </section>
        <p class="page-footnote"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Les données ne sont pas encore disponibles dans cette version du projet.</p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>