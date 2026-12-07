<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RecetaMedica Model
 *
 * @method \App\Model\Entity\RecetaMedica newEmptyEntity()
 * @method \App\Model\Entity\RecetaMedica newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\RecetaMedica> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RecetaMedica get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\RecetaMedica findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\RecetaMedica patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\RecetaMedica> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\RecetaMedica|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\RecetaMedica saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\RecetaMedica>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecetaMedica>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecetaMedica>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecetaMedica> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecetaMedica>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecetaMedica>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecetaMedica>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecetaMedica> deleteManyOrFail(iterable $entities, array $options = [])
 */
class RecetaMedicaTable extends Table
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

        $this->setTable('receta_medica');
        $this->setDisplayField('dni');
        $this->setPrimaryKey('id_receta');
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
            ->dateTime('fecha_emision')
            ->notEmptyDateTime('fecha_emision');

        $validator
            ->scalar('indicaciones_generales')
            ->allowEmptyString('indicaciones_generales');

        return $validator;
    }
}
