<h1>Gestion des articles</h1>
<a class="button" href="/admin/articles/new">+ Nouvel article</a>

<table>
    <thead>
        <tr><th>Titre</th><th>Catégorie</th><th>Modifié le</th><th></th></tr>
    </thead>
    <tbody>
    <?php foreach ($articles as $article): ?>
        <tr>
            <td><?= htmlspecialchars($article->titre) ?></td>
            <td><?= htmlspecialchars($article->categorieLibelle) ?></td>
            <td><?= htmlspecialchars($article->dateModification) ?></td>
            <td>
                <a href="/admin/articles/<?= $article->id ?>/edit">Modifier</a>
                <form method="post" action="/admin/articles/<?= $article->id ?>/delete" style="display:inline">
                    <button type="submit" onclick="return confirm('Supprimer cet article ?')">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
