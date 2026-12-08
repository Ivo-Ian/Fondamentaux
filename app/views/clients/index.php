<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/_helpers.php';

/** @var \flight\template\View $this */
/** @var string $base_url */
/** @var string $csp_nonce */
/** @var string $csrf_token */
/** @var list<array{id:int,nom:string,prenom:?string,email:?string,telephone:?string,adresse:?string,cree_le:string,nb_commandes:int}> $clients */
/** @var string|null $message */
/** @var string|null $erreur */

$liste = isset($clients) && is_array($clients) ? $clients : [];

ob_start();
?>
<a href="<?= app_e($base_url) ?>" class="breadcrumb-home"><span>Accueil</span></a>
<span class="sep">/</span>
<span class="current">Clients</span>
<?php
$breadcrumb = (string) ob_get_clean();
ob_start();
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Gestion</p>
        <h1>Clients</h1>
        <p class="page-sub"><?= count($liste) ?> client(s) enregistré(s).</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-primary" href="<?= app_e($base_url) ?>clients/creer">Nouveau client</a>
    </div>
</div>
<?php if (is_string($message) && $message !== '') : ?>
    <div class="alert alert-success" role="status" style="margin-bottom:16px;"><div><?= app_e($message) ?></div></div>
<?php endif; ?>
<?php if (is_string($erreur) && $erreur !== '') : ?>
    <div class="alert alert-error" role="alert" style="margin-bottom:16px;"><div><?= app_e($erreur) ?></div></div>
<?php endif; ?>
<section class="card">
    <div class="card-head"><h2>Liste des clients</h2><span class="muted"><?= count($liste) ?> élément(s)</span></div>
    <?php if ($liste === []) : ?>
        <div class="card-body"><div class="empty"><h3>Aucun client</h3><p>Aucun client enregistré.</p></div></div>
    <?php else : ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nom</th><th>Prénom</th><th>E-mail</th><th>Téléphone</th><th class="num">Commandes</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($liste as $c) : ?>
                    <tr>
                        <td><strong><?= app_e($c['nom']) ?></strong></td>
                        <td><?= app_e($c['prenom'] ?? '—') ?></td>
                        <td><?= app_e($c['email'] ?? '—') ?></td>
                        <td><?= app_e($c['telephone'] ?? '—') ?></td>
                        <td class="num"><?= app_e((string) $c['nb_commandes']) ?></td>
                        <td class="row-actions">
                            <a href="<?= app_e($base_url) ?>clients/<?= app_e((string) $c['id']) ?>/modifier">Modifier</a>
                            <form class="inline-form" method="post" action="<?= app_e($base_url) ?>clients/<?= app_e((string) $c['id']) ?>/supprimer" onsubmit="return confirm('Supprimer ce client ?');">
                                <input type="hidden" name="csrf_token" value="<?= app_e($csrf_token) ?>">
                                <button type="submit" class="danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php
$body = (string) ob_get_clean();
$this->render('layout', ['title' => 'Clients · Papeterie', 'page' => 'clients', 'breadcrumb' => $breadcrumb, 'body' => $body, 'scripts' => '']);
