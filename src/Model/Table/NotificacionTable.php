<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Notificacion Model
 *
 * @method \App\Model\Entity\Notificacion newEmptyEntity()
 * @method \App\Model\Entity\Notificacion newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Notificacion> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Notificacion get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Notificacion findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Notificacion patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Notificacion> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Notificacion|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Notificacion saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Notificacion>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Notificacion>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Notificacion>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Notificacion> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Notificacion>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Notificacion>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Notificacion>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Notificacion> deleteManyOrFail(iterable $entities, array $options = [])
 */
class NotificacionTable extends Table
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

        $this->setTable('notificacion');
        $this->setDisplayField('titulo');
        $this->setPrimaryKey('id_notificacion');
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
            ->integer('idusuario_destino')
            ->requirePresence('idusuario_destino', 'create')
            ->notEmptyString('idusuario_destino');

        $validator
            ->scalar('titulo')
            ->maxLength('titulo', 100)
            ->requirePresence('titulo', 'create')
            ->notEmptyString('titulo');

        $validator
            ->scalar('mensaje')
            ->requirePresence('mensaje', 'create')
            ->notEmptyString('mensaje');

        $validator
            ->boolean('leida')
            ->notEmptyString('leida');

        $validator
            ->scalar('url_destino')
            ->maxLength('url_destino', 255)
            ->allowEmptyString('url_destino');

        $validator
            ->integer('idcita')
            ->allowEmptyString('idcita');

        $validator
            ->scalar('tipo_notificacion')
            ->maxLength('tipo_notificacion', 50)
            ->allowEmptyString('tipo_notificacion');

        $validator
            ->scalar('clave_evento')
            ->maxLength('clave_evento', 100)
            ->allowEmptyString('clave_evento');

        $validator
            ->dateTime('creada_en')
            ->notEmptyDateTime('creada_en');

        return $validator;
    }
}
