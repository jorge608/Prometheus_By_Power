<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\OrdenExamenTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\OrdenExamenTable Test Case
 */
class OrdenExamenTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\OrdenExamenTable
     */
    protected $OrdenExamen;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.OrdenExamen',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('OrdenExamen') ? [] : ['className' => OrdenExamenTable::class];
        $this->OrdenExamen = $this->getTableLocator()->get('OrdenExamen', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->OrdenExamen);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\OrdenExamenTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
