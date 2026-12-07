<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\FichasAtencionTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\FichasAtencionTable Test Case
 */
class FichasAtencionTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\FichasAtencionTable
     */
    protected $FichasAtencion;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.FichasAtencion',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('FichasAtencion') ? [] : ['className' => FichasAtencionTable::class];
        $this->FichasAtencion = $this->getTableLocator()->get('FichasAtencion', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->FichasAtencion);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\FichasAtencionTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
