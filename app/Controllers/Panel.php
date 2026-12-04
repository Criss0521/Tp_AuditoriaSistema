<?php

namespace App\Controllers;
use App\Models\negocioModel;
class Panel extends BaseController
{
    protected $negocio;
    public function __construct(){
        $this->negocio = new NegocioModel();
    }
    public function index()
    {
        $negocio = $this->negocio->first();
        $dato = ['veterinaria'=>$negocio];

        //IMPRIME LAS VISTAS
        echo view('header');
        echo view('content');
        echo view('footer');
    }
}
