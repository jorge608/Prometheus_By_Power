<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Auditorium Entity
 *
 * @property int $id_auditoria
 * @property int|null $idusuario
 * @property string $accion
 * @property string|null $tabla_afectada
 * @property string|null $registro_id
 * @property array|null $datos_anteriores
 * @property array|null $datos_nuevos
 * @property string|null $ip_cliente
 * @property \Cake\I18n\DateTime $fecha_hora
 */
class Auditorium extends Entity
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
        'idusuario' => true,
        'accion' => true,
        'tabla_afectada' => true,
        'registro_id' => true,
        'datos_anteriores' => true,
        'datos_nuevos' => true,
        'ip_cliente' => true,
        'fecha_hora' => true,
    ];
}
