<?php include 'includes/header.php'; ?>

<section style="background-color: #E8F5E9; padding: 2rem 0; border-bottom: 1px solid var(--border);">
    <div class="container text-center">
        <h1 style="color: var(--primary); margin-bottom: 0.5rem;">Carnet de Suivi des Repas</h1>
        <p style="color: var(--text-dark);">Enregistrez ce que votre enfant mange chaque jour pour détecter d'éventuelles carences.</p>
    </div>
</section>

<div class="container" style="padding: 3rem 0; display: flex; flex-wrap: wrap; gap: 3rem;">
    <!-- Formulaire d'ajout -->
    <div style="flex: 1; min-width: 300px;">
        <div class="card" style="padding: 2rem;">
            <h2 style="color: var(--primary); font-size: 1.5rem; margin-bottom: 1.5rem;">Ajouter un repas</h2>
            <form id="formSuivi">
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Date</label>
                    <input type="date" id="mealDate" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-sm);">
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">L'enfant a-t-il mangé :</label>
                    
                    <label style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem; padding: 0.5rem; background: #f9f9f9; border-radius: 4px;">
                        <input type="checkbox" id="checkProteines" style="width: 20px; height: 20px;">
                        <span>Protéines (Viande, poisson, arachide, niébé)</span>
                    </label>
                    
                    <label style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem; padding: 0.5rem; background: #f9f9f9; border-radius: 4px;">
                        <input type="checkbox" id="checkLegumes" style="width: 20px; height: 20px;">
                        <span>Légumes/Vitamines (Brèdes, carottes, patate douce orange)</span>
                    </label>
                    
                    <label style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem; padding: 0.5rem; background: #f9f9f9; border-radius: 4px;">
                        <input type="checkbox" id="checkEnergie" style="width: 20px; height: 20px;">
                        <span>Énergie (Riz, manioc, maïs, huile)</span>
                    </label>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Notes additionnelles</label>
                    <textarea id="mealNotes" placeholder="Ex: A mangé la moitié du bol..." style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: var(--radius-sm); min-height: 80px;"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Enregistrer ce repas</button>
            </form>
        </div>
    </div>
    
    <!-- Historique / Calendrier -->
    <div style="flex: 1.5; min-width: 350px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="color: var(--primary); font-size: 1.5rem; margin: 0;">Historique Récent</h2>
            <button class="btn btn-outline" style="padding: 0.4rem 1rem;" id="btnEffacer">Effacer tout</button>
        </div>
        
        <div id="journalList" style="display: flex; flex-direction: column; gap: 1rem;">
            <!-- Rendu via JS -->
            <div style="text-align: center; color: var(--text-light); padding: 3rem; background: #f9f9f9; border-radius: var(--radius-md);">
                Aucun repas enregistré pour le moment.
            </div>
        </div>
        
        <div class="card" style="margin-top: 2rem; padding: 1.5rem; background: #FFF8E1; border-left: 5px solid #FFC107;">
            <h3 style="margin-top: 0; color: #F57F17;">Alerte Nutritionnelle Automatique</h3>
            <p id="nutritionAlert" style="margin: 0;">
                Enregistrez quelques repas pour obtenir une analyse. Si l'enfant manque de protéines 3 jours de suite, une alerte apparaîtra ici.
            </p>
        </div>
    </div>
</div>

<script src="js/suivi.js"></script>

<?php include 'includes/footer.php'; ?>
