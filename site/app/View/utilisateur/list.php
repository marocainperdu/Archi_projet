<h1>Gestion des utilisateurs</h1>
<a class="button" href="/admin/utilisateurs/new">+ Nouvel utilisateur</a>

<table>
    <thead><tr><th>Nom</th><th>Login</th><th>Rôle</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($utilisateurs as $utilisateur): ?>
        <tr>
            <td><?= htmlspecialchars($utilisateur->prenom . ' ' . $utilisateur->nom) ?></td>
            <td><?= htmlspecialchars($utilisateur->login) ?></td>
            <td><?= htmlspecialchars($utilisateur->role) ?></td>
            <td>
                <a href="/admin/utilisateurs/<?= $utilisateur->id ?>/edit">Modifier</a>
                <form method="post" action="/admin/utilisateurs/<?= $utilisateur->id ?>/delete" style="display:inline">
                    <button type="submit" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
