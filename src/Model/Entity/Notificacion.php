<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Notificacion Entity
 *
 * @property int $id_notificacion
 * @property int $idusuario_destino
 * @property string $titulo
 * @property string $mensaje
 * @property bool $leida
 * @property string|null $url_destino
 * @property int|null $idcita
 * @property string|null $tipo_notificacion
 * @property string|null $clave_evento
 * @property \Cake\I18n\DateTime $creada_en
 */
class Notificacion extends Entity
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
        'idusuario_destino' => true,
        'titulo' => true,
        'mensaje' => true,
        'leida' => true,
        'url_destino' => true,
        'idcita' => true,
        'tipo_notificacion' => true,
        'clave_evento' => true,
        'creada_en' => true,
    ];
}
