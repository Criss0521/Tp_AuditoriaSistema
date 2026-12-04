<?php

namespace App\Controllers;

use App\Models\ClientesModel;
use App\Libraries\Integridad;

class IntegridadController extends BaseController
{
    protected $clientes;
    protected $integridad;

    public function __construct()
    {
        $this->clientes = new ClientesModel();
        $this->integridad = new Integridad();
    }

    public function verificar()
    {
        $clientes = $this->clientes->findAll();

        foreach ($clientes as &$cliente) {
            try {
                $cliente['estado_integridad'] =
                    $this->integridad->verificarHash(
                        $cliente,
                        $cliente['hash_integridad'] ?? null
                    );
            } catch (\Throwable $e) {
                log_message('error', 'Error verificando integridad: ' . $e->getMessage());
                $cliente['estado_integridad'] = false;
            }
        }

        unset($cliente);

        $datos = [
            'titulo' => 'Verificación de integridad',
            'veterinaria' => \Config\Database::connect()
                ->table('negocio')->get()->getRowArray(),
            'clientes' => $clientes
        ];

        echo view('header', $datos);
        echo view('integridad/verificar', $datos);
        echo view('footer');
    }

    public function inicializar()
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $clientes = $this->clientes->findAll();

            foreach ($clientes as $cliente) {
                if (empty($cliente['hash_integridad'])) {
                    $hash = $this->integridad->generarHash($cliente);

                    $this->clientes->update($cliente['id'], [
                        'hash_integridad' => $hash
                    ]);
                }
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('No se pudieron inicializar los hashes.');
            }

            $db->transCommit();

            return redirect()->to(base_url('integridad'))
                ->with('mensaje', 'Se inicializaron los hashes pendientes.');

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Error inicializando hashes: ' . $e->getMessage());

            return redirect()->to(base_url('integridad'))
                ->with('error', 'No se pudieron inicializar los hashes.');
        }
    }
}
