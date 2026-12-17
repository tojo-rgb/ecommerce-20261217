<section class="hero conteneur">
<div class="hero-texte">
<span class="surtitre">Boutique en ligne · Mode femme, homme, enfant</span>
<h1>Les détails font <em>toute la différence.</em></h1>
<p>Des pièces choisies une à une, des coupes simples et des matières qui durent. Bienvenue chez Hexashop.</p>
<div class="actions"><a class="bouton" href="/produits">Découvrir la collection</a><a class="lien-souligne" href="#nouveautes">Voir les nouveautés</a></div>
</div>
<div class="hero-images">
<img class="hero-principale" src="/assets/images/left-banner-image.jpg" alt="Collection Hexashop">
<img class="hero-ronde" src="/assets/images/baner-right-image-01.jpg" alt="Accessoires de mode">
<img class="hero-detail" src="/assets/images/explore-image-01.jpg" alt="Détail de collection">
<span class="pastille">Nouvelle collection</span>
</div>
</section>
<div class="bande-categories"><?php foreach ($categories as $categorie): ?><span><?= e($categorie['nom']) ?></span><?php endforeach; ?></div>
<section class="conteneur section">
<div class="section-entete"><h2>Quatre façons<br>de s'habiller.</h2><p>Chaque univers a sa collection, ses coupes et ses nouveautés de la saison.</p></div>
<div class="categories-grille">
<?php foreach ($categories as $categorie): ?>
<a class="categorie-carte" href="/categorie/<?= (int)$categorie['id'] ?>">
<img src="/assets/images/<?= e($categorie['image']) ?>" alt="<?= e($categorie['nom']) ?>">
<span><b><?= e($categorie['nom']) ?></b><small><?= sprintf('%02d',(int)$categorie['id']) ?></small></span>
</a>
<?php endforeach; ?>
</div>
</section>
<section id="nouveautes" class="conteneur section">
<h2 class="grand-titre">Les nouveautés</h2>
<?php foreach ($categories as $categorie): $nouveautes = derniers_produits($categorie['id'], 3); ?>
<div class="bloc-nouveautes">
<div class="section-entete"><div><span class="surtitre"><?= e($categorie['nom']) ?></span><h2><?= e($categorie['nom']) ?>, à découvrir.</h2></div><a class="lien-souligne" href="/categorie/<?= (int)$categorie['id'] ?>">Tout voir →</a></div>
<?php if ($nouveautes): ?><div class="produits-grille accueil-grille"><?php foreach ($nouveautes as $produit): include __DIR__ . '/carte.php'; endforeach; ?></div><?php else: ?><p class="vide">Aucun produit pour le moment.</p><?php endif; ?>
</div>
<?php endforeach; ?>
</section>
<section class="maroquinerie"><div class="conteneur maroquinerie-interieur"><div><span class="surtitre clair">La sélection Hexashop</span><h2>La maroquinerie<br>qui accompagne<br>vos journées.</h2><a class="bouton bouton-clair" href="/produits">Explorer la collection</a></div><img src="/assets/images/explore-image-02.jpg" alt="Sélection maroquinerie"></div></section>
