<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * OrdenExamenFixture
 */
class OrdenExamenFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'orden_examen';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_orden' => 1,
                'idficha' => 1,
                'dni' => 'Lorem ',
                'idmedico' => 1,
                'fecha_solicitud' => 1796386993,
                'estado' => 'Lorem ipsum dolor sit amet',
            ],
        ];
        parent::init();
    }
}
