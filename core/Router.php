<?php


class Router
{
    public static function dispatch(): void
    {
        $controller = $_GET['controller'] ?? 'dashboard';
        $action     = $_GET['action']     ?? 'index';

        
        $controller = preg_replace('/[^a-zA-Z]/', '', $controller);
        $action     = preg_replace('/[^a-zA-Z]/', '', $action);

        
        $class = ucfirst(strtolower($controller)) . 'Controller';
        $file  = BASE_PATH . '/app/controllers/' . $class . '.php';

        if (!file_exists($file)) {
            self::notFound("Controlador '$class' no encontrado.");
            return;
        }

        require_once $file;

        if (!class_exists($class)) {
            self::notFound("Clase '$class' no definida.");
            return;
        }

        $obj = new $class();

        if (!method_exists($obj, $action)) {
            self::notFound("Acción '$action' no existe en '$class'.");
            return;
        }

        $obj->$action();
    }

    private static function notFound(string $msg): void
    {
        http_response_code(404);
        echo '<h2>404 — ' . htmlspecialchars($msg) . '</h2>';
    }
}
