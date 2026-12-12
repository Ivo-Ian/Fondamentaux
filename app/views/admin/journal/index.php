<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/_helpers.php';

/** @var \flight\template\View $this */
/** @var string $base_url */
/** @var string $csp_nonce */
/** @var array $items */
/** @var array $types */
/** @var int $page */
/** @var int $total */
/** @var int $parPage */
/** @var array $filtres */

$liste = isset($items) && is_array($items) ? $items : [];
$listeTypes = isset($types) && is_array($types) ? $types : [];
$pages = (int) ceil($total / max(1, $parPage));

ob_start();
?>
<a href="<?= app_e($base_url) ?>" class="breadcrumb-home"><span>Accueil</span></a>
<span class="sep">/</span>
<span class="current">Journal</span>
<?php
$breadcrumb = (string) ob_get_clean();
ob_start();
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Administration</p>
        <h1>Journal des actions</h1>
        <p class="page-sub"><?= (int) $total ?> entrée(s). Réservé aux administrateurs.</p>
    </div>
</div>
<section class="card">
    <div class="card-head"><h2>Filtres</h2></div>
    <div class="card-body">
        <form class="inline-form" method="get" action="<?= app_e($base_url) ?>admin/journal">
            <select name="type_action_id">
                <option value="">Toutes les actions</option>
                <?php foreach ($listeTypes as $t): ?>
                    <option value="<?= (int) $t['id'] ?>" <?= (isset($filtres['type_action_id']) && $filtres['type_action_id'] === (int) $t['id']) ? 'selected' : '' ?>>
                        <?= app_e($t['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="entite" value="<?= app_e($filtres['entite'] ?? '') ?>" placeholder="entité">
            <input type="number" name="utilisateur_id" value="<?= app_e((string) ($filtres['utilisateur_id'] ?? '')) ?>" placeholder="utilisateur id">
            <input type="date" name="date_debut" value="<?= app_e($filtres['date_debut'] ?? '') ?>">
            <input type="date" name="date_fin" value="<?= app_e($filtres['date_fin'] ?? '') ?>">
            <button type="submit">Filtrer</button>
        </form>
    </div>
</section>
<section class="card" style="margin-top:16px;">
    <div class="card-head"><h2>Entrées</h2><span class="muted"><?= count($liste) ?> élément(s)</span></div>
    <?php if ($liste === []) : ?>
        <div class="card-body"><div class="empty"><h3>Aucune entrée</h3><p>Aucune action enregistrée.</p></div></div>
    <?php else : ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Date</th><th>Type</th><th>Utilisateur</th><th>Entité</th><th>Détails</th></tr></thead>
                <tbody>
                <?php foreach ($liste as $it): ?>
                    <tr>
                        <td><?= app_e($it['cree_le']) ?></td>
                        <td><?= (int) $it['type_action_id'] ?></td>
                        <td><?= $it['utilisateur_id'] !== null ? (int) $it['utilisateur_id'] : '—' ?></td>
                        <td><?= app_e((string) $it['entite']) ?><?= $it['entite_id'] !== null ? ' #' . (int) $it['entite_id'] : '' ?></td>
                        <td><?= app_e((string) $it['details']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($pages > 1): ?>
            <div class="card-body">
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <a href="<?= app_e($base_url) ?>admin/journal?page=<?= $i ?>"><?= $i ?></a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>
<?php
$body = (string) ob_get_clean();
$this->render('layout', ['title' => 'Journal · Papeterie', 'page' => 'journal', 'breadcrumb' => $breadcrumb, 'body' => $body, 'scripts' => '']);
