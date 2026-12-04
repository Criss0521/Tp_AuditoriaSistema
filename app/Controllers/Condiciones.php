<?php

namespace App\Controllers;
use App\Models\negocioModel;
use App\Models\ClientesModel;
use CodeIgniter\Test\TestLogger;
class condiciones extends BaseController
{
    protected $negocio;
    protected $condiciones;
    public function __construct(){
        $this->condiciones = new ClientesModel();
        $this->negocio = new NegocioModel();
    }
    public function index()
    {   
        $negocio = $this->negocio->first();
        $condiciones = $this->condiciones->findAll();
        
        $dato = ['veterinaria'=>$negocio,
                'clientes'=>$condiciones,
                'titulo'=>'Cliente'];

        //IMPRIME LAS VISTAS
        echo view('header', $dato);
        echo view('clientes/clientes');
        echo view('footer');
    }

    public function borrar($id){
        $this->condiciones->delete($id);

        $negocio = $this->negocio->first();
        $dato = ['veterinaria'=>$negocio];

        echo view('header', $dato);
        echo view('clientes/avisoborrado');
        echo view('footer');
    }

    public function nuevo(){
        $negocio = $this->negocio->first();
        $dato = ['veterinaria'=>$negocio];

        echo view('header', $dato);
        echo view('Clientes/nuevo');
        echo view('footer');
    }
    public function insertar(){
        $this->condiciones->save(
            ['apellido' =>$this->request->getPost('apellido'),
            'nombre'=>$this->request->getPost('nombre'),
            'tel'=>$this->request->getPost('tel'),
            'domicilio'=>$this->request->getPost('domicilio'),
            'email'=>$this->request->getPost('email')]
        );

        return redirect()->to(base_url().'/Clientes');
    }

    public function editar($id){
        $cliente= $this->condiciones->where('id', $id)->first();
        $negocio = $this->negocio->first();
        $datos = ['veterinaria'=>$negocio,
                  'cliente'=> $cliente];
    
        echo view("header", $datos);
        echo view("editar");
        echo view("footer");
        

    }

    public function actualizar($id){

    $this->condiciones->update($id,[
        'id'=> $this->request->getPost('id'),
        'apellido'=> $this->request->getPost('apellido'),
        'nombre'=> $this->request->getPost('nombre'),
        'tel'=> $this->request->getPost('tel'),
        'domicilio'=> $this->request->getPost('domicilio'),
        'email'=> $this->request->getPost('email')
    ]);

    return redirect()->to(base_url().'/Clientes');
}
    
}
