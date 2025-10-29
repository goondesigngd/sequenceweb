<?php

ob_start();

ini_set("session.gc_maxlifetime", 28800);

// Start PHP session
session_cache_limiter("nocache");
session_start();

// Rodrigo 15/05/2020
// necessário deixar este erros ativos
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
// header("Access-Control-Allow-Headers: Access-Control-Allow-Origin, X-Requested-With, Content-Type, Accept, Origin, Authorization");
header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS");

//$GLOBALS['global_sequence_session_date'] = "";

/**
 * GOON DESIGN E TECNOLOGIA LTDA
 * Index onde iniciará a listagem das rodas
 * para todos os servicos disponíveis no sequence
 */

// Quando distribuido em subdominos distintos ao sequence.
//$dir_base = '../../subdominio.dominio.com.br/engine/..';
$dir_base = __DIR__;

require $dir_base . '/vendor/autoload.php';

App\Tools\Main::initialize();

$configuration = ['settings' => ['displayErrorDetails' => true]];
$c = new \Slim\Container($configuration);
$app = new \App\Tools\Routes($c);

$options = ['ip' => getenv("IP")];

// Register with container
$container = $app->getContainer();
$container['csrf'] = function ($c) {
    return new \Slim\Csrf\Guard;
};

// Register provider
$container['flash'] = function () {
    return new \Slim\Flash\Messages();
};

// http://www.slimframework.com/docs/v3/cookbook/ip-address.html
$checkProxyHeaders = true;
$trustedProxies = ['10.0.0.1', '10.0.0.2'];
$app->add(new RKA\Middleware\IpAddress($checkProxyHeaders, $trustedProxies));

// $app -> options('/{routes:.+}', function($request, $response, $args) {
//     return $response->withStatus(200)
//     -> withHeader('Access-Control-Allow-Origin', 'http://localhost:4200')
//     -> withHeader('Access-Control-Allow-Headers', 'Access-Control-Allow-Origin, X-Requested-With, Content-Type, Accept, Origin, Authorization')
//     -> withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
// });

// $app -> add(function($req, $res, $next) {
//     $response = $next($req, $res);
//     return $response
//     -> withHeader('Access-Control-Allow-Origin', 'http://localhost:4200')
//     -> withHeader('Access-Control-Allow-Headers', 'Access-Control-Allow-Origin, X-Requested-With, Content-Type, Accept, Origin, Authorization')
//     -> withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
// });

// $app->add(new Tuupola\Middleware\Cors([
//     "origin" => ["http://localhost:4200"],
//     "methods" => ["GET", "POST", "PUT", "PATCH", "DELETE", "OPTIONS"],
//     "headers.allow" => ["Origin", "Content-Type", "Authorization", "Accept", "X-Requested-With", "Access-Control-Allow-Origin"],
//     "headers.expose" => [],
//     "credentials" => false,
//     "cache" => 0,
// ]));

// Register middleware for all routes
// If you are implementing per-route checks you must not add this
//$app -> add($container -> get('csrf'));
//$app -> add(new Controller($container));

require $dir_base . '/routes/web.php';
require $dir_base . '/routes/api.php';
require $dir_base . '/routes/backend.php';

/**
 * RUN
 */

$app->run();


ob_end_flush();