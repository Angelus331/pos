<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): void
    {
        echo view('cuerpo');
        echo view('contenido');
        echo view('abajito');
        }
}
