
<?php foreach ($categories ?? [] as $cat): ?>
    <a href="/produits?categorie=<?= urlencode($cat['slug']) ?>">
        <?= htmlspecialchars($cat['nom']) ?>
    </a>
<?php endforeach; ?>