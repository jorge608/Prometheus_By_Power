<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Medico Model
 *
 * @method \App\Model\Entity\Medico newEmptyEntity()
 * @method \App\Model\Entity\Medico newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Medico> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Medico get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Medico findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Medico patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Medico> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Medico|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Medico saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Medico>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Medico>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Medico>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Medico> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Medico>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Medico>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Medico>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Medico> deleteManyOrFail(iterable $entities, array $options = [])
 */
class MedicoTable extends Table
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

        $this->setTable('medico');
        $this->setDisplayField('nombre');
        $this->setPrimaryKey('id_medico');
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
            ->integer('idusuario')
            ->allowEmptyString('idusuario');

        $validator
            ->integer('idespecialidad')
            ->requirePresence('idespecialidad', 'create')
            ->notEmptyString('idespecialidad');

        $validator
            ->scalar('nombre')
            ->maxLength('nombre', 100)
            ->requirePresence('nombre', 'create')
            ->notEmptyString('nombre');

        $validator
            ->scalar('a_paterno')
            ->maxLength('a_paterno', 100)
            ->requirePresence('a_paterno', 'create')
            ->notEmptyString('a_paterno');

        $validator
            ->scalar('a_materno')
            ->maxLength('a_materno', 100)
            ->requirePresence('a_materno', 'create')
            ->notEmptyString('a_materno');

        $validator
            ->scalar('cmp')
            ->maxLength('cmp', 20)
            ->requirePresence('cmp', 'create')
            ->notEmptyString('cmp')
            ->add('cmp', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('telefono')
            ->maxLength('telefono', 15)
            ->allowEmptyString('telefono');

        $validator
            ->email('email')
            ->allowEmptyString('email');

        $validator
            ->date('fecha_contratacion')
            ->allowEmptyDate('fecha_contratacion');

        $validator
            ->scalar('estado')
            ->maxLength('estado', 20)
            ->notEmptyString('estado');

        $validator
            ->dateTime('creado_en')
            ->notEmptyDateTime('creado_en');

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
        $rules->add($rules->isUnique(['cmp']), ['errorField' => 'cmp']);

        return $rules;
    }
}
