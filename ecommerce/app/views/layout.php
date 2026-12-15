<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($titre ?? 'Boutique') ?></title>
</head>
<body>
    <?= $header ?? '' ?>
    <main><br>
        <?= $contenu ?? '' ?><br>
    </main>
    <?= $footer ?? '' ?><br>
</body>
</html>