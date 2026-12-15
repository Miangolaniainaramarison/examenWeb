<div class="page-heading" id="top"><div class="container"><div class="inner-content"><h2><?= htmlspecialchars($categorie['nom']) ?></h2><span>Découvrez notre sélection</span></div></div></div>
<section class="section" id="products"><div class="container"><div class="row">
<?php foreach ($produits as $produit): ?>
    <div class="col-lg-4"><div class="item"><div class="thumb">
        <div class="hover-content"><ul><li><a href="/produit/<?= (int) $produit['id'] ?>"><i class="fa fa-eye"></i></a></li></ul></div>
        <?php $fichierProduit = $produit['photo']; $sourceProduit = strpos($fichierProduit, 'http') === 0 ? $fichierProduit : (is_file(dirname(__DIR__, 2) . '/public/uploads/' . $fichierProduit) ? '/uploads/' . $fichierProduit : '/assets/images/' . $fichierProduit); ?>
        <a href="/produit/<?= (int) $produit['id'] ?>"><img src="<?= htmlspecialchars($sourceProduit) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>"></a>
    </div><div class="down-content"><h4><?= htmlspecialchars($produit['nom']) ?></h4><span>$<?= number_format($produit['prix'], 2) ?></span><ul class="stars">
        <?php for ($i = 0; $i < max(0, min(5, (int) $produit['note'])); $i++): ?><li><i class="fa fa-star"></i></li><?php endfor; ?>
    </ul></div></div></div>
<?php endforeach; ?>
</div></div></section>
