<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\TriajeTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\TriajeTable Test Case
 */
class TriajeTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\TriajeTable
     */
    protected $Triaje;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Triaje',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Triaje') ? [] : ['className' => TriajeTable::class];
        $this->Triaje = $this->getTableLocator()->get('Triaje', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Triaje);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\TriajeTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
