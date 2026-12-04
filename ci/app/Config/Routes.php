<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Escape;
use App\Controllers\Home;

/** @var RouteCollection $routes */
$routes->get('/', [Home::class, 'index']);

$routes->get('/', [Escape::class, 'index']);
$routes->get('escape', [Escape::class, 'index']);
$routes->post('escape/verifier', [Escape::class, 'verifier']);

$routes->get('escape/etape2', [Escape::class, 'etape2']);
$routes->post('escape/verifier2', [Escape::class, 'verifier2']);

$routes->get('escape/etape3', [Escape::class, 'etape3']);
$routes->post('escape/verifier3', [Escape::class, 'verifier3']);

$routes->get('escape/etape4', [Escape::class, 'etape4']);
$routes->post('escape/verifier4', [Escape::class, 'verifier4']);

$routes->get('escape/etape1', 'Escape::index');
$routes->post('escape/etape1/verifier', 'Escape::verifier1');