<?php include 'includes/header.php'; ?>

<div class="container" style="padding: 3rem 0; text-align: center;">
    <span class="badge badge-orange mb-1" style="font-size: 1rem;">Nouveau !</span>
    <h1 style="color: var(--primary);">Communauté des Mamans</h1>
    <p style="font-size: 1.2rem; max-width: 700px; margin: 0 auto 3rem;">Partagez vos propres astuces et variantes de recettes avec d'autres mères pour lutter ensemble contre la malnutrition.</p>
</div>

<div class="container" style="display: flex; flex-wrap: wrap; gap: 3rem; margin-bottom: 4rem;">
    <!-- Form -->
    <div style="flex: 1; min-width: 300px;">
        <div class="card" style="padding: 2rem;">
            <h3 style="margin-top: 0; color: var(--primary);">Partager une Recette</h3>
            <form onsubmit="event.preventDefault(); alert('Merci pour votre partage ! (Ceci est une simulation, les données ne sont pas envoyées au serveur)'); this.reset();">
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Nom de la recette/variante</label>
                    <input type="text" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-sm);">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Ingrédient secret / Astuce</label>
                    <textarea required placeholder="Ex: J'ajoute un peu d'huile de palme rouge pour la vitamine A..." style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-sm); min-height: 80px;"></textarea>
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Photo (Optionnelle mais recommandée)</label>
                    <input type="file" accept="image/*" style="width: 100%; padding: 0.5rem; border: 1px dashed var(--primary); border-radius: var(--radius-sm);">
                </div>
                <button type="submit" class="btn btn-secondary" style="width: 100%;">Publier</button>
            </form>
        </div>
    </div>
    
    <!-- Feed -->
    <div style="flex: 1.5; min-width: 350px;">
        <h3 style="margin-top: 0; color: var(--text-dark); margin-bottom: 1.5rem;">Dernières publications</h3>
        
        <!-- Mock Post 1 -->
        <div class="card" style="padding: 1.5rem; margin-bottom: 1.5rem;">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--secondary); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">M</div>
                <div>
                    <div style="font-weight: 700;">Maman Tiana (Antsirabe)</div>
                    <div style="font-size: 0.8rem; color: var(--text-light);">Il y a 2 heures</div>
                </div>
            </div>
            <h4 style="margin: 0 0 0.5rem 0; color: var(--primary);">Koba Aina avec courge</h4>
            <p style="margin: 0 0 1rem 0; color: var(--text-dark);">Pour remplacer le sucre, j'utilise de la purée de courge (voatavo) qui donne un goût sucré naturel et apporte beaucoup de vitamines pour mon bébé de 8 mois. Succès garanti !</p>
            <div style="display: flex; gap: 1rem;">
                <button onclick="alert('Liked!')" style="background: none; border: 1px solid var(--border); padding: 0.3rem 0.8rem; border-radius: var(--radius-pill); cursor: pointer; color: var(--primary);">❤️ 24 J'aime</button>
                <button style="background: none; border: 1px solid var(--border); padding: 0.3rem 0.8rem; border-radius: var(--radius-pill); cursor: pointer;">💬 3 Commentaires</button>
            </div>
        </div>

        <!-- Mock Post 2 -->
        <div class="card" style="padding: 1.5rem; margin-bottom: 1.5rem;">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">H</div>
                <div>
                    <div style="font-weight: 700;">Hary (Fianarantsoa)</div>
                    <div style="font-size: 0.8rem; color: var(--text-light);">Hier</div>
                </div>
            </div>
            <h4 style="margin: 0 0 0.5rem 0; color: var(--primary);">Astuce pour poudre de petit poisson</h4>
            <p style="margin: 0 0 1rem 0; color: var(--text-dark);">Si l'enfant refuse de manger le poisson, séchez bien les petits poissons, pilez-les et tamisez. La poudre obtenue s'ajoute facilement dans la soupe de manioc en fin de cuisson sans donner trop de goût !</p>
            <div style="display: flex; gap: 1rem;">
                <button onclick="alert('Liked!')" style="background: none; border: 1px solid var(--border); padding: 0.3rem 0.8rem; border-radius: var(--radius-pill); cursor: pointer; color: var(--primary);">❤️ 56 J'aime</button>
                <button style="background: none; border: 1px solid var(--border); padding: 0.3rem 0.8rem; border-radius: var(--radius-pill); cursor: pointer;">💬 12 Commentaires</button>
            </div>
        </div>
        
    </div>
</div>

<?php include 'includes/footer.php'; ?>
