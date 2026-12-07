<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\DetalleRecetaTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\DetalleRecetaTable Test Case
 */
class DetalleRecetaTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\DetalleRecetaTable
     */
    protected $DetalleReceta;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.DetalleReceta',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('DetalleReceta') ? [] : ['className' => DetalleRecetaTable::class];
        $this->DetalleReceta = $this->getTableLocator()->get('DetalleReceta', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->DetalleReceta);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\DetalleRecetaTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
