<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ResultadoLaboratorioTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ResultadoLaboratorioTable Test Case
 */
class ResultadoLaboratorioTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\ResultadoLaboratorioTable
     */
    protected $ResultadoLaboratorio;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.ResultadoLaboratorio',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('ResultadoLaboratorio') ? [] : ['className' => ResultadoLaboratorioTable::class];
        $this->ResultadoLaboratorio = $this->getTableLocator()->get('ResultadoLaboratorio', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->ResultadoLaboratorio);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\ResultadoLaboratorioTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
