<?php

namespace App\Controllers;

use App\Models\CategoriasModel;

class Categorias extends BaseController
{
    protected $categorias;

    public function __construct()
    {
        $this->categorias = new CategoriasModel();
    }

    public function index($activo = 1)
    {
        $categorias = $this->categorias
            ->where('activo', $activo)
            ->findAll();

        $data = [
            'titulo' => 'Categorias',
            'datos'  => $categorias
        ];

        echo view('cuerpo');
        echo view('categorias/categorias', $data);
        echo view('abajito');
    }

         public function eliminados($activo = 0)
    {
        $categorias = $this->categorias
            ->where('activo', $activo)
            ->findAll();

        $data = [
            'titulo' => 'Categorias Eliminadas',
            'datos'  => $categorias
        ];

        echo view('cuerpo');
        echo view('categorias/eliminados', $data);
        echo view('abajito');
    }

    public function nuevo()
    {
         $data = [
            'titulo' => 'Agregar Categorias',];

        echo view('cuerpo');
        echo view('categorias/nuevo', $data);
        echo view('abajito');
    }

    public function insertar()
    {
        if($this->request->getMethod() == 'POST' && $this->validate(['nombre'=>'required'])){
        $this->categorias->save(['nombre'=> $this->request->getPost('nombre')]);
        return redirect()->to(base_url().'/categorias');
        }else{
             $data = ['titulo' => 'Agregar Categorias', 'validation'=> $this->validator];

        echo view('cuerpo');
        echo view('categorias/nuevo', $data);
        echo view('abajito');
        }
    }

    public function editar($id)
    {
        $categoria = $this->categorias
            ->where('id', $id)
            ->first(); 
        
        $data = [
            'titulo' => 'Editar Categoria', 'datos'=> $categoria];

        echo view('cuerpo');
        echo view('categorias/editar', $data);
        echo view('abajito');
    }

    public function actualizar()
    {
        $this->categorias->update($this->request->getPost('id'), ['nombre'=> $this->request->getPost('nombre')]);
        return redirect()->to(base_url().'/categorias');
    }
     public function eliminar($id)
    {
        $this->categorias->update($id, ['activo'=> 0]);
        return redirect()->to(base_url().'/categorias');
    }
         public function reingresar($id)
    {
        $this->categorias->update($id, ['activo'=> 1]);
        return redirect()->to(base_url().'/categorias');
    }
}
