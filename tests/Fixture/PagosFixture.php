<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PagosFixture
 */
class PagosFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_pago' => 1,
                'dni' => 'Lorem ',
                'idcita' => 1,
                'monto_total' => 1.5,
                'metodo_pago' => 'Lorem ipsum dolor sit amet',
                'estado_pago' => 'Lorem ipsum dolor sit amet',
                'codigo_transaccion' => 'Lorem ipsum dolor sit amet',
                'fecha_pago' => 1796386838,
                'idfactura' => 1,
            ],
        ];
        parent::init();
    }
}
