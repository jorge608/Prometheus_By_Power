<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\DetalleFacturaTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\DetalleFacturaTable Test Case
 */
class DetalleFacturaTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\DetalleFacturaTable
     */
    protected $DetalleFactura;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.DetalleFactura',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('DetalleFactura') ? [] : ['className' => DetalleFacturaTable::class];
        $this->DetalleFactura = $this->getTableLocator()->get('DetalleFactura', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->DetalleFactura);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\DetalleFacturaTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
