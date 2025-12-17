<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\VentasModel;
use App\Models\DetalleVentaModel;
use App\Models\ProductosModel;
use App\Models\ClientesModel;
use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Ventas extends BaseController
{
    protected $ventas;
    protected $detalleVentas;
    protected $productos, $clientes;

    public function __construct()
    {
        $this->ventas = new VentasModel();
        $this->detalleVentas = new DetalleVentaModel();
        $this->productos = new ProductosModel();
        $this->clientes = new ClientesModel();

    }

    // NUEVA VENTA (POS)
    public function index()
    {
        $productos = $this->productos->where('activo', 1)->findAll();
        $clientes = $this->clientes->where('activo', 1)->findAll();
        
        $data = [
            'titulo'    => 'Nueva Venta',
            'productos' => $productos,
            'clientes' => $clientes

        ];

        echo view('cuerpo');
        echo view('ventas/nuevo', $data);
        echo view('abajito');
    }

    public function guardar()
    {
       
        $productosPost = $this->request->getPost('productos');
        $session = session();

        if (!$productosPost) {
            return redirect()->back()->with('error', 'No hay productos');
        }

        $total = 0;

        foreach ($productosPost as $p) {
            if ($p['cantidad'] > 0) {
                $producto = $this->productos->find($p['id']);

                if ($producto['inventariable'] == 1 &&
                    $producto['stock_minimo'] < $p['cantidad']) {

                    return redirect()->back()
                        ->with('error', 'Stock insuficiente: '.$producto['nombre']);
                }

                $total += $p['cantidad'] * $p['precio'];
            }
        }

        if ($total <= 0) {
            return redirect()->back()->with('error','Seleccione productos');
        }

        // INSERT VENTA

        $idVenta = $this->ventas->insert([
            'id_usuario' => $session->id_usuario,
            'id_cliente' => 1,
            'total' => $total,
            'activo' => 1
        ]);

        // DETALLE + STOCK
        foreach ($productosPost as $p) {
            if ($p['cantidad'] > 0) {

                $subtotal = $p['cantidad'] * $p['precio'];


                $this->detalleVentas->insert([
                    'id_venta' => $idVenta,
                    'id_producto' => $p['id'],
                    'cantidad' => $p['cantidad'],
                    'precio' => $p['precio'],
                    'subtotal' => $subtotal
                ]);

                $producto = $this->productos->find($p['id']);

                if ($producto['inventariable'] == 1) {
                    if($producto ['stock_minimo'] <$p['cantidad']){
                        return redirect()->back()
                    ->with('error', 'Stock insuficiente en ' . $producto['nombre']);
                    }

                    $this->productos->update($p['id'], [
                        'stock_minimo' =>
                            $producto['stock_minimo'] - $p['cantidad']
                    ]);
                }
                $subtotal = $p['cantidad'] * $p['precio'];
                $this->detalleVentas->insert([
                    'id_venta'    => $idVenta,
                    'id_producto' => $p['id'],
                    'cantidad'    => $p['cantidad'],
                    'precio'      => $p['precio'],
                    'subtotal'    => $subtotal
                 ]);
            }
        }

        return redirect()->to(base_url('ventas'))
            ->with('success','Venta realizada');
    }
    public function ver($idVenta)
    {
        $venta = $this->ventas
            ->select('ventas.*, usuarios.nombre')
            ->join('usuarios', 'usuarios.id = ventas.id_usuario')
            ->where('ventas.id', $idVenta)
            ->first();

        $detalle = $this->detalleVentas
            ->select('detalle_venta.*, productos.nombre')
            ->join('productos', 'productos.id = detalle_venta.id_producto')
            ->where('id_venta', $idVenta)
            ->findAll();

        $data = [
            'titulo'  => 'Detalle de Venta',
            'venta'   => $venta,
            'detalle' => $detalle
        ];

        echo view('cuerpo');
        echo view('ventas/ver', $data);
        echo view('abajito');
    }

    public function ticket($idVenta)
    {
        // DATOS DE LA VENTA
        $venta = $this->ventas
            ->select('ventas.*, usuarios.nombre')
            ->join('usuarios', 'usuarios.id = ventas.id_usuario')
            ->where('ventas.id', $idVenta)
            ->first();

        if (!$venta) {
            return redirect()->back()->with('error', 'Venta no encontrada');
        }

        // DETALLE
        $detalle = $this->detalleVentas
            ->select('detalle_venta.*, productos.nombre')
            ->join('productos', 'productos.id = detalle_venta.id_producto')
            ->where('id_venta', $idVenta)
            ->findAll();

        // HTML DEL PDF
        $html = view('ventas/ticket', [
            'venta'   => $venta,
            'detalle' => $detalle
        ]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper([0,0,226,600], 'portrait'); // tamaño ticket
        $dompdf->render();
        $dompdf->stream("ticket_venta_$idVenta.pdf", ['Attachment' => false]);
    }

    public function listado()
    {

        $ventas = $this->ventas
            ->select('ventas.id, ventas.total, ventas.fecha, usuarios.nombre')
            ->join('usuarios', 'usuarios.id = ventas.id_usuario')
            ->orderBy('ventas.id', 'DESC')
            ->findAll();

        $data = [
            'titulo' => 'Listado de Ventas',
            'ventas' => $ventas
        ];

        echo view('cuerpo');
        echo view('ventas/listado', $data);
        echo view('abajito');
    }

    public function grafico()
    {
        $ventas = $this->ventas
            ->select("DATE(fecha) as fecha, SUM(total) as total")
            ->where('activo', 1)
            ->groupBy('DATE(fecha)')
            ->orderBy('fecha', 'ASC')
            ->findAll();

        $data = [
            'titulo' => 'Reporte de Ventas',
            'ventas' => $ventas
        ];

        echo view('cuerpo');
        echo view('ventas/grafico', $data);
        echo view('abajito');
    }


    public function datosGrafico($dias = 7)
    {
        $ventas = $this->ventas
            ->select("DATE(fecha) as fecha, SUM(total) as total")
            ->where('activo', 1)
            ->where('fecha >=', date('Y-m-d', strtotime("-$dias days")))
            ->groupBy('DATE(fecha)')
            ->orderBy('fecha', 'ASC')
            ->findAll();

        $labels = [];
        $data   = [];

        foreach ($ventas as $v) {
            $labels[] = $v['fecha'];
            $data[]   = (float) $v['total'];
        }

        return $this->response->setJSON([
            'labels' => $labels,
            'data'   => $data
        ]);
    }

    public function exportarExcel()
    {
        $ventas = $this->ventas
            ->select('ventas.id, ventas.fecha, usuarios.nombre as usuario, ventas.total')
            ->join('usuarios', 'usuarios.id = ventas.id_usuario')
            ->where('ventas.activo', 1)
            ->orderBy('ventas.fecha', 'DESC')
            ->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Fecha');
        $sheet->setCellValue('C1', 'Usuario');
        $sheet->setCellValue('D1', 'Total');

        $fila = 2;
        foreach ($ventas as $v) {
            $sheet->setCellValue('A' . $fila, $v['id']);
            $sheet->setCellValue('B' . $fila, $v['fecha']);
            $sheet->setCellValue('C' . $fila, $v['usuario']);
            $sheet->setCellValue('D' . $fila, $v['total']);
            $fila++;
        }

        $nombreArchivo = 'reporte_ventas_' . date('Ymd_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$nombreArchivo\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

}
