<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * TipoExamenFixture
 */
class TipoExamenFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'tipo_examen';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_tipo_examen' => 1,
                'nombre_examen' => 'Lorem ipsum dolor sit amet',
                'categoria' => 'Lorem ipsum dolor sit amet',
            ],
        ];
        parent::init();
    }
}
