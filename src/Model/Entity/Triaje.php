<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Triaje Entity
 *
 * @property int $id_triaje
 * @property string $dni
 * @property int|null $idcita
 * @property int|null $idusuario_enfermera
 * @property \Cake\I18n\DateTime $fecha_llegada
 * @property string $peso
 * @property string $altura
 * @property int $frecuencia_cardiaca
 * @property int $frecuencia_respiratoria
 * @property string $temperatura
 * @property string|null $observaciones
 * @property string $estado
 * @property \Cake\I18n\DateTime|null $completado_en
 */
class Triaje extends Entity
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
        'idusuario_enfermera' => true,
        'fecha_llegada' => true,
        'peso' => true,
        'altura' => true,
        'frecuencia_cardiaca' => true,
        'frecuencia_respiratoria' => true,
        'temperatura' => true,
        'observaciones' => true,
        'estado' => true,
        'completado_en' => true,
    ];
}
