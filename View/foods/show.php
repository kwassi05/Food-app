<h2>Détail du plat</h2>

<div class="card">
    <p><strong>ID :</strong> <?= htmlspecialchars((string) $food->getId()) ?></p>
    <p><strong>Nom :</strong> <?= htmlspecialchars($food->getNom()) ?></p>
    <p><strong>Catégorie :</strong> <?= htmlspecialchars($food->getCategorie()) ?></p>
    <p><strong>Prix :</strong> <?= htmlspecialchars(number_format($food->getPrix(), 2, ',', ' ')) ?> €</p>
    <p><strong>Description :</strong><br>
        <?= nl2br(htmlspecialchars($food->getDescription() ?? 'Aucune description')) ?>
    </p>

    <?php if ($food->getCreatedAt()): ?>
        <p><strong>Ajouté le :</strong> <?= htmlspecialchars($food->getCreatedAt()->format('d/m/Y H:i')) ?></p>
    <?php endif; ?>

    <p>
        <a href="/foods">← Retour à la liste</a>
    </p>
</div>
