<h1>Jetons d'authentification (service SOAP)</h1>

<?php if ($nouveauJeton): ?>
    <p class="success">Nouveau jeton généré (copiez-le, il ne sera plus affiché en clair) :<br>
        <code><?= htmlspecialchars($nouveauJeton) ?></code>
    </p>
<?php endif; ?>

<form method="post" action="/admin/tokens/generate">
    <label>Description
        <input type="text" name="description" placeholder="ex: poste admin bureau">
    </label>
    <button type="submit">Générer un jeton</button>
</form>

<table>
    <thead><tr><th>Description</th><th>Créé le</th><th>Actif</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($tokens as $token): ?>
        <tr>
            <td><?= htmlspecialchars($token['description'] ?? '') ?></td>
            <td><?= htmlspecialchars($token['dateCreation']) ?></td>
            <td><?= $token['actif'] ? 'Oui' : 'Non' ?></td>
            <td>
                <?php if ($token['actif']): ?>
                    <form method="post" action="/admin/tokens/<?= $token['id'] ?>/revoke" style="display:inline">
                        <button type="submit" onclick="return confirm('Révoquer ce jeton ?')">Révoquer</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
