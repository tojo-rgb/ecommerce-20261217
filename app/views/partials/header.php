<div class="annonce">Livraison offerte dès 100 $ · Nouvelle collection de printemps</div>
<header class="header">
<a class="logo" href="/">Hexashop</a>
<nav class="navigation">
<a href="/">Accueil</a>
<?php foreach ($categories as $categorie): ?>
<a href="/categorie/<?= (int)$categorie['id'] ?>"><?= e($categorie['nom']) ?></a>
<?php endforeach; ?>
<a href="/produits">Produits</a>
<a href="/#contact">Contact</a>
</nav>
<a class="panier" href="/produits">Voir la collection</a>
</header>
