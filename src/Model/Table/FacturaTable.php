<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Factura Model
 *
 * @method \App\Model\Entity\Factura newEmptyEntity()
 * @method \App\Model\Entity\Factura newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Factura> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Factura get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Factura findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Factura patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Factura> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Factura|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Factura saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Factura>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Factura>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Factura>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Factura> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Factura>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Factura>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Factura>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Factura> deleteManyOrFail(iterable $entities, array $options = [])
 */
class FacturaTable extends Table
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

        $this->setTable('factura');
        $this->setDisplayField('dni');
        $this->setPrimaryKey('id_factura');

        $this->belongsTo('Paciente', [
            'foreignKey' => 'dni',
            'targetForeignKey' => 'dni',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Cita', [
            'foreignKey' => 'idcita',
            'targetForeignKey' => 'id_cita',
            'joinType' => 'LEFT',
        ]);
        $this->hasMany('DetalleFactura', [
            'foreignKey' => 'idfactura',
            'dependent' => true,
        ]);
        $this->hasMany('Pagos', [
            'foreignKey' => 'idfactura',
            'dependent' => false,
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
            ->scalar('dni')
            ->maxLength('dni', 8)
            ->requirePresence('dni', 'create')
            ->notEmptyString('dni');

        $validator
            ->integer('idcita')
            ->allowEmptyString('idcita');

        $validator
            ->scalar('numero_factura')
            ->maxLength('numero_factura', 20)
            ->requirePresence('numero_factura', 'create')
            ->notEmptyString('numero_factura')
            ->add('numero_factura', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('tipo_comprobante')
            ->maxLength('tipo_comprobante', 20)
            ->notEmptyString('tipo_comprobante');

        $validator
            ->decimal('subtotal')
            ->requirePresence('subtotal', 'create')
            ->notEmptyString('subtotal');

        $validator
            ->decimal('igv')
            ->notEmptyString('igv');

        $validator
            ->decimal('total')
            ->requirePresence('total', 'create')
            ->notEmptyString('total');

        $validator
            ->dateTime('fecha_emision')
            ->notEmptyDateTime('fecha_emision');

        $validator
            ->scalar('estado_sunat')
            ->maxLength('estado_sunat', 20)
            ->notEmptyString('estado_sunat');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['numero_factura']), ['errorField' => 'numero_factura']);

        return $rules;
    }
}
