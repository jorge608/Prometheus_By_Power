<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * TipoExamen Model
 *
 * @method \App\Model\Entity\TipoExaman newEmptyEntity()
 * @method \App\Model\Entity\TipoExaman newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\TipoExaman> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\TipoExaman get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\TipoExaman findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\TipoExaman patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\TipoExaman> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\TipoExaman|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\TipoExaman saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\TipoExaman>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\TipoExaman>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\TipoExaman>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\TipoExaman> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\TipoExaman>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\TipoExaman>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\TipoExaman>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\TipoExaman> deleteManyOrFail(iterable $entities, array $options = [])
 */
class TipoExamenTable extends Table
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

        $this->setTable('tipo_examen');
        $this->setDisplayField('nombre_examen');
        $this->setPrimaryKey('id_tipo_examen');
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
            ->scalar('nombre_examen')
            ->maxLength('nombre_examen', 150)
            ->requirePresence('nombre_examen', 'create')
            ->notEmptyString('nombre_examen');

        $validator
            ->scalar('categoria')
            ->requirePresence('categoria', 'create')
            ->notEmptyString('categoria');

        return $validator;
    }
}
