<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/_helpers.php';

/** @var \flight\template\View $this */
/** @var string $base_url */
/** @var string $csp_nonce */
/** @var string $csrf_token */
/** @var list<array{id:int,nom:string,prenom:?string,email:?string,telephone:?string,supprime_le:string}> $clients */
/** @var list<array{id:int,reference:string,nom:string,categorie_nom:string,prix_unitaire:float,stock:int,supprime_le:string}> $produits */
/** @var list<array{id:int,client_nom:string,client_prenom:?string,statut:string,date_commande:string,total:float,supprime_le:string}> $commandes */
/** @var bool $est_admin */
/** @var string|null $message */
/** @var string|null $erreur */

$listeClients = isset($clients) && is_array($clients) ? $clients : [];
$listeProduits = isset($produits) && is_array($produits) ? $produits : [];
$listeCommandes = isset($commandes) && is_array($commandes) ? $commandes : [];
$estAdmin = isset($est_admin) && $est_admin === true;
$totalSupprimes = count($listeClients) + count($listeProduits) + count($listeCommandes);

ob_start();
?>
<span class="sep">/</span>
<span class="current">Corbeille</span>
<?php
$breadcrumb = (string) ob_get_clean();

ob_start();
?>
<script nonce="<?= app_e($csp_nonce) ?>">
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.js-restore-item').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!window.confirm('Restaurer cet élément ?')) event.preventDefault();
            });
        });
        document.querySelectorAll('.js-hard-delete-item').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!window.confirm('Action irréversible : supprimer définitivement cet élément ?')) event.preventDefault();
            });
        });
    });
</script>
<?php
$scripts = (string) ob_get_clean();
ob_start();
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Suivi</p>
        <h1>Corbeille</h1>
        <p class="page-sub"><?= app_e((string) $totalSupprimes) ?> élément(s) supprimé(s)</p>
    </div>
</div>

<?php if (isset($message) && is_string($message) && $message !== '') : ?>
    <div class="alert alert-success" role="status"><?= app_e($message) ?></div>
<?php endif; ?>
<?php if (isset($erreur) && is_string($erreur) && $erreur !== '') : ?>
    <div class="alert alert-error" role="alert"><?= app_e($erreur) ?></div>
<?php endif; ?>

<?php if ($listeCommandes !== []) : ?>
<section class="card" style="margin-bottom:18px;">
    <div class="card-head"><h2>Commandes supprimées</h2></div>
    <div class="table-wrap"><table><tbody>
    <?php foreach ($listeCommandes as $cmd) : ?>
        <tr>
            <td><?= app_e((string) $cmd['id']) ?></td>
            <td><?= app_e($cmd['client_nom']) ?></td>
            <td><?= app_e($cmd['statut']) ?></td>
            <td>
                <form class="js-restore-item" method="post" action="<?= app_e($base_url) ?>corbeille/commandes/<?= app_e((string) $cmd['id']) ?>/restaurer">
                    <input type="hidden" name="csrf_token" value="<?= app_e($csrf_token) ?>">
                    <button type="submit">Restaurer</button>
                </form>
                <?php if ($estAdmin) : ?>
                <form class="js-hard-delete-item" method="post" action="<?= app_e($base_url) ?>corbeille/commandes/<?= app_e((string) $cmd['id']) ?>/supprimer-definitivement">
                    <input type="hidden" name="csrf_token" value="<?= app_e($csrf_token) ?>">
                    <button type="submit">Supprimer définitivement</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>
<?php endif; ?>

<?php if ($listeProduits !== []) : ?>
<section class="card" style="margin-bottom:18px;"><div class="card-head"><h2>Produits supprimés</h2></div>
<?php foreach ($listeProduits as $prod) : ?>
    <form class="js-restore-item" method="post" action="<?= app_e($base_url) ?>corbeille/produits/<?= app_e((string) $prod['id']) ?>/restaurer">
        <input type="hidden" name="csrf_token" value="<?= app_e($csrf_token) ?>"><button type="submit">Restaurer <?= app_e($prod['nom']) ?></button>
    </form>
    <?php if ($estAdmin) : ?><form class="js-hard-delete-item" method="post" action="<?= app_e($base_url) ?>corbeille/produits/<?= app_e((string) $prod['id']) ?>/supprimer-definitivement"><input type="hidden" name="csrf_token" value="<?= app_e($csrf_token) ?>"><button type="submit">Supprimer définitivement</button></form><?php endif; ?>
<?php endforeach; ?>
</section>
<?php endif; ?>

<?php if ($listeClients !== []) : ?>
<section class="card"><div class="card-head"><h2>Clients supprimés</h2></div>
<?php foreach ($listeClients as $cl) : ?>
    <form class="js-restore-item" method="post" action="<?= app_e($base_url) ?>corbeille/clients/<?= app_e((string) $cl['id']) ?>/restaurer">
        <input type="hidden" name="csrf_token" value="<?= app_e($csrf_token) ?>"><button type="submit">Restaurer <?= app_e($cl['nom']) ?></button>
    </form>
    <?php if ($estAdmin) : ?><form class="js-hard-delete-item" method="post" action="<?= app_e($base_url) ?>corbeille/clients/<?= app_e((string) $cl['id']) ?>/supprimer-definitivement"><input type="hidden" name="csrf_token" value="<?= app_e($csrf_token) ?>"><button type="submit">Supprimer définitivement</button></form><?php endif; ?>
<?php endforeach; ?>
</section>
<?php endif; ?>
<?php
$body = (string) ob_get_clean();

$this->render('layout', [
    'title' => 'Corbeille · Papeterie',
    'page' => 'corbeille',
    'breadcrumb' => $breadcrumb,
    'body' => $body,
    'scripts' => $scripts,
]);
