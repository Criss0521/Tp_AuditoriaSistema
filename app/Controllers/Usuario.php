<?php

namespace App\Controllers;
use App\Models\negocioModel;
use App\Models\ClientesModel;
use App\Models\UsuariosModel;
use CodeIgniter\Test\TestLogger;

class Usuario extends BaseController{
    
    protected $negocio;
    protected $usuarios;
    public function __construct(){
        $this->usuarios = new UsuariosModel();
        $this->negocio = new NegocioModel();
    }

    

    public function insertar(){
        if(!isset($this->session->id_usuario)){
            return redirect()->to(base_url() ."index.php/login");
        }

        $hash = password_hash($this->request->getPost('pss'), PASSWORD_DEFAULT);

        $this->usuarios->save(['user' => $this->request->getPost('user'),
        'pss' => $hash,
        'nombre' =>$this->request->getPost('nombre')]);

        return redirect()->to(base_url(). "index.php/usuarios");
    }
}