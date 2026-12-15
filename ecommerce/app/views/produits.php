<h1><?= htmlspecialchars($titre ?? 'Produits') ?></h1>

<?php if (empty($produits)): ?>
    <p>Aucun produit trouve dans cette categorie.</p>
<?php else: ?>
    <ul>
        <?php foreach ($produits as $prod): ?>
            <li>
                <strong><?= htmlspecialchars($prod['nom']) ?></strong>
                 <?= htmlspecialchars($prod['categorie_nom']) ?>
                 <?= number_format((float) $prod['prix'], 2, ',', ' ') ?> €
                <?php if (!empty($prod['description'])): ?>
                    <p><?= htmlspecialchars($prod['description']) ?></p>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>