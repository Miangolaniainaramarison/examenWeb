<div class="page-heading" id="top"><div class="container"><div class="inner-content"><h2>Fiche produit</h2></div></div></div>
<section class="section" id="product"><div class="container"><div class="row">
    <div class="col-lg-8"><div class="left-images">
        <?php $photos = $photos ?: [['fichier' => $produit['photo']]]; foreach ($photos as $photo): ?>
            <?php $source = strpos($photo['fichier'], 'http') === 0 ? $photo['fichier'] : (is_file(dirname(__DIR__, 2) . '/public/uploads/' . $photo['fichier']) ? '/uploads/' . $photo['fichier'] : (strpos($photo['fichier'], '/') === 0 ? $photo['fichier'] : '/assets/images/' . $photo['fichier'])); ?>
            <img src="<?= htmlspecialchars($source) ?>" alt="<?= htmlspecialchars($produit['nom']) ?>">
        <?php endforeach; ?>
    </div></div>
    <div class="col-lg-4"><div class="right-content"><h4><?= htmlspecialchars($produit['nom']) ?></h4><span class="price" id="unit-price" data-price="<?= htmlspecialchars($produit['prix']) ?>">$<?= number_format($produit['prix'], 2) ?></span>
        <ul class="stars"><?php for ($i = 0; $i < max(0, min(5, (int) $produit['note'])); $i++): ?><li><i class="fa fa-star"></i></li><?php endfor; ?></ul>
        <span><?= htmlspecialchars($produit['description']) ?></span>
        <div class="quantity-content"><div class="quantity buttons_added"><input type="button" value="-" class="minus"><input type="number" id="qty" min="1" value="1"><input type="button" value="+" class="plus"></div></div>
        <div class="total"><h4 id="total">Total: $<?= number_format($produit['prix'], 2) ?></h4></div>
    </div></div>
</div></div></section>
<script>
(function(){var q=document.getElementById('qty'),total=document.getElementById('total'),price=parseFloat(document.getElementById('unit-price').dataset.price||0);function u(){total.textContent='Total: $'+(price*(parseInt(q.value)||1)).toFixed(2)}document.querySelector('.minus').onclick=function(){q.value=Math.max(1,(parseInt(q.value)||1)-1);u()};document.querySelector('.plus').onclick=function(){q.value=(parseInt(q.value)||1)+1;u()};q.oninput=u;}());
</script>
