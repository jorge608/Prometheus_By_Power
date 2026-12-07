<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Factura Entity
 *
 * @property int $id_factura
 * @property string $dni
 * @property int|null $idcita
 * @property string $numero_factura
 * @property string $tipo_comprobante
 * @property string $subtotal
 * @property string $igv
 * @property string $total
 * @property \Cake\I18n\DateTime $fecha_emision
 * @property string $estado_sunat
 */
class Factura extends Entity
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
        'idcita' => true,
        'numero_factura' => true,
        'tipo_comprobante' => true,
        'subtotal' => true,
        'igv' => true,
        'total' => true,
        'fecha_emision' => true,
        'estado_sunat' => true,
    ];
}
