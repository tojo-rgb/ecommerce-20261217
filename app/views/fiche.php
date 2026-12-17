<section class="conteneur fiche-page">
<div class="fil-ariane"><a href="/">Accueil</a> / <a href="/produits">Produits</a> / <strong><?= e($produit['nom']) ?></strong></div>
<div class="fiche-grille">
<div class="fiche-photo"><img src="/<?= e($produit['photo']) ?>" alt="<?= e($produit['nom']) ?>"></div>
<div class="fiche-details">
<a class="surtitre" href="/categorie/<?= (int)$produit['categorie_id'] ?>"><?= e($produit['categorie_nom']) ?></a>
<h1><?= e($produit['nom']) ?></h1>
<div class="prix-fiche">$<?= number_format((float)$produit['prix'], 2, '.', '') ?></div>
<p><?= e($produit['description']) ?></p>
<div class="achat">
<div class="quantite-ligne"><b>Quantité</b><div class="quantite"><button type="button" id="dec">−</button><span id="qty">1</span><button type="button" id="inc">+</button></div></div>
<div class="total-ligne"><span>Total</span><b id="total">$<?= number_format((float)$produit['prix'], 2, '.', '') ?></b></div>
<button class="bouton ajouter" type="button" onclick="alert('La fonction panier sera développée dans la partie 2.')">Ajouter au panier</button>
</div>
</div>
</div>
</section>
<section class="conteneur section similaires">
<div class="section-entete"><h2>Vous aimerez <em>aussi.</em></h2><a class="lien-souligne" href="/produits">Tous les produits</a></div>
<div class="produits-grille"><?php foreach ($autres as $produit): include __DIR__ . '/carte.php'; endforeach; ?></div>
</section>
<script>
const prix = <?= (float)$produit['prix'] ?>;
let quantite = 1;
const afficherTotal = () => {
    document.getElementById('qty').textContent = quantite;
    document.getElementById('total').textContent = '$' + (prix * quantite).toFixed(2);
};
document.getElementById('dec').addEventListener('click', () => { if (quantite > 1) quantite--; afficherTotal(); });
document.getElementById('inc').addEventListener('click', () => { quantite++; afficherTotal(); });
</script>
