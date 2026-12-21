<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * OrdenExamen Model
 *
 * @method \App\Model\Entity\OrdenExaman newEmptyEntity()
 * @method \App\Model\Entity\OrdenExaman newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\OrdenExaman> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\OrdenExaman get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\OrdenExaman findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\OrdenExaman patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\OrdenExaman> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\OrdenExaman|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\OrdenExaman saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\OrdenExaman>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\OrdenExaman>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\OrdenExaman>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\OrdenExaman> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\OrdenExaman>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\OrdenExaman>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\OrdenExaman>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\OrdenExaman> deleteManyOrFail(iterable $entities, array $options = [])
 */
class OrdenExamenTable extends Table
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

        $this->setTable('orden_examen');
        $this->setDisplayField('dni');
        $this->setPrimaryKey('id_orden');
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
            ->integer('idficha')
            ->requirePresence('idficha', 'create')
            ->notEmptyString('idficha');

        $validator
            ->scalar('dni')
            ->maxLength('dni', 8)
            ->requirePresence('dni', 'create')
            ->notEmptyString('dni');

        $validator
            ->integer('idmedico')
            ->requirePresence('idmedico', 'create')
            ->notEmptyString('idmedico');

        $validator
            ->integer('idtipo_examen')
            ->allowEmptyString('idtipo_examen');

        $validator
            ->dateTime('fecha_solicitud')
            ->notEmptyDateTime('fecha_solicitud');

        $validator
            ->scalar('estado')
            ->notEmptyString('estado');

        $validator
            ->scalar('observaciones')
            ->allowEmptyString('observaciones');

        return $validator;
    }
}
