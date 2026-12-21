<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Pagos Model
 *
 * @method \App\Model\Entity\Pago newEmptyEntity()
 * @method \App\Model\Entity\Pago newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Pago> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Pago get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Pago findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Pago patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Pago> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Pago|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Pago saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Pago>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Pago>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Pago>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Pago> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Pago>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Pago>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Pago>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Pago> deleteManyOrFail(iterable $entities, array $options = [])
 */
class PagosTable extends Table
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

        $this->setTable('pagos');
        $this->setDisplayField('dni');
        $this->setPrimaryKey('id_pago');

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
        $this->belongsTo('Factura', [
            'foreignKey' => 'idfactura',
            'targetForeignKey' => 'id_factura',
            'joinType' => 'LEFT',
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
            ->decimal('monto_total')
            ->requirePresence('monto_total', 'create')
            ->notEmptyString('monto_total');

        $validator
            ->scalar('metodo_pago')
            ->requirePresence('metodo_pago', 'create')
            ->notEmptyString('metodo_pago');

        $validator
            ->scalar('estado_pago')
            ->notEmptyString('estado_pago');

        $validator
            ->scalar('codigo_transaccion')
            ->maxLength('codigo_transaccion', 100)
            ->allowEmptyString('codigo_transaccion');

        $validator
            ->dateTime('fecha_pago')
            ->notEmptyDateTime('fecha_pago');

        $validator
            ->integer('idfactura')
            ->allowEmptyString('idfactura');

        return $validator;
    }
}
