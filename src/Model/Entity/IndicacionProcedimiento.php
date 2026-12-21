<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class IndicacionProcedimiento extends Entity
{
    protected array $_accessible = [
        'idficha' => true,
        'dni' => true,
        'idmedico' => true,
        'nombre_procedimiento' => true,
        'indicaciones' => true,
        'estado' => true,
        'fecha_indicacion' => true,
    ];
}
