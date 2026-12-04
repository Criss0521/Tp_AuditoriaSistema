<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientesModel extends Model
{
    protected $table = 'clientes';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    // La eliminación lógica se realizará desde el controlador.
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'apellido',
        'nombre',
        'telefono',
        'domicilio',
        'email',
        'cuenta',
        'fecha_registro',
        'fecha_borrado',
        'fecha_edicion',
        'hash_integridad'
    ];

    protected $useTimestamps = false;

    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
}