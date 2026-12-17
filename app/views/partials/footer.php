<footer id="contact" class="footer">
<div class="footer-grid">
<div><a class="logo footer-logo" href="/">Hexashop</a><p>Des pièces choisies une à une, des coupes simples et des matières qui durent.</p></div>
<div><h3>Boutique</h3><?php foreach ($categories as $categorie): ?><a href="/categorie/<?= (int)$categorie['id'] ?>"><?= e($categorie['nom']) ?></a><?php endforeach; ?><a href="/produits">Tous les produits</a></div>
<div><h3>Nous contacter</h3><p>Bienvenue chez Hexashop.</p><a href="mailto:contact@hexashop.local">contact@hexashop.local</a></div>
</div>
<div class="copyright">© Hexashop - TD E-commerce FlightPHP</div>
</footer>
