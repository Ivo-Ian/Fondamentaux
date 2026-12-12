<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/_helpers.php';

/** @var \flight\template\View $this */
/** @var string $base_url */
/** @var string $csp_nonce */
/** @var string $csrf_token */
/** @var list<array{id:int,nom:string,email:string,role_id:int,role:string,est_actif:int,cree_le:string}> $utilisateurs */
/** @var list<array{id:int,libelle:string}> $roles */
/** @var int|null $utilisateur_id_actuel */
/** @var string|null $message */
/** @var string|null $erreur */

$liste = isset($utilisateurs) && is_array($utilisateurs) ? $utilisateurs : [];
$listeRoles = isset($roles) && is_array($roles) ? $roles : [];
$idActuel = isset($utilisateur_id_actuel) && is_int($utilisateur_id_actuel) ? $utilisateur_id_actuel : null;

ob_start();
?>
<a href="<?= app_e($base_url) ?>" class="breadcrumb-home"><span>Accueil</span></a>
<span class="sep">/</span>
<span class="current">Utilisateurs</span>
<?php
$breadcrumb = (string) ob_get_clean();
ob_start();
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Administration</p>
        <h1>Utilisateurs et rôles</h1>
        <p class="page-sub"><?= count($liste) ?> compte(s). Réservé aux administrateurs.</p>
    </div>
</div>
<?php if (is_string($message) && $message !== '') : ?>
    <div class="alert alert-success" role="status" style="margin-bottom:16px;"><div><?= app_e($message) ?></div></div>
<?php endif; ?>
<?php if (is_string($erreur) && $erreur !== '') : ?>
    <div class="alert alert-error" role="alert" style="margin-bottom:16px;"><div><?= app_e($erreur) ?></div></div>
<?php endif; ?>
<section class="card">
    <div class="card-head"><h2>Comptes</h2><span class="muted"><?= count($liste) ?> élément(s)</span></div>
    <?php if ($liste === []) : ?>
        <div class="card-body"><div class="empty"><h3>Aucun utilisateur</h3><p>Aucun compte enregistré.</p></div></div>
    <?php else : ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nom</th><th>E-mail</th><th>Rôle actuel</th><th>Actif</th><th>Créé le</th><th>Nouveau rôle</th></tr></thead>
                <tbody>
                <?php foreach ($liste as $u) : ?>
                    <tr>
                        <td>
                            <strong><?= app_e($u['nom']) ?></strong>
                            <?php if ($idActuel !== null && $u['id'] === $idActuel) : ?>
                                <span class="muted">(vous)</span>
                            <?php endif; ?>
                        </td>
                        <td><?= app_e($u['email']) ?></td>
                        <td><?= app_e($u['role']) ?></td>
                        <td><?= app_e($u['est_actif'] === 1 ? 'Oui' : 'Non') ?></td>
                        <td><?= app_e($u['cree_le']) ?></td>
                        <td>
                            <form class="inline-form" method="post" action="<?= app_e($base_url) ?>admin/utilisateurs/<?= app_e((string) $u['id']) ?>/role" onsubmit="return confirm('Changer le rôle de cet utilisateur ?');">
                                <input type="hidden" name="csrf_token" value="<?= app_e($csrf_token) ?>">
                                <label class="sr-only" for="role-<?= app_e((string) $u['id']) ?>">Rôle de <?= app_e($u['nom']) ?></label>
                                <select id="role-<?= app_e((string) $u['id']) ?>" name="role_id">
                                    <?php foreach ($listeRoles as $r) : ?>
                                        <option value="<?= app_e((string) $r['id']) ?>"<?= $r['id'] === $u['role_id'] ? ' selected' : '' ?>><?= app_e($r['libelle']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit">Changer le rôle</button>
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
$this->render('layout', ['title' => 'Utilisateurs · Papeterie', 'page' => 'utilisateurs', 'breadcrumb' => $breadcrumb, 'body' => $body, 'scripts' => '']);
