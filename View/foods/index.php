<h2>Liste des plats</h2>

<?php if (empty($foods)): ?>
    <p>Aucun plat trouvé.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($foods as $food): ?>
                <tr>
                    <td><?= htmlspecialchars((string) $food->getId()) ?></td>
                    <td><?= htmlspecialchars($food->getNom()) ?></td>
                    <td><?= htmlspecialchars($food->getCategorie()) ?></td>
                    <td><?= htmlspecialchars(number_format($food->getPrix(), 2, ',', ' ')) ?> €</td>
                    <td class="actions">
                        <a href="/foods/<?= urlencode((string) $food->getId()) ?>">Voir</a>
                        <a href="/foods/<?= urlencode((string) $food->getId()) ?>/delete"
                           onclick="return confirm('Supprimer ce plat ?')">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
