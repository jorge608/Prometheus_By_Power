<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DetalleFactura Model
 *
 * @method \App\Model\Entity\DetalleFactura newEmptyEntity()
 * @method \App\Model\Entity\DetalleFactura newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\DetalleFactura> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\DetalleFactura get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\DetalleFactura findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\DetalleFactura patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\DetalleFactura> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\DetalleFactura|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\DetalleFactura saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\DetalleFactura>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DetalleFactura>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DetalleFactura>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DetalleFactura> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DetalleFactura>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DetalleFactura>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DetalleFactura>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DetalleFactura> deleteManyOrFail(iterable $entities, array $options = [])
 */
class DetalleFacturaTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('detalle_factura');
        $this->setDisplayField('concepto');
        $this->setPrimaryKey('id_detalle_fact');

        $this->belongsTo('Factura', [
            'foreignKey' => 'idfactura',
            'targetForeignKey' => 'id_factura',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('idfactura')
            ->requirePresence('idfactura', 'create')
            ->notEmptyString('idfactura');

        $validator
            ->scalar('concepto')
            ->maxLength('concepto', 150)
            ->requirePresence('concepto', 'create')
            ->notEmptyString('concepto');

        $validator
            ->integer('cantidad')
            ->notEmptyString('cantidad');

        $validator
            ->decimal('precio_unitario')
            ->requirePresence('precio_unitario', 'create')
            ->notEmptyString('precio_unitario');

        $validator
            ->decimal('subtotal_linea')
            ->requirePresence('subtotal_linea', 'create')
            ->notEmptyString('subtotal_linea');

        return $validator;
    }
}
