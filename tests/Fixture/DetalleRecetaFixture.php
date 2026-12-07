<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * DetalleRecetaFixture
 */
class DetalleRecetaFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'detalle_receta';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_detalle' => 1,
                'idreceta' => 1,
                'idmedicamento' => 1,
                'dosis' => 'Lorem ipsum dolor sit amet',
                'frecuencia' => 'Lorem ipsum dolor sit amet',
                'duracion_dias' => 1,
            ],
        ];
        parent::init();
    }
}
