<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * MedicoFixture
 */
class MedicoFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'medico';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_medico' => 1,
                'idusuario' => 1,
                'idespecialidad' => 1,
                'nombre' => 'Lorem ipsum dolor sit amet',
                'a_paterno' => 'Lorem ipsum dolor sit amet',
                'a_materno' => 'Lorem ipsum dolor sit amet',
                'cmp' => 'Lorem ipsum dolor ',
                'telefono' => 'Lorem ipsum d',
                'email' => 'Lorem ipsum dolor sit amet',
                'fecha_contratacion' => '2026-12-04',
                'estado' => 'Lorem ipsum dolor ',
                'creado_en' => 1796386731,
            ],
        ];
        parent::init();
    }
}
