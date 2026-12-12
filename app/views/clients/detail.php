<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/_helpers.php';

/** @var \flight\template\View $this */
/** @var string $base_url */
/** @var string $csp_nonce */
/** @var string $csrf_token */
/** @var array{id:int,nom:string,prenom:?string,email:?string,telephone:?string,adresse:?string,cree_par:?int,cree_le:string,supprime_le:?string,createur_nom:?string,createur_role:?string} $client */
/** @var list<array{id:int,statut:string,date_commande:string,total:float}> $commandes */
/** @var array{nb_commandes:int,total_cumule:float,derniere_commande:?string,en_attente:int} $resume */
/** @var string|null $message */
/** @var string|null $erreur */
