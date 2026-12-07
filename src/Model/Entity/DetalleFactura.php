<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * DetalleFactura Entity
 *
 * @property int $id_detalle_fact
 * @property int $idfactura
 * @property string $concepto
 * @property int $cantidad
 * @property string $precio_unitario
 * @property string $subtotal_linea
 */
class DetalleFactura extends Entity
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
        'idfactura' => true,
        'concepto' => true,
        'cantidad' => true,
        'precio_unitario' => true,
        'subtotal_linea' => true,
    ];
}
