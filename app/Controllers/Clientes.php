<?php

namespace App\Controllers;

use App\Models\ClientesModel;
use App\Models\NegocioModel;
use App\Models\AuditoriaModel;
use App\Libraries\Integridad;

class Clientes extends BaseController
{
    protected $clientes;
    protected $negocio;
    protected $auditoria;
    protected $integridad;

    public function __construct()
    {
        $this->clientes = new ClientesModel();
        $this->negocio = new NegocioModel();
        $this->auditoria = new AuditoriaModel();
        $this->integridad = new Integridad();
    }

    public function index()
    {
        $clientes = $this->clientes
            ->where('fecha_borrado', null)
            ->findAll();

        $dato = [
            'veterinaria' => $this->negocio->first(),
            'clientes' => $clientes,
            'titulo' => 'Clientes'
        ];

        echo view('header', $dato);
        echo view('clientes/Clientes', $dato);
        echo view('footer');
    }

    public function nuevo()
    {
        $dato = ['veterinaria' => $this->negocio->first()];

        echo view('header', $dato);
        echo view('clientes/nuevo');
        echo view('footer');
    }

    public function insertar()
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $cliente = [
                'apellido' => trim($this->request->getPost('apellido')),
                'nombre' => trim($this->request->getPost('nombre')),
                'telefono' => $this->request->getPost('telefono'),
                'domicilio' => $this->request->getPost('domicilio'),
                'email' => $this->request->getPost('email'),
                'cuenta' => (int) $this->request->getPost('cuenta'),
                'fecha_registro' => date('Y-m-d H:i:s'),
                'fecha_borrado' => null,
                'fecha_edicion' => null
            ];

            $this->clientes->insert($cliente);
            $id = $this->clientes->getInsertID();

            $clienteGuardado = $this->clientes->find($id);

            $hash = $this->integridad->generarHash($clienteGuardado);

            $this->clientes->update($id, [
                'hash_integridad' => $hash
            ]);

            $this->auditoria->insert([
                'usuario_id' => session()->get('id_usuario'),
                'cliente_id' => $id,
                'accion' => 'INSERT',
                'fecha_hora' => date('Y-m-d H:i:s'),
                'detalles' => 'Se registró un nuevo cliente.'
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('No se pudo completar el registro.');
            }

            $db->transCommit();

            return redirect()->to(base_url('Clientes'))
                ->with('mensaje', 'Cliente registrado correctamente.');

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Error al insertar cliente: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'No se pudo registrar el cliente. Revisá los datos.');
        }
    }

    public function editar($id)
    {
        $cliente = $this->clientes
            ->where('fecha_borrado', null)
            ->find($id);

        if (!$cliente) {
            return redirect()->to(base_url('Clientes'))
                ->with('error', 'El cliente no existe.');
        }

        $datos = [
            'veterinaria' => $this->negocio->first(),
            'cliente' => $cliente
        ];

        echo view('header', $datos);
        echo view('clientes/editar', $datos);
        echo view('footer');
    }

    public function actualizar($id)
    {
        $clienteAnterior = $this->clientes
            ->where('fecha_borrado', null)
            ->find($id);

        if (!$clienteAnterior) {
            return redirect()->to(base_url('Clientes'))
                ->with('error', 'El cliente no existe.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $cambios = [
                'apellido' => trim($this->request->getPost('apellido')),
                'nombre' => trim($this->request->getPost('nombre')),
                'telefono' => $this->request->getPost('telefono'),
                'domicilio' => $this->request->getPost('domicilio'),
                'email' => $this->request->getPost('email'),
                'cuenta' => (int) $this->request->getPost('cuenta'),
                'fecha_edicion' => date('Y-m-d H:i:s')
            ];

            $this->clientes->update($id, $cambios);

            $clienteActualizado = $this->clientes->find($id);
            $hash = $this->integridad->generarHash($clienteActualizado);

            $this->clientes->update($id, [
                'hash_integridad' => $hash
            ]);

            $detalles = [
                'antes' => $clienteAnterior,
                'despues' => $clienteActualizado
            ];

            $this->auditoria->insert([
                'usuario_id' => session()->get('id_usuario'),
                'cliente_id' => $id,
                'accion' => 'UPDATE',
                'fecha_hora' => date('Y-m-d H:i:s'),
                'detalles' => json_encode($detalles, JSON_UNESCAPED_UNICODE)
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('No se pudo completar la modificación.');
            }

            $db->transCommit();

            return redirect()->to(base_url('Clientes'))
                ->with('mensaje', 'Cliente actualizado correctamente.');

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Error al actualizar cliente: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'No se pudo actualizar el cliente.');
        }
    }

    public function borrar($id)
    {
        $cliente = $this->clientes
            ->where('fecha_borrado', null)
            ->find($id);

        if (!$cliente) {
            return redirect()->to(base_url('Clientes'))
                ->with('error', 'El cliente no existe o ya fue eliminado.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $fecha = date('Y-m-d H:i:s');

            $this->clientes->update($id, [
                'fecha_borrado' => $fecha,
                'fecha_edicion' => $fecha
            ]);

            $clienteActualizado = $this->clientes->find($id);
            $hash = $this->integridad->generarHash($clienteActualizado);

            $this->clientes->update($id, [
                'hash_integridad' => $hash
            ]);

            $this->auditoria->insert([
                'usuario_id' => session()->get('id_usuario'),
                'cliente_id' => $id,
                'accion' => 'SOFT_DELETE',
                'fecha_hora' => $fecha,
                'detalles' => 'Se realizó la eliminación lógica del cliente.'
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('No se pudo completar la eliminación.');
            }

            $db->transCommit();

            return redirect()->to(base_url('Clientes'))
                ->with('mensaje', 'Cliente eliminado correctamente.');

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Error al eliminar cliente: ' . $e->getMessage());

            return redirect()->to(base_url('Clientes'))
                ->with('error', 'No se pudo eliminar el cliente.');
        }
    }
}
