<section class="conteneur page-produits">
<div class="fil-ariane"><a href="/">Accueil</a> / <strong><?= e($titre) ?></strong></div>
<div class="section-entete"><h1 class="titre-page"><?= e($titre) ?></h1><p>Découvrez l'ensemble de nos pièces pour femmes, hommes et enfants.</p></div>
<nav class="filtres"><a class="<?= $active === null ? 'actif' : '' ?>" href="/produits">Tout</a><?php foreach ($categories as $categorie): ?><a class="<?= $active === (int)$categorie['id'] ? 'actif' : '' ?>" href="/categorie/<?= (int)$categorie['id'] ?>"><?= e($categorie['nom']) ?></a><?php endforeach; ?></nav>
<?php if ($produits): ?><div class="produits-grille"><?php foreach ($produits as $produit): include __DIR__ . '/carte.php'; endforeach; ?></div><?php else: ?><p class="vide">Aucun produit pour le moment.</p><?php endif; ?>
</section>
