<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(135deg, var(--background), #E8F5E9); padding: 4rem 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 1rem; color: var(--primary);">Des recettes locales pour la santé de nos enfants</h1>
        <p style="font-size: 1.2rem; max-width: 600px; margin: 0 auto 2rem; color: var(--text-light);">
            Découvrez comment enrichir facilement les repas de votre bébé avec des ingrédients locaux, peu coûteux et très nutritifs.
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center;">
            <a href="recettes.php" class="btn btn-primary">Explorer les recettes</a>
            <a href="education.php" class="btn btn-outline">Conseils Nutrition</a>
        </div>
    </div>
</section>

<!-- Stats / Problem Statement -->
<section style="padding: 4rem 0; background: white;">
    <div class="container text-center">
        <h2 style="color: var(--secondary);">Pourquoi Sakafo Mahasalama ?</h2>
        <p style="max-width: 800px; margin: 0 auto 3rem;">Près de 40% des enfants à Madagascar souffrent de malnutrition chronique. Pourtant, nos terres produisent des aliments incroyablement riches (brèdes, arachide, patate douce). Il suffit de savoir les associer !</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div class="card" style="padding: 2rem;">
                <div style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;">🥕</div>
                <h3>100% Local</h3>
                <p>Ingrédients disponibles sur nos marchés, partout à Madagascar.</p>
            </div>
            <div class="card" style="padding: 2rem;">
                <div style="font-size: 3rem; color: var(--secondary); margin-bottom: 1rem;">💰</div>
                <h3>Très Economique</h3>
                <p>Des repas à partir de 400 Ar par ration pour l'enfant.</p>
            </div>
            <div class="card" style="padding: 2rem;">
                <div style="font-size: 3rem; color: var(--accent); margin-bottom: 1rem;">💪</div>
                <h3>Super Énergétique</h3>
                <p>Créées avec des nutritionnistes pour donner de la force.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section style="padding: 4rem 0; background-color: var(--primary); color: white; text-align: center;">
    <div class="container">
        <h2 style="color: white; font-size: 2.5rem;">Téléchargez l'application</h2>
        <p style="font-size: 1.2rem; margin-bottom: 2rem;">Et accédez à toutes nos recettes même sans connexion internet !</p>
        <button class="btn btn-secondary" onclick="alert('Sur mobile, cliquez sur Ajouter à l\'écran d\'accueil !')">Installer Sakafo Mahasalama</button>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
