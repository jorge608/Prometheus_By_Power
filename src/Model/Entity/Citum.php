<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Citum Entity
 *
 * @property int $id_cita
 * @property string $dni
 * @property int $idmedico
 * @property \Cake\I18n\Date $fecha_cita
 * @property \Cake\I18n\Time $hora_cita
 * @property string $tipo_consulta
 * @property string $estado
 * @property string|null $motivo_cancelacion
 */
class Citum extends Entity
{
    protected array $_accessible = [
        'id_cita' => true,
        'dni' => true,
        'idmedico' => true,
        'fecha_cita' => true,
        'hora_cita' => true,
        'tipo_consulta' => true,
        'estado' => true,
        'motivo_cancelacion' => true,
    ];
}