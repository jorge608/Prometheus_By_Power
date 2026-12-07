<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Medicamento Entity
 *
 * @property int $id_medicamento
 * @property string $nombre_comercial
 * @property string $principio_activo
 * @property string $presentacion
 * @property int $stock
 */
class Medicamento extends Entity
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
        'nombre_comercial' => true,
        'principio_activo' => true,
        'presentacion' => true,
        'stock' => true,
    ];
}
