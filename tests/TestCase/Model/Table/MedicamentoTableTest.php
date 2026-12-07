<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\MedicamentoTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\MedicamentoTable Test Case
 */
class MedicamentoTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\MedicamentoTable
     */
    protected $Medicamento;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Medicamento',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Medicamento') ? [] : ['className' => MedicamentoTable::class];
        $this->Medicamento = $this->getTableLocator()->get('Medicamento', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Medicamento);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\MedicamentoTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
