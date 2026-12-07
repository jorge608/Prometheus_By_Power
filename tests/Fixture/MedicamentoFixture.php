<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * MedicamentoFixture
 */
class MedicamentoFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'medicamento';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_medicamento' => 1,
                'nombre_comercial' => 'Lorem ipsum dolor sit amet',
                'principio_activo' => 'Lorem ipsum dolor sit amet',
                'presentacion' => 'Lorem ipsum dolor sit amet',
                'stock' => 1,
            ],
        ];
        parent::init();
    }
}
