<?php


class PrendaController extends Controller
{
    private PrendaModel $model;

    public function __construct()
    {
        $this->model = new PrendaModel();
    }

    // GET/POST  ?controller=prenda&action=index
    public function index(): void
    {
        $guardado = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['prendas'], $_POST['num_piezas']) && $_POST['prendas'] !== '') {
                $this->model->create([
                    'prendas'    => trim($_POST['prendas']),
                    'num_piezas' => (int)$_POST['num_piezas'],
                ]);
                $guardado = true;
            }
        }

        $hora = (int)date('H');
        if ($hora >= 6  && $hora < 12) $saludo = '☀️ ¡Buenos días!';
        elseif ($hora >= 12 && $hora < 19) $saludo = '🌤️ ¡Buenas tardes!';
        else $saludo = '🌙 ¡Buenas noches!';

        $this->render('prenda/index', [
            'page_id'    => 'prendas',
            'page_title' => 'Registro de Prendas',
            'saludo'     => $saludo,
            'prendas'    => $this->model->getAll(),
            'guardado'   => $guardado,
        ]);
    }

    public function modificar(): void
    {
        $id  = (int)($_GET['id'] ?? 0);
        $row = $this->model->getById($id);

        if (!$row) {
            $this->redirect('prenda');
        }

        $this->render('prenda/modificar', [
            'page_id'    => 'prendas',
            'page_title' => 'Modificar Prenda',
            'prenda'     => $row,
        ]);
    }


    public function actualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update([
                'id'         => (int)$_POST['id'],
                'prendas'    => trim($_POST['prendas']),
                'num_piezas' => (int)$_POST['num_piezas'],
            ]);
        }
        $this->redirect('prenda');
    }

    public function eliminar(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->model->delete($id);
        }
        $this->redirect('prenda');
    }
}
