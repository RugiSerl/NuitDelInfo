<?php

use App\Controllers\Oeuvre;
use App\Controllers\Profil;
use App\Controllers\Ticket;
use CodeIgniter\Router\RouteCollection;
use App\Controllers\Accueil;
use App\Controllers\Compte;
use App\Controllers\Actualite;
use App\Controllers\Apropos;
use App\Controllers\LivreOr;

/** @var RouteCollection $routes */
$routes->get('/', [Accueil::class, 'afficher']);

$routes->get('accueil/afficher', [Accueil::class, 'afficher']);
$routes->get('apropos/afficher', [Apropos::class, 'afficher']);
$routes->get('compte/lister', [Compte::class, 'lister']);
$routes->get('actualite/afficher', [Actualite::class, 'afficher']);
$routes->get('actualite/afficher/(:num)', [Actualite::class, 'afficher']);
$routes->get('livreor/afficher', [LivreOr::class, 'afficher']);

$routes->get('compte/creer', [Compte::class, 'creer']);
$routes->post('compte/creer', [Compte::class, 'creer']);

$routes->get('livreor/ajouter', [LivreOr::class, 'ajouter']);
$routes->post('livreor/ajouter', [LivreOr::class, 'ajouter']);

$routes->get('oeuvre/afficher/(:any)', [Oeuvre::class, 'afficher']);

$routes->get('oeuvre/lister', [Oeuvre::class, 'lister']);

$routes->get('compte/connecter', [Compte::class, 'connecter']);
$routes->post('compte/connecter', [Compte::class, 'connecter']);

$routes->get('compte/deconnecter', [Compte::class, 'deconnecter']);

$routes->get('profil/afficher', [Profil::class, 'afficher']);

$routes->get('compte/activer/(:num)', [Compte::class, 'activer']);

$routes->get('compte/desactiver/(:num)', [Compte::class, 'desactiver']);

$routes->get('ticket/supprimer/(:num)', [Ticket::class, 'supprimer']);

$routes->get('ticket/lister', [Ticket::class, 'lister']);

$routes->get('ticket/generer', [Ticket::class, 'generer']);
$routes->post('ticket/generer', [Ticket::class, 'generer']);