<?php
session_start();

spl_autoload_register(function ($class_name) {
    if (file_exists(__DIR__ . '/controllers/' . $class_name . '.php')) {
        require_once __DIR__ . '/controllers/' . $class_name . '.php';
    } elseif (file_exists(__DIR__ . '/models/' . $class_name . '.php')) {
        require_once __DIR__ . '/models/' . $class_name . '.php';
    }
});

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$basePath = '/lp3_trabalhofinal';
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

if (empty($uri)) {
    $uri = '/';
}

$rotas = [
    // Site Público
    '/'                     => ['controller' => 'SiteController',      'metodo' => 'index',     'publica' => true],
    '/catalogo'             => ['controller' => 'SiteController',      'metodo' => 'catalogo',  'publica' => true],
    '/detalhes'             => ['controller' => 'SiteController',      'metodo' => 'detalhes',  'publica' => true],

    // Autenticação
    '/login'                => ['controller' => 'AuthController',      'metodo' => 'login',     'publica' => true],
    '/logout'               => ['controller' => 'AuthController',      'metodo' => 'logout',    'publica' => true],

    // Usuários (Administradores)
    '/usuarios'             => ['controller' => 'UsuarioController',   'metodo' => 'index'],
    '/usuarios/adicionar'   => ['controller' => 'UsuarioController',   'metodo' => 'adicionar'],
    '/usuarios/editar'      => ['controller' => 'UsuarioController',   'metodo' => 'editar'],
    '/usuarios/excluir'     => ['controller' => 'UsuarioController',   'metodo' => 'excluir'],

    // Entidade 1: Categorias
    '/categorias'           => ['controller' => 'CategoriaController', 'metodo' => 'index'],
    '/categorias/adicionar' => ['controller' => 'CategoriaController', 'metodo' => 'adicionar'],
    '/categorias/editar'    => ['controller' => 'CategoriaController', 'metodo' => 'editar'],
    '/categorias/excluir'   => ['controller' => 'CategoriaController', 'metodo' => 'excluir'],

    // Entidade 2: Produtos
    '/produtos'             => ['controller' => 'ProdutoController',   'metodo' => 'index'],
    '/produtos/adicionar'   => ['controller' => 'ProdutoController',   'metodo' => 'adicionar'],
    '/produtos/editar'      => ['controller' => 'ProdutoController',   'metodo' => 'editar'],
    '/produtos/excluir'     => ['controller' => 'ProdutoController',   'metodo' => 'excluir'],
];

if (array_key_exists($uri, $rotas)) {
    $rotaAtual = $rotas[$uri];

    if (empty($rotaAtual['publica']) && !isset($_SESSION['usuario_id'])) {
        $_SESSION['erro'] = "Acesso restrito! Faça login para entrar no painel.";
        header('Location: /lp3_trabalhofinal/login');
        exit();
    }

    $controllerName = $rotaAtual['controller'];
    $metodo = $rotaAtual['metodo'];

    $controller = new $controllerName();
    $controller->$metodo();
} else {
    http_response_code(404);
    require __DIR__ . '/views/404.php';
}