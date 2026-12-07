<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * RecetaMedica Entity
 *
 * @property int $id_receta
 * @property int $idficha
 * @property string $dni
 * @property int $idmedico
 * @property \Cake\I18n\DateTime $fecha_emision
 * @property string|null $indicaciones_generales
 */
class RecetaMedica extends Entity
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
        'fecha_emision' => true,
        'indicaciones_generales' => true,
    ];
}
