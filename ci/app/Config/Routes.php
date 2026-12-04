<?php

use App\Controllers\Escape;
use App\Controllers\Home;
use App\Controllers\Gardien;
use App\Controllers\Visiteur;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Entrée 3D et Gardien
$routes->get('/', [Home::class, 'index']);
$routes->get('gardien', [Gardien::class, 'index']);
$routes->post('gardien/verifier', [Gardien::class, 'verifier']);


// Authentification visiteur
$routes->get('connexion', [Visiteur::class, 'connexion']);
$routes->post('connexion', [Visiteur::class, 'connexion']);
$routes->get('inscription', [Visiteur::class, 'inscription']);
$routes->post('inscription', [Visiteur::class, 'inscription']);
$routes->get('deconnexion', [Visiteur::class, 'deconnexion']);

// Hall, progression et toilettes
$routes->get('hall', [Visiteur::class, 'hall']);
$routes->post('visite/demarrer', [Visiteur::class, 'demarrerVisite']);

// Cyber Escape : Protocole Qriosity (bonus séparé)
$routes->get('escape', [Escape::class, 'index']);
$routes->post('escape/verifier', [Escape::class, 'verifier']);
$routes->get('escape/etape1', [Escape::class, 'index']);
$routes->post('escape/etape1/verifier', [Escape::class, 'verifier']);
$routes->get('escape/etape2', [Escape::class, 'etape2']);
$routes->post('escape/verifier2', [Escape::class, 'verifier2']);
$routes->get('escape/etape3', [Escape::class, 'etape3']);
$routes->post('escape/verifier3', [Escape::class, 'verifier3']);
$routes->get('escape/etape4', [Escape::class, 'etape4']);
$routes->post('escape/verifier4', [Escape::class, 'verifier4']);

$routes->get('escape/etape1', 'Escape::index');
$routes->post('escape/etape1/verifier', 'Escape::verifier1');

$routes->match(['GET', 'POST'], 'visiteur/creer', 'Visiteur::creer');
$routes->match(['GET', 'POST'], 'visiteur/connecter', 'Visiteur::connecter');
$routes->get('visiteur/deconnecter', 'Visiteur::deconnecter');

// Si votre page Gardien utilise le lien site_url('connexion') :
$routes->match(['GET', 'POST'], 'connexion', 'Visiteur::connecter');