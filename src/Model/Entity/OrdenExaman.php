<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * OrdenExaman Entity
 *
 * @property int $id_orden
 * @property int $idficha
 * @property string $dni
 * @property int $idmedico
 * @property \Cake\I18n\DateTime $fecha_solicitud
 * @property string $estado
 */
class OrdenExaman extends Entity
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
        'idficha' => true,
        'dni' => true,
        'idmedico' => true,
        'fecha_solicitud' => true,
        'estado' => true,
    ];
}
