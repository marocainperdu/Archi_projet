<a href="/">« Retour à l'accueil</a>
<h1><?= htmlspecialchars($article->titre) ?></h1>
<p class="meta">
    Catégorie : <a href="/categories/<?= $article->categorieId ?>"><?= htmlspecialchars($article->categorieLibelle) ?></a>
    — Publié le <?= htmlspecialchars($article->dateCreation) ?>
</p>
<div class="content"><?= nl2br(htmlspecialchars($article->contenu)) ?></div>
