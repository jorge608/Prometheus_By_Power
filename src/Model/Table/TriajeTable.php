<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Triaje Model
 *
 * @method \App\Model\Entity\Triaje newEmptyEntity()
 * @method \App\Model\Entity\Triaje newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Triaje> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Triaje get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Triaje findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Triaje patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Triaje> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Triaje|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Triaje saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Triaje>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Triaje>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Triaje>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Triaje> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Triaje>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Triaje>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Triaje>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Triaje> deleteManyOrFail(iterable $entities, array $options = [])
 */
class TriajeTable extends Table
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

        $this->setTable('triaje');
        $this->setDisplayField('dni');
        $this->setPrimaryKey('id_triaje');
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
            ->dateTime('fecha_llegada')
            ->notEmptyDateTime('fecha_llegada');

        $validator
            ->decimal('peso')
            ->requirePresence('peso', 'create')
            ->notEmptyString('peso');

        $validator
            ->decimal('altura')
            ->requirePresence('altura', 'create')
            ->notEmptyString('altura');

        $validator
            ->integer('frecuencia_cardiaca')
            ->requirePresence('frecuencia_cardiaca', 'create')
            ->notEmptyString('frecuencia_cardiaca');

        $validator
            ->integer('frecuencia_respiratoria')
            ->requirePresence('frecuencia_respiratoria', 'create')
            ->notEmptyString('frecuencia_respiratoria');

        $validator
            ->decimal('temperatura')
            ->requirePresence('temperatura', 'create')
            ->notEmptyString('temperatura');

        $validator
            ->scalar('observaciones')
            ->allowEmptyString('observaciones');

        return $validator;
    }
}
