<a class="carte-produit" href="/produit/<?= (int)$produit['id'] ?>">
<img src="/<?= e($produit['photo']) ?>" alt="<?= e($produit['nom']) ?>">
<span class="carte-infos"><span class="nom-produit"><?= e($produit['nom']) ?></span><strong>$<?= number_format((float)$produit['prix'], 2, '.', '') ?></strong></span>
</a>
