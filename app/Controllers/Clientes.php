<?php

namespace App\Controllers;

use App\Models\ClientesModel;

class Clientes extends BaseController
{
    protected $clientes;

    public function __construct()
    {
        $this->clientes = new ClientesModel();
    }

    public function index($activo = 1)
    {
        $clientes = $this->clientes
            ->where('activo', $activo)
            ->findAll();

        $data = [
            'titulo' => 'Clientes',
            'datos'  => $clientes
        ];

        echo view('cuerpo');
        echo view('clientes/clientes', $data);
        echo view('abajito');
    }

         public function eliminados($activo = 0)
    {
        $clientes = $this->clientes
            ->where('activo', $activo)
            ->findAll();

        $data = [
            'titulo' => 'Clientes Eliminados',
            'datos'  => $clientes
        ];

        echo view('cuerpo');
        echo view('clientes/eliminados', $data);
        echo view('abajito');
    }

    public function nuevo()
    {
        $data = [
            'titulo' => 'Agregar Cliente', ];

        echo view('cuerpo');
        echo view('clientes/nuevo', $data);
        echo view('abajito');
    }

    public function insertar()
    {
        if($this->request->getMethod() == 'POST' ){
        $this->clientes->save([ 
        'nombre'=> $this->request->getPost('nombre'), 
        'direccion'=> $this->request->getPost('direccion'), 
        'telefono'=> $this->request->getPost('telefono'),
        'correo'=> $this->request->getPost('correo'),
        ]);
        return redirect()->to(base_url().'/clientes');
        }else{
             $data = ['titulo' => 'Agregar Clientes', 
            'validation'=> $this->validator];
             

        echo view('cuerpo');
        echo view('clientes/nuevo', $data);
        echo view('abajito');
        }
    }

    public function editar($id)
    {

        $clientes = $this->clientes->where('id', $id)->first();
        $data = ['titulo' => 'Editar Cliente', 'clientes'=> $clientes ];


        echo view('cuerpo');
        echo view('clientes/editar', $data);
        echo view('abajito');
    }

    public function actualizar()
    {
        $this->clientes->update($this->request->getPost('id'),[
        'nombre'=> $this->request->getPost('nombre'), 
        'direccion'=> $this->request->getPost('direccion'), 
        'telefono'=> $this->request->getPost('telefono'),
        'correo'=> $this->request->getPost('correo'),
        ]);
        return redirect()->to(base_url().'/clientes');
        
    }
     public function eliminar($id)
    {
        $this->clientes->update($id, ['activo'=> 0]);
        return redirect()->to(base_url().'/clientes');
    }
         public function reingresar($id)
    {
        $this->clientes->update($id, ['activo'=> 1]);
        return redirect()->to(base_url().'/clientes');
    }
}
