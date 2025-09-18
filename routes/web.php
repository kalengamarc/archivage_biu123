<?php

use App\Router;
use App\Controllers\HomeController;
use App\Controllers\DocumentController;
use App\Models\Document;

// Page d'accueil
$router->get('/', function() {
    $controller = new HomeController();
    return $controller->index();
});

// Routes pour les documents
$router->get('/documents', function() {
    $controller = new DocumentController();
    return $controller->index();
});

$router->get('/documents/create', function() {
    $controller = new DocumentController();
    return $controller->create();
});

$router->post('/documents', function() {
    $controller = new DocumentController();
    return $controller->store();
});

$router->get('/documents/{id}', function($id) {
    $controller = new DocumentController();
    return $controller->show($id);
});

$router->post('/documents/{id}/delete', function($id) {
    $controller = new DocumentController();
    return $controller->delete($id);
});

// Gestion des erreurs 404
$router->notFound(function() {
    header('HTTP/1.0 404 Not Found');
    echo view('errors.404');
});
