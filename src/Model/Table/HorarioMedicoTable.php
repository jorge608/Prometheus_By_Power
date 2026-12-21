<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * HorarioMedico Model
 *
 * @method \App\Model\Entity\HorarioMedico newEmptyEntity()
 * @method \App\Model\Entity\HorarioMedico newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\HorarioMedico> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\HorarioMedico get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\HorarioMedico findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\HorarioMedico patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\HorarioMedico> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\HorarioMedico|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\HorarioMedico saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\HorarioMedico>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\HorarioMedico>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\HorarioMedico>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\HorarioMedico> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\HorarioMedico>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\HorarioMedico>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\HorarioMedico>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\HorarioMedico> deleteManyOrFail(iterable $entities, array $options = [])
 */
class HorarioMedicoTable extends Table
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

        $this->setTable('horario_medico');
        $this->setDisplayField('id_horario');
        $this->setPrimaryKey('id_horario');

        $this->belongsTo('Medico', [
            'className' => 'Medico',
            'foreignKey' => 'idmedico',
            'targetForeignKey' => 'id_medico',
            'joinType' => 'INNER',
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
            ->integer('idmedico')
            ->requirePresence('idmedico', 'create')
            ->notEmptyString('idmedico');

        $validator
            ->scalar('dia_semana')
            ->requirePresence('dia_semana', 'create')
            ->notEmptyString('dia_semana');

        $validator
            ->time('hora_inicio')
            ->requirePresence('hora_inicio', 'create')
            ->notEmptyTime('hora_inicio');

        $validator
            ->time('hora_fin')
            ->requirePresence('hora_fin', 'create')
            ->notEmptyTime('hora_fin');

        return $validator;
    }
}
