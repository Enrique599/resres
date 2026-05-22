<?php


class VentaController extends Controller
{
    private VentaModel   $model;
    private ClienteModel $clienteModel;

    public function __construct()
    {
        $this->model        = new VentaModel();
        $this->clienteModel = new ClienteModel();
    }


    public function index(): void
    {
        $guardado = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $required = ['fecha','realizacion','total','id_cliente','total_piezas'];
            if ($this->allSet($required)) {
                $this->model->create([
                    'fecha'        => $_POST['fecha'],
                    'realizacion'  => trim($_POST['realizacion']),
                    'total'        => (float)$_POST['total'],
                    'id_cliente'   => (int)$_POST['id_cliente'],
                    'total_piezas' => (int)$_POST['total_piezas'],
                ]);
                $guardado = true;
            }
        }

        $this->render('venta/index', [
            'page_id'    => 'ventas',
            'page_title' => 'Registro de Ventas',
            'ventas'     => $this->model->getAll(),
            'clientes'   => $this->clienteModel->getAll(),
            'guardado'   => $guardado,
        ]);
    }

    public function modificar(): void
    {
        $id  = (int)($_GET['id'] ?? 0);
        $row = $this->model->getById($id);

        if (!$row) {
            $this->redirect('venta');
        }

        $this->render('venta/modificar', [
            'page_id'    => 'ventas',
            'page_title' => 'Modificar Venta',
            'venta'      => $row,
            'clientes'   => $this->clienteModel->getAll(),
        ]);
    }


    public function actualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update([
                'id'           => (int)$_POST['id'],
                'fecha'        => $_POST['fecha'],
                'realizacion'  => trim($_POST['realizacion']),
                'total'        => (float)$_POST['total'],
                'id_cliente'   => (int)$_POST['id_cliente'],
                'total_piezas' => (int)$_POST['total_piezas'],
            ]);
        }
        $this->redirect('venta');
    }


    public function eliminar(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->model->delete($id);
        }
        $this->redirect('venta');
    }

    private function allSet(array $keys): bool
    {
        foreach ($keys as $k) {
            if (!isset($_POST[$k]) || $_POST[$k] === '') return false;
        }
        return true;
    }
}
