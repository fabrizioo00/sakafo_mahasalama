<?php include 'includes/header.php'; ?>

<!-- Header Education -->
<section style="background-color: var(--primary); color: white; padding: 3rem 0; text-align: center;">
    <div class="container">
        <h1 style="color: white; margin-bottom: 1rem;">Éducation Nutritionnelle</h1>
        <p style="font-size: 1.2rem; max-width: 700px; margin: 0 auto;">Comprendre ce que nos enfants mangent, c'est leur assurer une meilleure croissance et un meilleur avenir. Apprenez les bases de la nutrition locale.</p>
    </div>
</section>

<div class="container" style="padding: 3rem 0;">
    <div id="articlesGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 2.5rem;">
        <div style="text-align: center; grid-column: 1 / -1; color: var(--text-light);">
            Chargement des articles...
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    fetch('api/api.php?action=articles')
        .then(res => res.json())
        .then(data => {
            const grid = document.getElementById('articlesGrid');
            grid.innerHTML = '';
            
            data.forEach(article => {
                // Convert line breaks to HTML breaks for content
                const fmtContent = article.content.replace(/\n\n/g, '</p><p>').replace(/\n/g, '<br>');
                
                const card = `
                    <div class="card" style="display: flex; flex-direction: column; h-height: 100%;">
                        <div style="height: 180px; background-color: var(--secondary); position: relative; display: flex; align-items: center; justify-content: center; color: white;">
                            <span style="font-size: 3rem;">📚</span>
                            <div class="badge badge-yellow" style="position: absolute; top: 15px; left: 15px; background: white;">
                                ${article.category}
                            </div>
                        </div>
                        <div style="padding: 1.5rem; display: flex; flex-direction: column; flex-grow: 1;">
                            <h2 style="color: var(--primary); font-size: 1.4rem; margin-bottom: 0.5rem;">${article.title}</h2>
                            <p style="color: var(--text-dark); font-weight: 600; font-size: 1rem; margin-bottom: 1rem;">${article.summary}</p>
                            
                            <hr style="border: none; border-top: 1px dashed var(--border); margin: 1rem 0;">
                            
                            <div style="color: var(--text-light); font-size: 0.95rem; line-height: 1.6; margin-bottom: 1.5rem;">
                                <p>${fmtContent}</p>
                            </div>
                            
                            <div style="margin-top: auto; padding-top: 1rem;">
                                <button class="btn btn-outline" style="width: 100%; border-color: var(--text-light); color: var(--text-dark);" onclick="alert('Partage via Whatsapp ou SMS (Simulé)')">Partager ces conseils</button>
                            </div>
                        </div>
                    </div>
                `;
                grid.innerHTML += card;
            });
        })
        .catch(err => {
            console.error(err);
            document.getElementById('articlesGrid').innerHTML = '<div style="color: red; padding: 2rem;">Erreur de chargement des articles.</div>';
        });
});
</script>

<?php include 'includes/footer.php'; ?>
