<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Root redirect
$routes->get('/', static function () {
    return redirect()->to('/recipes');
});

// ---------- WEB ROUTES ----------
$routes->group('recipes', static function ($routes) {
    $routes->get('/', 'RecipeController::index');
    $routes->get('new', 'RecipeController::new');
    $routes->post('create', 'RecipeController::create');
    $routes->get('(:num)', 'RecipeController::show/$1');
    $routes->get('(:num)/edit', 'RecipeController::edit/$1');
    $routes->post('(:num)/update', 'RecipeController::update/$1');
    $routes->post('(:num)/delete', 'RecipeController::delete/$1');
});

// ---------- API ROUTES ----------
$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
    $routes->resource('recipes',    ['controller' => 'RecipeApiController']);
    $routes->resource('categories', ['controller' => 'CategoryApiController']);
});