<?php include 'includes/header.php'; ?>

<div class="container" style="display: flex; justify-content: center; align-items: center; min-height: 80vh; padding: 3rem 0;">
    
    <div class="card" style="width: 100%; max-width: 450px; padding: 2.5rem;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <div style="width: 60px; height: 60px; background: #e8f5e9; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 1.5rem; color: var(--primary); margin-bottom: 1rem;">
                👤
            </div>
            <h1 style="color: var(--primary); font-size: 1.8rem; margin: 0;">Connexion</h1>
            <p style="color: var(--text-light); margin-top: 0.5rem;">Retrouvez vos recettes et votre journal.</p>
        </div>

        <form onsubmit="event.preventDefault(); window.location.href='index.php';">
            
            <!-- Type Toggle -->
            <div style="display: flex; margin-bottom: 1.5rem; background: #f5f5f5; border-radius: var(--radius-pill); overflow: hidden;">
                <button type="button" style="flex: 1; padding: 0.75rem; border: none; background: white; font-weight: 600; color: var(--primary); cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-radius: var(--radius-pill);">Téléphone Mobile</button>
                <button type="button" style="flex: 1; padding: 0.75rem; border: none; background: transparent; color: var(--text-light); cursor: pointer;">Email</button>
            </div>

            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9rem;">Numéro de Téléphone</label>
                <div style="display: flex;">
                    <span style="background: #e0e0e0; padding: 0.75rem; border: 1px solid var(--border); border-right: none; border-radius: 4px 0 0 4px; color: var(--text-dark);">+261</span>
                    <input type="tel" placeholder="34 00 000 00" required style="flex: 1; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0 4px 4px 0;">
                </div>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9rem;">Mot de passe (ou code PIN)</label>
                <input type="password" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 4px;">
                <div style="text-align: right; margin-top: 0.5rem;">
                    <a href="#" style="font-size: 0.8rem; color: var(--secondary);">Mot de passe oublié ?</a>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.1rem; justify-content: center;">Se connecter</button>
            
            <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: var(--text-light);">
                Vous n'avez pas de compte ? 
                <a href="#" style="color: var(--primary); font-weight: 600;">S'inscrire gratuitement</a>
            </div>
        </form>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
