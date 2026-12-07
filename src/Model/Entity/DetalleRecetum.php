<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * DetalleRecetum Entity
 *
 * @property int $id_detalle
 * @property int $idreceta
 * @property int $idmedicamento
 * @property string $dosis
 * @property string $frecuencia
 * @property int $duracion_dias
 */
class DetalleRecetum extends Entity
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
        'idreceta' => true,
        'idmedicamento' => true,
        'dosis' => true,
        'frecuencia' => true,
        'duracion_dias' => true,
    ];
}
