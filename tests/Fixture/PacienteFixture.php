<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PacienteFixture
 */
class PacienteFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'paciente';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'dni' => '78abd1a0-91b6-4ea5-bad8-e309027e45b7',
                'idusuario' => 1,
                'nombre' => 'Lorem ipsum dolor sit amet',
                'a_paterno' => 'Lorem ipsum dolor sit amet',
                'a_materno' => 'Lorem ipsum dolor sit amet',
                'fecha_nacimiento' => '2026-12-04',
                'genero' => 'Lorem ipsum dolor sit amet',
                'telefono' => 'Lorem ipsum d',
                'direccion' => 'Lorem ipsum dolor sit amet',
                'grupo_sanguineo' => 'Lor',
                'email' => 'Lorem ipsum dolor sit amet',
                'contacto_emergencia' => 'Lorem ipsum dolor sit amet',
                'telefono_emergencia' => 'Lorem ipsum d',
                'observaciones_generales' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'fecha_registro' => 1796386706,
                'actualizado_en' => 1796386706,
                'activo' => 1,
            ],
        ];
        parent::init();
    }
}
