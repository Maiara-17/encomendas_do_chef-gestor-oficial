<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

define('ACCESS_ALLOWED', true); // <--- ESSA LINHA É IMPORTANTE

session_start();

// AUTOLOADER SIMPLES E INFALÍVEL — SÓ ISSO JÁ CARREGA TUDO
require_once __DIR__ . '/src/Core/Autoloader.php';  // agora é só um arquivo com spl_autoload_register puro
// NÃO PRECISA MAIS DE \Core\Autoloader::register() — já está sendo chamado dentro do arquivo

// === O RESTO DO SEU CÓDIGO CONTINUA EXATAMENTE ASSIM ===
$controller = $_GET['controller'] ?? 'Dashboard';
$action     = $_GET['action'] ?? 'index';

if ($controller === '' || $controller === null) {
    $controller = 'Dashboard';
    $action = 'index';
}

$controllerClass = 'Controllers\\' . ucfirst($controller) . 'Controller';

if (!class_exists($controllerClass)) {
    die("Controller não encontrado: $controllerClass");
}

$controllerInstance = new $controllerClass();

if (!method_exists($controllerInstance, $action)) {
    die("Ação não encontrada: $action no controller $controllerClass");
}

$controllerInstance->$action();