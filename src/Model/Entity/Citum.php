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
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'dni' => true,
        'idmedico' => true,
        'fecha_cita' => true,
        'hora_cita' => true,
        'tipo_consulta' => true,
        'estado' => true,
        'motivo_cancelacion' => true,
    ];
}
