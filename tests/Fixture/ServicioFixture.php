<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ServicioFixture
 */
class ServicioFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'servicio';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_servicio' => 1,
                'nombre_servicio' => 'Lorem ipsum dolor sit amet',
                'precio_base' => 1.5,
                'tipo' => 'Lorem ipsum dolor sit amet',
            ],
        ];
        parent::init();
    }
}
