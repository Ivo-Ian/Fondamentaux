<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/_helpers.php';

/** @var \flight\template\View $this */
/** @var string $base_url */
/** @var string $csrf_token */
/** @var array{id:int,nom:string,prenom:?string,email:?string,telephone:?string,adresse:?string,cree_par:int|null,cree_le:string,supprime_le:?string} $client */
/** @var int $nb_commandes */

ob_start();
?>
<a href="<?= app_e($base_url) ?>" class="breadcrumb-home"><span>Accueil</span></a>
<span class="sep">/</span>
<a href="<?= app_e($base_url) ?>clients">Clients</a>
<span class="sep">/</span>
<span class="current"><?= app_e($client['nom']) ?></span>
<?php
$breadcrumb = (string) ob_get_clean();
ob_start();
?>
<div class="page-head">
    <div><p class="eyebrow">Fiche client</p><h1><?= app_e($client['nom']) ?> <?= app_e($client['prenom'] ?? '') ?></h1></div>
    <div class="page-actions">
        <a class="btn btn-secondary" href="<?= app_e($base_url) ?>clients/<?= app_e((string) $client['id']) ?>/modifier">Modifier</a>
        <a class="btn btn-secondary" href="<?= app_e($base_url) ?>clients">Retour</a>
    </div>
</div>
<section class="card">
    <div class="card-body">
        <dl class="info-list">
            <dt>Nom</dt><dd><?= app_e($client['nom']) ?></dd>
            <dt>Prénom</dt><dd><?= app_e($client['prenom'] ?? '—') ?></dd>
            <dt>E-mail</dt><dd><?= app_e($client['email'] ?? '—') ?></dd>
            <dt>Téléphone</dt><dd><?= app_e($client['telephone'] ?? '—') ?></dd>
            <dt>Adresse</dt><dd><?= app_e($client['adresse'] ?? '—') ?></dd>
            <dt>Commandes</dt><dd><?= app_e((string) $nb_commandes) ?></dd>
            <dt>Créé le</dt><dd><?= app_e($client['cree_le']) ?></dd>
        </dl>
    </div>
</section>
<?php
$body = (string) ob_get_clean();
$this->render('layout', ['title' => 'Client · Papeterie', 'page' => 'clients', 'breadcrumb' => $breadcrumb, 'body' => $body, 'scripts' => '']);
