<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FacturaFixture
 */
class FacturaFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'factura';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_factura' => 1,
                'dni' => 'Lorem ',
                'idcita' => 1,
                'numero_factura' => 'Lorem ipsum dolor ',
                'tipo_comprobante' => 'Lorem ipsum dolor ',
                'subtotal' => 1.5,
                'igv' => 1.5,
                'total' => 1.5,
                'fecha_emision' => 1796387027,
                'estado_sunat' => 'Lorem ipsum dolor ',
            ],
        ];
        parent::init();
    }
}
