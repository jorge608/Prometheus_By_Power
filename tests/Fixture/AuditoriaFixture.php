<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AuditoriaFixture
 */
class AuditoriaFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'auditoria';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_auditoria' => 1,
                'idusuario' => 1,
                'accion' => 'Lorem ipsum dolor sit amet',
                'tabla_afectada' => 'Lorem ipsum dolor sit amet',
                'registro_id' => 'Lorem ipsum dolor sit amet',
                'datos_anteriores' => '',
                'datos_nuevos' => '',
                'ip_cliente' => 'Lorem ipsum dolor sit amet',
                'fecha_hora' => 1796387079,
            ],
        ];
        parent::init();
    }
}
