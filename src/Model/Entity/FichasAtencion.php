<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FichasAtencion Entity
 *
 * @property int $id_ficha
 * @property int $idhistoria
 * @property int $idmedico
 * @property int|null $idcita
 * @property int|null $idtriaje
 * @property \Cake\I18n\DateTime $fecha_hora
 * @property string $subjetivo
 * @property string $objetivo
 * @property string $diagnostico_cie10
 * @property string|null $plan_trabajo
 */
class FichasAtencion extends Entity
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
        'idhistoria' => true,
        'idmedico' => true,
        'idcita' => true,
        'idtriaje' => true,
        'fecha_hora' => true,
        'subjetivo' => true,
        'objetivo' => true,
        'diagnostico_cie10' => true,
        'plan_trabajo' => true,
    ];
}
