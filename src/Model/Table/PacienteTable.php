<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Paciente Model
 *
 * @method \App\Model\Entity\Paciente newEmptyEntity()
 * @method \App\Model\Entity\Paciente newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Paciente> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Paciente get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Paciente findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Paciente patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Paciente> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Paciente|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Paciente saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Paciente>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Paciente>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Paciente>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Paciente> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Paciente>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Paciente>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Paciente>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Paciente> deleteManyOrFail(iterable $entities, array $options = [])
 */
class PacienteTable extends Table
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

        $this->setTable('paciente');
        $this->setDisplayField('dni');
        $this->setPrimaryKey('dni');

        $this->belongsTo('Usuarios', [
            'className' => 'Usuarios',
            'foreignKey' => 'idusuario',
            'targetForeignKey' => 'id_usuario',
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
            ->integer('idusuario')
            ->allowEmptyString('idusuario');

        $validator
            ->scalar('nombre')
            ->maxLength('nombre', 100)
            ->requirePresence('nombre', 'create')
            ->notEmptyString('nombre');

        $validator
            ->scalar('a_paterno')
            ->maxLength('a_paterno', 100)
            ->requirePresence('a_paterno', 'create')
            ->notEmptyString('a_paterno');

        $validator
            ->scalar('a_materno')
            ->maxLength('a_materno', 100)
            ->requirePresence('a_materno', 'create')
            ->notEmptyString('a_materno');

        $validator
            ->date('fecha_nacimiento')
            ->requirePresence('fecha_nacimiento', 'create')
            ->notEmptyDate('fecha_nacimiento');

        $validator
            ->scalar('genero')
            ->requirePresence('genero', 'create')
            ->notEmptyString('genero');

        $validator
            ->scalar('telefono')
            ->maxLength('telefono', 15)
            ->allowEmptyString('telefono');

        $validator
            ->scalar('direccion')
            ->maxLength('direccion', 255)
            ->allowEmptyString('direccion');

        $validator
            ->scalar('grupo_sanguineo')
            ->maxLength('grupo_sanguineo', 5)
            ->allowEmptyString('grupo_sanguineo');

        $validator
            ->email('email')
            ->allowEmptyString('email');

        $validator
            ->scalar('contacto_emergencia')
            ->maxLength('contacto_emergencia', 150)
            ->allowEmptyString('contacto_emergencia');

        $validator
            ->scalar('telefono_emergencia')
            ->maxLength('telefono_emergencia', 15)
            ->allowEmptyString('telefono_emergencia');

        $validator
            ->scalar('observaciones_generales')
            ->allowEmptyString('observaciones_generales');

        $validator
            ->dateTime('fecha_registro')
            ->notEmptyDateTime('fecha_registro');

        $validator
            ->dateTime('actualizado_en')
            ->allowEmptyDateTime('actualizado_en');

        $validator
            ->boolean('activo')
            ->notEmptyString('activo');

        return $validator;
    }
}
