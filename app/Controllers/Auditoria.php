<?php

namespace App\Controllers;

class Auditoria extends BaseController
{
    public function historial()
    {
        $db = \Config\Database::connect();

        $registros = $db->table('auditoria a')
            ->select('a.*, u.user AS usuario, c.nombre AS cliente_nombre, c.apellido AS cliente_apellido')
            ->join('usuarios u', 'u.id = a.usuario_id', 'left')
            ->join('clientes c', 'c.id = a.cliente_id', 'left')
            ->orderBy('a.fecha_hora', 'DESC')
            ->get()
            ->getResultArray();

        $datos = [
            'titulo' => 'Historial de auditoría',
            'veterinaria' => $db->table('negocio')->get()->getRowArray(),
            'registros' => $registros
        ];

        echo view('header', $datos);
        echo view('auditoria/historial', $datos);
        echo view('footer');
    }
}
