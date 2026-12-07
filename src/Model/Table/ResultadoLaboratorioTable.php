<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ResultadoLaboratorio Model
 *
 * @method \App\Model\Entity\ResultadoLaboratorio newEmptyEntity()
 * @method \App\Model\Entity\ResultadoLaboratorio newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ResultadoLaboratorio> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ResultadoLaboratorio get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ResultadoLaboratorio findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ResultadoLaboratorio patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ResultadoLaboratorio> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ResultadoLaboratorio|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ResultadoLaboratorio saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ResultadoLaboratorio>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ResultadoLaboratorio>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ResultadoLaboratorio>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ResultadoLaboratorio> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ResultadoLaboratorio>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ResultadoLaboratorio>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ResultadoLaboratorio>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ResultadoLaboratorio> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ResultadoLaboratorioTable extends Table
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

        $this->setTable('resultado_laboratorio');
        $this->setDisplayField('id_resultado');
        $this->setPrimaryKey('id_resultado');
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
            ->integer('idorden')
            ->requirePresence('idorden', 'create')
            ->notEmptyString('idorden');

        $validator
            ->integer('idtipo_examen')
            ->requirePresence('idtipo_examen', 'create')
            ->notEmptyString('idtipo_examen');

        $validator
            ->scalar('valores_resultado')
            ->requirePresence('valores_resultado', 'create')
            ->notEmptyString('valores_resultado');

        $validator
            ->scalar('archivo_pdf_path')
            ->maxLength('archivo_pdf_path', 255)
            ->allowEmptyString('archivo_pdf_path');

        $validator
            ->dateTime('fecha_entrega')
            ->notEmptyDateTime('fecha_entrega');

        return $validator;
    }
}
