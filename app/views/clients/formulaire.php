<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/_helpers.php';

/** @var \flight\template\View $this */
/** @var string $base_url */
/** @var string $csrf_token */
/** @var string $mode */
/** @var int|null $client_id */
/** @var array<string,string> $erreurs */
/** @var array<string,string> $valeurs */

$mode = $mode ?? 'creation';
$erreurs = is_array($erreurs ?? null) ? $erreurs : [];
$valeurs = is_array($valeurs ?? null) ? $valeurs : [];

ob_start();
?>
<a href="<?= app_e($base_url) ?>" class="breadcrumb-home"><span>Accueil</span></a>
<span class="sep">/</span>
<a href="<?= app_e($base_url) ?>clients">Clients</a>
<span class="sep">/</span>
<span class="current"><?= $mode === 'creation' ? 'Nouveau client' : 'Modifier' ?></span>
<?php
$breadcrumb = (string) ob_get_clean();
ob_start();
?>
<div class="page-head"><div><h1><?= $mode === 'creation' ? 'Nouveau client' : 'Modifier le client' ?></h1></div></div>
<form class="form" method="post" action="<?= $mode === 'creation' ? app_e($base_url) . 'clients/creer' : app_e($base_url) . 'clients/' . app_e((string) $client_id) . '/modifier' ?>">
    <input type="hidden" name="csrf_token" value="<?= app_e($csrf_token) ?>">
    <div class="form-grid">
        <div class="field <?= isset($erreurs['nom']) ? 'has-error' : '' ?>">
            <label>Nom <span class="req">*</span></label>
            <input name="nom" value="<?= app_e($valeurs['nom'] ?? '') ?>">
            <?php if (isset($erreurs['nom'])) : ?><div class="error"><?= app_e($erreurs['nom']) ?></div><?php endif; ?>
        </div>
        <div class="field <?= isset($erreurs['prenom']) ? 'has-error' : '' ?>">
            <label>Prénom</label>
            <input name="prenom" value="<?= app_e($valeurs['prenom'] ?? '') ?>">
            <?php if (isset($erreurs['prenom'])) : ?><div class="error"><?= app_e($erreurs['prenom']) ?></div><?php endif; ?>
        </div>
        <div class="field <?= isset($erreurs['email']) ? 'has-error' : '' ?>">
            <label>E-mail</label>
            <input name="email" type="email" value="<?= app_e($valeurs['email'] ?? '') ?>">
            <?php if (isset($erreurs['email'])) : ?><div class="error"><?= app_e($erreurs['email']) ?></div><?php endif; ?>
        </div>
        <div class="field <?= isset($erreurs['telephone']) ? 'has-error' : '' ?>">
            <label>Téléphone</label>
            <input name="telephone" value="<?= app_e($valeurs['telephone'] ?? '') ?>">
            <?php if (isset($erreurs['telephone'])) : ?><div class="error"><?= app_e($erreurs['telephone']) ?></div><?php endif; ?>
        </div>
        <div class="field field-full <?= isset($erreurs['adresse']) ? 'has-error' : '' ?>">
            <label>Adresse</label>
            <textarea name="adresse"><?= app_e($valeurs['adresse'] ?? '') ?></textarea>
            <?php if (isset($erreurs['adresse'])) : ?><div class="error"><?= app_e($erreurs['adresse']) ?></div><?php endif; ?>
        </div>
    </div>
    <div class="form-actions">
        <a class="btn btn-secondary" href="<?= app_e($base_url) ?>clients">Annuler</a>
        <button class="btn btn-primary" type="submit">Enregistrer</button>
    </div>
</form>
<?php
$body = (string) ob_get_clean();
$this->render('layout', ['title' => 'Client · Papeterie', 'page' => 'clients', 'breadcrumb' => $breadcrumb, 'body' => $body, 'scripts' => '']);
