<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});


//Rotas de autenticação
$router->post('/v1/login', 'AuthController@login');
$router->get('/v1/usuario', ['middleware' => 'auth', 'uses' => 'AuthController@usuario']);
$router->get('/v1/usuario/{id}', ['middleware' => 'auth', 'uses' => 'AuthController@usuarioId']);
$router->post('/v1/logout', ['middleware' => 'auth', 'uses' => 'AuthController@logout']);

//Timeout
$router->get('/timeout/limiteExcedido',['middleware' => ['auth', 'timeout'], 'uses' => 'TimeoutController@limiteExcedido']);
$router->get('/timeout/limiteOk',['middleware' => ['auth', 'timeout'], 'uses' => 'TimeoutController@limiteOk']);
