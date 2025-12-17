<?php

namespace App\Controllers;

use App\Models\ProductosModel;
use App\Models\CategoriasModel;
use App\Models\UnidadesModel;

class Productos extends BaseController
{
    protected $productos;
    protected $unidades;
    protected $categorias;

    public function __construct()
    {
        $this->productos = new ProductosModel();
        $this->unidades = new UnidadesModel();
        $this->categorias = new CategoriasModel();
    }

    public function index($activo = 1)
    {
        $productos = $this->productos
            ->where('activo', $activo)
            ->findAll();

        $data = [
            'titulo' => 'Productos',
            'datos'  => $productos
        ];

        echo view('cuerpo');
        echo view('productos/productos', $data);
        echo view('abajito');
    }

         public function eliminados($activo = 0)
    {
        $productos = $this->productos
            ->where('activo', $activo)
            ->findAll();

        $data = [
            'titulo' => 'Productos Eliminadas',
            'datos'  => $productos
        ];

        echo view('cuerpo');
        echo view('productos/eliminados', $data);
        echo view('abajito');
    }

    public function nuevo()
    {
        $unidades = $this->unidades->where('activo', 1)->findAll();
        $categorias = $this->categorias->where('activo', 1)->findAll(); 
        $data = [
            'titulo' => 'Agregar Producto', 'unidades'=>$unidades, 'categorias'=>$categorias ];

        echo view('cuerpo');
        echo view('productos/nuevo', $data);
        echo view('abajito');
    }

    public function insertar()
    {
        if($this->request->getMethod() == 'POST' ){
        $this->productos->save(['codigo'=> $this->request->getPost('codigo'), 
        'nombre'=> $this->request->getPost('nombre'), 
        'precios_venta'=> $this->request->getPost('precios_venta'), 
        'precios_compra'=> $this->request->getPost('precios_compra'),
        'stock_minimo'=> $this->request->getPost('stock_minimo'),
        'inventariable'=> $this->request->getPost('inventariable'),
        'id_unidad'=> $this->request->getPost('id_unidad'),
        'id_categoria'=> $this->request->getPost('id_categoria'),
        ]);
        return redirect()->to(base_url().'/productos');
        }else{
             $data = ['titulo' => 'Agregar Productos', 
            'validation'=> $this->validator];
             

        echo view('cuerpo');
        echo view('productos/nuevo', $data);
        echo view('abajito');
        }
    }

    public function editar($id)
    {
        $unidades = $this->unidades->where('activo', 1)->findAll();
        $categorias = $this->categorias->where('activo', 1)->findAll();
        $productos = $this->productos->where('id', $id)->first();
        $data = ['titulo' => 'Editar Producto', 'unidades'=>$unidades, 'categorias'=>$categorias, 'productos'=> $productos ];


        echo view('cuerpo');
        echo view('productos/editar', $data);
        echo view('abajito');
    }

    public function actualizar()
    {
        $this->productos->update($this->request->getPost('id'),[
        'codigo'=> $this->request->getPost('codigo'), 
        'nombre'=> $this->request->getPost('nombre'), 
        'precios_venta'=> $this->request->getPost('precios_venta'), 
        'precios_compra'=> $this->request->getPost('precios_compra'),
        'stock_minimo'=> $this->request->getPost('stock_minimo'),
        'inventariable'=> $this->request->getPost('inventariable'),
        'id_unidad'=> $this->request->getPost('id_unidad'),
        'id_categoria'=> $this->request->getPost('id_categoria'),
        ]);
        return redirect()->to(base_url().'/productos');
        
    }
     public function eliminar($id)
    {
        $this->productos->update($id, ['activo'=> 0]);
        return redirect()->to(base_url().'/productos');
    }
         public function reingresar($id)
    {
        $this->productos->update($id, ['activo'=> 1]);
        return redirect()->to(base_url().'/productos');
    }

}
