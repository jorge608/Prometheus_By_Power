<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Auditoria Model
 *
 * @method \App\Model\Entity\Auditorium newEmptyEntity()
 * @method \App\Model\Entity\Auditorium newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Auditorium> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Auditorium get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Auditorium findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Auditorium patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Auditorium> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Auditorium|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Auditorium saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Auditorium>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Auditorium>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Auditorium>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Auditorium> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Auditorium>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Auditorium>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Auditorium>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Auditorium> deleteManyOrFail(iterable $entities, array $options = [])
 */
class AuditoriaTable extends Table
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

        $this->setTable('auditoria');
        $this->setDisplayField('accion');
        $this->setPrimaryKey('id_auditoria');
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
            ->scalar('accion')
            ->maxLength('accion', 50)
            ->requirePresence('accion', 'create')
            ->notEmptyString('accion');

        $validator
            ->scalar('tabla_afectada')
            ->maxLength('tabla_afectada', 50)
            ->allowEmptyString('tabla_afectada');

        $validator
            ->scalar('registro_id')
            ->maxLength('registro_id', 50)
            ->allowEmptyString('registro_id');

        $validator
            ->allowEmptyString('datos_anteriores');

        $validator
            ->allowEmptyString('datos_nuevos');

        $validator
            ->scalar('ip_cliente')
            ->maxLength('ip_cliente', 45)
            ->allowEmptyString('ip_cliente');

        $validator
            ->dateTime('fecha_hora')
            ->notEmptyDateTime('fecha_hora');

        return $validator;
    }
}
