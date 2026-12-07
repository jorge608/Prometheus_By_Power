<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ResultadoLaboratorioFixture
 */
class ResultadoLaboratorioFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'resultado_laboratorio';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id_resultado' => 1,
                'idorden' => 1,
                'idtipo_examen' => 1,
                'valores_resultado' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'archivo_pdf_path' => 'Lorem ipsum dolor sit amet',
                'fecha_entrega' => 1796387003,
            ],
        ];
        parent::init();
    }
}
