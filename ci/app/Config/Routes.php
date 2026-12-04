<?php

use App\Controllers\Escape;
use App\Controllers\Home;
use App\Controllers\Salle;
use App\Controllers\Visiteur;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Entrée 3D et Gardien
$routes->get('/', [Home::class, 'index']);
$routes->get('gardien', [Home::class, 'gardien']);
$routes->post('gardien/verifier', [Home::class, 'verifierGardien']);

// Authentification visiteur
$routes->get('connexion', [Visiteur::class, 'connexion']);
$routes->post('connexion', [Visiteur::class, 'connexion']);
$routes->get('inscription', [Visiteur::class, 'inscription']);
$routes->post('inscription', [Visiteur::class, 'inscription']);
$routes->get('deconnexion', [Visiteur::class, 'deconnexion']);

// Hall, progression et toilettes
$routes->get('hall', [Visiteur::class, 'hall']);
$routes->post('visite/demarrer', [Visiteur::class, 'demarrerVisite']);
$routes->get('toilettes', [Visiteur::class, 'toilettes']);

// Salles du musée (par défaut et visiteurs)
$routes->get('salle/(:num)', 'Salle::afficher/$1');
$routes->post('salle/(:num)/repondre', 'Salle::repondre/$1');
$routes->post('salle/(:num)/bonus', 'Salle::bonus/$1');
$routes->post('salle/(:num)/like', 'Salle::like/$1');
$routes->post('salle/(:num)/suivante', 'Salle::suivante/$1');

// Salles créées par les visiteurs
$routes->get('salles-visiteurs', [Salle::class, 'listeVisiteurs']);
$routes->get('salles/creer', [Salle::class, 'creer']);
$routes->post('salles/creer', [Salle::class, 'creer']);
$routes->get('salle/(:num)/gerer', 'Salle::gerer/$1');
$routes->post('salle/(:num)/element/ajouter', 'Salle::ajouterElement/$1');
$routes->post('salle/(:num)/question/ajouter', 'Salle::ajouterQuestion/$1');
$routes->post('salle/(:num)/supprimer', 'Salle::supprimer/$1');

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

$routes->get('gardien', 'Gardien::index');
$routes->post('gardien/verifier', 'Gardien::verifier');

$routes->get('visiteur/creer', [Visiteur::class, 'creer']);
$routes->post('visiteur/creer', [Visiteur::class, 'creer']);