<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditoriaModel extends Model
{
    protected $table = 'auditoria';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    protected $allowedFields = [
        'usuario_id',
        'cliente_id',
        'accion',
        'fecha_hora',
        'detalles'
    ];

    protected $useTimestamps = false;
}