<h1>Catégories</h1>
<ul class="categorie-list">
    <?php foreach ($categories as $categorie): ?>
        <li><a href="/categories/<?= $categorie->id ?>"><?= htmlspecialchars($categorie->libelle) ?></a></li>
    <?php endforeach; ?>
</ul>
