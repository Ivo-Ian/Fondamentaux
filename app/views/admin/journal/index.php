<?php
/** @var array $items */
/** @var array $types */
/** @var int $page */
/** @var int $total */
/** @var int $parPage */
/** @var array $filtres */
?>
<h1>Journal des actions</h1>
<form method="get" action="/admin/journal">
    <select name="type_action_id">
        <option value="">Tous</option>
        <?php foreach ($types as $t): ?>
            <option value="<?= (int)$t['id'] ?>" <?= (isset($filtres['type_action_id']) && $filtres['type_action_id'] === (int)$t['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($t['libelle']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <input type="text" name="entite" value="<?= htmlspecialchars($filtres['entite'] ?? '') ?>" placeholder="entité">
    <button type="submit">Filtrer</button>
</form>
<table>
    <thead><tr><th>Date</th><th>Utilisateur</th><th>Type</th><th>Entité</th><th>Détails</th></tr></thead>
    <tbody>
    <?php foreach ($items as $it): ?>
        <tr>
            <td><?= htmlspecialchars($it['cree_le']) ?></td>
            <td><?= $it['utilisateur_id'] !== null ? (int)$it['utilisateur_id'] : '' ?></td>
            <td><?= (int)$it['type_action_id'] ?></td>
            <td><?= htmlspecialchars((string)$it['entite']) ?><?= $it['entite_id'] !== null ? ' #' . (int)$it['entite_id'] : '' ?></td>
            <td><?= htmlspecialchars((string)$it['details']) ?></td>
        </tr>
    <?php endforeach; ?>
</tbody>
</table>
<?php
$pages = (int) ceil($total / $parPage);
for ($i = 1; $i <= $pages; $i++):
?>
    <a href="/admin/journal?page=<?= $i ?>"><?= $i ?></a>
<?php endfor; ?>
