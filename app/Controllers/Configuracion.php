<?php

namespace App\Controllers;

use App\Models\ConfiguracionModel;

class Configuracion extends BaseController
{
    protected $configuraciones;

    public function __construct()
    {
        $this->configuraciones = new ConfiguracionModel();
    }

    public function index($activo = 1)
    {
        $nombre = $this->configuraciones->where('nombre', 'tienda_nombre')->first();
        $rfc = $this->configuraciones->where('nombre', 'tienda_rfc')->first();
        $telefono = $this->configuraciones->where('nombre', 'tienda_telefono')->first();
        $email = $this->configuraciones->where('nombre', 'tienda_email')->first();
        $direccion = $this->configuraciones->where('nombre', 'tienda_direccion')->first();
        $leyenda = $this->configuraciones->where('nombre', 'ticket_leyenda')->first();
        $data = [
            'titulo' => 'Configuracion',
            'nombre' => $nombre,
            'rfc' => $rfc,
            'telefono' => $telefono,
            'email' => $email,
            'direccion' => $direccion,
            'leyenda' => $leyenda,
        ];

        echo view('cuerpo');
        echo view('configuracion/configuracion', $data);
        echo view('abajito');
    }

    public function actualizar()
    {
        $this->configuraciones->whereIn('nombre', ['tienda_nombre'])->set(['valor'=> $this->request->getPost('tienda_nombre')])->update();
        $this->configuraciones->whereIn('nombre', ['tienda_rfc'])->set(['valor'=> $this->request->getPost('tienda_rfc')])->update();
        $this->configuraciones->whereIn('nombre', ['tienda_telefono'])->set(['valor'=> $this->request->getPost('tienda_telefono')])->update();
        $this->configuraciones->whereIn('nombre', ['tienda_email'])->set(['valor'=> $this->request->getPost('tienda_email')])->update();
        $this->configuraciones->whereIn('nombre', ['tienda_direccion'])->set(['valor'=> $this->request->getPost('tienda_direccion')])->update();
        $this->configuraciones->whereIn('nombre', ['ticket_leyenda'])->set(['valor'=> $this->request->getPost('ticket_leyenda')])->update();

        return redirect()->to(base_url().'/configuracion');
    }
}
