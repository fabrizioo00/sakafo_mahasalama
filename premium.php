<?php include 'includes/header.php'; ?>

<section style="background: linear-gradient(135deg, var(--secondary), #FF8A65); color: white; padding: 4rem 0; text-align: center;">
    <div class="container">
        <h1 style="color: white; margin-bottom: 1rem; font-size: 2.5rem;">Devenez Premium pour 500 Ar / Mois</h1>
        <p style="font-size: 1.2rem; max-width: 700px; margin: 0 auto; color: rgba(255,255,255,0.9);">
            Soutenez le développement de l'application et débloquez des fonctionnalités avancées pour la santé de votre famille. Payez facilement par MVola.
        </p>
    </div>
</section>

<div class="container" style="padding: 4rem 0;">
    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 2rem;">
        
        <!-- Gratuit -->
        <div class="card" style="flex: 1; min-width: 300px; max-width: 400px; padding: 2.5rem; border-top: 5px solid var(--border);">
            <h2 style="font-size: 1.8rem; margin-bottom: 0.5rem;">Base</h2>
            <div style="font-size: 2.5rem; font-weight: 800; margin-bottom: 0.5rem;">0 Ar<span style="font-size: 1rem; font-weight: 500; color: var(--text-light);"> / gratuit</span></div>
            <p style="color: var(--text-light); margin-bottom: 2rem;">Accès pour toutes les mères, même dans les zones reculées.</p>
            
            <ul style="margin-bottom: 2rem;">
                <li style="margin-bottom: 1rem; display: flex; gap: 0.5rem;">✅ Plus de 50 recettes de base</li>
                <li style="margin-bottom: 1rem; display: flex; gap: 0.5rem;">✅ Conseils nutritionnels complets</li>
                <li style="margin-bottom: 1rem; display: flex; gap: 0.5rem;">✅ Mode PWA hors-ligne simple</li>
            </ul>
            
            <a href="recettes.php" class="btn btn-outline" style="width: 100%; text-align: center;">Continuer gratuitement</a>
        </div>
        
        <!-- Premium -->
        <div class="card" style="flex: 1; min-width: 300px; max-width: 400px; padding: 2.5rem; border-top: 5px solid var(--secondary); position: relative; box-shadow: 0 10px 30px rgba(230,81,0,0.15); transform: scale(1.05);">
            <div class="badge badge-orange" style="position: absolute; top: -12px; right: 20px;">Recommandé</div>
            <h2 style="font-size: 1.8rem; margin-bottom: 0.5rem; color: var(--secondary);">Mahasalama+</h2>
            <div style="font-size: 2.5rem; font-weight: 800; margin-bottom: 0.5rem; color: var(--primary);">500 Ar<span style="font-size: 1rem; font-weight: 500; color: var(--text-light);"> / mois</span></div>
            <p style="color: var(--text-light); margin-bottom: 2rem;">Pour un suivi poussé et des recettes spécifiques.</p>
            
            <ul style="margin-bottom: 2rem;">
                <li style="margin-bottom: 1rem; display: flex; gap: 0.5rem;">✅ <strong>Tout du pack Base, plus :</strong></li>
                <li style="margin-bottom: 1rem; display: flex; gap: 0.5rem;">⭐ Carnet de suivi personnalisé analysé</li>
                <li style="margin-bottom: 1rem; display: flex; gap: 0.5rem;">⭐ Recettes pour régimes spécifiques (allergies)</li>
                <li style="margin-bottom: 1rem; display: flex; gap: 0.5rem;">⭐ Export PDF pour imprimer ou envoyer</li>
                <li style="margin-bottom: 1rem; display: flex; gap: 0.5rem;">⭐ Supporte la gratuité en milieu rural</li>
            </ul>
            
            <button class="btn btn-secondary" onclick="alert('Redirection vers la passerelle de paiement MVola...')" style="width: 100%; font-size: 1.1rem; padding: 1rem;">S'abonner via MVola</button>
            <p style="text-align: center; margin-top: 1rem; font-size: 0.85rem; color: var(--text-light);">Sans engagement. Annulez par SMS à tout moment.</p>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
