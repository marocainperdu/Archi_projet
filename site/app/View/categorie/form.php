<h1><?= $categorie ? 'Modifier' : 'Nouvelle' ?> catégorie</h1>

<form method="post" action="/admin/categories/save">
    <?php if ($categorie): ?>
        <input type="hidden" name="id" value="<?= $categorie->id ?>">
    <?php endif; ?>

    <label>Libellé
        <input type="text" name="libelle" required maxlength="20" value="<?= htmlspecialchars($categorie->libelle ?? '') ?>">
    </label>

    <button type="submit">Enregistrer</button>
</form>
