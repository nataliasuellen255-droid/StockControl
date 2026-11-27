
<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Rotas de autenticação (não precisam de login)
$routes->get('cadastro', 'Auth::cadastro');
$routes->post('cadastro/salvar', 'Auth::salvar');

$routes->get('login', 'Auth::login');
$routes->post('login/entrar', 'Auth::entrar');

// Rotas protegidas (precisam de login)
$routes->group('', ['filter' => 'auth'], static function ($routes) {

    $routes->get('/', 'Home::index');

    $routes->get('produtos', 'Produtos::index');
    $routes->get('produtos/criar', 'Produtos::criar');
    $routes->post('produtos/salvar', 'Produtos::salvar');
    $routes->get('produtos/editar/(:num)', 'Produtos::editar/$1');
    $routes->post('produtos/atualizar/(:num)', 'Produtos::atualizar/$1');
    $routes->get('produtos/excluir/(:num)', 'Produtos::excluir/$1');

    $routes->get('relatorios', 'Relatorios::index');

    $routes->get('sair', 'Auth::sair');

});
