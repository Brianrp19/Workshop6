<?php

namespace App\Models;

use CodeIgniter\Model;

class CareerModel extends Model
{
    // Nombre de la tabla en la BD
    protected $table      = 'careers';

    // Clave primaria
    protected $primaryKey = 'id';

    // Campos que se pueden insertar/actualizar
    protected $allowedFields = ['name'];

    // Para manejar created_at y updated_at automáticamente
    protected $useTimestamps = true;
}
