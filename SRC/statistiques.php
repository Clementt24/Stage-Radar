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
            <h1>Statistiques</h1>
            <p>Indicateurs de couverture, délais de validation et durées de stage.</p>
        </header>

        <section class="work-in-progress">
            <div class="work-copy">
                <span class="status-tag"><span></span> En préparation</span>
                <p>Les indicateurs seront disponibles après l’intégration des données de suivi.</p>
            </div>
        </section>
        <section class="metrics-preview" aria-label="Indicateurs prévus">
            <article><span>01</span><h3>Couverture</h3><p>Étudiants avec stage et répartition des conventions.</p></article>
            <article><span>02</span><h3>Délais</h3><p>Temps entre le dépôt, la validation et la signature.</p></article>
            <article><span>03</span><h3>Semaines</h3><p>Durée et cumul des périodes de stage.</p></article>
        </section>
        <p class="page-footnote"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Les indicateurs seront calculés lorsque les données de suivi seront intégrées.</p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>