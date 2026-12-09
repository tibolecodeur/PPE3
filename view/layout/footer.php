        </div>
    </main>
</div>
<script>
// Menu mobile : ouvre / ferme la barre latérale
(function () {
    var bouton = document.querySelector('.menu-toggle');
    var menu = document.getElementById('menu');
    if (!bouton || !menu) return;
    bouton.addEventListener('click', function () {
        var ouvert = menu.classList.toggle('open');
        bouton.setAttribute('aria-expanded', ouvert);
        bouton.setAttribute('aria-label', ouvert ? 'Fermer le menu' : 'Ouvrir le menu');
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && menu.classList.contains('open')) { bouton.click(); bouton.focus(); }
    });
})();
</script>
</body>
</html>
