<a href="/categories">« Toutes les catégories</a>
<h1><?= htmlspecialchars($categorie->libelle) ?></h1>

<?php foreach ($articles as $article): ?>
    <article class="article-card">
        <h2><a href="/articles/<?= $article->id ?>"><?= htmlspecialchars($article->titre) ?></a></h2>
        <p class="meta"><?= htmlspecialchars($article->dateCreation) ?></p>
        <p><?= htmlspecialchars($article->excerpt()) ?></p>
    </article>
<?php endforeach; ?>

<?php if (empty($articles)): ?>
    <p>Aucun article dans cette catégorie.</p>
<?php endif; ?>

<nav class="pagination">
    <?php if ($page > 1): ?>
        <a href="/categories/<?= $categorie->id ?>?page=<?= $page - 1 ?>">« précédent</a>
    <?php endif; ?>
    <span>Page <?= $page ?> / <?= $totalPages ?></span>
    <?php if ($page < $totalPages): ?>
        <a href="/categories/<?= $categorie->id ?>?page=<?= $page + 1 ?>">suivant »</a>
    <?php endif; ?>
</nav>
