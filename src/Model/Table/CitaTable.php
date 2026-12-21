<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Cita Model
 *
 * @method \App\Model\Entity\Citum newEmptyEntity()
 * @method \App\Model\Entity\Citum newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Citum> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Citum get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Citum findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Citum patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Citum> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Citum|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Citum saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Citum>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Citum>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Citum>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Citum> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Citum>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Citum>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Citum>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Citum> deleteManyOrFail(iterable $entities, array $options = [])
 */
class CitaTable extends Table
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

        $this->setTable('cita');
        $this->setDisplayField('dni');
        $this->setPrimaryKey('id_cita');

        $this->belongsTo('Paciente', [
            'foreignKey' => 'dni',
            'bindingKey' => 'dni',
            'joinType' => 'LEFT',
        ]);
 
        $this->belongsTo('Medico', [
            'className' => 'Medico',
            'foreignKey' => 'idmedico',
            'bindingKey' => 'id_medico',
            'joinType' => 'INNER',
        ]);

        $this->hasMany('Pagos', [
            'foreignKey' => 'idcita',
            'dependent' => false,
        ]);

        $this->hasMany('FichasAtencion', [
            'foreignKey' => 'idcita',
            'dependent' => false,
        ]);

        $this->hasMany('TriajeMensajes', [
            'className' => 'TriajeMensaje',
            'foreignKey' => 'idcita',
            'dependent' => true,
        ]);

        $this->belongsTo('Recepcionista', [
            'className'  => 'Usuarios',
            'foreignKey' => 'idrecepcionista',
            'bindingKey' => 'id_usuario',
            'joinType'   => 'LEFT',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param Validator $validator Validator instance.
     * @return Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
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
            ->date('fecha_cita')
            ->requirePresence('fecha_cita', 'create')
            ->notEmptyDate('fecha_cita');

        $validator
            ->time('hora_cita')
            ->requirePresence('hora_cita', 'create')
            ->notEmptyTime('hora_cita');

        $validator
            ->scalar('tipo_consulta')
            ->notEmptyString('tipo_consulta');

        $validator
            ->scalar('estado')
            ->notEmptyString('estado');

        $validator
            ->scalar('motivo_cancelacion')
            ->maxLength('motivo_cancelacion', 255)
            ->allowEmptyString('motivo_cancelacion');

        return $validator;
    }
}
