<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * TriajeFixture
 */
class TriajeFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'triaje';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_triaje' => 1,
                'dni' => 'Lorem ',
                'fecha_llegada' => 1796386876,
                'peso' => 1.5,
                'altura' => 1.5,
                'frecuencia_cardiaca' => 1,
                'frecuencia_respiratoria' => 1,
                'temperatura' => 1.5,
                'observaciones' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
            ],
        ];
        parent::init();
    }
}
