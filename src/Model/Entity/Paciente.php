<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Paciente Entity
 *
 * @property string $dni
 * @property int|null $idusuario
 * @property string $nombre
 * @property string $a_paterno
 * @property string $a_materno
 * @property \Cake\I18n\Date $fecha_nacimiento
 * @property string $genero
 * @property string|null $telefono
 * @property string|null $direccion
 * @property string|null $grupo_sanguineo
 * @property string|null $email
 * @property string|null $contacto_emergencia
 * @property string|null $telefono_emergencia
 * @property string|null $observaciones_generales
 * @property \Cake\I18n\DateTime $fecha_registro
 * @property \Cake\I18n\DateTime|null $actualizado_en
 * @property bool $activo
 */
class Paciente extends Entity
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
        'nombre' => true,
        'a_paterno' => true,
        'a_materno' => true,
        'fecha_nacimiento' => true,
        'genero' => true,
        'telefono' => true,
        'direccion' => true,
        'grupo_sanguineo' => true,
        'email' => true,
        'contacto_emergencia' => true,
        'telefono_emergencia' => true,
        'observaciones_generales' => true,
        'fecha_registro' => true,
        'actualizado_en' => true,
        'activo' => true,
    ];
}
