<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * LlavesAcceso Entity
 *
 * @property int $id_llave
 * @property string $llave
 * @property int $idrol
 * @property bool $usada
 * @property \Cake\I18n\DateTime $creada_en
 * @property \Cake\I18n\DateTime|null $usada_en
 * @property int|null $id_usuario
 */
class LlavesAcceso extends Entity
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
        'llave' => true,
        'idrol' => true,
        'usada' => true,
        'creada_en' => true,
        'usada_en' => true,
        'id_usuario' => true,
    ];
}
