<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LlavesAcceso Model
 *
 * @method \App\Model\Entity\LlavesAcceso newEmptyEntity()
 * @method \App\Model\Entity\LlavesAcceso newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\LlavesAcceso> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\LlavesAcceso get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\LlavesAcceso findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\LlavesAcceso patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\LlavesAcceso> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\LlavesAcceso|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\LlavesAcceso saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\LlavesAcceso>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LlavesAcceso>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LlavesAcceso>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LlavesAcceso> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LlavesAcceso>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LlavesAcceso>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LlavesAcceso>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LlavesAcceso> deleteManyOrFail(iterable $entities, array $options = [])
 */
class LlavesAccesoTable extends Table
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

        $this->setTable('llaves_acceso');
        $this->setDisplayField('llave');
        $this->setPrimaryKey('id_llave');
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
            ->scalar('llave')
            ->maxLength('llave', 64)
            ->requirePresence('llave', 'create')
            ->notEmptyString('llave')
            ->add('llave', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->integer('idrol')
            ->requirePresence('idrol', 'create')
            ->notEmptyString('idrol');

        $validator
            ->boolean('usada')
            ->notEmptyString('usada');

        $validator
            ->dateTime('creada_en')
            ->notEmptyDateTime('creada_en');

        $validator
            ->dateTime('usada_en')
            ->allowEmptyDateTime('usada_en');

        $validator
            ->integer('id_usuario')
            ->allowEmptyString('id_usuario');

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
        $rules->add($rules->isUnique(['llave']), ['errorField' => 'llave']);

        return $rules;
    }
}
