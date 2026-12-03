<?php

use App\Controllers\Home;
use CodeIgniter\Router\RouteCollection;
use App\Controllers\Escape;

/** @var RouteCollection $routes */
$routes->get('/', [Home::class, 'index']);

$routes->get('escape', [Escape::class, 'index']);
$routes->post('escape/verifier', [Escape::class, 'verifier']);

$routes->get('escape/etape2', [Escape::class, 'etape2']);
$routes->post('escape/verifier2', [Escape::class, 'verifier2']);