<?php 
include 'includes/header.php'; 

// Basic mock data fallback if API fails
$id = isset($_GET['id']) ? $_GET['id'] : '1';
?>

<div class="container" style="padding: 2rem 0;">
    <!-- Navigation back -->
    <a href="recettes.php" style="color: var(--primary); font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 2rem;">
        ← Retour aux recettes
    </a>

    <!-- Loading State -->
    <div id="recipeContent" style="text-align: center; padding: 4rem 0;">
        <p style="color: var(--text-light);">Chargement de la recette...</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const id = "<?php echo htmlspecialchars($id); ?>";
    
    fetch(`api/api.php?action=recipe&id=${id}`)
        .then(res => res.json())
        .then(data => {
            if(!data) {
                document.getElementById('recipeContent').innerHTML = '<div style="color: red; padding: 2rem;">Recette introuvable.</div>';
                return;
            }
            
            renderRecipe(data);
        })
        .catch(err => {
            console.error(err);
            document.getElementById('recipeContent').innerHTML = '<div style="color: red; padding: 2rem;">Erreur de chargement.</div>';
        });
});

function renderRecipe(recipe) {
    const content = document.getElementById('recipeContent');
    
    // Ingredients HTML
    let ingredientsList = '';
    recipe.ingredients.forEach(ing => {
        ingredientsList += `
            <li style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--border);">
                <span>${ing.name}</span>
                <span style="font-weight: 700; color: var(--primary);">${ing.amount}</span>
            </li>
        `;
    });

    // Steps HTML
    let stepsList = '';
    recipe.steps.forEach((step, index) => {
        stepsList += `
            <li style="display: flex; gap: 1rem; margin-bottom: 1.5rem; background: #fff; padding: 1.5rem; border-radius: var(--radius-sm); box-shadow: var(--shadow-sm);">
                <div style="flex-shrink: 0; width: 40px; height: 40px; background: var(--secondary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.2rem;">
                    ${index + 1}
                </div>
                <div style="flex-grow: 1;">
                    <p style="margin: 0; padding-top: 0.5rem;">${step}</p>
                </div>
            </li>
        `;
    });

    const html = `
        <div style="display: flex; flex-wrap: wrap; gap: 3rem; text-align: left;">
            <!-- Left Column: Image and Summary -->
            <div style="flex: 1; min-width: 300px;">
                <div style="width: 100%; height: 300px; background-color: var(--primary-light); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; font-weight: bold; margin-bottom: 2rem; box-shadow: var(--shadow-md);">
                    ${recipe.title}
                </div>
                
                <h1 style="color: var(--primary); margin-bottom: 0.5rem; font-size: 2.5rem;">${recipe.title}</h1>
                
                <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
                    <span class="badge badge-green">${recipe.age_group}</span>
                    <span class="badge badge-yellow">⭐ ${recipe.rating}</span>
                </div>
                
                <p style="font-size: 1.1rem; color: var(--text-dark); margin-bottom: 2rem;">${recipe.description}</p>
                
                <div class="card" style="padding: 1.5rem; margin-bottom: 2rem; background-color: #FFF3E0; border-left: 5px solid var(--secondary);">
                    <h3 style="color: var(--secondary); margin-top: 0;">Valeurs Nutritionnelles</h3>
                    <ul style="margin-top: 1rem;">
                        <li style="margin-bottom: 0.5rem;"><strong>Calories :</strong> ${recipe.nutrition.calories}</li>
                        <li style="margin-bottom: 0.5rem;"><strong>Protéines :</strong> ${recipe.nutrition.proteins}</li>
                        <li><strong>Vitamines :</strong> ${recipe.nutrition.vitamins}</li>
                    </ul>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 2rem;">
                    <button class="btn btn-primary" onclick="alert('Ajouté au suivi de repas !')" style="width: 100%;">Ajouter au Suivi</button>
                    <button class="btn btn-outline" style="width: 100%;">Partager</button>
                </div>
            </div>
            
            <!-- Right Column: Ingredients & Steps -->
            <div style="flex: 1.5; min-width: 350px;">
                <div class="card" style="padding: 2rem; margin-bottom: 2rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                        <h2 style="margin: 0; color: var(--primary);">Ingrédients</h2>
                        <span style="font-weight: bold; background: #e8f5e9; padding: 0.5rem 1rem; border-radius: var(--radius-pill); color: var(--primary);">
                            Coût : ${recipe.cost}
                        </span>
                    </div>
                    <ul style="margin: 0;">
                        ${ingredientsList}
                    </ul>
                    
                    <!-- Calculator widget -->
                    <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px dashed var(--border);">
                        <label style="font-weight: 600; display: block; margin-bottom: 0.5rem;">Calculateur de coût par nombre d'enfants</label>
                        <div style="display: flex; gap: 1rem;">
                            <input type="number" id="portionCalc" value="1" min="1" max="10" style="width: 80px; padding: 0.5rem; border-radius: 4px; border: 1px solid var(--border);">
                            <button class="btn btn-outline" onclick="calcTotal('${recipe.cost}')">Estimer</button>
                            <div id="totalCost" style="font-weight: bold; padding: 0.5rem; color: var(--secondary);"></div>
                        </div>
                    </div>
                </div>
                
                <h2 style="color: var(--primary); margin-bottom: 1.5rem;">Étapes de préparation</h2>
                <ul style="padding: 0; margin: 0;">
                    ${stepsList}
                </ul>
            </div>
        </div>
    `;
    
    content.innerHTML = html;
}

function calcTotal(costStr) {
    const num = document.getElementById('portionCalc').value;
    const price = parseInt(costStr.replace(/[^0-9]/g, ''));
    if(!isNaN(price)) {
        const total = price * num;
        document.getElementById('totalCost').innerText = 'Total estimé: ' + formatMoney(total);
    }
}
</script>

<?php include 'includes/footer.php'; ?>
