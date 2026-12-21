<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * TriajeMensaje Entity
 *
 * @property int $id_mensaje
 * @property int $idcita
 * @property string $dni
 * @property int|null $idusuario_remitente
 * @property string $remitente
 * @property string $tipo
 * @property string $mensaje
 * @property \Cake\I18n\DateTime $creado_en
 * @property \Cake\I18n\DateTime|null $leido_en
 *
 * @property object $cita
 * @property \App\Model\Entity\Paciente $paciente
 * @property \App\Model\Entity\Usuario $usuario
 */
class TriajeMensaje extends Entity
{
    protected array $_accessible = [
        'idcita' => true,
        'dni' => true,
        'idusuario_remitente' => true,
        'remitente' => true,
        'tipo' => true,
        'mensaje' => true,
        'leido_en' => true,
        // 'creado_en' => false, // se asigna por DEFAULT CURRENT_TIMESTAMP en BD
    ];
}