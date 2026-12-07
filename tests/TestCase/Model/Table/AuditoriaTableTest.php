<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\AuditoriaTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\AuditoriaTable Test Case
 */
class AuditoriaTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\AuditoriaTable
     */
    protected $Auditoria;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Auditoria',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Auditoria') ? [] : ['className' => AuditoriaTable::class];
        $this->Auditoria = $this->getTableLocator()->get('Auditoria', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Auditoria);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\AuditoriaTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
