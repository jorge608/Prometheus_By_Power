<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\RecetaMedicaTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\RecetaMedicaTable Test Case
 */
class RecetaMedicaTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\RecetaMedicaTable
     */
    protected $RecetaMedica;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.RecetaMedica',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('RecetaMedica') ? [] : ['className' => RecetaMedicaTable::class];
        $this->RecetaMedica = $this->getTableLocator()->get('RecetaMedica', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->RecetaMedica);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\RecetaMedicaTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
