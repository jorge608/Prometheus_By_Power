<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Usuario Entity
 *
 * @property int $id_usuario
 * @property string $usuario
 * @property string $email
 * @property string $password
 * @property int $idrol
 * @property string|null $llave_unica
 * @property bool $activo
 * @property \Cake\I18n\DateTime $creado_en
 * @property \Cake\I18n\DateTime|null $ultimo_acceso
 * @property int $intentos_fallidos
 * @property \Cake\I18n\DateTime|null $bloqueado_hasta
 */
class Usuario extends Entity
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
        'usuario' => true,
        'email' => true,
        'password' => true,
        'idrol' => true,
        'llave_unica' => true,
        'activo' => true,
        'creado_en' => true,
        'ultimo_acceso' => true,
        'intentos_fallidos' => true,
        'bloqueado_hasta' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'password',
    ];
}
