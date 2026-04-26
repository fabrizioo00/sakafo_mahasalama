</main>

<style>
/* Footer CSS (inline for component scope or can be moved to styles.css) */
.site-footer {
    background-color: var(--primary);
    color: white;
    padding: 3rem 0 1rem;
    margin-top: 4rem;
}
.footer-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
    margin-bottom: 2rem;
}
.footer-title {
    font-size: 1.2rem;
    margin-bottom: 1rem;
    color: var(--accent);
}
.footer-links li {
    margin-bottom: 0.5rem;
}
.footer-links a {
    color: rgba(255,255,255,0.8);
    transition: color 0.3s;
}
.footer-links a:hover {
    color: white;
}
.footer-bottom {
    text-align: center;
    padding-top: 2rem;
    border-top: 1px solid rgba(255,255,255,0.1);
    color: rgba(255,255,255,0.6);
    font-size: 0.9rem;
}
</style>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h3 class="footer-title">Sakafo Mahasalama</h3>
                <p style="color: rgba(255,255,255,0.8);">Recettes locales enrichies pour lutter contre la malnutrition à Madagascar. Simple, local et bon marché.</p>
            </div>
            <div>
                <h3 class="footer-title">Navigation</h3>
                <ul class="footer-links">
                    <li><a href="recettes.php">Toutes les recettes</a></li>
                    <li><a href="education.php">Conseils Nutrition</a></li>
                    <li><a href="suivi.php">Journal de l'enfant</a></li>
                    <li><a href="communaute.php">Communauté</a></li>
                </ul>
            </div>
            <div>
                <h3 class="footer-title">Partenaires (Exemple)</h3>
                <ul class="footer-links">
                    <li><a href="#">Ministère de la Santé (ONN)</a></li>
                    <li><a href="#">UNICEF Madagascar</a></li>
                    <li><a href="#">Koba Aina (TAF)</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Sakafo Mahasalama Prototype. Créé pour impact social.</p>
        </div>
    </div>
</footer>

<script>
    // Register Service Worker
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js').then(registration => {
                console.log('SW registered: ', registration.scope);
            }).catch(registrationError => {
                console.log('SW registration failed: ', registrationError);
            });
        });
    }
</script>

</body>
</html>
