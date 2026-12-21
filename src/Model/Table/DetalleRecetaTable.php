<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DetalleReceta Model
 *
 * @method \App\Model\Entity\DetalleRecetum newEmptyEntity()
 * @method \App\Model\Entity\DetalleRecetum newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\DetalleRecetum> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\DetalleRecetum get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\DetalleRecetum findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\DetalleRecetum patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\DetalleRecetum> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\DetalleRecetum|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\DetalleRecetum saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\DetalleRecetum>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DetalleRecetum>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DetalleRecetum>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DetalleRecetum> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DetalleRecetum>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DetalleRecetum>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DetalleRecetum>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DetalleRecetum> deleteManyOrFail(iterable $entities, array $options = [])
 */
class DetalleRecetaTable extends Table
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

        $this->setTable('detalle_receta');
        $this->setDisplayField('dosis');
        $this->setPrimaryKey('id_detalle');

        $this->belongsTo('Medicamento', [
            'foreignKey' => 'idmedicamento',
            'targetForeignKey' => 'id_medicamento',
            'joinType' => 'INNER',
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
            ->integer('idreceta')
            ->requirePresence('idreceta', 'create')
            ->notEmptyString('idreceta');

        $validator
            ->integer('idmedicamento')
            ->requirePresence('idmedicamento', 'create')
            ->notEmptyString('idmedicamento');

        $validator
            ->scalar('dosis')
            ->maxLength('dosis', 50)
            ->requirePresence('dosis', 'create')
            ->notEmptyString('dosis');

        $validator
            ->scalar('frecuencia')
            ->maxLength('frecuencia', 50)
            ->requirePresence('frecuencia', 'create')
            ->notEmptyString('frecuencia');

        $validator
            ->integer('duracion_dias')
            ->requirePresence('duracion_dias', 'create')
            ->notEmptyString('duracion_dias');

        return $validator;
    }
}
