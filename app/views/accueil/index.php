<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/_helpers.php';

/** @var \flight\template\View $this */
/** @var string $base_url */
/** @var array<string, mixed> $utilisateur */
/** @var array<string, int|float> $indicateurs */
/** @var bool $peut_voir_ca */

$nom = isset($utilisateur['nom']) && is_string($utilisateur['nom']) ? $utilisateur['nom'] : '';
$role = isset($utilisateur['role']) && is_string($utilisateur['role']) ? $utilisateur['role'] : '';
$email = isset($utilisateur['email']) && is_string($utilisateur['email']) ? $utilisateur['email'] : '';

$ca = isset($indicateurs['ca']) ? (float) $indicateurs['ca'] : 0.0;
$commandes = isset($indicateurs['commandes']) ? (int) $indicateurs['commandes'] : 0;
$clients = isset($indicateurs['clients']) ? (int) $indicateurs['clients'] : 0;
$stockBas = isset($indicateurs['stock_bas']) ? (int) $indicateurs['stock_bas'] : 0;

ob_start();
?>
<a href="<?= app_e($base_url) ?>" class="breadcrumb-home">
    <?= app_icon('home', 14) ?>
    <span>Accueil</span>
</a>
<span class="sep">/</span>
<span class="current">Tableau de bord</span>
<?php
$breadcrumb = (string) ob_get_clean();

ob_start();
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Vue d'ensemble</p>
        <h1>Bonjour <?= app_e($nom) ?></h1>
        <p class="page-sub">Voici l'état de la papeterie aujourd'hui.</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-primary" href="<?= app_e($base_url) ?>posts">
            <?= app_icon('posts', 16) ?>
            <span>Voir les posts</span>
        </a>
    </div>
</div>

<section class="stats" aria-label="Indicateurs clés">
    <?php if (!empty($peut_voir_ca)) : ?>
    <article class="card stat">
        <div class="stat-label">
            <?= app_icon('trending-up', 14) ?>
            <span>CA encaissé</span>
        </div>
        <div class="stat-value"><?= app_e(number_format($ca, 0, ',', ' ')) ?> Ar</div>
        <div class="stat-meta">Commandes payées ou livrées</div>
    </article>
    <?php endif; ?>
    <article class="card stat stat-accent">
        <div class="stat-label">
            <?= app_icon('orders', 14) ?>
            <span>Commandes</span>
        </div>
        <div class="stat-value"><?= app_e((string) $commandes) ?></div>
        <div class="stat-meta">Commandes enregistrées</div>
    </article>
    <article class="card stat">
        <div class="stat-label">
            <?= app_icon('clients', 14) ?>
            <span>Clients</span>
        </div>
        <div class="stat-value"><?= app_e((string) $clients) ?></div>
        <div class="stat-meta">Fiches actives</div>
    </article>
    <article class="card stat stat-accent">
        <div class="stat-label">
            <?= app_icon('alert-triangle', 14) ?>
            <span>Stock bas</span>
        </div>
        <div class="stat-value"><?= app_e((string) $stockBas) ?></div>
        <div class="stat-meta">Produits sous le seuil d'alerte</div>
    </article>
</section>

<div class="dashboard-grid">
    <section class="card">
        <div class="card-head">
            <h2>Activité récente</h2>
            <span class="muted">Commandes</span>
        </div>
        <div class="card-body">
            <div class="empty">
                <span class="empty-mark" aria-hidden="true"><?= app_icon('inbox', 24) ?></span>
                <h3>Aucune commande pour le moment</h3>
                <p>Les commandes apparaîtront ici dès que le module de gestion sera disponible.</p>
            </div>
        </div>
    </section>

    <section class="card">
        <div class="card-head">
            <h2 class="card-title-icon"><?= app_icon('shield', 18) ?><span>Votre accès</span></h2>
        </div>
        <div class="card-body">
            <dl class="summary-list">
                <div>
                    <dt>Rôle</dt>
                    <dd><?= app_e($role) ?></dd>
                </div>
                <div>
                    <dt>E-mail</dt>
                    <dd><?= app_e($email) ?></dd>
                </div>
            </dl>
        </div>
    </section>
</div>
<?php
$body = (string) ob_get_clean();

$this->render('layout', [
    'title' => 'Tableau de bord · Papeterie',
    'breadcrumb' => $breadcrumb,
    'body' => $body,
]);
