<h1><?= $article ? 'Modifier' : 'Nouvel' ?> article</h1>

<form method="post" action="/admin/articles/save">
    <?php if ($article): ?>
        <input type="hidden" name="id" value="<?= $article->id ?>">
    <?php endif; ?>

    <label>Titre
        <input type="text" name="titre" required value="<?= htmlspecialchars($article->titre ?? '') ?>">
    </label>

    <label>Catégorie
        <select name="categorie" required>
            <?php foreach ($categories as $categorie): ?>
                <option value="<?= $categorie->id ?>" <?= ($article && $article->categorieId === $categorie->id) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($categorie->libelle) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Contenu
        <textarea name="contenu" rows="10" required><?= htmlspecialchars($article->contenu ?? '') ?></textarea>
    </label>

    <button type="submit">Enregistrer</button>
</form>
