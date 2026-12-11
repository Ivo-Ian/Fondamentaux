<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/_helpers.php';

/** @var \flight\template\View $this */
/** @var string $base_url */
/** @var array<string, mixed> $utilisateur */
/** @var array<string, int|float> $indicateurs */
/** @var list<array{periode: string, ca: float, nb_commandes: int}> $evolution */
/** @var list<array{id:int,client_nom:string,client_prenom:?string,statut:string,date_commande:string,total:float}> $commandes_recentes */
/** @var array{periode: string, date_debut: string, date_fin: string, granularite: string} $filtres */
/** @var bool $peut_voir_ca */

$nom = isset($utilisateur['nom']) && is_string($utilisateur['nom']) ? $utilisateur['nom'] : '';
$role = isset($utilisateur['role']) && is_string($utilisateur['role']) ? $utilisateur['role'] : '';
$email = isset($utilisateur['email']) && is_string($utilisateur['email']) ? $utilisateur['email'] : '';

$ca = isset($indicateurs['ca']) ? (float) $indicateurs['ca'] : 0.0;
$commandes = isset($indicateurs['commandes']) ? (int) $indicateurs['commandes'] : 0;
$commandesEnAttente = isset($indicateurs['commandes_en_attente']) ? (int) $indicateurs['commandes_en_attente'] : 0;
$clients = isset($indicateurs['clients']) ? (int) $indicateurs['clients'] : 0;
$stockBas = isset($indicateurs['stock_bas']) ? (int) $indicateurs['stock_bas'] : 0;

$points = isset($evolution) && is_array($evolution) ? $evolution : [];
$recentes = isset($commandes_recentes) && is_array($commandes_recentes) ? $commandes_recentes : [];
$filtresActifs = isset($filtres) && is_array($filtres)
    ? $filtres
    : ['periode' => 'tout', 'date_debut' => '', 'date_fin' => '', 'granularite' => 'mois'];
$peutVoirCa = !empty($peut_voir_ca);

$formaterStatut = static function (string $statut): array {
    return match ($statut) {
        'payee' => ['Payée', 'badge-info'],
        'livree' => ['Livrée', 'badge-success'],
        'annulee' => ['Annulée', 'badge-danger'],
        default => ['En attente', 'badge-warning'],
    };
};

$formaterNumero = static function (array $cmd): string {
    $ts = strtotime((string) $cmd['date_commande']);
    $annee = $ts !== false ? date('Y', $ts) : date('Y');
    return sprintf('CMD-%s-%03d', $annee, (int) $cmd['id']);
};

$formaterPeriodeLabel = static function (string $periode, string $granularite): string {
    if ($granularite === 'jour') {
        $ts = strtotime($periode);
        return $ts !== false ? date('d/m', $ts) : $periode;
    }
    $ts = strtotime($periode . '-01');
    return $ts !== false ? date('m/Y', $ts) : $periode;
};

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
        <p class="page-sub">Indicateurs alignés sur les listes actives (éléments supprimés exclus).</p>
    </div>
    <div class="page-actions">
        <a class="btn btn-secondary" href="<?= app_e($base_url) ?>commandes">
            <?= app_icon('orders', 16) ?>
            <span>Commandes</span>
        </a>
        <a class="btn btn-primary" href="<?= app_e($base_url) ?>commandes/nouvelle">
            <?= app_icon('plus', 16) ?>
            <span>Nouvelle commande</span>
        </a>
    </div>
</div>

<section class="card" style="margin-bottom: 18px;">
    <form class="toolbar" method="get" action="<?= app_e($base_url) ?>">
        <span class="toolbar-label">Période</span>
        <div style="display:flex;gap:6px;flex-wrap:wrap;">
            <?php foreach (['tout' => 'Tout', '7j' => '7 jours', '30j' => '30 jours', '90j' => '90 jours'] as $cle => $libelle) : ?>
                <a class="chip <?= $filtresActifs['periode'] === $cle ? 'is-active' : '' ?>"
                   href="<?= app_e($base_url) ?>?periode=<?= app_e($cle) ?>">
                    <?= app_e($libelle) ?>
                </a>
            <?php endforeach; ?>
        </div>
        <input class="input" type="date" name="date_debut" value="<?= app_e($filtresActifs['date_debut']) ?>" aria-label="Date de début">
        <span class="muted small">au</span>
        <input class="input" type="date" name="date_fin" value="<?= app_e($filtresActifs['date_fin']) ?>" aria-label="Date de fin">
        <button type="submit" class="btn btn-secondary btn-sm">Appliquer</button>
    </form>
</section>

<section class="stats" aria-label="Indicateurs clés">
    <?php if ($peutVoirCa) : ?>
    <article class="card stat">
        <div class="stat-label">
            <?= app_icon('trending-up', 14) ?>
            <span>Chiffre d'affaires</span>
        </div>
        <div class="stat-value"><?= app_e(number_format($ca, 0, ',', ' ')) ?> Ar</div>
        <div class="stat-meta">Commandes payées et livrées</div>
    </article>
    <?php endif; ?>
    <article class="card stat stat-accent">
        <div class="stat-label">
            <?= app_icon('orders', 14) ?>
            <span>Commandes</span>
        </div>
        <div class="stat-value">
            <a href="<?= app_e($base_url) ?>commandes" style="color:inherit;text-decoration:none;">
                <?= app_e((string) $commandes) ?>
            </a>
        </div>
        <div class="stat-meta">Total sur la période</div>
    </article>
    <article class="card stat stat-accent">
        <div class="stat-label">
            <?= app_icon('inbox', 14) ?>
            <span>Commandes en attente</span>
        </div>
        <div class="stat-value"><?= app_e((string) $commandesEnAttente) ?></div>
        <div class="stat-meta">À encaisser ou traiter</div>
    </article>
    <article class="card stat">
        <div class="stat-label">
            <?= app_icon('clients', 14) ?>
            <span>Clients</span>
        </div>
        <div class="stat-value">
            <a href="<?= app_e($base_url) ?>clients" style="color:inherit;text-decoration:none;">
                <?= app_e((string) $clients) ?>
            </a>
        </div>
        <div class="stat-meta">Fiches actives</div>
    </article>
    <article class="card stat">
        <div class="stat-label">
            <?= app_icon('alert-triangle', 14) ?>
            <span>Stock bas</span>
        </div>
        <div class="stat-value">
            <a href="<?= app_e($base_url) ?>produits?alerte=1" style="color:inherit;text-decoration:none;">
                <?= app_e((string) $stockBas) ?>
            </a>
        </div>
        <div class="stat-meta">Sous le seuil d'alerte</div>
    </article>
</section>

<section class="card" style="margin-top: 18px; margin-bottom: 18px;">
    <div class="card-head">
        <h2>Évolution <?= $peutVoirCa ? "du chiffre d'affaires et des commandes" : 'des commandes' ?></h2>
        <span class="muted small">
            Granularité : <?= $filtresActifs['granularite'] === 'jour' ? 'par jour' : 'par mois' ?>
        </span>
    </div>
    <div class="card-body">
        <?php if ($points === []) : ?>
            <div class="empty">
                <span class="empty-mark" aria-hidden="true"><?= app_icon('trending-up', 24) ?></span>
                <h3>Aucune donnée sur cette période</h3>
                <p>Aucune commande enregistrée pour la période sélectionnée.</p>
            </div>
        <?php else : ?>
            <?php
            $largeurSvg = 760;
            $hauteurSvg = 240;
            $padGauche = 62;
            $padDroite = 24;
            $padHaut = 20;
            $padBas = 38;
            $zoneW = $largeurSvg - $padGauche - $padDroite;
            $zoneH = $hauteurSvg - $padHaut - $padBas;

            $maxVal = 0.0;
            foreach ($points as $pt) {
                $val = $peutVoirCa ? $pt['ca'] : (float) $pt['nb_commandes'];
                if ($val > $maxVal) {
                    $maxVal = $val;
                }
            }
            if ($maxVal <= 0.0) {
                $maxVal = 1.0;
            }

            $nbPoints = count($points);
            $pasX = $nbPoints > 0 ? $zoneW / $nbPoints : $zoneW;
            $largeurBarre = max(12.0, min(42.0, $pasX * 0.55));
            $coordsLigne = [];
            ?>
            <div style="width:100%;overflow-x:auto;">
                <svg viewBox="0 0 <?= $largeurSvg ?> <?= $hauteurSvg ?>"
                     role="img"
                     aria-label="Graphique d'évolution"
                     style="width:100%;min-width:480px;height:auto;display:block;">
                    <?php for ($g = 0; $g <= 4; $g++) : ?>
                        <?php
                        $yGrille = $padHaut + ($zoneH * $g / 4);
                        $valGrille = $maxVal * (4 - $g) / 4;
                        ?>
                        <line x1="<?= $padGauche ?>" y1="<?= round($yGrille, 1) ?>"
                              x2="<?= $largeurSvg - $padDroite ?>" y2="<?= round($yGrille, 1) ?>"
                              stroke="#e2e8f0" stroke-width="1" />
                        <text x="<?= $padGauche - 8 ?>" y="<?= round($yGrille + 4, 1) ?>"
                              text-anchor="end" font-size="10" fill="#64748b">
                            <?= app_e($peutVoirCa ? number_format($valGrille, 0, ',', ' ') : (string) round($valGrille)) ?>
                        </text>
                    <?php endfor; ?>

                    <?php foreach ($points as $idx => $pt) : ?>
                        <?php
                        $val = $peutVoirCa ? $pt['ca'] : (float) $pt['nb_commandes'];
                        $hauteurBarre = ($val / $maxVal) * $zoneH;
                        $cx = $padGauche + ($idx + 0.5) * $pasX;
                        $bx = $cx - ($largeurBarre / 2);
                        $by = $padHaut + $zoneH - $hauteurBarre;
                        $coordsLigne[] = round($cx, 1) . ',' . round($by, 1);
                        $labelX = $formaterPeriodeLabel($pt['periode'], $filtresActifs['granularite']);
                        $titreBulle = $labelX . ' : ' . ($peutVoirCa ? number_format($pt['ca'], 0, ',', ' ') . ' Ar · ' : '') . $pt['nb_commandes'] . ' commande(s)';
                        ?>
                        <g>
                            <title><?= app_e($titreBulle) ?></title>
                            <rect x="<?= round($bx, 1) ?>"
                                  y="<?= round($by, 1) ?>"
                                  width="<?= round($largeurBarre, 1) ?>"
                                  height="<?= round(max(2.0, $hauteurBarre), 1) ?>"
                                  rx="4"
                                  fill="#3b82f6"
                                  fill-opacity="0.22"
                                  stroke="#2563eb"
                                  stroke-width="1.2" />
                            <text x="<?= round($cx, 1) ?>"
                                  y="<?= $hauteurSvg - 12 ?>"
                                  text-anchor="middle"
                                  font-size="10"
                                  fill="#475569">
                                <?= app_e($labelX) ?>
                            </text>
                        </g>
                    <?php endforeach; ?>

                    <?php if (count($coordsLigne) > 1) : ?>
                        <polyline fill="none"
                                  stroke="#1d4ed8"
                                  stroke-width="2.2"
                                  points="<?= app_e(implode(' ', $coordsLigne)) ?>" />
                    <?php endif; ?>

                    <?php foreach ($coordsLigne as $coord) : ?>
                        <?php [$px, $py] = explode(',', $coord); ?>
                        <circle cx="<?= app_e($px) ?>" cy="<?= app_e($py) ?>" r="3.5" fill="#1d4ed8" />
                    <?php endforeach; ?>
                </svg>
            </div>
        <?php endif; ?>
    </div>
</section>

<div class="dashboard-grid">
    <section class="card">
        <div class="card-head">
            <h2>Commandes récentes</h2>
            <a class="small" href="<?= app_e($base_url) ?>commandes">Tout voir</a>
        </div>
        <?php if ($recentes === []) : ?>
            <div class="card-body">
                <div class="empty">
                    <span class="empty-mark" aria-hidden="true"><?= app_icon('inbox', 24) ?></span>
                    <h3>Aucune commande sur cette période</h3>
                    <p>Créez une nouvelle commande ou élargissez la période.</p>
                </div>
            </div>
        <?php else : ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Client</th>
                            <th>Statut</th>
                            <th class="num">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentes as $cmd) : ?>
                            <?php
                            [$libelleStatut, $classeBadge] = $formaterStatut($cmd['statut']);
                            $nomClient = trim($cmd['client_nom'] . ($cmd['client_prenom'] !== null && $cmd['client_prenom'] !== '' ? ' ' . $cmd['client_prenom'] : ''));
                            ?>
                            <tr>
                                <td class="mono">
                                    <a href="<?= app_e($base_url) ?>commandes/<?= app_e((string) $cmd['id']) ?>">
                                        <?= app_e($formaterNumero($cmd)) ?>
                                    </a>
                                </td>
                                <td><?= app_e($nomClient) ?></td>
                                <td><span class="badge <?= app_e($classeBadge) ?>"><?= app_e($libelleStatut) ?></span></td>
                                <td class="num"><?= app_e(number_format($cmd['total'], 0, ',', ' ')) ?> Ar</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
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
    'page' => 'accueil',
    'breadcrumb' => $breadcrumb,
    'body' => $body,
]);
