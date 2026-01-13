<?php

namespace App\Core;

class Router
{

    public $rutasGET = [];
    public $rutasPOST = [];

    public function get($url, $fn)
    {
        $this->rutasGET[$url] = $fn;
    }

    public function post($url, $fn)
    {
        $this->rutasPOST[$url] = $fn;
    }

    public function comprobarRutas()
    {
        session_start();

        // Forzamos al navegador a NO guardar la página en caché
        header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
        header("Pragma: no-cache"); // HTTP 1.0.
        header("Expires: 0"); // Proxies.

        $auth = $_SESSION['login'] ?? null;


        // --- Boilerplate Note: Definir aquí o inyectar rutas protegidas ---
        $rutasProtegidas = [''];

        $metodo = $_SERVER['REQUEST_METHOD'];

        // Obtener la URL
        $urlActual = $_SERVER['REQUEST_URI'] ?? '/';

        // Quitar los parámetros GET (ej: ?id=1)
        $urlActual = strtok($urlActual, '?');

        // Si la url no es la raíz "/" y termina en "/", quítale el último caracter
        if ($urlActual !== '/' && substr($urlActual, -1) === '/') {
            $urlActual = rtrim($urlActual, '/');
        }

        if ($metodo === 'GET') {
            $fn = $this->rutasGET[$urlActual] ?? null;
        } else {
            $fn = $this->rutasPOST[$urlActual] ?? null;
        }

        // Proteger las rutas
        if (in_array($urlActual, $rutasProtegidas) && !$auth) {
            header('Location: /');
            exit;
        }

        if ($fn) {
            call_user_func($fn, $this);
        } else {
            // Puedes mejorar esto con una vista 404
            http_response_code(404);
            echo "Página No Encontrada (404)";
        }
    }

    // Método para renderizar las vistas
    public function render($view, $datos = [])
    {
        foreach ($datos as $key => $value) {
            $$key = $value;
        }

        // __DIR__ es: /var/www/html/app/Core
        // dirname(__DIR__, 2) nos lleva dos niveles arriba: /var/www/html
        $rootPath = dirname(__DIR__, 2); 

        ob_start(); 
        
        // Buscamos en la carpeta views de la raíz
        include $rootPath . "/views/$view.php";
        
        $contenido = ob_get_clean(); 
        
        // Buscamos el layout en la raíz también
        include $rootPath . "/views/layout.php";
    }
}
