<h1><?= $mode === 'modifier' ? 'Modifier' : 'Ajouter' ?> un produit</h1>
<?php if (!empty($erreurs)): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($erreurs as $erreur): ?><li><?= htmlspecialchars($erreur) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" action="<?= $mode === 'modifier' ? '/admin/produits/'.(int)$produit['id'].'/modifier' : '/admin/produits/ajout' ?>" class="card card-body">
    <div class="form-group"><label>Nom *</label><input class="form-control" name="nom" value="<?= htmlspecialchars($produit['nom'] ?? '') ?>" required></div>
    <div class="form-group"><label>Prix *</label><input class="form-control" name="prix" type="number" step="0.01" min="0.01" value="<?= htmlspecialchars($produit['prix'] ?? '') ?>" required></div>
    <div class="form-group"><label>Description</label><textarea class="form-control" name="description"><?= htmlspecialchars($produit['description'] ?? '') ?></textarea></div>
    <div class="form-group"><label>Note (1 à 5)</label><select class="form-control" name="note"><?php for($i=1;$i<=5;$i++): ?><option value="<?= $i ?>" <?= ((int)($produit['note'] ?? 5) === $i) ? 'selected' : '' ?>><?= $i ?></option><?php endfor; ?></select></div>
    <div class="form-group"><label>Catégorie *</label><select class="form-control" name="categorie_id" required><?php foreach ($categories as $categorie): ?><option value="<?= (int)$categorie['id'] ?>" <?= ((int)($produit['categorie_id'] ?? 0) === (int)$categorie['id']) ? 'selected' : '' ?>><?= htmlspecialchars($categorie['nom']) ?></option><?php endforeach; ?></select></div>
    <div class="form-group"><label>Photo principale</label><input class="form-control-file" type="file" name="photo" accept="image/*"></div>
    <div class="form-group"><label>Photos supplémentaires (2 minimum à l'ajout)</label><input class="form-control-file" type="file" name="photos[]" accept="image/*" multiple></div>
    <button class="btn btn-success">Enregistrer</button> <a class="btn btn-secondary" href="/admin/produits">Annuler</a>
</form>
