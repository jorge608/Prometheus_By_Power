<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * UsuariosFixture
 */
class UsuariosFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_usuario' => 1,
                'usuario' => 'Lorem ipsum dolor sit amet',
                'email' => 'Lorem ipsum dolor sit amet',
                'password' => 'Lorem ipsum dolor sit amet',
                'idrol' => 1,
                'llave_unica' => 'Lorem ipsum dolor sit amet',
                'activo' => 1,
                'creado_en' => 1796386596,
                'ultimo_acceso' => 1796386596,
                'intentos_fallidos' => 1,
                'bloqueado_hasta' => 1796386596,
            ],
        ];
        parent::init();
    }
}
