<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Pago Entity
 *
 * @property int $id_pago
 * @property string $dni
 * @property int|null $idcita
 * @property string $monto_total
 * @property string $metodo_pago
 * @property string $estado_pago
 * @property string|null $codigo_transaccion
 * @property \Cake\I18n\DateTime $fecha_pago
 * @property int|null $idfactura
 */
class Pago extends Entity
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
        'monto_total' => true,
        'metodo_pago' => true,
        'estado_pago' => true,
        'codigo_transaccion' => true,
        'fecha_pago' => true,
        'idfactura' => true,
    ];
}
