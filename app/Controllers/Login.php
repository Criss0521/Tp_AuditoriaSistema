<?php

namespace App\Controllers;
use App\Models\UsuariosModel;

class Usuario extends BaseController{
    protected $usuarios;
    public function __construct(){
        $this->usuarios = new UsuariosModel();
    }

    public function login_validation(){

        $user = $this->request->getPost('user');
        $pass = $this->request->getPost('pass');
        $datosUsuario = $this->usuarios->where('user', $user)->first();

        if ($datosUsuario != null){
            if (password_verify($pass, $datosUsuario['pss'])){
                $data_sesion = [
                    'id_usuario' => $datosUsuario['id'],
                    'user' => $datosUsuario['user'],
                    'nombre' => $datosUsuario['nombre']
                ];
                $sesion = session();
                $sesion->set($data_sesion);

                return redirect()->to(base_url(). 'index.php/panel');
            }else{
                echo "Las Credenciales no son correctas.";
            }
        }else{

            return redirect()->to(base_url(). 'index.php/login');
        }
    }

    public function logout(){
        $sesion = session();
        $sesion->destroy();

        return redirect()->to(base_url(). 'index.php/login');
    }
}