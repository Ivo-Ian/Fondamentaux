<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/_helpers.php';

/** @var \flight\template\View $this */
/** @var string $base_url */
/** @var string $csp_nonce */
/** @var string $app_env */

$titrePage = 'Papeterie — Gestion simple de votre papeterie';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Papeterie : gérez clients, catalogue, commandes et stock depuis un seul outil simple.">
    <title><?= app_e($titrePage) ?></title>
    <link rel="stylesheet" href="<?= app_e($base_url) ?>assets/maquettes.css">
    <link rel="stylesheet" href="<?= app_e($base_url) ?>assets/app.css">
    <link rel="stylesheet" href="<?= app_e($base_url) ?>assets/landing.css">
</head>
<body class="landing">
    <a class="skip-link" href="#contenu">Aller au contenu</a>

    <header class="landing-nav">
        <a class="brand" href="<?= app_e($base_url) ?>">
            <span class="brand-mark">P</span>
            <span class="brand-name">Papeterie<small>Gestion</small></span>
        </a>
        <nav class="landing-nav-links" aria-label="Navigation">
            <a href="#fonctionnalites">Fonctionnalités</a>
            <a href="#avantages">Avantages</a>
        </nav>
        <div class="landing-nav-actions">
            <a class="btn btn-secondary btn-sm" href="<?= app_e($base_url) ?>connexion">
                <?= app_icon('login', 15) ?>
                <span>Connexion</span>
            </a>
            <a class="btn btn-primary btn-sm" href="<?= app_e($base_url) ?>inscription">
                <?= app_icon('user-plus', 15) ?>
                <span>Créer un compte</span>
            </a>
        </div>
    </header>

    <main id="contenu">
        <section class="landing-hero">
            <div class="landing-hero-inner">
                <p class="eyebrow">Gestion de papeterie</p>
                <h1>Toute votre papeterie,<br>dans un seul outil simple.</h1>
                <p class="landing-lead">
                    Clients, catalogue, commandes et stock réunis au même endroit.
                    Fini les carnets et les tableurs : pilotez votre activité depuis
                    un tableau de bord clair, pensé pour aller vite.
                </p>
                <div class="landing-cta">
                    <a class="btn btn-primary btn-lg" href="<?= app_e($base_url) ?>inscription">
                        <?= app_icon('user-plus', 17) ?>
                        <span>Commencer gratuitement</span>
                    </a>
                    <a class="btn btn-secondary btn-lg" href="<?= app_e($base_url) ?>connexion">
                        <?= app_icon('login', 17) ?>
                        <span>J'ai déjà un compte</span>
                    </a>
                </div>
                <ul class="landing-reassurance">
                    <li><?= app_icon('check', 14) ?><span>Prise en main en quelques minutes</span></li>
                    <li><?= app_icon('check', 14) ?><span>Accès adaptés à chaque rôle</span></li>
                    <li><?= app_icon('check', 14) ?><span>Vos données restent à vous</span></li>
                </ul>
            </div>
        </section>

        <section class="landing-section" id="fonctionnalites">
            <div class="landing-section-head">
                <p class="eyebrow">Fonctionnalités</p>
                <h2>Tout ce qu'il faut pour vendre et suivre</h2>
                <p>Une suite cohérente qui couvre le quotidien d'une papeterie, de la fiche client à la livraison.</p>
            </div>
            <div class="landing-grid">
                <article class="card landing-card">
                    <span class="landing-card-icon"><?= app_icon('clients', 22) ?></span>
                    <h3>Clients</h3>
                    <p>Fiches clients centralisées : coordonnées, historique et commandes en un coup d'œil.</p>
                </article>
                <article class="card landing-card">
                    <span class="landing-card-icon"><?= app_icon('products', 22) ?></span>
                    <h3>Catalogue produits</h3>
                    <p>Références, prix et seuils d'alerte stock pour ne jamais être à court du nécessaire.</p>
                </article>
                <article class="card landing-card">
                    <span class="landing-card-icon"><?= app_icon('orders', 22) ?></span>
                    <h3>Commandes</h3>
                    <p>Enregistrez et suivez chaque commande, du devis à la livraison, sans ressaisie.</p>
                </article>
                <article class="card landing-card">
                    <span class="landing-card-icon"><?= app_icon('trending-up', 22) ?></span>
                    <h3>Tableau de bord</h3>
                    <p>Chiffre d'affaires, commandes, clients et stock bas : décidez vite, avec les bons chiffres.</p>
                </article>
                <article class="card landing-card">
                    <span class="landing-card-icon"><?= app_icon('shield', 22) ?></span>
                    <h3>Rôles et accès</h3>
                    <p>Administrateur, gestionnaire, vendeur : chacun voit et fait ce qui le concerne.</p>
                </article>
                <article class="card landing-card">
                    <span class="landing-card-icon"><?= app_icon('inbox', 22) ?></span>
                    <h3>Activité récente</h3>
                    <p>Retrouvez les dernières commandes et mouvements pour garder le fil de l'activité.</p>
                </article>
            </div>
        </section>

        <section class="landing-section landing-section-alt" id="avantages">
            <div class="landing-section-head">
                <p class="eyebrow">Pourquoi Papeterie</p>
                <h2>Moins de paperasse, plus de vente</h2>
            </div>
            <div class="landing-steps">
                <div class="landing-step">
                    <span class="landing-step-num">1</span>
                    <h3>Créez votre compte</h3>
                    <p>Quelques champs suffisent pour ouvrir votre espace de gestion.</p>
                </div>
                <div class="landing-step">
                    <span class="landing-step-num">2</span>
                    <h3>Renseignez clients et produits</h3>
                    <p>Importez ou saisissez votre catalogue et vos fiches clients.</p>
                </div>
                <div class="landing-step">
                    <span class="landing-step-num">3</span>
                    <h3>Pilotez au quotidien</h3>
                    <p>Commandes, stock et indicateurs vous suivent en temps réel.</p>
                </div>
            </div>
        </section>

        <section class="landing-final">
            <h2>Prêt à simplifier votre papeterie ?</h2>
            <p>Rejoignez les équipes qui gèrent leur activité sans prise de tête.</p>
            <div class="landing-cta">
                <a class="btn btn-primary btn-lg" href="<?= app_e($base_url) ?>inscription">
                    <?= app_icon('user-plus', 17) ?>
                    <span>Créer un compte</span>
                </a>
                <a class="btn btn-secondary btn-lg" href="<?= app_e($base_url) ?>connexion">
                    <?= app_icon('login', 17) ?>
                    <span>Se connecter</span>
                </a>
            </div>
        </section>
    </main>

    <footer class="landing-footer">
        <div class="landing-footer-inner">
            <a class="brand" href="<?= app_e($base_url) ?>">
                <span class="brand-mark">P</span>
                <span class="brand-name">Papeterie<small>Gestion</small></span>
            </a>
            <p>Application de gestion de papeterie.</p>
        </div>
    </footer>
</body>
</html>
