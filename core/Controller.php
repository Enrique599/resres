<?php


class Controller
{
    /**
     * Renderiza una vista pasándole variables.
     *
     * @param string $view  Ruta relativa a /app/views/ sin extensión, e.g. 'cliente/index'
     * @param array  $data  Variables que estarán disponibles en la vista
     */
    protected function render(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = BASE_PATH . '/app/views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            die("Vista no encontrada: $viewFile");
        }

        require $viewFile;
    }


    protected function redirect(string $controller, string $action = 'index', array $params = []): void
    {
        $url = BASE_URL . '?controller=' . $controller . '&action=' . $action;
        foreach ($params as $k => $v) {
            $url .= '&' . urlencode($k) . '=' . urlencode($v);
        }
        header('Location: ' . $url);
        exit;
    }
}
