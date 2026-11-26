<!DOCTYPE html>
<html lang="fr">
<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$pageTitles = [
    'index.php' => isset($_SESSION['user_id']) ? 'Tableau de bord' : 'Connexion',
    'suivi.php' => 'Suivi des étudiants',
    'statistiques.php' => 'Statistiques',
    'faq.php' => 'Foire aux questions',
    'credits.php' => 'À propos'
];
$pageTitle = $pageTitles[$currentPage] ?? 'Accueil';
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f6f7f8">
    <title>StageRadar - <?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="icon" type="image/png" href="assets/img/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="site-shell">
    <nav class="navbar" aria-label="En-tête">
        <a href="index.php" class="logo">
            <span class="logo-symbol"><img src="assets/img/logo.png" alt="" class="logo-img"></span>
            <span class="brand-text">
                <span class="brand-name">Stage<span>Radar</span></span>
                <span class="brand-caption">Suivi des conventions</span>
            </span>
        </a>
        <div class="nav-end">
            <span class="nav-context"><span class="nav-context-dot"></span> Espace référent</span>
            <button class="menu-btn" id="openMenu" type="button" aria-label="Ouvrir le menu" aria-controls="sidebar" aria-expanded="false">
                <span>Menu</span><i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>
        </div>
    </nav>
