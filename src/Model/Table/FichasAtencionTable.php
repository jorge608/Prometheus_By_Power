<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FichasAtencion Model
 *
 * @method \App\Model\Entity\FichasAtencion newEmptyEntity()
 * @method \App\Model\Entity\FichasAtencion newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\FichasAtencion> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\FichasAtencion get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FichasAtencion findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\FichasAtencion patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\FichasAtencion> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\FichasAtencion|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FichasAtencion saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\FichasAtencion>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FichasAtencion>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FichasAtencion>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FichasAtencion> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FichasAtencion>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FichasAtencion>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FichasAtencion>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FichasAtencion> deleteManyOrFail(iterable $entities, array $options = [])
 */
class FichasAtencionTable extends Table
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

        $this->setTable('fichas_atencion');
        $this->setDisplayField('id_ficha');
        $this->setPrimaryKey('id_ficha');

        $this->belongsTo('HistoriaClinica', [
            'foreignKey' => 'idhistoria',
            'targetForeignKey' => 'id_historia',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Medico', [
            'foreignKey' => 'idmedico',
            'targetForeignKey' => 'id_medico',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Cita', [
            'foreignKey' => 'idcita',
            'targetForeignKey' => 'id_cita',
            'joinType' => 'LEFT',
        ]);
        $this->belongsTo('Triaje', [
            'foreignKey' => 'idtriaje',
            'targetForeignKey' => 'id_triaje',
            'joinType' => 'LEFT',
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
            ->integer('idhistoria')
            ->requirePresence('idhistoria', 'create')
            ->notEmptyString('idhistoria');

        $validator
            ->integer('idmedico')
            ->requirePresence('idmedico', 'create')
            ->notEmptyString('idmedico');

        $validator
            ->integer('idcita')
            ->allowEmptyString('idcita');

        $validator
            ->integer('idtriaje')
            ->allowEmptyString('idtriaje');

        $validator
            ->dateTime('fecha_hora')
            ->notEmptyDateTime('fecha_hora');

        $validator
            ->scalar('subjetivo')
            ->requirePresence('subjetivo', 'create')
            ->notEmptyString('subjetivo');

        $validator
            ->scalar('objetivo')
            ->requirePresence('objetivo', 'create')
            ->notEmptyString('objetivo');

        $validator
            ->scalar('diagnostico_cie10')
            ->maxLength('diagnostico_cie10', 255)
            ->requirePresence('diagnostico_cie10', 'create')
            ->notEmptyString('diagnostico_cie10');

        $validator
            ->scalar('plan_trabajo')
            ->allowEmptyString('plan_trabajo');

        return $validator;
    }
}
