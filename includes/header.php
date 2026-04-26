<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sakafo Mahasalama</title>
    
    <!-- PWA -->
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#2E7D32">
    <link rel="apple-touch-icon" href="assets/icons/icon-192x192.png">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <link rel="stylesheet" href="css/styles.css">
    
    <!-- App JS -->
    <script src="js/app.js" defer></script>
</head>
<body>

<header class="site-header">
    <div class="container nav-container">
        <a href="index.php" class="logo">
            <img src="assets/icons/icon-192x192.png" alt="Logo Ravitoto" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
            Sakafo<span>Mahasalama</span>
        </a>
        
        <button class="mobile-menu-btn" aria-label="Menu" id="mobileMenuBtn">
            ☰
        </button>
        
        <nav class="nav-links" id="navLinks">
            <a href="index.php" class="nav-link">Accueil</a>
            <a href="recettes.php" class="nav-link">Recettes</a>
            <a href="education.php" class="nav-link">Éducation</a>
            <a href="suivi.php" class="nav-link">Suivi Repas</a>
            <a href="communaute.php" class="nav-link">Communauté</a>
            <a href="premium.php" class="btn btn-outline" style="padding: 0.4rem 1rem;">Premium</a>
        </nav>
    </div>
</header>

<main>
