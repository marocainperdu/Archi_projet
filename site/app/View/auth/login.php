<h1>Connexion</h1>

<?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" action="/login">
    <label>Login
        <input type="text" name="login" required autofocus>
    </label>
    <label>Mot de passe
        <input type="password" name="password" required>
    </label>
    <button type="submit">Se connecter</button>
</form>
