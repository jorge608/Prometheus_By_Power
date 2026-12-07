<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\LlavesAccesoTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\LlavesAccesoTable Test Case
 */
class LlavesAccesoTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\LlavesAccesoTable
     */
    protected $LlavesAcceso;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.LlavesAcceso',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('LlavesAcceso') ? [] : ['className' => LlavesAccesoTable::class];
        $this->LlavesAcceso = $this->getTableLocator()->get('LlavesAcceso', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->LlavesAcceso);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\LlavesAccesoTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\LlavesAccesoTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
