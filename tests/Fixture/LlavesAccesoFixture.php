<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * LlavesAccesoFixture
 */
class LlavesAccesoFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'llaves_acceso';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_llave' => 1,
                'llave' => 'Lorem ipsum dolor sit amet',
                'idrol' => 1,
                'usada' => 1,
                'creada_en' => 1796422316,
                'usada_en' => 1796422316,
                'id_usuario' => 1,
            ],
        ];
        parent::init();
    }
}
