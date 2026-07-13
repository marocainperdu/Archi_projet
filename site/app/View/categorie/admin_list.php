<h1>Gestion des catégories</h1>
<a class="button" href="/admin/categories/new">+ Nouvelle catégorie</a>

<table>
    <thead><tr><th>Libellé</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($categories as $categorie): ?>
        <tr>
            <td><?= htmlspecialchars($categorie->libelle) ?></td>
            <td>
                <a href="/admin/categories/<?= $categorie->id ?>/edit">Modifier</a>
                <form method="post" action="/admin/categories/<?= $categorie->id ?>/delete" style="display:inline">
                    <button type="submit" onclick="return confirm('Supprimer cette catégorie ?')">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
