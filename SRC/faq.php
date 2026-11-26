<?php 
session_start(); 
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main class="main-content main-content--page">
    <div class="page-container page-container--narrow">
        <a href="index.php" class="back-link"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Tableau de bord</a>
        <header class="page-heading">
            <h1>Questions fréquentes</h1>
            <p>Fonctionnement et périmètre du projet.</p>
        </header>
        <section class="faq-list" aria-label="Questions fréquentes">
            <details class="faq-item" open>
                <summary><span>À quoi sert StageRadar ?</span><i class="fa-solid fa-plus" aria-hidden="true"></i></summary>
                <div class="faq-answer"><p>StageRadar est conçu pour centraliser le suivi des stages d’une promotion. Il rapproche les documents déposés sur Moodle et l’avancement des conventions dans Esup-Stage afin d’aider le référent à repérer les dossiers complets, en cours ou à compléter.</p></div>
            </details>
            <details class="faq-item">
                <summary><span>Quelles informations sont concernées ?</span><i class="fa-solid fa-plus" aria-hidden="true"></i></summary>
                <div class="faq-answer"><p>Le suivi prévu porte notamment sur les dépôts de CV et de bordereau, les étapes de validation d’une convention ainsi que les dates et durées de stage.</p></div>
            </details>
            <details class="faq-item">
                <summary><span>Que se passe-t-il si un étudiant n’a pas encore de convention ?</span><i class="fa-solid fa-plus" aria-hidden="true"></i></summary>
                <div class="faq-answer"><p>Le suivi prévu s’appuie sur la liste de référence de la promotion afin que chaque étudiant reste visible, même si aucun dépôt ni aucune convention n’a encore été retrouvé.</p></div>
            </details>
            <details class="faq-item">
                <summary><span>Les modules de suivi et de statistiques sont-ils disponibles ?</span><i class="fa-solid fa-plus" aria-hidden="true"></i></summary>
                <div class="faq-answer"><p>Ils sont encore en préparation dans cette version du projet. Les pages indiquent les informations qui seront présentées une fois l’intégration des données réalisée.</p></div>
            </details>
        </section>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

