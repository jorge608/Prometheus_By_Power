<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Medicamento Model
 *
 * @method \App\Model\Entity\Medicamento newEmptyEntity()
 * @method \App\Model\Entity\Medicamento newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Medicamento> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Medicamento get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Medicamento findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Medicamento patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Medicamento> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Medicamento|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Medicamento saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Medicamento>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Medicamento>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Medicamento>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Medicamento> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Medicamento>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Medicamento>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Medicamento>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Medicamento> deleteManyOrFail(iterable $entities, array $options = [])
 */
class MedicamentoTable extends Table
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

        $this->setTable('medicamento');
        $this->setDisplayField('nombre_comercial');
        $this->setPrimaryKey('id_medicamento');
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
            ->scalar('nombre_comercial')
            ->maxLength('nombre_comercial', 150)
            ->requirePresence('nombre_comercial', 'create')
            ->notEmptyString('nombre_comercial');

        $validator
            ->scalar('principio_activo')
            ->maxLength('principio_activo', 150)
            ->requirePresence('principio_activo', 'create')
            ->notEmptyString('principio_activo');

        $validator
            ->scalar('presentacion')
            ->maxLength('presentacion', 50)
            ->requirePresence('presentacion', 'create')
            ->notEmptyString('presentacion');

        $validator
            ->integer('stock')
            ->notEmptyString('stock');

        return $validator;
    }
}
