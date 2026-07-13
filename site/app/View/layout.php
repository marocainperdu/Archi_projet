<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MGLSI News</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="/">MGLSI News</a>
    <nav>
        <a href="/">Accueil</a>
        <a href="/categories">Catégories</a>
        <?php if ($session['authenticated']): ?>
            <a href="/admin/articles">Gérer les articles</a>
            <a href="/admin/categories">Gérer les catégories</a>
            <?php if ($session['role'] === 'ADMINISTRATEUR'): ?>
                <a href="/admin/utilisateurs">Utilisateurs</a>
                <a href="/admin/tokens">Jetons</a>
            <?php endif; ?>
            <span class="user">Connecté : <?= htmlspecialchars($session['login']) ?> (<?= htmlspecialchars($session['role']) ?>)</span>
            <a href="/logout">Déconnexion</a>
        <?php else: ?>
            <a href="/login">Connexion</a>
        <?php endif; ?>
    </nav>
</header>
<main>
    <?php require $contentFile; ?>
</main>
</body>
</html>
