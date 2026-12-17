<?php
function e($valeur) {
    return htmlspecialchars((string)$valeur, ENT_QUOTES, 'UTF-8');
}

function page($vue, $donnees = []) {
    $categories = liste_categories();
    extract($donnees);
    ob_start();
    include __DIR__ . '/views/partials/header.php';
    $header = ob_get_clean();

    ob_start();
    include __DIR__ . '/views/partials/footer.php';
    $footer = ob_get_clean();

    ob_start();
    include __DIR__ . '/views/' . $vue . '.php';
    $contenu = ob_get_clean();

    $titre = $donnees['titre'] ?? 'Boutique';
    include __DIR__ . '/views/layout.php';
}
