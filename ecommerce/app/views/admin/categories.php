<h1>Catégories</h1>
<?php if (!empty($message)): ?><div class="alert alert-<?= htmlspecialchars($messageType ?? 'info') ?>"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<form method="post" action="/admin/categories/ajout" class="form-inline mb-3"><input class="form-control mr-2" name="nom" placeholder="Nouvelle catégorie" required><button class="btn btn-success">Ajouter</button></form>
<table class="table table-striped table-bordered bg-white"><thead><tr><th>ID</th><th>Nom</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($categories as $categorie): ?><tr><td><?= (int)$categorie['id'] ?></td><td><form method="post" action="/admin/categories/<?= (int)$categorie['id'] ?>/modifier" class="form-inline"><input class="form-control mr-2" name="nom" value="<?= htmlspecialchars($categorie['nom']) ?>" required><button class="btn btn-primary btn-sm">Modifier</button></form></td><td><form method="post" action="/admin/categories/<?= (int)$categorie['id'] ?>/supprimer" onsubmit="return confirm('Supprimer cette catégorie ?')"><button class="btn btn-danger btn-sm">Supprimer</button></form></td></tr><?php endforeach; ?>
</tbody></table>
