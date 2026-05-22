<?php


class ClienteController extends Controller
{
    private ClienteModel $model;

    public function __construct()
    {
        $this->model = new ClienteModel();
    }

    // GET/POST  ?controller=cliente&action=index
    public function index(): void
    {
        $guardado = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $required = ['nombre','ap_paterno','telefono','contrasena','direccion','cp'];
            if ($this->allSet($required)) {
                $this->model->create([
                    'nombre'     => trim($_POST['nombre']),
                    'ap_paterno' => trim($_POST['ap_paterno']),
                    'telefono'   => trim($_POST['telefono']),
                    'contrasena' => $_POST['contrasena'],
                    'direccion'  => trim($_POST['direccion']),
                    'cp'         => trim($_POST['cp']),
                ]);
                $guardado = true;
            }
        }

        $hora = (int)date('H');
        if ($hora >= 6  && $hora < 12) $saludo = '☀️ ¡Buenos días!';
        elseif ($hora >= 12 && $hora < 19) $saludo = '🌤️ ¡Buenas tardes!';
        else $saludo = '🌙 ¡Buenas noches!';

        $this->render('cliente/index', [
            'page_id'    => 'clientes',
            'page_title' => 'Registro de Clientes',
            'saludo'     => $saludo,
            'clientes'   => $this->model->getAll(),
            'guardado'   => $guardado,
        ]);
    }


    public function modificar(): void
    {
        $id  = (int)($_GET['id'] ?? 0);
        $row = $this->model->getById($id);

        if (!$row) {
            $this->redirect('cliente');
        }

        $this->render('cliente/modificar', [
            'page_id'    => 'clientes',
            'page_title' => 'Modificar Cliente',
            'cliente'    => $row,
        ]);
    }


    public function actualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update([
                'id'         => (int)$_POST['id'],
                'nombre'     => trim($_POST['nombre']),
                'ap_paterno' => trim($_POST['ap_paterno']),
                'telefono'   => trim($_POST['telefono']),
                'contrasena' => $_POST['contrasena'] ?? '',
                'direccion'  => trim($_POST['direccion']),
                'cp'         => trim($_POST['cp']),
            ]);
        }
        $this->redirect('cliente');
    }

  
    public function eliminar(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->model->delete($id);
        }
        $this->redirect('cliente');
    }

  
    public function reporte(): void
    {
        require_once BASE_PATH . '/app/views/cliente/reporte_pdf.php';
        generarReporteClientes($this->model->getAllForReport(), $this->model->count());
    }



    private function allSet(array $keys): bool
    {
        foreach ($keys as $k) {
            if (!isset($_POST[$k]) || $_POST[$k] === '') return false;
        }
        return true;
    }
}
