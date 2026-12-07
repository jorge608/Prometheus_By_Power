<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * HorarioMedicoFixture
 */
class HorarioMedicoFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'horario_medico';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_horario' => 1,
                'idmedico' => 1,
                'dia_semana' => 'Lorem ipsum dolor sit amet',
                'hora_inicio' => '12:20:02',
                'hora_fin' => '12:20:02',
            ],
        ];
        parent::init();
    }
}
