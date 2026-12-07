<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\HorarioMedicoTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\HorarioMedicoTable Test Case
 */
class HorarioMedicoTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\HorarioMedicoTable
     */
    protected $HorarioMedico;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.HorarioMedico',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('HorarioMedico') ? [] : ['className' => HorarioMedicoTable::class];
        $this->HorarioMedico = $this->getTableLocator()->get('HorarioMedico', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->HorarioMedico);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\HorarioMedicoTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
