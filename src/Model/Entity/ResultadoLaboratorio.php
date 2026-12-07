<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ResultadoLaboratorio Entity
 *
 * @property int $id_resultado
 * @property int $idorden
 * @property int $idtipo_examen
 * @property string $valores_resultado
 * @property string|null $archivo_pdf_path
 * @property \Cake\I18n\DateTime $fecha_entrega
 */
class ResultadoLaboratorio extends Entity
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
        'idorden' => true,
        'idtipo_examen' => true,
        'valores_resultado' => true,
        'archivo_pdf_path' => true,
        'fecha_entrega' => true,
    ];
}
