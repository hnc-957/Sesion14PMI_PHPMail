<?php
// ============================================
// FRONT CONTROLLER
// ============================================

// Mostrar errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Obtener la URL
$url = isset($_GET['url']) ? $_GET['url'] : '';

// Limpiar URL
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);

// Dividir la URL
$params = explode('/', $url);

// Determinar controlador y acción
$controllerName = isset($params[0]) && $params[0] !== '' 
    ? ucfirst($params[0]) . 'Controller' 
    : 'CorreoController';

$action = isset($params[1]) && $params[1] !== '' 
    ? $params[1] 
    : 'index';

// Ruta del controlador
$controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';

// Verificar si existe el controlador
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    if (class_exists($controllerName)) {
        $controller = new $controllerName();
        
        if (method_exists($controller, $action)) {
            $controller->$action();
        } else {
            die("Error: Método '$action' no existe");
        }
    } else {
        die("Error: Clase '$controllerName' no encontrada");
    }
} else {
    die("Error: Controlador '$controllerName' no encontrado");
}
?>