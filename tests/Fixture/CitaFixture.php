<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CitaFixture
 */
class CitaFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'cita';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_cita' => 1,
                'dni' => 'Lorem ',
                'idmedico' => 1,
                'fecha_cita' => '2026-12-04',
                'hora_cita' => '12:20:21',
                'tipo_consulta' => 'Lorem ipsum dolor sit amet',
                'estado' => 'Lorem ipsum dolor sit amet',
                'motivo_cancelacion' => 'Lorem ipsum dolor sit amet',
            ],
        ];
        parent::init();
    }
}
