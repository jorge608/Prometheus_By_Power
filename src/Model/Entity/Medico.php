<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Medico Entity
 *
 * @property int $id_medico
 * @property int|null $idusuario
 * @property int $idespecialidad
 * @property string $nombre
 * @property string $a_paterno
 * @property string $a_materno
 * @property string $cmp
 * @property string|null $telefono
 * @property string|null $email
 * @property \Cake\I18n\Date|null $fecha_contratacion
 * @property string $estado
 * @property \Cake\I18n\DateTime $creado_en
 */
class Medico extends Entity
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
        'idespecialidad' => true,
        'nombre' => true,
        'a_paterno' => true,
        'a_materno' => true,
        'cmp' => true,
        'telefono' => true,
        'email' => true,
        'fecha_contratacion' => true,
        'estado' => true,
        'creado_en' => true,
    ];
}
