<?php include 'includes/header.php'; ?>

<div class="container" style="padding: 2rem 0;">
    <h1 style="color: var(--primary);">Catalogue de Recettes</h1>
    <p>Trouvez la recette parfaite pour votre enfant en utilisant des ingrédients abordables.</p>

    <!-- Filters Section -->
    <div class="card" style="padding: 1.5rem; margin-top: 2rem; background: #f9fdfa; border: 1px solid #e8f5e9;">
        <h3 style="margin-top: 0;">Filtres</h3>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
            <div style="flex: 1; min-width: 200px;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Âge de l'enfant</label>
                <select id="filterAge" style="width: 100%; padding: 0.75rem; border-radius: var(--radius-sm); border: 1px solid var(--border);">
                    <option value="">Tous les âges</option>
                    <option value="6-11 mois">6 - 11 mois (Bouillies/Purées)</option>
                    <option value="12-23 mois">12 - 23 mois (Plats écrasés)</option>
                    <option value="24-59 mois">24 mois et + (Repas familial partagé)</option>
                </select>
            </div>
            <div style="flex: 1; min-width: 200px;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Budget Max (Ar)</label>
                <input type="number" id="filterCost" placeholder="Ex: 500" style="width: 100%; padding: 0.75rem; border-radius: var(--radius-sm); border: 1px solid var(--border);">
            </div>
            <div>
                <button class="btn btn-primary" id="btnFilter">Filtrer</button>
            </div>
        </div>
    </div>

    <!-- Recipes Grid -->
    <div id="recipesGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem; margin-top: 3rem;">
        <!-- Loaded via JS -->
        <div style="text-align: center; grid-column: 1 / -1; color: var(--text-light);">
            Chargement des recettes...
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    loadRecipes();

    // Attach filter event
    const filterBtn = document.getElementById('btnFilter');
    if(filterBtn) {
        filterBtn.addEventListener('click', () => {
            const age = document.getElementById('filterAge').value;
            const cost = document.getElementById('filterCost').value;
            loadRecipes(age, cost);
        });
    }
});

function loadRecipes(age = '', cost = '') {
    const grid = document.getElementById('recipesGrid');
    
    // Construct URL with GET params
    let url = 'api/api.php?action=recipes';
    if (age) url += `&age_group=${encodeURIComponent(age)}`;
    if (cost) url += `&max_cost=${encodeURIComponent(cost)}`;
    
    fetch(url)
        .then(res => res.json())
        .then(data => {
            grid.innerHTML = '';
            
            if(data.length === 0) {
                grid.innerHTML = '<div style="grid-column: 1/-1; text-align: center; color: var(--text-light); padding: 3rem;">Aucune recette ne correspond à ces critères.</div>';
                return;
            }

            data.forEach(recipe => {
                const badgeColor = recipe.age_group.includes('6-11') ? 'badge-green' : 
                                   recipe.age_group.includes('12-23') ? 'badge-yellow' : 'badge-orange';
                
                const card = `
                    <a href="recette-detail.php?id=${recipe.id}" class="card" style="display: block; text-decoration: none; color: inherit;">
                        <div style="height: 200px; background-color: #E0E0E0; position: relative;">
                            <!-- Placeholder image si pas de vraie image -->
                            <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: var(--primary-light); color: white; font-weight: bold; font-size: 1.5rem;">
                                ${recipe.title.substring(0, 2).toUpperCase()}
                            </div>
                            <div style="position: absolute; top: 10px; right: 10px;" class="badge ${badgeColor}">${recipe.age_group}</div>
                        </div>
                        <div style="padding: 1.5rem;">
                            <h3 style="margin-bottom: 0.5rem; color: var(--primary);">${recipe.title}</h3>
                            <p style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 1rem; line-height: 1.4;">${recipe.description}</p>
                            
                            <div style="display: flex; justify-content: space-between; border-top: 1px solid var(--border); padding-top: 1rem; font-size: 0.9rem; font-weight: 600;">
                                <span style="color: var(--secondary);">⏱️ ${recipe.time}</span>
                                <span>💰 ${recipe.cost}</span>
                            </div>
                        </div>
                    </a>
                `;
                grid.innerHTML += card;
            });
        })
        .catch(err => {
            console.error(err);
            grid.innerHTML = '<div style="color: red; padding: 2rem;">Erreur de chargement des recettes depuis l\'API.</div>';
        });
}
</script>

<?php include 'includes/footer.php'; ?>
