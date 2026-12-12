<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/_helpers.php';

/** @var \flight\template\View $this */
/** @var string $base_url */
/** @var string $csp_nonce */
/** @var string $csrf_token */
/** @var list<array{id:int,nom:string,prenom:?string,email:?string,telephone:?string,cree_le:string,supprime_le:string,nb_commandes:int}> $clients */
/** @var list<array{id:int,reference:string,nom:string,categorie_nom:string,supprime_le:string,nb_lignes:int}> $produits */
/** @var list<array{id:int,client_id:int,client_nom:string,statut:string,date_commande:string,supprime_le:string,nb_lignes:int}> $commandes */
/** @var bool $peut_supprimer_definitivement */
/** @var string|null $message */
/** @var string|null $erreur */

$listeClients = isset($clients) && is_array($clients) ? $clients : [];
$listeProduits = isset($produits) && is_array($produits) ? $produits : [];
$listeCommandes = isset($commandes) && is_array($commandes) ? $commandes : [];
$peutSupprimerDefinitivement = !empty($peut_supprimer_definitivement);
$total = count($listeClients) + count($listeProduits) + count($listeCommandes);

ob_start();
?>
<a href="<?= app_e($base_url) ?>" class="breadcrumb-home"><span>Accueil</span></a>
<span class="sep">/</span>
<span class="current">Corbeille</span>
<?php
$breadcrumb = (string) ob_get_clean();
ob_start();
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Gestion</p>
        <h1>Corbeille</h1>
        <p class="page-sub"><?= $total ?> élément(s) supprimé(s) logiquement, restaurables ou supprimables définitivement.</p>
    </div>
</div>
<?php if (is_string($message) && $message !== '') : ?>
    <div class="alert alert-success" role="status" style="margin-bottom:16px;"><div><?= app_e($message) ?></div></div>
<?php endif; ?>
<?php if (is_string($erreur) && $erreur !== '') : ?>
    <div class="alert alert-error" role="alert" style="margin-bottom:16px;"><div><?= app_e($erreur) ?></div></div>
<?php endif; ?>

<section class="card" style="margin-bottom:16px;">
    <div class="card-head"><h2>Clients supprimés</h2><span class="muted"><?= count($listeClients) ?> élément(s)</span></div>
    <?php if ($listeClients === []) : ?>
        <div class="card-body"><div class="empty"><h3>Aucun client dans la corbeille</h3><p>Aucun client supprimé.</p></div></div>
    <?php else : ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nom</th><th>E-mail</th><th>Téléphone</th><th class="num">Commandes</th><th>Supprimé le</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($listeClients as $c) : ?>
                    <tr>
                        <td><strong><?= app_e($c['nom']) ?></strong><?= app_e($c['prenom'] !== null && $c['prenom'] !== '' ? ' ' . $c['prenom'] : '') ?></td>
                        <td><?= app_e($c['email'] ?? '—') ?></td>
                        <td><?= app_e($c['telephone'] ?? '—') ?></td>
                        <td class="num"><?= app_e((string) $c['nb_commandes']) ?></td>
                        <td><?= app_e($c['supprime_le']) ?></td>
                        <td class="row-actions">
                            <form class="inline-form" method="post" action="<?= app_e($base_url) ?>corbeille/clients/<?= app_e((string) $c['id']) ?>/restaurer" onsubmit="return confirm('Restaurer ce client ?');">
                                <input type="hidden" name="csrf_token" value="<?= app_e($csrf_token) ?>">
                                <button type="submit">Restaurer</button>
                            </form>
                            <?php if ($peutSupprimerDefinitivement) : ?>
                                <form class="inline-form" method="post" action="<?= app_e($base_url) ?>corbeille/clients/<?= app_e((string) $c['id']) ?>/supprimer-definitivement" onsubmit="return confirm('Supprimer définitivement ce client ? Cette action est irréversible.');">
                                    <input type="hidden" name="csrf_token" value="<?= app_e($csrf_token) ?>">
                                    <button type="submit" class="danger">Supprimer définitivement</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="card" style="margin-bottom:16px;">
    <div class="card-head"><h2>Produits supprimés</h2><span class="muted"><?= count($listeProduits) ?> élément(s)</span></div>
    <?php if ($listeProduits === []) : ?>
        <div class="card-body"><div class="empty"><h3>Aucun produit dans la corbeille</h3><p>Aucun produit supprimé.</p></div></div>
    <?php else : ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Référence</th><th>Nom</th><th>Catégorie</th><th class="num">Lignes de commande</th><th>Supprimé le</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($listeProduits as $p) : ?>
                    <tr>
                        <td><?= app_e($p['reference']) ?></td>
                        <td><strong><?= app_e($p['nom']) ?></strong></td>
                        <td><?= app_e($p['categorie_nom']) ?></td>
                        <td class="num"><?= app_e((string) $p['nb_lignes']) ?></td>
                        <td><?= app_e($p['supprime_le']) ?></td>
                        <td class="row-actions">
                            <form class="inline-form" method="post" action="<?= app_e($base_url) ?>corbeille/produits/<?= app_e((string) $p['id']) ?>/restaurer" onsubmit="return confirm('Restaurer ce produit ?');">
                                <input type="hidden" name="csrf_token" value="<?= app_e($csrf_token) ?>">
                                <button type="submit">Restaurer</button>
                            </form>
                            <?php if ($peutSupprimerDefinitivement) : ?>
                                <form class="inline-form" method="post" action="<?= app_e($base_url) ?>corbeille/produits/<?= app_e((string) $p['id']) ?>/supprimer-definitivement" onsubmit="return confirm('Supprimer définitivement ce produit ? Cette action est irréversible.');">
                                    <input type="hidden" name="csrf_token" value="<?= app_e($csrf_token) ?>">
                                    <button type="submit" class="danger">Supprimer définitivement</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="card">
    <div class="card-head"><h2>Commandes supprimées</h2><span class="muted"><?= count($listeCommandes) ?> élément(s)</span></div>
    <?php if ($listeCommandes === []) : ?>
        <div class="card-body"><div class="empty"><h3>Aucune commande dans la corbeille</h3><p>Aucune commande supprimée.</p></div></div>
    <?php else : ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>N°</th><th>Client</th><th>Statut</th><th>Date</th><th class="num">Lignes</th><th>Supprimée le</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($listeCommandes as $cmd) : ?>
                    <tr>
                        <td><?= app_e((string) $cmd['id']) ?></td>
                        <td><strong><?= app_e($cmd['client_nom']) ?></strong></td>
                        <td><?= app_e($cmd['statut']) ?></td>
                        <td><?= app_e($cmd['date_commande']) ?></td>
                        <td class="num"><?= app_e((string) $cmd['nb_lignes']) ?></td>
                        <td><?= app_e($cmd['supprime_le']) ?></td>
                        <td class="row-actions">
                            <form class="inline-form" method="post" action="<?= app_e($base_url) ?>corbeille/commandes/<?= app_e((string) $cmd['id']) ?>/restaurer" onsubmit="return confirm('Restaurer cette commande ?');">
                                <input type="hidden" name="csrf_token" value="<?= app_e($csrf_token) ?>">
                                <button type="submit">Restaurer</button>
                            </form>
                            <?php if ($peutSupprimerDefinitivement) : ?>
                                <form class="inline-form" method="post" action="<?= app_e($base_url) ?>corbeille/commandes/<?= app_e((string) $cmd['id']) ?>/supprimer-definitivement" onsubmit="return confirm('Supprimer définitivement cette commande et ses lignes ? Cette action est irréversible.');">
                                    <input type="hidden" name="csrf_token" value="<?= app_e($csrf_token) ?>">
                                    <button type="submit" class="danger">Supprimer définitivement</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card-body"><p class="muted">La suppression définitive d’une commande supprime aussi ses lignes de commande.</p></div>
    <?php endif; ?>
</section>
<?php
$body = (string) ob_get_clean();
$this->render('layout', ['title' => 'Corbeille · Papeterie', 'page' => 'corbeille', 'breadcrumb' => $breadcrumb, 'body' => $body, 'scripts' => '']);
