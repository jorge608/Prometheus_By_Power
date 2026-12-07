<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * HistoriaClinicaFixture
 */
class HistoriaClinicaFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'historia_clinica';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_historia' => 1,
                'dni' => 'Lorem ',
                'codigo_historia' => 'Lorem ipsum dolor ',
                'fecha_apertura' => 1796386890,
            ],
        ];
        parent::init();
    }
}
