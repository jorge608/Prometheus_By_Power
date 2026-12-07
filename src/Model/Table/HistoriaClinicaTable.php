<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * HistoriaClinica Model
 *
 * @method \App\Model\Entity\HistoriaClinica newEmptyEntity()
 * @method \App\Model\Entity\HistoriaClinica newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\HistoriaClinica> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\HistoriaClinica get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\HistoriaClinica findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\HistoriaClinica patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\HistoriaClinica> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\HistoriaClinica|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\HistoriaClinica saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\HistoriaClinica>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\HistoriaClinica>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\HistoriaClinica>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\HistoriaClinica> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\HistoriaClinica>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\HistoriaClinica>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\HistoriaClinica>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\HistoriaClinica> deleteManyOrFail(iterable $entities, array $options = [])
 */
class HistoriaClinicaTable extends Table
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

        $this->setTable('historia_clinica');
        $this->setDisplayField('dni');
        $this->setPrimaryKey('id_historia');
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
            ->notEmptyString('dni')
            ->add('dni', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('codigo_historia')
            ->maxLength('codigo_historia', 20)
            ->requirePresence('codigo_historia', 'create')
            ->notEmptyString('codigo_historia')
            ->add('codigo_historia', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->dateTime('fecha_apertura')
            ->notEmptyDateTime('fecha_apertura');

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
        $rules->add($rules->isUnique(['dni']), ['errorField' => 'dni']);
        $rules->add($rules->isUnique(['codigo_historia']), ['errorField' => 'codigo_historia']);

        return $rules;
    }
}
