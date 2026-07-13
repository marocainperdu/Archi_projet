<h1><?= $utilisateur ? 'Modifier' : 'Nouvel' ?> utilisateur</h1>

<form method="post" action="/admin/utilisateurs/save">
    <?php if ($utilisateur): ?>
        <input type="hidden" name="id" value="<?= $utilisateur->id ?>">
    <?php endif; ?>

    <label>Nom
        <input type="text" name="nom" required value="<?= htmlspecialchars($utilisateur->nom ?? '') ?>">
    </label>
    <label>Prénom
        <input type="text" name="prenom" required value="<?= htmlspecialchars($utilisateur->prenom ?? '') ?>">
    </label>
    <label>Login
        <input type="text" name="login" required value="<?= htmlspecialchars($utilisateur->login ?? '') ?>">
    </label>
    <label>Mot de passe <?= $utilisateur ? '(laisser vide pour ne pas changer)' : '' ?>
        <input type="password" name="password" <?= $utilisateur ? '' : 'required' ?>>
    </label>
    <label>Rôle
        <select name="role">
            <option value="EDITEUR" <?= (!$utilisateur || $utilisateur->role === 'EDITEUR') ? 'selected' : '' ?>>Éditeur</option>
            <option value="ADMINISTRATEUR" <?= ($utilisateur && $utilisateur->role === 'ADMINISTRATEUR') ? 'selected' : '' ?>>Administrateur</option>
        </select>
    </label>

    <button type="submit">Enregistrer</button>
</form>
