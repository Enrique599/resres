<?php


class DashboardController extends Controller
{
    public function index(): void
    {
        $clientes = new ClienteModel();
        $ventas   = new VentaModel();
        $prendas  = new PrendaModel();

        $hora = (int)date('H');
        if ($hora >= 6  && $hora < 12) $saludo = '☀️ ¡Buenos días!';
        elseif ($hora >= 12 && $hora < 19) $saludo = '🌤️ ¡Buenas tardes!';
        else $saludo = '🌙 ¡Buenas noches!';

        $ventasMes = $ventas->getPerMonth();
        $labels    = array_column($ventasMes, 'mes');
        $totales   = array_column($ventasMes, 'total');

        $this->render('dashboard/index', [
            'page_id'         => 'dashboard',
            'page_title'      => 'Dashboard',
            'saludo'          => $saludo,
            'total_clientes'  => $clientes->count(),
            'total_ventas'    => $ventas->count(),
            'total_prendas'   => $prendas->count(),
            'monto_total'     => $ventas->sumTotal(),
            'labels'          => $labels,
            'totales'         => $totales,
            'ultimos_clientes'=> $clientes->getLast5(),
            'ultimas_ventas'  => $ventas->getLast5(),
        ]);
    }
}
