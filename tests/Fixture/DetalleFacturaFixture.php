<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * DetalleFacturaFixture
 */
class DetalleFacturaFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'detalle_factura';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_detalle_fact' => 1,
                'idfactura' => 1,
                'concepto' => 'Lorem ipsum dolor sit amet',
                'cantidad' => 1,
                'precio_unitario' => 1.5,
                'subtotal_linea' => 1.5,
            ],
        ];
        parent::init();
    }
}
