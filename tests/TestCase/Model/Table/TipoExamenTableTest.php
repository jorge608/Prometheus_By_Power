<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\TipoExamenTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\TipoExamenTable Test Case
 */
class TipoExamenTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\TipoExamenTable
     */
    protected $TipoExamen;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.TipoExamen',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('TipoExamen') ? [] : ['className' => TipoExamenTable::class];
        $this->TipoExamen = $this->getTableLocator()->get('TipoExamen', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->TipoExamen);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\TipoExamenTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
